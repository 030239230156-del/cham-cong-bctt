<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Chấm công + Manager trong 1 controller.
 * Nhân viên: du-lieu, check-in, check-out, dang-ky-ca, bo-sung
 * Manager/Admin: managerPage, teamToday, teamRequests, review, report, teamCalendar
 */
class AttendanceController extends Controller
{
    private const ADJUST_DAYS = 3; // chỉ được bổ sung check-out trong vòng 3 ngày
    private const MODES = ['Làm việc tại điểm', 'Làm việc từ xa'];
    private const FORGOT_AFTER = '23:45'; // qua giờ này mà chưa check-out là "quên check-out"

    // =====================================================
    // DÙNG CHUNG
    // =====================================================

    private function me()
    {
        $u = auth()->user();
        abort_if($u->must_change_password, 423, 'Bạn cần đổi mật khẩu trước khi dùng chức năng này.');
        return $u;
    }

    private function manager()
    {
        $u = $this->me();
        abort_unless(in_array($u->role, ['manager', 'admin'], true), 403, 'Bạn không có quyền quản lý.');
        return $u;
    }

    /**
     * Nhân viên thuộc phạm vi quản lý (không gồm chính mình, nên không tự duyệt cho mình được).
     * Admin: tất cả. Manager: cùng department (đội) với mình.
     * Liên kết: users.employee_id -> employees.id.
     */
    private function teamUsers()
    {
        $me = auth()->user();

        $q = DB::table('users')
            ->leftJoin('employees', 'employees.id', '=', 'users.employee_id')
            ->where('users.is_active', true)
            ->where('users.id', '!=', $me->id);

        if ($me->role !== 'admin') {
            $dept = DB::table('employees')->where('id', $me->employee_id)->value('department');
            abort_if(blank($dept), 403, 'Bạn chưa được gán đội/phòng ban. Hãy nhờ quản trị viên cập nhật.');
            $q->where('employees.department', $dept);
        }

        return $q->select('users.id', 'users.name', 'employees.employee_code as code', 'employees.department')
            ->orderBy('users.name');
    }

    private function monthParam(Request $r): string
    {
        $m = $r->query('thang');
        return (is_string($m) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $m)) ? $m : now()->format('Y-m');
    }

    private function shiftTimes(?string $shift): ?array
    {
        if ($shift && preg_match('/(\d{2}:\d{2})\s*-\s*(\d{2}:\d{2})/', $shift, $m)) {
            return [$m[1], $m[2]];
        }
        return null;
    }

    private function lateMinutes(string $shift, string $date, Carbon $in): int
    {
        $t = $this->shiftTimes($shift);
        if (!$t)
            return 0;
        return max(0, intdiv($in->timestamp - Carbon::parse("$date {$t[0]}")->timestamp, 60));
    }

    private function earlyMinutes(string $shift, string $date, Carbon $out): int
    {
        $t = $this->shiftTimes($shift);
        if (!$t)
            return 0;
        return max(0, intdiv(Carbon::parse("$date {$t[1]}")->timestamp - $out->timestamp, 60));
    }

    private function canAdjust(string $date): bool
    {
        $days = intdiv(now()->startOfDay()->timestamp - Carbon::parse($date)->startOfDay()->timestamp, 86400);
        return $days <= self::ADJUST_DAYS;
    }

    /** Bản ghi chưa check-out có bị coi là quên không: ngày đã qua, hoặc hôm nay mà đã quá 23:45 */
    private function isForgot(string $workDate, $checkOutAt): bool
    {
        if ($checkOutAt) {
            return false;
        }
        $workDate = substr($workDate, 0, 10);
        $today = now()->toDateString();

        return $workDate < $today
            || ($workDate === $today && now()->format('H:i') >= self::FORGOT_AFTER);
    }

    /**
     * Lượt quên check-out (trong hạn bổ sung) mà nhân viên CHƯA gửi yêu cầu bổ sung.
     * Còn lượt này thì không cho check-in. Lượt đã gửi yêu cầu (dù đang chờ, được duyệt hay bị từ chối) thì không chặn nữa.
     */
    private function pendingForgot(int $userId): ?object
    {
        $today = now()->toDateString();
        $from = now()->subDays(self::ADJUST_DAYS)->toDateString();
        $afterCutoff = now()->format('H:i') >= self::FORGOT_AFTER;

        return DB::table('attendances as a')
            ->where('a.user_id', $userId)
            ->whereNull('a.check_out_at')
            ->whereBetween('a.work_date', [$from, $today])
            ->where(function ($q) use ($today, $afterCutoff) {
                $q->where('a.work_date', '<', $today);
                if ($afterCutoff) {
                    $q->orWhere('a.work_date', $today);
                }
            })
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))->from('requests as r')
                    ->whereColumn('r.attendance_id', 'a.id')
                    ->where('r.type', 'adjust');
            })
            ->orderBy('a.work_date')
            ->select('a.id', 'a.work_date', 'a.shift', 'a.check_in_at')
            ->first();
    }

    private function hoursText(int $m): string
    {
        $h = intdiv($m, 60);
        return $h > 0 ? "$h giờ " . ($m % 60) . ' phút' : "$m phút";
    }

    private function photoUrls(?string $json): array
    {
        $p = json_decode($json ?? '[]', true) ?: [];
        return array_values(array_map(fn($x) => Storage::disk('public')->url($x), array_filter($p)));
    }

    /** Biến 1 dòng attendances thành dạng mà 2 trang nhân viên và trang manager đều dùng */
    private function shape(object $a, ?object $outside, ?object $adjust): array
    {
        $type = $a->check_out_at ? 'done' : ($this->isForgot($a->work_date, null) ? 'forgot' : 'pending');
        $outsideShift = (bool) $a->is_outside_shift;
        $hours = $type === 'done' ? $this->hoursText((int) $a->minutes) : null;

        return [
            'type' => $type,
            'shift' => $a->shift,
            'mode' => $a->mode,
            'status' => $outsideShift ? 'Ngoài lịch' : ($a->late_minutes > 0 ? 'Đi trễ' : ($a->early_minutes > 0 ? 'Về sớm' : 'Đúng giờ')),
            'late_minutes' => (int) $a->late_minutes,
            'early_minutes' => (int) $a->early_minutes,
            'is_outside_shift' => $outsideShift,
            'approval_status' => $outside->status ?? null,
            'checkIn' => Carbon::parse($a->check_in_at)->format('H:i:s'),
            'checkOut' => $a->check_out_at ? Carbon::parse($a->check_out_at)->format('H:i:s') : null,
            'checkout_kind' => $a->checkout_kind,
            'minutes' => $type === 'done' ? (int) $a->minutes : 0,
            'hours' => $hours,
            'total' => $hours,
            'location' => $a->address ?: sprintf('%.6f, %.6f', $a->lat, $a->lon),
            'note' => $a->note,
            'photos' => $this->photoUrls($a->photos),
            'can_adjust' => $type === 'forgot' && $this->canAdjust($a->work_date) && !$adjust,
            'adjust' => $adjust ? [
                'status' => $adjust->status,
                'checkout_time' => substr((string) $adjust->checkout_time, 0, 5),
                'review_note' => $adjust->review_note,
            ] : null,
        ];
    }

    /** Dữ liệu 1 tháng của 1 người, key theo ngày YYYY-MM-DD */
    private function monthData(int $userId, string $month): array
    {
        $from = $month . '-01';
        $to = Carbon::parse($from)->endOfMonth()->toDateString();
        $out = [];

        $regs = DB::table('shift_registrations')->where('user_id', $userId)
            ->whereBetween('work_date', [$from, $to])->get();
        foreach ($regs as $g) {
            $out[$g->work_date] = ['type' => 'booked', 'shift' => $g->shift, 'mode' => $g->mode, 'registered' => true];
        }

        $atts = DB::table('attendances')->where('user_id', $userId)
            ->whereBetween('work_date', [$from, $to])->get();
        $reqs = DB::table('requests')->whereIn('attendance_id', $atts->pluck('id')->all())
            ->orderBy('id')->get()->groupBy('attendance_id');

        foreach ($atts as $a) {
            $rs = $reqs->get($a->id, collect());
            $was = isset($out[$a->work_date]);
            $out[$a->work_date] = $this->shape($a, $rs->where('type', 'outside')->last(), $rs->where('type', 'adjust')->last())
                + ['registered' => $was];
        }

        return $out;
    }

    // =====================================================
    // NHÂN VIÊN
    // =====================================================

    public function data(Request $r)
    {
        $u = $this->me();
        $f = $this->pendingForgot($u->id);

        return response()->json([
            'today' => now()->toDateString(),
            'data' => $this->monthData($u->id, $this->monthParam($r)),
            // Có giá trị = đang bị khóa check-in cho đến khi gửi bổ sung
            'forgot' => $f ? [
                'date' => $f->work_date,
                'shift' => $f->shift,
                'checkIn' => Carbon::parse($f->check_in_at)->format('H:i'),
            ] : null,
        ]);
    }

    public function register(Request $r)
    {
        $u = $this->me();
        $v = $r->validate([
            'date' => 'required|date_format:Y-m-d',
            'shift' => ['required', 'regex:/^\d{2}:\d{2} - \d{2}:\d{2}$/'],
            'mode' => ['required', Rule::in(self::MODES)],
        ]);

        if ($v['date'] < now()->addDay()->toDateString()) {
            return response()->json(['message' => 'Chỉ được đăng ký ca từ ngày mai trở đi.'], 422);
        }
        if (DB::table('attendances')->where('user_id', $u->id)->where('work_date', $v['date'])->exists()) {
            return response()->json(['message' => 'Ngày này đã có dữ liệu điểm danh, không thể đăng ký lại ca.'], 422);
        }

        DB::table('shift_registrations')->upsert(
            [
                [
                    'user_id' => $u->id,
                    'work_date' => $v['date'],
                    'shift' => $v['shift'],
                    'mode' => $v['mode'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            ],
            ['user_id', 'work_date'],
            ['shift', 'mode', 'updated_at']
        );

        return response()->json(['ok' => true]);
    }

    public function checkIn(Request $r)
    {
        $u = $this->me();
        $v = $r->validate([
            'photo' => 'required|image|max:3072',
            'lat' => 'required|numeric|between:-90,90',
            'lon' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric|min:0',
            'address' => 'nullable|string|max:500',
            'mode' => ['required', Rule::in(self::MODES)],
            'project' => 'nullable|string|max:50',
            'note' => 'nullable|string|max:500',
        ]);

        // Còn lượt quên check-out chưa gửi bổ sung thì chưa cho check-in
        if ($f = $this->pendingForgot($u->id)) {
            return response()->json([
                'message' => 'Bạn chưa check-out ngày ' . Carbon::parse($f->work_date)->format('d/m')
                    . '. Hãy gửi bổ sung check-out trước khi check-in.',
                'need_adjust' => true,
            ], 422);
        }

        $now = now();
        $date = $now->toDateString();

        if (DB::table('attendances')->where('user_id', $u->id)->where('work_date', $date)->exists()) {
            return response()->json(['message' => 'Hôm nay bạn đã check-in rồi.'], 422);
        }

        $reg = DB::table('shift_registrations')->where('user_id', $u->id)->where('work_date', $date)->first();
        $outside = !$reg;

        if ($outside && blank($v['note'] ?? null)) {
            return response()->json(['message' => 'Bạn cần nhập lý do làm việc ngoài ca đăng ký.'], 422);
        }

        $shift = $reg->shift ?? 'Ngoài lịch đăng ký';
        $late = $outside ? 0 : $this->lateMinutes($shift, $date, $now);
        $path = $r->file('photo')->store('attendance/' . $now->format('Y/m'), 'public');

        try {
            DB::transaction(function () use ($u, $v, $now, $date, $outside, $shift, $late, $path) {
                $id = DB::table('attendances')->insertGetId([
                    'user_id' => $u->id,
                    'work_date' => $date,
                    'project' => $v['project'] ?? null,
                    'shift' => $shift,
                    'is_outside_shift' => $outside,
                    'mode' => $v['mode'],
                    'note' => $v['note'] ?? null,
                    'check_in_at' => $now,
                    'late_minutes' => $late,
                    'lat' => $v['lat'],
                    'lon' => $v['lon'],
                    'accuracy' => isset($v['accuracy']) ? (int) round($v['accuracy']) : null,
                    'address' => $v['address'] ?? null,
                    'photos' => json_encode(['in' => $path]),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                if ($outside) {
                    DB::table('requests')->insert([
                        'user_id' => $u->id,
                        'attendance_id' => $id,
                        'type' => 'outside',
                        'reason' => $v['note'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            });
        } catch (UniqueConstraintViolationException $e) {
            Storage::disk('public')->delete($path);
            return response()->json(['message' => 'Hôm nay bạn đã check-in rồi.'], 422);
        }

        return response()->json(['ok' => true]);
    }

    public function checkOut(Request $r)
    {
        $u = $this->me();
        $r->validate([
            'photo' => 'required|image|max:3072',
            'address' => 'nullable|string|max:500',
        ]);

        $now = now();
        $a = DB::table('attendances')->where('user_id', $u->id)
            ->where('work_date', $now->toDateString())->whereNull('check_out_at')->first();

        if (!$a) {
            return response()->json(['message' => 'Không tìm thấy lượt check-in đang mở.'], 422);
        }

        // Qua 23:45 thì không check-out thường nữa, phải gửi bổ sung
        if ($this->isForgot($a->work_date, null)) {
            return response()->json([
                'message' => 'Đã quá ' . self::FORGOT_AFTER . ', ca này tính là quên check-out. Hãy gửi bổ sung check-out.',
            ], 422);
        }

        $path = $r->file('photo')->store('attendance/' . $now->format('Y/m'), 'public');
        $photos = json_decode($a->photos ?? '[]', true) ?: [];
        $photos['out'] = $path;

        DB::table('attendances')->where('id', $a->id)->update([
            'check_out_at' => $now,
            'minutes' => max(0, intdiv($now->timestamp - Carbon::parse($a->check_in_at)->timestamp, 60)),
            'early_minutes' => $a->is_outside_shift ? 0 : $this->earlyMinutes($a->shift, $a->work_date, $now),
            'checkout_address' => $r->input('address'),
            'photos' => json_encode($photos),
            'updated_at' => $now,
        ]);

        return response()->json(['ok' => true]);
    }

    /** Nhân viên gửi yêu cầu bổ sung check-out cho lượt đã quên (mỗi lượt chỉ gửi 1 lần) */
    public function adjust(Request $r)
    {
        $u = $this->me();
        $v = $r->validate([
            'date' => 'required|date_format:Y-m-d',
            'checkout_time' => 'required|date_format:H:i',
            'reason' => 'required|string|max:500',
        ]);

        // Khóa dòng chấm công trong lúc kiểm tra và ghi, để bấm đúp / 2 máy cùng gửi không tạo 2 yêu cầu
        return DB::transaction(function () use ($u, $v) {
            $a = DB::table('attendances')->where('user_id', $u->id)->where('work_date', $v['date'])
                ->lockForUpdate()->first();

            if (!$a)
                return response()->json(['message' => 'Ngày này không có lượt check-in.'], 422);
            if ($a->check_out_at)
                return response()->json(['message' => 'Ngày này đã có check-out.'], 422);
            if (!$this->isForgot($a->work_date, null))
                return response()->json(['message' => 'Chỉ bổ sung cho ca đã quên check-out.'], 422);
            if (!$this->canAdjust($a->work_date))
                return response()->json(['message' => 'Đã quá hạn bổ sung. Hãy liên hệ quản lý.'], 422);

            $old = DB::table('requests')->where('attendance_id', $a->id)->where('type', 'adjust')
                ->orderByDesc('id')->first();
            if ($old) {
                return response()->json([
                    'message' => $old->status === 'waiting'
                        ? 'Bạn đã gửi yêu cầu, đang chờ duyệt.'
                        : 'Yêu cầu bổ sung ngày này đã được xử lý.',
                ], 422);
            }

            $out = Carbon::parse("{$a->work_date} {$v['checkout_time']}");
            if ($out->lte(Carbon::parse($a->check_in_at))) {
                return response()->json(['message' => 'Giờ check-out phải sau giờ check-in.'], 422);
            }
            if ($out->gt(now())) {
                return response()->json(['message' => 'Giờ check-out không được ở tương lai.'], 422);
            }

            DB::table('requests')->insert([
                'user_id' => $u->id,
                'attendance_id' => $a->id,
                'type' => 'adjust',
                'checkout_time' => $v['checkout_time'] . ':00',
                'reason' => $v['reason'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['ok' => true]);
        });
    }

    // =====================================================
    // MANAGER / ADMIN
    // =====================================================

    public function managerPage()
    {
        $this->manager();
        return view('manager.index');
    }

    /** Tab "Hôm nay": tình hình cả đội */
    public function teamToday()
    {
        $this->manager();
        $users = $this->teamUsers()->get();
        $ids = $users->pluck('id')->all();
        $date = now()->toDateString();

        $att = DB::table('attendances')->where('work_date', $date)->whereIn('user_id', $ids)->get()->keyBy('user_id');
        $reg = DB::table('shift_registrations')->where('work_date', $date)->whereIn('user_id', $ids)->get()->keyBy('user_id');

        $counts = ['working' => 0, 'done' => 0, 'absent' => 0, 'waiting' => 0, 'forgot' => 0];
        $rows = [];

        foreach ($users as $u) {
            $a = $att->get($u->id);
            $g = $reg->get($u->id);

            if ($a) {
                $state = $a->check_out_at ? 'done' : ($this->isForgot($a->work_date, null) ? 'forgot' : 'working');
            } elseif ($g) {
                $t = $this->shiftTimes($g->shift);
                $state = ($t && now()->gt(Carbon::parse("$date {$t[0]}"))) ? 'absent' : 'waiting';
            } else {
                $state = 'none';
            }
            if (isset($counts[$state]))
                $counts[$state]++;

            $rows[] = [
                'id' => $u->id,
                'name' => $u->name,
                'code' => $u->code,
                'state' => $state,
                'shift' => $a->shift ?? ($g->shift ?? null),
                'check_in' => $a ? Carbon::parse($a->check_in_at)->format('H:i') : null,
                'check_out' => $a && $a->check_out_at ? Carbon::parse($a->check_out_at)->format('H:i') : null,
                'late' => $a ? (int) $a->late_minutes : 0,
                'outside' => $a ? (bool) $a->is_outside_shift : false,
            ];
        }

        return response()->json([
            'date' => $date,
            'counts' => $counts,
            'total' => count($rows),
            'pending' => DB::table('requests')->where('status', 'waiting')->whereIn('user_id', $ids)->count(),
            'rows' => $rows,
        ]);
    }

    /** Tab "Duyệt": danh sách yêu cầu (loai=cho | xong) */
    public function teamRequests(Request $r)
    {
        $this->manager();
        $ids = $this->teamUsers()->pluck('users.id')->all();

        $q = DB::table('requests as r')
            ->join('attendances as a', 'a.id', '=', 'r.attendance_id')
            ->join('users as u', 'u.id', '=', 'r.user_id')
            ->leftJoin('employees as e', 'e.id', '=', 'u.employee_id')
            ->whereIn('r.user_id', $ids)
            ->select(
                'r.id',
                'r.type',
                'r.status',
                'r.checkout_time',
                'r.reason',
                'r.review_note',
                'u.name',
                'e.employee_code',
                'a.work_date',
                'a.shift',
                'a.mode',
                'a.check_in_at',
                'a.check_out_at',
                'a.late_minutes',
                'a.note',
                'a.address',
                'a.lat',
                'a.lon',
                'a.accuracy',
                'a.photos'
            );

        if ($r->query('loai') === 'xong') {
            $q->where('r.status', '!=', 'waiting')->orderByDesc('r.reviewed_at')->limit(30);
        } else {
            $q->where('r.status', 'waiting')->orderBy('r.created_at');
        }

        $rows = $q->get()->map(fn($x) => [
            'id' => $x->id,
            'type' => $x->type,
            'status' => $x->status,
            'name' => $x->name,
            'code' => $x->employee_code,
            'date' => $x->work_date,
            'shift' => $x->shift,
            'mode' => $x->mode,
            'check_in' => Carbon::parse($x->check_in_at)->format('H:i'),
            'check_out' => $x->check_out_at ? Carbon::parse($x->check_out_at)->format('H:i') : null,
            'req_checkout' => $x->checkout_time ? substr($x->checkout_time, 0, 5) : null,
            'late' => (int) $x->late_minutes,
            'note' => $x->note,
            'reason' => $x->reason,
            'review_note' => $x->review_note,
            'address' => $x->address,
            'lat' => $x->lat,
            'lon' => $x->lon,
            'accuracy' => $x->accuracy,
            'photos' => $this->photoUrls($x->photos),
        ])->values();

        return response()->json(['rows' => $rows]);
    }

    /** Duyệt / từ chối 1 yêu cầu */
    public function review(Request $r, int $id)
    {
        $me = $this->manager();
        $v = $r->validate([
            'action' => ['required', Rule::in(['approve', 'reject'])],
            'note' => 'nullable|string|max:500',
        ]);

        if ($v['action'] === 'reject' && blank($v['note'] ?? null)) {
            return response()->json(['message' => 'Vui lòng nhập lý do từ chối.'], 422);
        }

        $req = DB::table('requests')->where('id', $id)->first();
        abort_if(!$req, 404);
        // Chỉ duyệt được người trong phạm vi (và không phải chính mình)
        abort_unless($this->teamUsers()->where('users.id', $req->user_id)->exists(), 403, 'Yêu cầu này không thuộc đội của bạn.');

        $ok = DB::transaction(function () use ($req, $v, $me) {
            // Điều kiện status = waiting chặn 2 manager duyệt cùng lúc
            $n = DB::table('requests')->where('id', $req->id)->where('status', 'waiting')->update([
                'status' => $v['action'] === 'approve' ? 'approved' : 'rejected',
                'reviewed_by' => $me->id,
                'reviewed_at' => now(),
                'review_note' => $v['note'] ?? null,
                'updated_at' => now(),
            ]);
            if (!$n)
                return false;

            if ($v['action'] === 'approve' && $req->type === 'adjust') {
                $a = DB::table('attendances')->where('id', $req->attendance_id)->first();
                $out = Carbon::parse("{$a->work_date} {$req->checkout_time}");
                DB::table('attendances')->where('id', $a->id)->update([
                    'check_out_at' => $out,
                    'checkout_kind' => 'Bổ sung',
                    'minutes' => max(0, intdiv($out->timestamp - Carbon::parse($a->check_in_at)->timestamp, 60)),
                    'early_minutes' => $a->is_outside_shift ? 0 : $this->earlyMinutes($a->shift, $a->work_date, $out),
                    'updated_at' => now(),
                ]);
            }
            return true;
        });

        if (!$ok)
            return response()->json(['message' => 'Yêu cầu này đã được xử lý trước đó.'], 422);

        return response()->json(['ok' => true]);
    }

    /** Tab "Đội": bảng công tháng. Thêm ?xuat=1 để tải file CSV mở được bằng Excel */
    public function report(Request $r)
    {
        $this->manager();
        $month = $this->monthParam($r);
        $from = $month . '-01';
        $to = Carbon::parse($from)->endOfMonth()->toDateString();

        $users = $this->teamUsers()->get();
        $all = DB::table('attendances')->whereIn('user_id', $users->pluck('id')->all())
            ->whereBetween('work_date', [$from, $to])->get();
        $atts = $all->groupBy('user_id');

        // Ca làm ngoài lịch bị từ chối thì không tính giờ
        $rejected = DB::table('requests')->where('type', 'outside')->where('status', 'rejected')
            ->whereIn('attendance_id', $all->pluck('id')->all())->pluck('attendance_id')->flip();

        $rows = [];
        foreach ($users as $u) {
            $row = [
                'id' => $u->id,
                'name' => $u->name,
                'code' => $u->code,
                'days' => 0,
                'minutes' => 0,
                'late' => 0,
                'early' => 0,
                'outside' => 0,
                'forgot' => 0
            ];

            foreach ($atts->get($u->id, collect()) as $a) {
                $row['days']++;
                if ($a->late_minutes > 0)
                    $row['late']++;
                if ($a->early_minutes > 0)
                    $row['early']++;
                if ($a->is_outside_shift)
                    $row['outside']++;

                if (!$a->check_out_at) {
                    if ($this->isForgot($a->work_date, null))
                        $row['forgot']++;
                    continue;
                }
                if (!isset($rejected[$a->id]))
                    $row['minutes'] += (int) $a->minutes;
            }
            $rows[] = $row;
        }

        if ($r->boolean('xuat')) {
            return response()->streamDownload(function () use ($rows) {
                $o = fopen('php://output', 'w');
                fwrite($o, "\xEF\xBB\xBF"); // BOM để Excel đọc đúng tiếng Việt
                fputcsv($o, ['Mã NV', 'Họ và tên', 'Số ngày công', 'Tổng giờ', 'Đi trễ', 'Về sớm', 'Ngoài ca', 'Quên check-out']);
                foreach ($rows as $x) {
                    fputcsv($o, [$x['code'], $x['name'], $x['days'], round($x['minutes'] / 60, 2), $x['late'], $x['early'], $x['outside'], $x['forgot']]);
                }
                fclose($o);
            }, "bang-cong-$month.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        return response()->json(['month' => $month, 'rows' => $rows]);
    }

    /** Xem lịch làm của 1 nhân viên trong đội */
    public function teamCalendar(Request $r, int $user)
    {
        $this->manager();
        abort_unless($this->teamUsers()->where('users.id', $user)->exists(), 403, 'Nhân viên này không thuộc đội của bạn.');

        return response()->json([
            'today' => now()->toDateString(),
            'data' => $this->monthData($user, $this->monthParam($r)),
        ]);
    }
}