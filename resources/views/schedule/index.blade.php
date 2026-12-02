@extends('layouts.app')

@section('title', 'Lịch của tôi')

@push('styles')
    <style>
        :root {
            --blue: #0d6efd;
            --blue2: #0875c9;
            --ink: #202b3f;
            --muted: #687b98;
            --line: #dce4ee;
            --green: #10b981;
            --orange: #f59e0b;
            --red: #ef3340;
            --purple: #7c3aed;
            --teal: #0d9488;
        }

        button {
            font: inherit;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 32px;
        }

        .heading {
            font-size: 24px;
            font-weight: 700;
        }

        .primary-btn {
            display: inline-block;
            border: 0;
            border-radius: 40px;
            background: var(--blue);
            color: #fff;
            padding: 12px 20px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .primary-btn:hover {
            background: #075bd0;
        }

        .calendar-card,
        .stats-card,
        .detail-card {
            background: #fff;
            border: 1.5px solid var(--line);
            box-shadow: 0 2px 8px #1e293b08;
        }

        .calendar-card {
            border-radius: 25px;
            padding: 20px 18px;
            margin-bottom: 32px;
        }

        .month-nav {
            display: grid;
            grid-template-columns: 44px 1fr 44px;
            align-items: center;
            margin: 0 16px 28px;
        }

        .month-nav h2 {
            text-align: center;
            font-size: 22px;
            font-weight: 700;
        }

        .month-nav button {
            width: 42px;
            height: 42px;
            border: 0;
            border-radius: 50%;
            background: #f6f8fa;
            display: grid;
            place-items: center;
            cursor: pointer;
            font-size: 26px;
            line-height: 1;
            color: var(--ink);
        }

        .month-nav button:hover {
            background: #edf4ff;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 4px 6px;
        }

        .weekday {
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
            padding: 10px 0 20px;
        }

        .weekday.sunday {
            color: var(--red);
        }

        .date-cell {
            min-height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .date-button {
            width: 100%;
            max-width: 90px;
            border-radius: 12px;
            gap: 3px;
            height: 52px;
            border: 2px solid transparent;
            background: transparent;
            color: var(--ink);
            font-size: 17px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .date-button:hover {
            background: #f5f9ff;
        }

        .date-button.today {
            border-color: #c9dff2;
        }

        .date-button.selected {
            background: #e8f4fc;
            border-color: var(--blue2);
            color: var(--blue2);
            font-weight: 700;
        }

        .date-button .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: block;
        }

        .dot.done {
            background: var(--green);
        }

        .dot.pending {
            background: var(--orange);
        }

        .dot.booked {
            background: var(--blue2);
        }

        .dot.forgot {
            background: var(--red);
        }

        .legend {
            border-top: 1px solid #d5dce5;
            margin-top: 22px;
            padding-top: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px 28px;
            color: var(--muted);
            font-size: 13px;
        }

        .legend span {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .legend i {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .stats-card {
            border-color: #d8dfe8;
            border-radius: 17px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .stats-heading {
            padding-bottom: 16px;
            border-bottom: 1px solid #d5dce5;
        }

        .stats-heading h3 {
            font-size: 19px;
            margin-bottom: 3px;
        }

        .stats-heading p {
            color: var(--blue2);
            font-size: 16px;
            font-weight: 600;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 20px;
        }

        .stat {
            min-height: 75px;
            border-radius: 12px;
            border: 1.5px solid;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 13px;
            color: var(--muted);
        }

        .stat strong {
            font-size: 20px;
            line-height: 1.1;
        }

        .stat small {
            font-size: 13px;
            font-weight: 400;
        }

        .blue {
            background: #eff6ff;
            border-color: #cfe2ff;
            color: #126bfa;
        }

        .purple {
            background: #faf5ff;
            border-color: #efddff;
            color: var(--purple);
        }

        .teal {
            background: #effdfa;
            border-color: #b8f4e8;
            color: var(--teal);
        }

        .green {
            background: #effcf5;
            border-color: #c9f7dc;
            color: #168653;
        }

        .red {
            background: #fff1f2;
            border-color: #ffd6da;
            color: #e6374b;
        }

        .yellow {
            background: #fffbeb;
            border-color: #fde9a5;
            color: #eaa000;
        }

        .overtime {
            border-top: 1px solid #d5dce5;
            margin-top: 32px;
            padding-top: 22px;
        }

        .overtime+.overtime {
            margin-top: 22px;
        }

        .overtime-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            font-size: 16px;
            font-weight: 700;
            color: #4a5870;
        }

        .count-pill {
            margin-left: auto;
            border-radius: 20px;
            padding: 4px 13px;
            background: #e5e7eb;
            color: #68717e;
            font-size: 16px;
        }

        .overtime-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .overtime-item {
            text-align: center;
            padding: 12px 8px;
            border: 1.5px solid;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 650;
        }

        .overtime-item.approved {
            color: #059669;
            border-color: #86efc2;
            background: #effdf6;
        }

        .overtime-item.waiting {
            color: #d97706;
            border-color: #fcd34d;
            background: #fffbeb;
        }

        .overtime-item.rejected {
            color: #dc2626;
            border-color: #fca5a5;
            background: #fff1f2;
        }

        .detail-card {
            border-radius: 18px;
            padding: 20px;
        }

        .detail-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 26px;
        }

        .detail-heading h3 {
            font-size: 20px;
        }

        .total-pill {
            color: #126bfa;
            background: #dceaff;
            border-radius: 30px;
            padding: 7px 18px;
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
        }

        .shift-card {
            border: 1px solid var(--line);
            border-radius: 17px;
            overflow: hidden;
            background: #f8fafc;
        }

        .shift-top {
            padding: 12px 16px;
            gap: 10px;
            display: flex;
            align-items: center;
            background: #f0f4f9;
            border-bottom: 1px solid var(--line);
        }

        .shift-top strong {
            font-size: 18px;
        }

        .pills {
            margin-left: auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 6px;
        }

        .status-pill {
            border: 1px solid #959896;
            background: #ecfdf5;
            color: #059669;
            border-radius: 12px;
            font-size: 13px;
            padding: 6px 10px;
            font-weight: 650;
            white-space: nowrap;
        }

        .status-pill.pending {
            background: #fffbeb;
            color: #d97706;
            border-color: #fcd34d;
        }

        .status-pill.late {
            background: #fff1f2;
            color: #dc2626;
            border-color: #fca5a5;
        }

        .status-pill.warn {
            background: #fffbeb;
            color: #b45309;
            border-color: #fcd34d;
        }

        .shift-body {
            padding: 10px 16px 16px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 17px 0;
            border-bottom: 1px dashed #d5dfe9;
            font-size: 15px;
        }

        .detail-row .key,
        .location-block .key,
        .proof-block .key {
            color: var(--muted);
        }

        .detail-row .value {
            font-weight: 650;
            text-align: right;
        }

        .value.green-text {
            color: #168653;
        }

        .value.blue-text {
            color: #126bfa;
        }

        .location-block,
        .proof-block {
            padding: 18px 0;
            border-bottom: 1px dashed #d5dfe9;
            font-size: 21px;
        }

        .location-block .key,
        .proof-block .key {
            display: block;
            margin-bottom: 8px;
        }

        .location-block strong {
            font-size: 20px;
            line-height: 1.5;
        }

        .note-block {
            padding: 18px 0;
            border-bottom: 1px dashed #d5dfe9;
            font-size: 15px;
        }

        .note-block .key {
            display: block;
            margin-bottom: 8px;
            color: var(--muted);
        }

        .forgot-box {
            margin-top: 16px;
            padding: 14px 16px;
            border-radius: 14px;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #7c2d12;
            font-size: 14px;
            line-height: 1.5;
        }

        .forgot-box strong {
            display: block;
            margin-bottom: 4px;
            font-size: 15px;
        }

        .forgot-box .primary-btn {
            margin-top: 12px;
            padding: 10px 18px;
            font-size: 14px;
        }

        .proof-images {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .proof-images img {
            width: 126px;
            height: 92px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid var(--line);
        }

        .no-data {
            color: #94a3b8;
            font-size: 15px;
            padding: 28px 4px;
            text-align: center;
        }

        .empty-detail {
            padding: 36px 10px;
            text-align: center;
            color: var(--muted);
            font-size: 17px;
        }

        /* MODAL ĐĂNG KÝ CA (z-index cao hơn thanh điều hướng) */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: #0f172a73;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            z-index: 60;
        }

        .modal-backdrop.show {
            display: flex;
        }

        .modal {
            width: min(470px, 100%);
            background: #fff;
            border-radius: 20px;
            padding: 25px;
        }

        .modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .modal-head h3 {
            font-size: 23px;
        }

        .close-btn {
            border: 0;
            background: #f1f5f9;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            font-size: 22px;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 650;
            color: #475569;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px;
            font: inherit;
            font-size: 16px;
            background: #fff;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 22px;
        }

        .modal-actions button {
            flex: 1;
            border: 0;
            border-radius: 10px;
            padding: 13px;
            cursor: pointer;
            font-weight: 700;
        }

        .cancel-btn {
            background: #eef2f7;
            color: #475569;
        }

        .save-btn {
            background: var(--blue);
            color: #fff;
        }

        @media (max-width: 700px) {
            .topbar {
                align-items: center;
                margin-bottom: 18px;
            }

            .heading {
                font-size: 23px;
            }

            .primary-btn {
                font-size: 13px;
                padding: 12px 14px;
            }

            .calendar-card {
                padding: 18px 10px 16px;
                border-radius: 18px;
                margin-bottom: 20px;
            }

            .month-nav {
                margin: 0 8px 18px;
                grid-template-columns: 42px 1fr 42px;
            }

            .month-nav h2 {
                font-size: 20px;
            }

            .month-nav button {
                width: 40px;
                height: 40px;
            }

            .calendar-grid {
                gap: 3px;
            }

            .weekday {
                font-size: 13px;
                padding: 8px 0 12px;
            }

            .date-cell {
                min-height: 54px;
            }

            .date-button {
                height: 50px;
                border-radius: 12px;
                font-size: 16px;
                gap: 3px;
            }

            .date-button .dot {
                width: 6px;
                height: 6px;
            }

            .legend {
                font-size: 11px;
                gap: 8px 12px;
                margin-top: 14px;
                padding-top: 14px;
            }

            .legend span {
                gap: 6px;
            }

            .legend i {
                width: 7px;
                height: 7px;
            }

            .stats-card,
            .detail-card {
                padding: 18px 14px;
                border-radius: 16px;
                margin-bottom: 18px;
            }

            .stats-heading h3 {
                font-size: 18px;
            }

            .stats-grid {
                gap: 8px;
                margin-top: 18px;
            }

            .stat {
                min-height: 78px;
                border-radius: 13px;
                font-size: 12px;
                gap: 5px;
            }

            .stat strong {
                font-size: 19px;
            }

            .stat small {
                font-size: 12px;
            }

            .overtime {
                margin-top: 18px;
                padding-top: 15px;
            }

            .overtime-title {
                font-size: 15px;
                gap: 7px;
                margin-bottom: 12px;
            }

            .overtime-grid {
                gap: 8px;
            }

            .overtime-item {
                font-size: 12px;
                padding: 9px 3px;
            }

            .count-pill {
                font-size: 11px;
                padding: 3px 8px;
            }

            .detail-heading {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 16px;
            }

            .detail-heading h3 {
                font-size: 19px;
            }

            .total-pill {
                font-size: 14px;
                padding: 6px 12px;
            }

            .shift-top {
                padding: 13px 12px;
                gap: 8px;
                flex-wrap: wrap;
            }

            .shift-top strong {
                font-size: 17px;
            }

            .status-pill {
                font-size: 12px;
                padding: 6px 8px;
            }

            .shift-body {
                padding: 8px 12px 14px;
            }

            .detail-row,
            .location-block,
            .proof-block {
                font-size: 14px;
                padding: 13px 0;
                gap: 10px;
            }

            .location-block strong {
                font-size: 14px;
            }

            .proof-images img {
                width: 92px;
                height: 72px;
            }
        }

        @media (max-width: 380px) {
            .heading {
                font-size: 20px;
            }

            .primary-btn {
                font-size: 11px;
                padding: 10px;
            }

            .stat {
                font-size: 11px;
            }
        }
    </style>
@endpush

@section('content')

    <header class="topbar">
        <div class="heading"><span>Lịch của tôi</span></div>
        <button class="primary-btn" id="openRegister">Đăng ký ca làm</button>
    </header>

    <section class="calendar-card">
        <div class="month-nav">
            <button id="prevMonth" aria-label="Tháng trước">‹</button>
            <h2 id="monthTitle"></h2>
            <button id="nextMonth" aria-label="Tháng sau">›</button>
        </div>
        <div class="calendar-grid" id="calendarGrid"></div>
        <div class="legend">
            <span><i style="background:#10b981"></i>Đã hoàn thành</span>
            <span><i style="background:#f59e0b"></i>Chưa check-out</span>
            <span><i style="background:#ef3340"></i>Quên check-out</span>
            <span><i style="background:#0875c9"></i>Ca đã đăng ký</span>
        </div>
    </section>

    <section class="stats-card">
        <div class="stats-heading">
            <h3>Thống kê điểm danh</h3>
            <p id="statsMonth"></p>
        </div>
        <div class="stats-grid">
            <div class="stat blue">
                <div class="stat-label">Đăng ký</div>
                <div><strong id="statBooked">0</strong> <small>ngày</small></div>
            </div>
            <div class="stat purple">
                <div class="stat-label">Đi làm</div>
                <div><strong id="statWorked">0</strong> <small>ngày</small></div>
            </div>
            <div class="stat teal">
                <div class="stat-label">Tổng giờ</div>
                <div><strong id="statHours">0h 0p</strong></div>
            </div>
            <div class="stat green">
                <div class="stat-label">Đúng giờ</div>
                <div><strong id="statOnTime">0</strong> <small>ca</small></div>
            </div>
            <div class="stat red">
                <div class="stat-label">Đi trễ</div>
                <div><strong id="statLate">0</strong> <small>ca</small></div>
            </div>
            <div class="stat yellow">
                <div class="stat-label">Về sớm</div>
                <div><strong id="statEarly">0</strong> <small>ca</small></div>
            </div>
        </div>

        <div class="overtime">
            <div class="overtime-title">Điểm danh ngoài ca:<span class="count-pill" id="otCount">0 ca</span></div>
            <div class="overtime-grid">
                <div class="overtime-item approved">Duyệt: <span id="otApproved">0</span></div>
                <div class="overtime-item waiting">Chờ: <span id="otWaiting">0</span></div>
                <div class="overtime-item rejected">Từ chối: <span id="otRejected">0</span></div>
            </div>
        </div>

        <div class="overtime">
            <div class="overtime-title">Quên check-out:<span class="count-pill" id="fgCount">0 ca</span></div>
            <div class="overtime-grid">
                <div class="overtime-item approved">Đã bổ sung: <span id="fgDone">0</span></div>
                <div class="overtime-item waiting">Chờ duyệt: <span id="fgWaiting">0</span></div>
                <div class="overtime-item rejected">Chưa bổ sung: <span id="fgMissing">0</span></div>
            </div>
        </div>
    </section>

    <section class="detail-card">
        <div class="detail-heading">
            <h3 id="detailTitle">Chi tiết ngày</h3>
            <span class="total-pill" id="dayTotal"></span>
        </div>
        <div id="dayDetail"></div>
    </section>

    <div class="modal-backdrop" id="registerModal">
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <div class="modal-head">
                <h3 id="modalTitle">Đăng ký ca làm</h3><button class="close-btn" id="closeModal">×</button>
            </div>
            <form id="registerForm">
                <div class="form-group"><label for="workDate">Ngày làm việc</label><input type="date" id="workDate"
                        required></div>
                <div class="form-group"><label for="workShift">Ca làm</label>
                    {{-- Các ca được tạo từ mảng SHIFTS trong script bên dưới (1 nguồn duy nhất cho nhãn và giờ) --}}
                    <select id="workShift"></select>
                </div>
                <div class="form-group"><label for="workMode">Hình thức làm việc</label>
                    <select id="workMode">
                        <option>Làm việc tại điểm</option>
                        <option>Làm việc từ xa</option>
                    </select>
                </div>
                <div class="modal-actions"><button type="button" class="cancel-btn" id="cancelModal">Hủy</button><button
                        type="submit" class="save-btn">Lưu đăng ký</button></div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            // Tiện ích dùng chung (đặt ngay trong trang này, không cần file ngoài)
            const D = (function () {
                const KEY = 'attendanceData';
                const ADJUST_DAYS = 3; // quá số ngày này thì không bổ sung check-out được
                const pad = (n) => String(n).padStart(2, '0');
                const clone = (o) => JSON.parse(JSON.stringify(o || {}));

                const api = {
                    now: () => new Date(),

                    // Khoá ngày theo giờ LOCAL: YYYY-MM-DD
                    keyOf: (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`,

                    store: {
                        key: KEY,
                        // Trình duyệt chưa có dữ liệu thì dùng dữ liệu mẫu
                        load(demo) {
                            try {
                                const raw = localStorage.getItem(KEY);
                                if (raw === null) return clone(demo);
                                return JSON.parse(raw) || {};
                            } catch (e) {
                                return clone(demo);
                            }
                        },
                        save(data) {
                            try {
                                localStorage.setItem(KEY, JSON.stringify(data));
                                return true;
                            } catch (e) {
                                console.error('Không lưu được dữ liệu:', e);
                                return false;
                            }
                        }
                    },

                    // Còn được bổ sung check-out không
                    canAdjust(key) {
                        const [y, m, d] = key.split('-').map(Number);
                        const days = Math.floor((api.now() - new Date(y, m - 1, d)) / 86400000);
                        return days <= ADJUST_DAYS;
                    }
                };

                // Lượt check-in của ngày trước mà chưa check-out => "quên check-out" (không tính giờ)
                function markForgot() {
                    const data = api.store.load({});
                    const today = api.keyOf(api.now());
                    let changed = false;

                    Object.keys(data).forEach((k) => {
                        const r = data[k];
                        if (r && r.type === 'pending' && k < today) {
                            r.type = 'forgot';
                            r.minutes = 0;
                            r.hours = null;
                            r.total = null;
                            r.checkOut = null;
                            changed = true;
                        }
                    });

                    if (changed) api.store.save(data);
                }

                api.ready = Promise.resolve().then(markForgot);
                return api;
            })();
            const $ = (id) => document.getElementById(id);
            const ADJUST_URL = "{{ url('/cham-cong') }}";

            // Danh sách ca: nhãn và giờ lấy từ cùng một chỗ, không còn lệch 16:30 / 17:30.
            // Giờ kết thúc ở đây cũng là mốc tính "về sớm". Sai giờ thì sửa tại đây.
            const SHIFTS = [
                { name: 'Ca sáng', time: '07:30 - 12:00' },
                { name: 'Ca chiều', time: '13:00 - 16:30' },
                { name: 'Cả ngày', time: '07:30 - 16:30' }
            ];

            // Dữ liệu mẫu: chỉ hiện khi bộ nhớ trình duyệt còn trống
            const DEMO_DATA = {
                "2026-10-02": { type: "booked", shift: "07:30 - 16:30", mode: "Làm việc tại điểm" },
                "2026-10-05": { type: "done", status: "Đúng giờ", minutes: 480 },
                "2026-10-06": { type: "done", status: "Đúng giờ", minutes: 470 },
                "2026-10-07": { type: "done", status: "Đi trễ", minutes: 455 },
                "2026-10-12": { type: "done", status: "Đúng giờ", minutes: 480 },
                "2026-10-13": { type: "done", status: "Đúng giờ", minutes: 482 },
                "2026-10-14": { type: "done", status: "Đi trễ", minutes: 440 },
                "2026-10-21": { type: "done", status: "Đúng giờ", minutes: 478 },
                "2026-10-22": { type: "done", status: "Đúng giờ", minutes: 480 },
                "2026-10-23": { type: "done", status: "Đúng giờ", minutes: 476 },
                "2026-10-26": { type: "done", status: "Đúng giờ", minutes: 480 },
                "2026-10-27": { type: "done", status: "Ngoài lịch", is_outside_shift: true, approval_status: "waiting", minutes: 300 },
                "2026-10-28": {
                    type: "done", total: "4 giờ 27 phút", shift: "07:30 - 16:30", status: "Đúng giờ",
                    mode: "Làm việc tại điểm", checkIn: "07:33:17", checkOut: "12:05:21",
                    hours: "4 giờ 27 phút", minutes: 267,
                    location: "Phường Đức Nhuận, Thành phố Hồ Chí Minh",
                    photos: []
                }
            };

            function escapeHtml(value) {
                return String(value ?? "").replace(/[&<>"']/g, c => (
                    { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]
                ));
            }

            // ========================================
            // 1. TRẠNG THÁI
            // ========================================
            const weekdays = ["T2", "T3", "T4", "T5", "T6", "T7", "CN"];
            const monthNames = ["Tháng 1", "Tháng 2", "Tháng 3", "Tháng 4", "Tháng 5", "Tháng 6", "Tháng 7", "Tháng 8", "Tháng 9", "Tháng 10", "Tháng 11", "Tháng 12"];

            const dateKey = (y, m, d) => `${y}-${String(m + 1).padStart(2, "0")}-${String(d).padStart(2, "0")}`;
            const displayDate = (key) => { const [y, m, d] = key.split("-"); return `${d}/${m}/${y}`; };
            const formatHM = (min) => `${Math.floor(min / 60)}h ${min % 60}p`;

            let todayKey = D.keyOf(new Date());
            let currentMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1);
            let selectedDate = todayKey;
            let attendanceData = D.store.load(DEMO_DATA);

            const grid = $("calendarGrid");

            // Đọc cờ theo cả dữ liệu mới (late_minutes...) lẫn dữ liệu mẫu cũ (status)
            const isLate = (r) => r.late_minutes > 0 || (r.late_minutes === undefined && r.status === "Đi trễ");
            const isEarly = (r) => r.early_minutes > 0 || (r.early_minutes === undefined && r.status === "Về sớm");
            const isOutside = (r) => (r.is_outside_shift ?? r.outside) === true;

            // ========================================
            // 2. LỊCH
            // ========================================
            function renderCalendar() {
                const year = currentMonth.getFullYear(), month = currentMonth.getMonth();
                $("monthTitle").textContent = `${monthNames[month]}/${year}`;
                $("statsMonth").textContent = `${monthNames[month]}/${year}`;
                grid.innerHTML = weekdays.map((w, i) => `<div class="weekday ${i === 6 ? "sunday" : ""}">${w}</div>`).join("");

                const offset = (new Date(year, month, 1).getDay() + 6) % 7;
                const days = new Date(year, month + 1, 0).getDate();

                for (let i = 0; i < offset; i++) {
                    const blank = document.createElement("div");
                    blank.className = "date-cell";
                    grid.appendChild(blank);
                }

                for (let d = 1; d <= days; d++) {
                    const key = dateKey(year, month, d), record = attendanceData[key];
                    const cell = document.createElement("div");
                    cell.className = "date-cell";

                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "date-button" + (key === todayKey ? " today" : "") + (selectedDate === key ? " selected" : "");
                    btn.innerHTML = `<span>${d}</span>${record ? `<span class="dot ${record.type}"></span>` : ""}`;
                    btn.addEventListener("click", () => { selectedDate = key; renderCalendar(); renderDayDetail(); });

                    cell.appendChild(btn);
                    grid.appendChild(cell);
                }
            }

            // ========================================
            // 3. THỐNG KÊ (tính từ late_minutes / early_minutes / is_outside_shift, không đếm theo enum)
            // ========================================
            function renderStats() {
                const year = currentMonth.getFullYear(), month = currentMonth.getMonth();
                const days = new Date(year, month + 1, 0).getDate();

                let booked = 0, worked = 0, minutes = 0, onTime = 0, late = 0, early = 0;
                const ot = { approved: 0, waiting: 0, rejected: 0 };
                const fg = { done: 0, waiting: 0, missing: 0 };

                for (let d = 1; d <= days; d++) {
                    const r = attendanceData[dateKey(year, month, d)];
                    if (!r) continue;

                    if (r.type === "booked" || r.registered) booked++;
                    if (r.type === "booked") continue;

                    // Đã có check-in (done / pending / forgot)
                    worked++;
                    minutes += r.minutes || 0; // lượt quên check-out có minutes = 0, chưa tính giờ

                    if (isLate(r)) late++;
                    if (isEarly(r)) early++;
                    if (r.type !== "forgot" && !isLate(r) && !isEarly(r) && !isOutside(r)) onTime++;

                    if (isOutside(r)) {
                        const k = r.approval_status || r.approval || "waiting";
                        ot[k in ot ? k : "waiting"]++;
                    }

                    if (r.type === "forgot") {
                        if (r.adjust && r.adjust.status === "waiting") fg.waiting++;
                        else fg.missing++;
                    } else if (r.checkout_kind === "Bổ sung") {
                        fg.done++;
                    }
                }

                const set = (id, v) => { $(id).textContent = v; };
                set("statBooked", booked);
                set("statWorked", worked);
                set("statHours", formatHM(minutes));
                set("statOnTime", onTime);
                set("statLate", late);
                set("statEarly", early);

                set("otCount", `${ot.approved + ot.waiting + ot.rejected} ca`);
                set("otApproved", ot.approved);
                set("otWaiting", ot.waiting);
                set("otRejected", ot.rejected);

                set("fgCount", `${fg.done + fg.waiting + fg.missing} ca`);
                set("fgDone", fg.done);
                set("fgWaiting", fg.waiting);
                set("fgMissing", fg.missing);
            }

            // ========================================
            // 4. CHI TIẾT NGÀY
            // ========================================
            function pillsFor(r) {
                if (r.type === "pending") return [["pending", "Chưa check-out"]];
                if (r.type === "forgot") return [["late", "Quên check-out"]];
                if (isOutside(r)) return [["warn", "Ngoài lịch"]];

                const pills = [];
                if (r.late_minutes > 0) pills.push(["late", `Đi trễ ${r.late_minutes} phút`]);
                if (r.early_minutes > 0) pills.push(["warn", `Về sớm ${r.early_minutes} phút`]);
                if (!pills.length) {
                    // dữ liệu mẫu cũ chỉ có chuỗi status
                    if (r.status && r.status !== "Đúng giờ") pills.push([r.status === "Đi trễ" ? "late" : "warn", r.status]);
                    else pills.push(["", "Đúng giờ"]);
                }
                return pills;
            }

            function forgotBox(key, r) {
                const a = r.adjust;
                if (a && a.status === "waiting") {
                    return `<div class="forgot-box"><strong>Đã gửi yêu cầu bổ sung</strong>Giờ ra đề nghị ${escapeHtml(a.checkout_time)}. Đang chờ quản lý duyệt, giờ làm sẽ được tính sau khi duyệt.</div>`;
                }
                if (D.canAdjust(key, r)) {
                    const rejected = a && a.status === "rejected" ? " Yêu cầu trước đó đã bị từ chối, bạn có thể gửi lại." : "";
                    return `<div class="forgot-box"><strong>Bạn chưa check-out ngày này</strong>Giờ làm hiện tính 0 cho đến khi bạn bổ sung và được quản lý duyệt.${rejected}<br><a class="primary-btn" href="${ADJUST_URL}?bosung=${encodeURIComponent(key)}">Gửi yêu cầu bổ sung</a></div>`;
                }
                return `<div class="forgot-box"><strong>Đã quá hạn bổ sung</strong>Ngày này không còn bổ sung được, giờ làm giữ ở mức 0. Vui lòng liên hệ quản lý nếu có sai sót.</div>`;
            }

            function renderDayDetail() {
                const record = attendanceData[selectedDate];
                $("detailTitle").textContent = `Chi tiết ngày ${displayDate(selectedDate)}`;

                const totalEl = $("dayTotal");
                if (record?.type === "pending") totalEl.textContent = "Đang làm việc";
                else if (record?.type === "forgot") totalEl.textContent = "Chưa tính giờ";
                else totalEl.textContent = record?.total ? `Tổng: ${record.total}` : "Chưa phát sinh";

                const target = $("dayDetail");

                if (!record) {
                    target.innerHTML = '<div class="empty-detail">Ngày này chưa có ca làm được đăng ký hoặc dữ liệu điểm danh.</div>';
                    return;
                }

                if (record.type === "booked") {
                    target.innerHTML = `<div class="empty-detail">Ca làm <strong>${escapeHtml(record.shift)}</strong> (${escapeHtml(record.mode)}) đã được đăng ký. Chưa có dữ liệu check-in/check-out.</div>`;
                    return;
                }

                const isPending = record.type === "pending";
                const isForgot = record.type === "forgot";

                const photos = (record.photos || []).filter(Boolean);
                const photoHtml = photos.length
                    ? photos.map(src => `<img src="${escapeHtml(src)}" alt="Ảnh minh chứng">`).join("")
                    : '<span class="no-data">Chưa có ảnh minh chứng.</span>';

                const pills = pillsFor(record)
                    .map(([cls, text]) => `<span class="status-pill ${cls}">${escapeHtml(text)}</span>`).join("");

                const checkOutText = isForgot ? "Quên check-out" : (record.checkOut || "Chưa check-out");
                const hoursText = isPending ? "Đang làm việc" : (isForgot ? "0 (chưa tính giờ)" : (record.hours || "—"));
                const kind = record.checkout_kind === "Bổ sung"
                    ? '<div class="detail-row"><span class="key">Loại check-out:</span><span class="value">Bổ sung (đã duyệt)</span></div>' : "";

                target.innerHTML = `
                                <div class="shift-card">
                                  <div class="shift-top">
                                    <strong>${escapeHtml(record.shift || "Ngoài lịch đăng ký")}</strong>
                                    <span class="pills">${pills}</span>
                                  </div>
                                  <div class="shift-body">
                                    <div class="detail-row"><span class="key">Hình thức:</span><span class="value">${escapeHtml(record.mode || "—")}</span></div>
                                    <div class="detail-row"><span class="key">Giờ Check-in:</span><span class="value green-text">${escapeHtml(record.checkIn || "—")}</span></div>
                                    <div class="detail-row"><span class="key">Giờ Check-out:</span><span class="value blue-text">${escapeHtml(checkOutText)}</span></div>
                                    ${kind}
                                    <div class="detail-row"><span class="key">Giờ làm việc:</span><span class="value">${escapeHtml(hoursText)}</span></div>
                                    <div class="location-block"><span class="key">Địa điểm Check-in:</span><strong>${escapeHtml(record.location || "Chưa có dữ liệu")}</strong></div>
                                    ${record.note ? `<div class="note-block"><span class="key">Ghi chú:</span><strong>${escapeHtml(record.note)}</strong></div>` : ""}
                                    <div class="proof-block"><span class="key">Ảnh minh chứng:</span><div class="proof-images">${photoHtml}</div></div>
                                  </div>
                                </div>
                                ${isForgot ? forgotBox(selectedDate, record) : ""}`;
            }

            function renderAll() {
                renderCalendar();
                renderStats();
                renderDayDetail();
            }

            // ========================================
            // 5. ĐIỀU HƯỚNG THÁNG
            // ========================================
            function changeMonth(delta) {
                currentMonth = new Date(currentMonth.getFullYear(), currentMonth.getMonth() + delta, 1);
                selectedDate = dateKey(currentMonth.getFullYear(), currentMonth.getMonth(), 1);
                renderAll();
            }

            $("prevMonth").addEventListener("click", () => changeMonth(-1));
            $("nextMonth").addEventListener("click", () => changeMonth(1));

            // ========================================
            // 6. ĐĂNG KÝ CA
            // ========================================
            const modal = $("registerModal");

            $("workShift").innerHTML = SHIFTS
                .map(s => `<option value="${s.time}">${s.name} (${s.time})</option>`).join("");

            function closeModal() { modal.classList.remove("show"); }

            // Chỉ được đăng ký trước ít nhất 1 ngày: ngày nhỏ nhất là ngày mai
            function tomorrowKey() {
                const t = D.now();
                t.setDate(t.getDate() + 1);
                return D.keyOf(t);
            }

            $("openRegister").addEventListener("click", () => {
                const min = tomorrowKey();
                $("workDate").min = min; // ô chọn ngày sẽ khóa các ngày trước đó
                $("workDate").value = selectedDate >= min ? selectedDate : min;
                modal.classList.add("show");
            });
            $("closeModal").addEventListener("click", closeModal);
            $("cancelModal").addEventListener("click", closeModal);
            modal.addEventListener("click", e => { if (e.target === modal) closeModal(); });

            $("registerForm").addEventListener("submit", e => {
                e.preventDefault();

                const date = $("workDate").value;
                if (!date) return;
                if (date < tomorrowKey()) {
                    showToast("Chỉ được đăng ký ca trước ít nhất 1 ngày (từ ngày mai trở đi), không đăng ký ngày hôm nay hoặc quá khứ.");
                    return;
                }

                const existing = attendanceData[date];
                if (existing && existing.type !== "booked") {
                    showToast("Ngày này đã có dữ liệu điểm danh, không thể đăng ký lại ca.");
                    return;
                }

                attendanceData[date] = {
                    type: "booked",
                    shift: $("workShift").value,
                    mode: $("workMode").value
                };

                if (!D.store.save(attendanceData)) {
                    showToast("Không lưu được đăng ký ca (bộ nhớ trình duyệt đầy hoặc bị chặn).");
                    return;
                }

                const [y, m] = date.split("-").map(Number);
                selectedDate = date;
                currentMonth = new Date(y, m - 1, 1);
                closeModal();
                renderAll();
                showToast("Đã lưu đăng ký ca.", "success");
            });

            // ========================================
            // 7. ĐỒNG BỘ DỮ LIỆU
            // ========================================
            function refreshAll() {
                todayKey = D.keyOf(D.now());
                attendanceData = D.store.load(DEMO_DATA);
                renderAll();
            }

            window.addEventListener("pageshow", e => { if (e.persisted) refreshAll(); });
            window.addEventListener("storage", e => { if (e.key === D.store.key) refreshAll(); });

            // Vẽ ngay bằng dữ liệu hiện có, rồi vẽ lại sau khi đồng bộ giờ server + xử lý quên check-out
            renderAll();
            D.ready.then(refreshAll);
        })();
    </script>
@endpush