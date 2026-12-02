<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private const MESSAGES = [
        'name.required' => 'Vui lòng nhập họ và tên.',
        'name.min' => 'Họ và tên tối thiểu 2 ký tự.',
        'phone.required' => 'Vui lòng nhập số điện thoại.',
        'phone.regex' => 'Số điện thoại gồm 10 số, bắt đầu bằng 0.',
        'email.email' => 'Email không hợp lệ.',
        'birth.date' => 'Ngày sinh không hợp lệ.',
        'birth.before_or_equal' => 'Ngày sinh không hợp lệ.',
        'cccd.digits' => 'Số CCCD gồm đúng 12 chữ số.',
        'vehicle.in' => 'Loại xe không hợp lệ.',
        'avatar.image' => 'Ảnh đại diện không hợp lệ.',
        'avatar.mimes' => 'Ảnh đại diện chỉ nhận JPG, PNG hoặc WEBP.',
        'avatar.max' => 'Ảnh quá lớn (tối đa 3MB).',
        'current_password.required' => 'Nhập mật khẩu hiện tại.',
        'current_password.current_password' => 'Mật khẩu hiện tại không đúng.',
        'password.required' => 'Nhập mật khẩu mới.',
        'password.min' => 'Mật khẩu mới tối thiểu 8 ký tự.',
        'password.different' => 'Mật khẩu mới phải khác mật khẩu cũ.',
        'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
    ];

    public function show(Request $request): View
    {
        $employee = $this->employeeOf($request);

        return view('profile.index', [
            'profile' => $this->payload($employee),
            'forceChange' => (bool) $request->user()->must_change_password,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $employee = $this->employeeOf($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'regex:/^0\d{9}$/'],
            'email' => ['nullable', 'email', 'max:100'],
            'birth' => ['nullable', 'date', 'before_or_equal:today'],
            'cccd' => ['nullable', 'digits:12'],
            'vehicle' => ['nullable', 'in:Xe máy,Xe tay ga,Ô tô,Xe đạp,Khác'],
            'plate' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], self::MESSAGES);

        $values = [
            'full_name' => preg_replace('/\s+/', ' ', trim($data['name'])),
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'birth_date' => $data['birth'] ?? null,
            'id_number' => $data['cccd'] ?? null,
            'vehicle_type' => $data['vehicle'] ?? null,
            'license_plate' => isset($data['plate']) ? mb_strtoupper(trim($data['plate'])) : null,
        ];

        if ($request->hasFile('avatar')) {
            $newPath = $request->file('avatar')->store('avatars', 'public');
            if ($employee->avatar) {
                Storage::disk('public')->delete($employee->avatar);
            }
            $values['avatar'] = $newPath;
        }

        $employee->update($values);
        $request->user()->update(['name' => $values['full_name']]);

        return response()->json([
            'ok' => true,
            'profile' => $this->payload($employee->fresh()),
        ]);
    }

    public function password(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'different:current_password', 'confirmed', 'not_in:12345678'],
            'password.not_in' => 'Mật khẩu mới không được trùng mật khẩu mặc định.',
        ], self::MESSAGES);

        $request->user()->forceFill([
            'password' => Hash::make($request->input('password')),
            'must_change_password' => false,
        ])->save();
        return response()->json(['ok' => true]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/dang-nhap');
    }

    private function employeeOf(Request $request): Employee
    {
        $employee = $request->user()->employee;
        abort_if(!$employee, 403, 'Tài khoản chưa được liên kết với nhân viên.');

        return $employee;
    }

    // Dữ liệu gửi xuống trang Tôi (khóa khớp với biến profile trong JavaScript)
    private function payload(Employee $e): array
    {
        return [
            'code' => $e->employee_code,
            'team' => $e->department ?? '',
            'name' => $e->full_name,
            'phone' => $e->phone ?? '',
            'email' => $e->email ?? '',
            'birth' => $e->birth_date?->format('Y-m-d') ?? '',
            'cccd' => $e->id_number ?? '',
            'vehicle' => $e->vehicle_type ?? '',
            'plate' => $e->license_plate ?? '',
            'avatar' => $e->avatar ? asset('storage/' . $e->avatar) : '',
            'bank' => [
                'name' => $e->bank_name ?? '',
                'number' => $e->bank_account_number ?? '',
                'owner' => $e->bank_account_name ?? '',
            ],
        ];
    }
}