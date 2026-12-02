<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0875c9">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'digiTal') - digiTal</title>

    <style>
        /* ===== CSS DÙNG CHUNG: sửa 1 chỗ, cả 3 trang đổi theo ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        html {
            -webkit-text-size-adjust: 100%;
        }

        body {
            background: #f5f8fc;
            color: #17233b;
            padding-bottom: calc(90px + env(safe-area-inset-bottom, 0px));
        }

        button,
        a,
        select,
        input,
        textarea {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        /* HEADER */
        .header {
            height: calc(58px + env(safe-area-inset-top, 0px));
            background: #fff;
            border-bottom: 1px solid #e5eaf1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: env(safe-area-inset-top, 0px) 20px 0;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .logo {
            color: #0875c9;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .logo small {
            display: block;
            font-size: 9px;
            text-align: center;
            letter-spacing: 0;
            margin-top: -4px;
        }

        .gps-status {
            color: #079b67;
            background: #e9fff5;
            border: 1px solid #9cebc8;
            padding: 10px 15px;
            border-radius: 30px;
            font-size: 13px;
            cursor: default;
        }

        .gps-status.loading {
            color: #b7791f;
            background: #fffbeb;
            border-color: #fde9a5;
        }

        .gps-status.weak {
            color: #b7791f;
            background: #fffbeb;
            border-color: #fde9a5;
            cursor: pointer;
        }

        .gps-status.error {
            color: #dc2626;
            background: #fff1f2;
            border-color: #fca5a5;
            cursor: pointer;
        }

        /* KHUNG NỘI DUNG: chiều rộng chung cho mọi trang */
        .container {
            max-width: 718px;
            margin: 20px auto;
            padding: 0 10px;
        }

        /* THANH ĐIỀU HƯỚNG DƯỚI */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: calc(67px + env(safe-area-inset-bottom, 0px));
            padding-bottom: env(safe-area-inset-bottom, 0px);
            background: #fff;
            border-top: 1px solid #e0e7ef;
            display: flex;
            z-index: 30;
        }

        .nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            color: #91a2ba;
            text-decoration: none;
            font-size: 13px;
        }

        .nav-item svg {
            width: 24px;
            height: 24px;
        }

        .nav-item.active {
            color: #0875c9;
            font-weight: 700;
        }

        /* TOAST */
        .toast-wrap {
            position: fixed;
            left: 0;
            right: 0;
            top: calc(env(safe-area-inset-top, 0px) + 66px);
            z-index: 80;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 0 12px;
            pointer-events: none;
        }

        .toast {
            max-width: 460px;
            width: 100%;
            padding: 13px 16px;
            border-radius: 14px;
            font-size: 14px;
            line-height: 1.4;
            color: #fff;
            background: #334155;
            box-shadow: 0 8px 22px rgba(15, 23, 42, .22);
            opacity: 0;
            transform: translateY(-8px);
            transition: opacity .25s, transform .25s;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        .toast.success {
            background: #059669;
        }

        .toast.error {
            background: #dc2626;
        }

        .toast.warn {
            background: #d97706;
        }

        @media (max-width: 600px) {
            .container {
                margin-top: 12px;
            }

            .gps-status {
                font-size: 11px;
                padding: 8px 10px;
            }
        }
    </style>

    {{-- CSS riêng của từng trang --}}
    @stack('styles')
</head>

<body>

    <!-- HEADER CHUNG -->
    <header class="header">
        <div class="logo">
            digiTal
            <small>Dịch Vụ Số Hóa</small>
        </div>
        <div class="gps-status loading" id="gpsStatus" title="Chạm để thử lại khi GPS lỗi">Đang kiểm tra GPS</div>
    </header>

    <!-- NỘI DUNG TỪNG TRANG -->
    <main class="container">
        @yield('content')
    </main>

    <div class="toast-wrap" id="toastWrap"></div>

    <!-- THANH DƯỚI CHUNG (tự tô đậm theo trang đang mở) -->
    <nav class="bottom-nav">
        <a class="nav-item {{ request()->is('cham-cong*') ? 'active' : '' }}" href="{{ url('/cham-cong') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <path d="M12 11v4M8 12.5v3a4 4 0 0 0 1 2.6M16 11v5.5M5 13a7 7 0 0 1 14 0v2M12 6.5a5 5 0 0 0-5 5v3" />
            </svg>
            Check-in
        </a>
        <a class="nav-item {{ request()->is('lich-cua-toi*') ? 'active' : '' }}" href="{{ url('/lich-cua-toi') }}">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M7 2h2v2h6V2h2v2h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2V2zM5 9v11h14V9H5zm2 2h2v2H7v-2zm4 0h2v2h-2v-2zm4 0h2v2h-2v-2zm-8 4h2v2H7v-2zm4 0h2v2h-2v-2z" />
            </svg>
            Lịch của tôi
        </a>
        @if (in_array(auth()->user()->role, ['manager', 'admin']))
            <a class="nav-item {{ request()->is('quan-ly*') ? 'active' : '' }}" href="{{ url('/quan-ly') }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zm7 0a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM9 13c-2.7 0-8 1.3-8 4v2h16v-2c0-2.7-5.3-4-8-4zm7 0c-.4 0-.9 0-1.4.1 1.6 1 2.4 2.3 2.4 3.9v2h6v-2c0-2.2-4.1-4-7-4z" />
                </svg>
                Quản lý
            </a>
        @endif
        <a class="nav-item {{ request()->is('toi*') ? 'active' : '' }}" href="{{ url('/toi') }}">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 4a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7zm0 14a8 8 0 0 1-6.2-3c.4-2 4-3 6.2-3s5.8 1 6.2 3A8 8 0 0 1 12 20z" />
            </svg>
            Tôi
        </a>
    </nav>

    <script>
        // Toast dùng chung (gán vào window để không đụng khai báo trong từng trang)
        window.showToast = function (message, type) {
            type = type || 'error';
            const wrap = document.getElementById('toastWrap');
            const toast = document.createElement('div');
            toast.className = 'toast ' + type;
            toast.textContent = message;
            wrap.appendChild(toast);
            requestAnimationFrame(() => toast.classList.add('show'));
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, type === 'success' ? 3000 : 4500);
        };
    </script>

    <script>
        // GPS dùng chung: chỉ hỏi quyền 1 lần, các trang sau dùng lại vị trí đã lưu
        (function () {
            const KEY = 'gpsCache';
            const TTL = 10 * 60 * 1000; // vị trí cũ hơn 10 phút thì làm mới ngầm (nếu đã được cấp quyền)
            const badge = document.getElementById('gpsStatus');
            const listeners = [];
            let cache = null, lastError = null, inflight = null;

            try { cache = JSON.parse(sessionStorage.getItem(KEY)); } catch (e) { }

            function save() { try { sessionStorage.setItem(KEY, JSON.stringify(cache)); } catch (e) { } }

            function setBadge(text, state) {
                badge.textContent = text;
                badge.className = 'gps-status ' + (state || '');
            }

            function showBadge() {
                if (!cache) return;
                if (cache.acc > 100) setBadge('GPS yếu (±' + cache.acc + 'm) - chạm để lấy lại', 'weak');
                else setBadge('Đã định vị (±' + cache.acc + 'm)', '');
            }

            function emit() {
                listeners.forEach(function (fn) { fn(lastError ? null : cache, lastError); });
            }

            function request() {
                if (inflight) return inflight;

                if (!navigator.geolocation) {
                    lastError = 'Trình duyệt không hỗ trợ GPS';
                    setBadge('Không hỗ trợ GPS', 'error');
                    emit();
                    return Promise.resolve(null);
                }

                setBadge('Đang xác định vị trí...', 'loading');

                inflight = new Promise(function (resolve) {
                    navigator.geolocation.getCurrentPosition(
                        function (pos) {
                            cache = {
                                lat: pos.coords.latitude,
                                lon: pos.coords.longitude,
                                acc: Math.round(pos.coords.accuracy),
                                ts: Date.now()
                            };
                            lastError = null;
                            save();
                            showBadge();
                            if (cache.acc > 100) {
                                window.showToast('Sai số GPS lớn (±' + cache.acc + 'm). Hãy ra chỗ thoáng rồi chạm vào badge GPS để lấy lại.', 'warn');
                            }
                            emit();
                            resolve(cache);
                        },
                        function (err) {
                            lastError = 'Không thể xác định vị trí.';
                            if (err.code === err.PERMISSION_DENIED) lastError = 'Bạn đã từ chối quyền vị trí. Hãy cấp quyền GPS rồi chạm để thử lại.';
                            else if (err.code === err.TIMEOUT) lastError = 'Lấy vị trí quá lâu. Chạm để thử lại.';
                            setBadge('GPS lỗi - chạm để thử lại', 'error');
                            emit();
                            resolve(null);
                        },
                        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                    );
                }).finally(function () { inflight = null; });

                return inflight;
            }

            async function get(force) {
                // Đã có vị trí còn mới: dùng luôn, không gọi GPS
                if (!force && cache && Date.now() - cache.ts < TTL) { showBadge(); return cache; }

                // Có vị trí cũ: chỉ làm mới ngầm khi đã được cấp quyền (không hiện hộp thoại hỏi)
                if (!force && cache) {
                    try {
                        const st = await navigator.permissions.query({ name: 'geolocation' });
                        if (st.state !== 'granted') { showBadge(); return cache; }
                    } catch (e) { showBadge(); return cache; }
                }

                return request();
            }

            window.GPS = {
                get: get,
                current: function () { return cache; },
                setAddress: function (addr) { if (cache) { cache.address = addr; save(); } },
                // Đăng ký nhận vị trí; nếu đã có sẵn thì gọi ngay
                onChange: function (fn) {
                    listeners.push(fn);
                    if (lastError) fn(null, lastError);
                    else if (cache) fn(cache, null);
                }
            };

            badge.addEventListener('click', function () {
                if (badge.classList.contains('error') || badge.classList.contains('weak')) get(true);
            });

            get();
        })();
    </script>

    {{-- JS riêng của từng trang --}}
    @stack('scripts')
</body>

</html>