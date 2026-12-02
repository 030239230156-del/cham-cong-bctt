<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private const DEFAULT_PASSWORD = '12345678';
    private function onlyAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403, 'Bạn không có quyền truy cập trang này.');
    }
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $users = User::with('employee')
            ->when($q !== '', fn($query) => $query->where(fn($w) => $w
                ->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhereHas('employee', fn($e) => $e->where('employee_code', 'like', "%{$q}%"))))
            ->orderBy('role')->orderBy('name')
            ->simplePaginate(20)->withQueryString();

        return view('admin.accounts', ['mode' => 'list', 'users' => $users, 'q' => $q]);
    }

    // Dùng chung cho thêm mới (không có $user) và sửa
    public function form(?User $user = null)
    {
        $user ??= new User();

        return view('admin.accounts', ['mode' => 'form', 'user' => $user, 'employee' => $user->employee]);
    }

    private function nextEmployeeCode(): string
    {
        $last = Employee::lockForUpdate()
            ->where('employee_code', 'like', 'NV%')
            ->orderByRaw('CAST(SUBSTRING(employee_code, 3) AS UNSIGNED) DESC')
            ->value('employee_code');

        $n = $last ? (int) substr($last, 2) : 0;

        return 'NV' . str_pad($n + 1, 4, '0', STR_PAD_LEFT);   // NV0001, NV0002, ...
    }
    // Dùng chung cho tạo mới (POST) và cập nhật (PUT)
    public function save(Request $request, ?User $user = null)
    {
        $this->onlyAdmin();

        $employee = $user?->employee;
        $isSelf = $user && $user->is($request->user());

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'regex:/^0\d{9}$/', Rule::unique('users', 'phone')->ignore($user?->id)],
            'role' => ['required', Rule::in(['employee', 'manager', 'admin'])],
            // Chỉ dùng khi admin sửa chính tài khoản của mình
            'new_password' => ['nullable', 'string', 'min:8', 'not_in:' . self::DEFAULT_PASSWORD],
            'employee_code' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('employees', 'employee_code')->ignore($employee?->id)
            ],
            'start_date' => ['required', 'date'],
            'department' => ['nullable', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:50'],
            'employment_status' => ['nullable', Rule::in(['Đang làm', 'Đã nghỉ'])],
            'bank_name' => ['nullable', 'string', 'max:150'],
            'bank_account_number' => ['nullable', 'string', 'max:30'],
            'bank_account_name' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Email này đã được dùng.',
            'phone.regex' => 'Số điện thoại gồm 10 số, bắt đầu bằng 0.',
            'phone.unique' => 'Số điện thoại này đã được dùng.',
            'new_password.min' => 'Mật khẩu mới tối thiểu 8 ký tự.',
            'new_password.not_in' => 'Mật khẩu mới không được trùng mật khẩu mặc định.',
            'start_date.required' => 'Vui lòng nhập ngày vào làm.',
        ]);

        $active = $request->boolean('is_active');
        // Đặt lại mật khẩu người khác (không áp dụng cho chính mình)
        $reset = $user && !$isSelf && $request->boolean('reset_password');

        // Không cho tự khóa / tự hạ quyền chính mình
        if ($isSelf && ($data['role'] !== 'admin' || !$active)) {
            return back()->withInput()->withErrors(['role' => 'Bạn không thể tự hạ quyền hoặc tự khóa tài khoản của mình.']);
        }

        DB::transaction(function () use ($data, $active, $user, $employee, $isSelf, $reset) {
            $u = $user ?? new User();

            $employee ??= new Employee();
            $employee->forceFill([
                'full_name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'position' => $data['position'] ?? null,
                'department' => $data['department'] ?? null,
                'start_date' => $data['start_date'],
                'employment_status' => $data['employment_status'] ?? ($employee->employment_status ?: 'Đang làm'),
                'bank_name' => $data['bank_name'] ?? null,
                'bank_account_number' => $data['bank_account_number'] ?? null,
                'bank_account_name' => $data['bank_account_name'] ?? null,
                'employee_code' => $employee->employee_code ?: $this->nextEmployeeCode(),
            ])->save();

            $u->name = $data['name'];
            $u->email = $data['email'];
            $u->phone = $data['phone'] ?? null;
            $u->role = $data['role'];
            $u->is_active = $active;
            $u->employee_id = $employee?->id;

            if (!$user || $reset) {
                // Tài khoản mới hoặc được đặt lại: mật khẩu mặc định, bắt buộc đổi khi đăng nhập
                $u->password = Hash::make(self::DEFAULT_PASSWORD);
                $u->must_change_password = true;
            } elseif ($isSelf && !empty($data['new_password'])) {
                $u->password = Hash::make($data['new_password']);
                $u->must_change_password = false;
            }

            $u->save();

            // Khóa hoặc đặt lại mật khẩu => đăng xuất ngay mọi phiên đang mở của người đó
            if (!$active || $reset) {
                DB::table('sessions')->where('user_id', $u->id)->delete();
            }
        });

        $message = !$user
            ? 'Đã tạo tài khoản. Mật khẩu mặc định: ' . self::DEFAULT_PASSWORD . ' (phải đổi khi đăng nhập lần đầu).'
            : ($reset ? 'Đã đặt lại mật khẩu về mặc định ' . self::DEFAULT_PASSWORD . ', người dùng phải đổi khi đăng nhập lại.' : 'Đã cập nhật tài khoản.');

        return redirect()->route('admin.index')->with('status', $message);
    }
}