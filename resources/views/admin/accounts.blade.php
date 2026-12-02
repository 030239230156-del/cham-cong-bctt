<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Quản lý tài khoản - digiTal</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, Helvetica, sans-serif; }
        body { background: #f5f8fc; color: #17233b; padding-bottom: 40px; }
        .top { background: #fff; border-bottom: 1px solid #e5eaf1; display: flex; align-items: center; justify-content: space-between; padding: 12px 20px; position: sticky; top: 0; z-index: 10; }
        .logo { color: #0875c9; font-size: 26px; font-weight: 800; letter-spacing: -1px; }
        .logo small { font-size: 12px; margin-left: 6px; color: #70829e; letter-spacing: 0; }
        .who { display: flex; align-items: center; gap: 14px; font-size: 14px; font-weight: 700; }
        .who button { border: 0; background: none; color: #dc2626; font-weight: 700; font-size: 14px; cursor: pointer; }
        .wrap { max-width: 1000px; margin: 20px auto; padding: 0 12px; }
        .bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
        h1 { font-size: 22px; }
        h2 { font-size: 15px; margin-bottom: 14px; color: #475569; text-transform: uppercase; letter-spacing: 1px; }
        .btn { display: inline-block; border: 0; cursor: pointer; background: #0875c9; color: #fff; text-decoration: none; padding: 11px 18px; border-radius: 10px; font-size: 14px; font-weight: 700; }
        .btn.light { background: #eef2f7; color: #475569; }
        .card { background: #fff; border: 1px solid #e0e8f1; border-radius: 18px; padding: 20px; margin-bottom: 18px; }
        .flash { padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 14px; font-weight: 600; }
        .flash.ok { background: #ecfdf5; color: #059669; border: 1px solid #9cebc8; }
        .flash.err { background: #fff1f2; color: #dc2626; border: 1px solid #fca5a5; }
        .search { display: flex; gap: 8px; margin-bottom: 16px; }
        .search input { flex: 1; min-width: 0; border: 1px solid #cbd5e1; border-radius: 10px; padding: 11px 14px; font-size: 15px; }
        .table-wrap { background: #fff; border: 1px solid #e0e8f1; border-radius: 18px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; min-width: 720px; }
        th, td { text-align: left; padding: 13px 14px; border-bottom: 1px solid #f0f3f7; white-space: nowrap; }
        th { background: #f7fafd; color: #475569; font-size: 12px; letter-spacing: 1px; text-transform: uppercase; }
        tr:last-child td { border-bottom: 0; }
        td a { color: #0875c9; font-weight: 700; text-decoration: none; }
        .empty { text-align: center; color: #94a3b8; padding: 30px; }
        .pill { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; background: #eef2f7; color: #475569; }
        .pill.blue { background: #e1f1fd; color: #0875c9; }
        .pill.green { background: #dcfce7; color: #16a34a; }
        .pill.red { background: #ffe4e6; color: #e11d48; }
        .pager { display: flex; justify-content: center; gap: 18px; margin-top: 16px; font-size: 14px; }
        .pager a { color: #0875c9; font-weight: 700; text-decoration: none; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }
        .field { margin-bottom: 14px; }
        .field label { display: block; margin-bottom: 7px; font-weight: 700; font-size: 14px; color: #475569; }
        .field input[type="text"], .field input[type="email"], .field input[type="password"], .field input[type="date"], .field select { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 12px; font-size: 16px; background: #fff; color: #17233b; }
        .field .invalid { border-color: #dc2626; background: #fff7f7; }
        .hint { color: #8da0b9; font-size: 12px; margin-top: 5px; }
        .err { color: #dc2626; font-size: 13px; margin-top: 5px; }
        .check { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 14px; color: #475569; margin: 6px 0 4px; }
        .check input { width: 18px; height: 18px; }
        .actions { display: flex; gap: 10px; }
        @media (max-width: 640px) { .grid { grid-template-columns: 1fr; } .top { padding: 10px 12px; } }
    </style>
</head>

<body>
    <header class="top">
        <div class="logo">digiTal<small>Quản trị</small></div>
        <div class="who">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Đăng xuất</button></form>
        </div>
    </header>

    <main class="wrap">
        @if (session('status'))
            <div class="flash ok">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="flash err">Vui lòng kiểm tra lại các thông tin được đánh dấu.</div>
        @endif

        @if ($mode === 'list')
            {{-- ===== DANH SÁCH ===== --}}
            <div class="bar">
                <h1>Quản lý tài khoản</h1>
                <a class="btn" href="{{ route('admin.create') }}">+ Thêm tài khoản</a>
            </div>

            <form class="search" method="GET" action="{{ route('admin.index') }}">
                <input type="text" name="q" value="{{ $q }}" placeholder="Tìm theo tên, email, SĐT, mã nhân viên...">
                <button class="btn" type="submit">Tìm</button>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Mã NV</th><th>Họ và tên</th><th>Email</th><th>Số điện thoại</th>
                            <th>Phòng ban</th><th>Vai trò</th><th>Trạng thái</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $u)
                            <tr>
                                <td>{{ $u->employee->employee_code ?? '—' }}</td>
                                <td><strong>{{ $u->name }}</strong></td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->phone ?? '—' }}</td>
                                <td>{{ $u->employee->department ?? '—' }}</td>
                                <td><span class="pill {{ $u->role === 'admin' ? 'blue' : '' }}">{{ ['admin' => 'Quản trị', 'manager' => 'Quản lý'][$u->role] ?? 'Nhân viên' }}</span></td>                                <td><span class="pill {{ $u->is_active ? 'green' : 'red' }}">{{ $u->is_active ? 'Hoạt động' : 'Đã khóa' }}</span></td>
                                <td><a href="{{ route('admin.edit', $u) }}">Sửa</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="empty">Không có tài khoản nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pager">
                @if ($users->previousPageUrl())<a href="{{ $users->previousPageUrl() }}">‹ Trước</a>@endif
                <span>Trang {{ $users->currentPage() }}</span>
                @if ($users->hasMorePages())<a href="{{ $users->nextPageUrl() }}">Sau ›</a>@endif
            </div>
        @else
            {{-- ===== FORM THÊM / SỬA ===== --}}
            @php $isEdit = $user->exists; @endphp

            <div class="bar">
                <h1>{{ $isEdit ? 'Sửa tài khoản' : 'Thêm tài khoản' }}</h1>
                <a class="btn light" href="{{ route('admin.index') }}">← Quay lại</a>
            </div>

            <form method="POST" action="{{ $isEdit ? route('admin.update', $user) : route('admin.store') }}" novalidate>
                @csrf
                @if ($isEdit) @method('PUT') @endif

                <section class="card">
                    <h2>Tài khoản đăng nhập</h2>
                    <div class="grid">
                        @foreach ([
                            ['name', 'Họ và tên', 'text', $user->name],
                            ['email', 'Email (dùng để đăng nhập)', 'email', $user->email],
                            ['phone', 'Số điện thoại', 'text', $user->phone ?? $employee?->phone],                        ] as [$f, $label, $type, $default])
                            <div class="field">
                                <label for="{{ $f }}">{{ $label }}</label>
                                <input id="{{ $f }}" name="{{ $f }}" type="{{ $type }}" value="{{ old($f, $default) }}" class="{{ $errors->has($f) ? 'invalid' : '' }}">
                                @error($f)<div class="err">{{ $message }}</div>@enderror
                            </div>
                        @endforeach

                        <div class="field">
                            <label for="role">Vai trò</label>
                            @php $roleValue = old('role', $user->role ?? 'employee'); @endphp
                            <select id="role" name="role" class="{{ $errors->has('role') ? 'invalid' : '' }}">
                                <option value="employee" @selected($roleValue === 'employee')>Nhân viên</option>
                                <option value="admin" @selected($roleValue === 'admin')>Quản trị viên</option>
                                <option value="manager" @selected($roleValue === 'manager')>Quản lý</option>
                            </select>
                            @error('role')<div class="err">{{ $message }}</div>@enderror
                        </div>

                                                <div class="field">
                            @if ($isEdit && $user->is(auth()->user()))
                                <label for="new_password">Mật khẩu mới (của bạn)</label>
                                <input id="new_password" name="new_password" type="password" autocomplete="new-password" class="{{ $errors->has('new_password') ? 'invalid' : '' }}">
                                <div class="hint">Để trống nếu không đổi. Tối thiểu 8 ký tự.</div>
                                @error('new_password')<div class="err">{{ $message }}</div>@enderror
                            @elseif ($isEdit)
                                <label>Mật khẩu</label>
                                <label class="check">
                                    <input type="checkbox" name="reset_password" value="1">
                                    Đặt lại về mặc định (12345678)
                                </label>
                                <div class="hint">Người dùng bị đăng xuất và phải đổi mật khẩu khi đăng nhập lại.</div>
                            @else
                                <label>Mật khẩu</label>
                                <div class="hint">Tài khoản mới có mật khẩu mặc định <strong>12345678</strong>, phải đổi ngay lần đăng nhập đầu.</div>
                            @endif
                        </div>
                    </div>

                    <input type="hidden" name="is_active" value="0">
                    <label class="check">
                        <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $isEdit ? $user->is_active : true))>
                        Tài khoản đang hoạt động (bỏ chọn để khóa)
                    </label>
                </section>

                <section class="card">
                    <h2>Hồ sơ nhân viên</h2>
                    <p class="hint" style="margin-bottom:14px">Mã nhân viên được tạo tự động. Ngày vào làm bắt buộc với mọi vai trò. Phòng ban, chức vụ, ngân hàng có thể để trống, người dùng sẽ tự nhập ở lần đăng nhập đầu.</p>                     <div class="field">
                    <label>Mã nhân viên</label>
                    <div class="hint" style="font-size:15px;font-weight:700;color:#17233b">
                        {{ $employee?->employee_code ?? 'Tự động tạo khi lưu (NV0001, NV0002...)' }}
                    </div>
                </div>
                    <div class="grid">
                        @foreach ([
                            ['start_date', 'Ngày vào làm', 'date', $employee?->start_date?->format('Y-m-d')],
                            ['department', 'Phòng ban', 'text', $employee?->department],
                            ['position', 'Chức vụ', 'text', $employee?->position],
                            ['bank_name', 'Ngân hàng nhận lương', 'text', $employee?->bank_name],
                            ['bank_account_number', 'Số tài khoản', 'text', $employee?->bank_account_number],
                            ['bank_account_name', 'Chủ tài khoản', 'text', $employee?->bank_account_name],
                        ] as [$f, $label, $type, $default])
                            <div class="field">
                                <label for="{{ $f }}">{{ $label }}</label>
                                <input id="{{ $f }}" name="{{ $f }}" type="{{ $type }}" value="{{ old($f, $default) }}" class="{{ $errors->has($f) ? 'invalid' : '' }}">
                                @error($f)<div class="err">{{ $message }}</div>@enderror
                            </div>
                        @endforeach

                        <div class="field">
                            <label for="employment_status">Tình trạng làm việc</label>
                            @php $statusValue = old('employment_status', $employee?->employment_status ?? 'Đang làm'); @endphp
                            <select id="employment_status" name="employment_status">
                                <option value="Đang làm" @selected($statusValue === 'Đang làm')>Đang làm</option>
                                <option value="Đã nghỉ" @selected($statusValue === 'Đã nghỉ')>Đã nghỉ</option>
                            </select>
                        </div>
                    </div>
                </section>

                <div class="actions">
                    <button class="btn" type="submit">{{ $isEdit ? 'Lưu thay đổi' : 'Tạo tài khoản' }}</button>
                    <a class="btn light" href="{{ route('admin.index') }}">Hủy</a>
                </div>
            </form>
        @endif
    </main>
</body>

</html>