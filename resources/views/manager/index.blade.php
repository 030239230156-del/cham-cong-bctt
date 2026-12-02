@extends('layouts.app')

@section('title', 'Quản lý')

@push('styles')
    <style>
        .tabs {
            display: flex;
            gap: 6px;
            background: #fff;
            border: 1px solid #e0e8f1;
            border-radius: 16px;
            padding: 5px;
            margin-bottom: 16px;
        }

        .tab {
            flex: 1;
            min-height: 44px;
            border: 0;
            background: transparent;
            padding: 10px 6px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            color: #5f7190;
            cursor: pointer;
        }

        .tab.active {
            background: #0875c9;
            color: #fff;
        }

        .tab .count {
            display: none;
            margin-left: 4px;
            background: #e11d48;
            color: #fff;
            border-radius: 20px;
            padding: 1px 7px;
            font-size: 12px;
        }

        .tab .count.show {
            display: inline-block;
        }

        .pane {
            display: none;
        }

        .pane.show {
            display: block;
        }

        .bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .bar .title {
            font-size: 15px;
            font-weight: 700;
            color: #17233b;
        }

        .bar .sub {
            font-size: 12px;
            color: #5f7190;
            margin-top: 2px;
        }

        .refresh {
            min-height: 40px;
            border: 1px solid #e0e8f1;
            background: #fff;
            color: #0875c9;
            border-radius: 20px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .refresh:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .chips {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 14px;
        }

        .chips.c3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .chip {
            background: #fff;
            border: 1.5px solid #e0e8f1;
            border-radius: 14px;
            padding: 12px 4px;
            text-align: center;
            font-size: 12px;
            color: #5f7190;
        }

        .chip strong {
            display: block;
            font-size: 22px;
            margin-bottom: 2px;
            color: #17233b;
        }

        .chip.green strong {
            color: #16a34a;
        }

        .chip.blue strong {
            color: #0875c9;
        }

        .chip.red strong {
            color: #dc2626;
        }

        .card {
            background: #fff;
            border: 1px solid #e0e8f1;
            border-radius: 18px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .03);
        }

        .person {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .person .info {
            flex: 1;
            min-width: 0;
        }

        .person strong {
            display: block;
            font-size: 16px;
        }

        .person small {
            display: block;
            color: #5f7190;
            font-size: 13px;
            margin-top: 3px;
        }

        .person.tap {
            cursor: pointer;
            border-radius: 12px;
            transition: background .15s;
        }

        .person.tap:active,
        .person.tap:hover {
            background: #f3f8fd;
        }

        .pill {
            display: inline-block;
            border-radius: 20px;
            padding: 5px 11px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            background: #eef2f7;
            color: #475569;
        }

        .pill.green {
            background: #dcfce7;
            color: #16a34a;
        }

        .pill.blue {
            background: #e1f1fd;
            color: #0875c9;
        }

        .pill.red {
            background: #ffe4e6;
            color: #e11d48;
        }

        .pill.orange {
            background: #fef3c7;
            color: #b45309;
        }

        .seg {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }

        .seg button {
            min-height: 44px;
            border: 1px solid #cbd5e1;
            background: #fff;
            border-radius: 22px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
        }

        .seg button.active {
            background: #e1f1fd;
            border-color: #0875c9;
            color: #0875c9;
        }

        .req-head {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .req-head .person {
            flex: 1;
            min-width: 0;
        }

        .kv {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 8px 0;
            border-bottom: 1px dashed #d5dfe9;
            font-size: 14px;
        }

        .kv span:first-child {
            color: #5f7190;
            flex-shrink: 0;
        }

        .kv span:last-child {
            font-weight: 700;
            text-align: right;
            word-break: break-word;
        }

        .photos {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .photos img {
            width: 84px;
            height: 64px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e0e8f1;
        }

        .map-link {
            color: #0875c9;
            font-weight: 700;
            text-decoration: none;
        }

        .reply {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 12px;
            font-size: 15px;
            margin-top: 12px;
            box-sizing: border-box;
        }

        .reply.invalid {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px #ffe4e6;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .btn {
            flex: 1;
            min-height: 46px;
            border: 0;
            border-radius: 12px;
            padding: 13px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn.ok {
            background: #059669;
            color: #fff;
        }

        .btn.no {
            background: #ffe4e6;
            color: #dc2626;
        }

        .btn:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .month-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .month-bar h3 {
            font-size: 18px;
        }

        .month-bar button {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #fff;
            border: 1px solid #e0e8f1;
            font-size: 22px;
            cursor: pointer;
        }

        .month-bar button:disabled {
            opacity: .35;
            cursor: not-allowed;
        }

        .this-week {
            display: none;
            margin: 0 auto 12px;
        }

        .export {
            display: block;
            text-align: center;
            background: #e9f4ff;
            color: #0875c9;
            text-decoration: none;
            font-weight: 700;
            padding: 13px;
            border-radius: 12px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .sum {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 6px;
            margin-top: 12px;
            text-align: center;
            font-size: 11px;
            color: #5f7190;
        }

        .sum b {
            display: block;
            font-size: 15px;
            color: #17233b;
            margin-bottom: 2px;
            white-space: nowrap;
        }

        .day {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 0;
            border-bottom: 1px dashed #d5dfe9;
            font-size: 14px;
        }

        .day:last-child {
            border-bottom: 0;
        }

        .day .d {
            width: 48px;
            font-weight: 800;
            color: #0875c9;
        }

        .day .t {
            flex: 1;
            min-width: 0;
        }

        .day .t small {
            display: block;
            color: #5f7190;
            margin-top: 2px;
        }

        .close-x {
            border: 0;
            background: #eef2f7;
            color: #475569;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 30px 10px;
            font-size: 15px;
        }

        /* ===== Theo người (thanh 7 ngày) ===== */
        .wk {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
            margin-top: 12px;
        }

        .wc {
            border-radius: 10px;
            padding: 6px 2px;
            text-align: center;
            font-size: 10px;
            color: #5f7190;
            background: #f1f5f9;
            min-width: 0;
            border: 1.5px solid transparent;
        }

        .wc span {
            display: block;
            font-weight: 800;
            font-size: 11px;
        }

        .wc b {
            display: block;
            font-size: 11px;
            margin: 3px 0 1px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .wc small {
            display: block;
            font-size: 10px;
        }

        .wc.today {
            box-shadow: 0 0 0 2px #0875c9;
        }

        .wc.book {
            background: #e1f1fd;
            color: #0875c9;
        }

        .wc.ok {
            background: #dcfce7;
            color: #16a34a;
        }

        .wc.work {
            background: #fef3c7;
            color: #b45309;
        }

        .wc.bad {
            background: #ffe4e6;
            color: #e11d48;
        }

        .wc.gap {
            background: #fff;
            border: 1.5px dashed #f59e0b;
            color: #b45309;
        }

        .wc.off {
            background: #f8fafc;
            color: #b6c2d3;
        }

        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 12px;
            font-size: 12px;
            color: #5f7190;
            margin-bottom: 12px;
        }

        .legend i {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 3px;
            margin-right: 4px;
            vertical-align: -1px;
        }

        /* ===== Lịch tuần dạng lịch ===== */
        .cal {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 4px;
            margin-bottom: 14px;
        }

        .cd {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            min-width: 0;
            padding: 8px 0 7px;
            font: inherit;
            color: #5f7190;
            background: #fff;
            border: 1.5px solid #e0e8f1;
            border-radius: 14px;
            cursor: pointer;
        }

        .cd .wd {
            font-size: 11px;
            font-weight: 700;
        }

        .cd .dn {
            font-size: 17px;
            font-weight: 800;
            line-height: 1;
            color: #17233b;
        }

        .cd.today .dn,
        .cd.today .wd {
            color: #0875c9;
        }

        .cd.sel {
            background: #e9f4ff;
            border-color: #0875c9;
        }

        .cd.gapday {
            border-style: dashed;
            border-color: #f59e0b;
        }

        .cd .stk {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            min-height: 26px;
        }

        .cd .cnt {
            font-size: 11px;
            font-weight: 700;
            min-height: 13px;
        }

        .cd-empty {
            font-size: 10px;
            line-height: 26px;
            color: #b6c2d3;
        }

        .cd-empty.gap {
            color: #b45309;
            font-weight: 700;
        }

        .av {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            font-size: 10px;
            font-weight: 800;
            color: #fff;
            background: #94a3b8;
            flex-shrink: 0;
        }

        .av.book {
            background: #0875c9;
        }

        .av.ok {
            background: #16a34a;
        }

        .av.work {
            background: #f59e0b;
        }

        .av.bad {
            background: #e11d48;
        }

        .av.more {
            background: #eef2f7;
            color: #475569;
        }

        .dayhead {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 4px;
        }

        .dayhead strong {
            font-size: 16px;
        }

        .dayhead small {
            color: #5f7190;
            font-size: 13px;
        }

        .grp {
            margin-top: 14px;
        }

        .grp-t {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            font-weight: 700;
            color: #5f7190;
            padding-bottom: 6px;
            border-bottom: 1px solid #e0e8f1;
        }

        .prow {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px dashed #d5dfe9;
        }

        .prow:last-child {
            border-bottom: 0;
        }

        .prow .av {
            width: 34px;
            height: 34px;
            font-size: 12px;
        }

        .prow .info {
            flex: 1;
            min-width: 0;
        }

        .prow .info strong {
            display: block;
            font-size: 15px;
        }

        .prow .info small {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            color: #5f7190;
        }

        .toast-fb {
            position: fixed;
            left: 50%;
            bottom: 90px;
            transform: translateX(-50%);
            background: #17233b;
            color: #fff;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 14px;
            z-index: 9999;
            max-width: 90%;
            text-align: center;
        }

        .toast-fb.success {
            background: #059669;
        }
    </style>
@endpush

@section('content')

    <div class="tabs" role="tablist">
        <button class="tab active" data-tab="today" role="tab" aria-selected="true">Hôm nay</button>
        <button class="tab" data-tab="week" role="tab" aria-selected="false">Lịch tuần</button>
        <button class="tab" data-tab="req" role="tab" aria-selected="false">Duyệt<span class="count"
                id="badge">0</span></button>
        <button class="tab" data-tab="team" role="tab" aria-selected="false">Bảng công</button>
    </div>

    <!-- HÔM NAY -->
    <section class="pane show" id="pane-today">
        <div class="bar">
            <div>
                <div class="title" id="todayTitle"></div>
                <div class="sub" id="todayUpdated"></div>
            </div>
            <button class="refresh" id="refreshToday">Làm mới</button>
        </div>
        <div class="chips" id="chips"></div>
        <div id="todayList">
            <div class="empty">Đang tải...</div>
        </div>
    </section>

    <!-- DUYỆT -->
    <section class="pane" id="pane-req">
        <div class="seg">
            <button class="active" data-mode="cho">Chờ duyệt</button>
            <button data-mode="xong">Đã xử lý</button>
        </div>
        <div id="reqList"></div>
    </section>

    <!-- LỊCH TUẦN -->
    <section class="pane" id="pane-week">
        <div class="month-bar">
            <button id="prevW" aria-label="Tuần trước">‹</button>
            <h3 id="weekTitle"></h3>
            <button id="nextW" aria-label="Tuần sau">›</button>
        </div>
        <button class="refresh this-week" id="thisWeek">Về tuần này</button>
        <div class="seg">
            <button class="active" data-wf="cal">Lịch</button>
            <button data-wf="people">Theo người</button>
        </div>
        <div class="chips c3" id="weekChips"></div>
        <div class="legend">
            <span><i style="background:#0875c9"></i>Đã đăng ký</span>
            <span><i style="background:#16a34a"></i>Đã làm</span>
            <span><i style="background:#f59e0b"></i>Đang làm</span>
            <span><i style="background:#e11d48"></i>Vắng / quên check-out</span>
        </div>
        <div id="weekList"></div>
    </section>

    <!-- BẢNG CÔNG -->
    <section class="pane" id="pane-team">
        <div class="month-bar">
            <button id="prevM" aria-label="Tháng trước">‹</button>
            <h3 id="monthTitle"></h3>
            <button id="nextM" aria-label="Tháng sau">›</button>
        </div>
        <a class="export" id="exportLink" href="#">Tải bảng công tháng (Excel/CSV)</a>
        <div id="teamList"></div>
        <div id="memberBox"></div>
    </section>

@endsection

@push('scripts')
    <script>
        const $ = (id) => document.getElementById(id);
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;
        const BASE = "{{ url('/quan-ly') }}";

        // Ngày hôm nay theo máy chủ (không phụ thuộc đồng hồ điện thoại)
        const TODAY = "{{ today()->toDateString() }}";
        const CUR_MONTH = TODAY.slice(0, 7);

        const pad = (n) => String(n).padStart(2, '0');
        const ymd = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
        const ym = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}`;
        const parseDay = (s) => new Date(s + 'T00:00:00');
        const TODAY_DATE = parseDay(TODAY);

        const esc = (v) => String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        const num = (v) => Number.isFinite(+v) ? +v : 0;
        const hm = (m) => `${Math.floor(num(m) / 60)}h ${num(m) % 60}p`;
        const dm = (iso) => { const [y, m, d] = String(iso || '').split('-'); return d && m ? `${d}/${m}` : '—'; };

        // Dùng showToast của layout nếu có, nếu không thì tự hiển thị
        function toast(msg, type) {
            if (!msg) return;
            if (typeof window.showToast === 'function') return window.showToast(msg, type);
            const el = document.createElement('div');
            el.className = 'toast-fb ' + (type || '');
            el.textContent = msg;
            document.body.appendChild(el);
            setTimeout(() => el.remove(), 2800);
        }

        async function api(url, body) {
            try {
                const res = await fetch(url, {
                    method: body ? 'POST' : 'GET',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json' },
                    body: body ? JSON.stringify(body) : undefined
                });
                let data = {}; try { data = await res.json(); } catch (e) { }
                return { ok: res.ok, status: res.status, data };
            } catch (e) { return { ok: false, status: 0, data: {} }; }
        }

        function errMsg(r) {
            if (r.status === 0) return 'Không kết nối được máy chủ.';
            if (r.status === 419) return 'Phiên đã hết hạn, hãy tải lại trang.';
            if (r.status === 401) { location.reload(); return ''; }
            if (r.status === 403) return 'Bạn không có quyền thực hiện thao tác này.';
            if (r.data.errors) return Object.values(r.data.errors)[0][0];
            return r.data.message || 'Có lỗi xảy ra. Vui lòng thử lại.';
        }

        // Khung báo lỗi kèm nút "Thử lại"
        const errBox = (msg) => `<div class="empty">${esc(msg)}<br><button class="refresh" data-retry style="margin-top:10px">Thử lại</button></div>`;

        function setBadge(n) {
            n = num(n);
            $('badge').textContent = n > 99 ? '99+' : n;
            $('badge').classList.toggle('show', n > 0);
        }

        // ===== TAB =====
        const loaded = {};
        let activeTab = 'today';

        function openTab(name) {
            activeTab = name;
            document.querySelectorAll('.tab').forEach(x => {
                const on = x.dataset.tab === name;
                x.classList.toggle('active', on);
                x.setAttribute('aria-selected', on);
            });
            document.querySelectorAll('.pane').forEach(p => p.classList.toggle('show', p.id === 'pane-' + name));
            if (name === 'today') loadToday(true);
            if (name === 'req') loadReq();
            if (name === 'week' && !loaded.week) { loaded.week = true; loadWeek(); }
            if (name === 'team' && !loaded.team) { loaded.team = true; loadTeam(); }
        }
        document.querySelectorAll('.tab').forEach(b => b.addEventListener('click', () => openTab(b.dataset.tab)));

        // Nút "Thử lại" ở mọi khung báo lỗi
        document.addEventListener('click', (e) => {
            if (e.target.closest('[data-retry]')) { loaded[activeTab] = false; openTab(activeTab); }
        });

        // ===== HÔM NAY =====
        const STATE = {
            working: ['green', 'Đang làm'], done: ['blue', 'Đã xong'], absent: ['red', 'Chưa check-in'],
            waiting: ['', 'Chưa tới ca'], none: ['', 'Không có ca']
        };

        const WEEKDAYS = ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'];
        $('todayTitle').textContent = `${WEEKDAYS[TODAY_DATE.getDay()]}, ${pad(TODAY_DATE.getDate())}/${pad(TODAY_DATE.getMonth() + 1)}/${TODAY_DATE.getFullYear()}`;

        let todaySeq = 0;
        async function loadToday(silent) {
            const seq = ++todaySeq;
            $('refreshToday').disabled = true;
            if (!silent && !$('todayList').children.length) $('todayList').innerHTML = '<div class="empty">Đang tải...</div>';

            const r = await api(`${BASE}/hom-nay`);
            if (seq !== todaySeq) return;
            $('refreshToday').disabled = false;

            if (!r.ok) {
                $('todayList').innerHTML = errBox(errMsg(r));
                return;
            }
            const d = r.data;
            setBadge(d.pending);
            const t = new Date();
            $('todayUpdated').textContent = `Cập nhật lúc ${pad(t.getHours())}:${pad(t.getMinutes())}`;

            const c = d.counts || {};
            $('chips').innerHTML = `
                        <div class="chip green"><strong>${num(c.working)}</strong>Đang làm</div>
                        <div class="chip blue"><strong>${num(c.done)}</strong>Đã xong</div>
                        <div class="chip red"><strong>${num(c.absent)}</strong>Chưa check-in</div>
                        <div class="chip"><strong>${num(d.pending)}</strong>Chờ duyệt</div>`;

            if (!d.rows || !d.rows.length) { $('todayList').innerHTML = '<div class="empty">Chưa có nhân viên nào.</div>'; return; }

            // Ưu tiên người cần chú ý lên trên
            const order = { absent: 0, working: 1, waiting: 2, done: 3, none: 4 };
            const rank = (s) => order[s] ?? 5;
            d.rows.sort((a, b) => rank(a.state) - rank(b.state));

            $('todayList').innerHTML = d.rows.map(x => {
                const [cls, label] = STATE[x.state] || ['', '—'];
                const time = x.check_in ? `Vào ${x.check_in}${x.check_out ? ' · Ra ' + x.check_out : ''}` : (x.shift ? 'Ca ' + x.shift : '');
                const extra = (x.late > 0 ? `<span class="pill red">Trễ ${num(x.late)}p</span> ` : '') + (x.outside ? '<span class="pill orange">Ngoài ca</span>' : '');
                return `<div class="card"><div class="person">
                            <div class="info"><strong>${esc(x.name)}</strong><small>${esc(x.code || '')} ${time ? '· ' + esc(time) : ''}</small></div>
                            <div style="text-align:right">${extra}${extra ? '<br>' : ''}<span class="pill ${cls}" style="margin-top:${extra ? '6px' : '0'}">${label}</span></div>
                        </div></div>`;
            }).join('');
        }

        $('refreshToday').addEventListener('click', () => loadToday(true));

        // Tự làm mới mỗi 60 giây khi đang xem tab Hôm nay
        setInterval(() => {
            if (activeTab === 'today' && !document.hidden) loadToday(true);
        }, 60000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && activeTab === 'today') loadToday(true);
        });

        // ===== DUYỆT =====
        let reqMode = 'cho';
        let reqSeq = 0;

        document.querySelectorAll('#pane-req .seg button').forEach(b => b.addEventListener('click', () => {
            reqMode = b.dataset.mode;
            document.querySelectorAll('#pane-req .seg button').forEach(x => x.classList.toggle('active', x === b));
            loadReq();
        }));

        // x.type: "adjust" (bổ sung check-out) hoặc "outside" (làm ngoài ca)
        function reqCard(x) {
            const isAdjust = x.type === 'adjust';
            const photoList = Array.isArray(x.photos) ? x.photos : [];
            const photos = photoList.length
                ? `<div class="photos">${photoList.map(u => `<a href="${esc(u)}" target="_blank" rel="noopener"><img src="${esc(u)}" alt="Ảnh minh chứng" loading="lazy"></a>`).join('')}</div>` : '';
            const map = (x.lat && x.lon)
                ? `<a class="map-link" target="_blank" rel="noopener" href="https://www.google.com/maps?q=${num(x.lat)},${num(x.lon)}">Xem trên bản đồ${x.accuracy ? ' (±' + num(x.accuracy) + 'm)' : ''}</a>` : '—';

            let foot = '';
            if (x.status === 'waiting') {
                foot = `<input class="reply" placeholder="Ghi chú / lý do (bắt buộc khi từ chối)" maxlength="200">
                            <div class="actions">
                                <button class="btn no" data-act="reject">Từ chối</button>
                                <button class="btn ok" data-act="approve">Duyệt</button>
                            </div>`;
            } else {
                foot = `<div class="kv"><span>Kết quả</span><span><span class="pill ${x.status === 'approved' ? 'green' : 'red'}">${x.status === 'approved' ? 'Đã duyệt' : 'Đã từ chối'}</span></span></div>`
                    + (x.review_note ? `<div class="kv"><span>Ghi chú</span><span>${esc(x.review_note)}</span></div>` : '');
            }

            // data-id gồm cả loại yêu cầu để không bị nhầm giữa 2 bảng có thể trùng số id
            return `<div class="card" data-id="${esc(x.type)}-${esc(x.id)}">
                        <div class="req-head">
                            <div class="person"><div class="info"><strong>${esc(x.name)}</strong><small>${esc(x.code || '')}</small></div></div>
                            <span class="pill ${isAdjust ? 'blue' : 'orange'}">${isAdjust ? 'Bổ sung check-out' : 'Làm ngoài ca'}</span>
                        </div>
                        <div class="kv"><span>Ngày</span><span>${dm(x.date)}</span></div>
                        <div class="kv"><span>Ca</span><span>${esc(x.shift || '—')}</span></div>
                        <div class="kv"><span>Check-in</span><span>${esc(x.check_in || '—')}${x.late > 0 ? ' (trễ ' + num(x.late) + 'p)' : ''}</span></div>
                        ${isAdjust
                    ? `<div class="kv"><span>Giờ ra đề nghị</span><span>${esc(x.req_checkout || '—')}</span></div>`
                    : `<div class="kv"><span>Check-out</span><span>${esc(x.check_out || 'Chưa')}</span></div>`}
                        <div class="kv"><span>Hình thức</span><span>${esc(x.mode || '—')}</span></div>
                        <div class="kv"><span>Lý do</span><span>${esc(x.reason || x.note || '—')}</span></div>
                        <div class="kv"><span>Vị trí check-in</span><span>${esc(x.address || '—')}</span></div>
                        <div class="kv"><span>Bản đồ</span><span>${map}</span></div>
                        ${photos}
                        ${foot}
                    </div>`;
        }

        async function loadReq() {
            const seq = ++reqSeq;
            $('reqList').innerHTML = '<div class="empty">Đang tải...</div>';
            const r = await api(`${BASE}/yeu-cau?loai=${reqMode}`);
            if (seq !== reqSeq) return;   // bỏ kết quả cũ nếu người dùng đã đổi tab con
            if (!r.ok) { $('reqList').innerHTML = errBox(errMsg(r)); return; }
            const rows = r.data.rows || [];
            if (reqMode === 'cho') setBadge(rows.length);
            $('reqList').innerHTML = rows.length
                ? rows.map(reqCard).join('')
                : `<div class="empty">${reqMode === 'cho' ? 'Không có yêu cầu nào đang chờ.' : 'Chưa có yêu cầu nào được xử lý.'}</div>`;
        }

        $('reqList').addEventListener('input', (e) => {
            if (e.target.classList.contains('reply')) e.target.classList.remove('invalid');
        });

        $('reqList').addEventListener('click', async (e) => {
            const btn = e.target.closest('[data-act]');
            if (!btn) return;

            const card = btn.closest('.card');
            const input = card.querySelector('.reply');
            const note = input.value.trim();

            if (btn.dataset.act === 'reject' && !note) {
                input.classList.add('invalid');
                input.focus();
                toast('Vui lòng nhập lý do từ chối.');
                return;
            }

            // Duyệt: bấm 2 lần trong 3 giây để tránh bấm nhầm
            if (btn.dataset.act === 'approve' && btn.dataset.armed !== '1') {
                btn.dataset.armed = '1';
                btn.textContent = 'Bấm lần nữa để duyệt';
                setTimeout(() => { btn.dataset.armed = ''; btn.textContent = 'Duyệt'; }, 3000);
                return;
            }

            card.querySelectorAll('.btn').forEach(b => b.disabled = true);
            const r = await api(`${BASE}/yeu-cau/${encodeURIComponent(card.dataset.id)}`, { action: btn.dataset.act, note });

            if (r.ok) {
                toast(btn.dataset.act === 'approve' ? 'Đã duyệt yêu cầu.' : 'Đã từ chối yêu cầu.', 'success');
                loadReq();
                loaded.team = false;   // số liệu bảng công và lịch tuần đã đổi
                loaded.week = false;
                loadToday(true);
            } else {
                card.querySelectorAll('.btn').forEach(b => b.disabled = false);
                btn.dataset.armed = '';
                btn.textContent = btn.dataset.act === 'approve' ? 'Duyệt' : 'Từ chối';
                toast(errMsg(r));
                // Yêu cầu có thể đã được xử lý ở nơi khác -> tải lại danh sách
                if (r.status === 404 || r.status === 409 || r.status === 422) loadReq();
            }
        });

        // ===== BẢNG CÔNG =====
        let month = CUR_MONTH;
        let teamSeq = 0, memberSeq = 0;
        const MONTHS = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];

        function shiftMonth(delta) {
            const [y, m] = month.split('-').map(Number);
            const next = ym(new Date(y, m - 1 + delta, 1));
            if (next > CUR_MONTH) return;           // không cho xem tháng tương lai
            month = next;
            $('memberBox').innerHTML = '';
            memberSeq++;
            loadTeam();
        }
        $('prevM').addEventListener('click', () => shiftMonth(-1));
        $('nextM').addEventListener('click', () => shiftMonth(1));

        async function loadTeam() {
            const seq = ++teamSeq;
            const [y, m] = month.split('-');
            $('monthTitle').textContent = `${MONTHS[+m - 1]}/${y}`;
            $('exportLink').href = `${BASE}/bang-cong?thang=${month}&xuat=1`;
            $('nextM').disabled = month >= CUR_MONTH;
            $('teamList').innerHTML = '<div class="empty">Đang tải...</div>';

            const r = await api(`${BASE}/bang-cong?thang=${month}`);
            if (seq !== teamSeq) return;            // tránh kết quả tháng cũ ghi đè tháng mới
            if (!r.ok) { $('teamList').innerHTML = errBox(errMsg(r)); return; }
            const rows = r.data.rows || [];
            if (!rows.length) { $('teamList').innerHTML = '<div class="empty">Chưa có nhân viên nào.</div>'; return; }

            $('teamList').innerHTML = rows.map(x => `
                        <div class="card">
                            <div class="person tap" data-member="${esc(x.id)}" data-name="${esc(x.name)}">
                                <div class="info"><strong>${esc(x.name)}</strong><small>${esc(x.code || '')} · chạm để xem lịch làm</small></div>
                                ${x.forgot > 0 ? `<span class="pill red">Quên ${num(x.forgot)}</span>` : ''}
                            </div>
                            <div class="sum">
                                <div><b>${num(x.days)}</b>Ngày công</div>
                                <div><b>${hm(x.minutes)}</b>Tổng giờ</div>
                                <div><b>${num(x.late)}</b>Đi trễ</div>
                                <div><b>${num(x.early)}</b>Về sớm</div>
                                <div><b>${num(x.outside)}</b>Ngoài ca</div>
                            </div>
                        </div>`).join('');
        }

        $('memberBox').addEventListener('click', (e) => {
            if (e.target.closest('[data-close]')) { memberSeq++; $('memberBox').innerHTML = ''; }
        });

        $('teamList').addEventListener('click', async (e) => {
            const p = e.target.closest('[data-member]');
            if (!p) return;

            const seq = ++memberSeq;
            $('memberBox').innerHTML = '<div class="empty">Đang tải lịch...</div>';
            $('memberBox').scrollIntoView({ behavior: 'smooth', block: 'start' });

            const r = await api(`${BASE}/lich/${encodeURIComponent(p.dataset.member)}?thang=${month}`);
            if (seq !== memberSeq) return;
            if (!r.ok) { $('memberBox').innerHTML = `<div class="empty">${esc(errMsg(r))}</div>`; return; }

            const data = r.data.data || {};
            const days = Object.keys(data).sort().reverse();
            const rows = days.map(k => {
                const x = data[k];
                let pill = '<span class="pill blue">Đã đăng ký</span>', body = `Ca ${esc(x.shift || '—')}`;

                if (x.type !== 'booked') {
                    const ci = x.checkIn ? String(x.checkIn).slice(0, 5) : '—';
                    const co = x.checkOut ? String(x.checkOut).slice(0, 5) : '—';
                    body = `${esc(ci)} → ${esc(co)}${x.hours ? ' · ' + esc(x.hours) : ''}`;
                    if (x.type === 'pending') pill = '<span class="pill orange">Đang làm</span>';
                    else if (x.type === 'forgot') pill = '<span class="pill red">Quên check-out</span>';
                    else if (x.is_outside_shift) pill = '<span class="pill orange">Ngoài ca</span>';
                    else if (x.late_minutes > 0) pill = `<span class="pill red">Trễ ${num(x.late_minutes)}p</span>`;
                    else if (x.early_minutes > 0) pill = `<span class="pill orange">Sớm ${num(x.early_minutes)}p</span>`;
                    else pill = '<span class="pill green">Đúng giờ</span>';
                }
                return `<div class="day"><div class="d">${dm(k)}</div><div class="t">${body}<small>${esc(x.shift || '')}</small></div>${pill}</div>`;
            }).join('');

            $('memberBox').innerHTML = `<div class="card">
                        <div class="person">
                            <div class="info"><strong>Lịch làm: ${esc(p.dataset.name)}</strong></div>
                            <button class="close-x" data-close aria-label="Đóng">×</button>
                        </div>
                        <div style="margin-top:8px">${rows || '<div class="empty">Tháng này chưa có dữ liệu.</div>'}</div></div>`;
        });

        // ===== LỊCH TUẦN =====
        const WD = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
        const WORKDAYS = [1, 2, 3, 4, 5];   // T2–T6 (thêm 6 nếu công ty làm T7)

        // Chỉ nhắc đăng ký ca cho hôm nay và ngày mai (vì chỉ được đăng ký trước 1 ngày)
        const NUDGE_UNTIL = (() => { const d = new Date(TODAY_DATE); d.setDate(d.getDate() + 1); return ymd(d); })();
        const isGap = (d, key) => WORKDAYS.includes(d.getDay()) && key >= TODAY && key <= NUDGE_UNTIL;

        const mondayOf = (d) => {
            const x = new Date(d.getFullYear(), d.getMonth(), d.getDate());
            x.setDate(x.getDate() - ((x.getDay() + 6) % 7));
            return x;
        };
        const THIS_MONDAY = ymd(mondayOf(TODAY_DATE));

        let weekStart = mondayOf(TODAY_DATE);
        let weekSeq = 0, weekView = 'cal', weekRows = [], selDay = TODAY;

        // Thứ tự ưu tiên: người cần xử lý lên trước
        const RANK = { bad: 0, work: 1, ok: 2, book: 3 };

        const weekDays = () => Array.from({ length: 7 }, (_, i) => {
            const d = new Date(weekStart); d.setDate(d.getDate() + i); return d;
        });

        // Chữ cái đầu họ + tên: "Nguyễn Văn An" -> "NA"
        const initials = (name) => {
            const p = String(name || '').trim().split(/\s+/).filter(Boolean);
            if (!p.length) return '?';
            if (p.length === 1) return p[0].slice(0, 2).toUpperCase();
            return (p[0][0] + p[p.length - 1][0]).toUpperCase();
        };

        // st = trạng thái hiển thị trên lịch (null nếu hôm đó người này không có ca)
        // cls/text/miss dùng cho chế độ "Theo người" và tin nhắc
        function cellInfo(key, x, dow) {
            const past = key < TODAY;
            if (!x) {
                if (past || !WORKDAYS.includes(dow)) return { cls: 'off', text: '—', st: null };
                if (key > NUDGE_UNTIL) return { cls: 'off', text: 'Chưa ĐK', st: null };
                return { cls: 'gap', text: 'Trống', miss: 'chưa có ca', st: null };
            }
            if (x.type === 'booked') return past
                ? { cls: 'bad', text: 'Vắng', miss: 'vắng ca', st: 'bad', label: 'Vắng ca' }
                : { cls: 'book', text: x.shift || 'Có ca', st: 'book', label: 'Đã đăng ký' };
            if (x.type === 'pending') return { cls: 'work', text: 'Đang làm', st: 'work', label: 'Đang làm' };
            if (x.type === 'forgot') return { cls: 'bad', text: 'Quên out', miss: 'quên check-out', st: 'bad', label: 'Quên check-out' };
            return { cls: 'ok', text: '✓', st: 'ok', label: 'Đã làm' };
        }

        // Lấy cả tuần của mọi người bằng 1 yêu cầu duy nhất
        // Lấy lịch từng người (dùng các địa chỉ có sẵn của máy chủ), tối đa 5 yêu cầu song song
        async function fetchMemberWeek(m, months) {
            const merged = {}; let failed = false;
            for (const mo of months) {
                const r = await api(`${BASE}/lich/${encodeURIComponent(m.id)}?thang=${mo}`);
                if (r.ok) Object.assign(merged, r.data.data || {}); else failed = true;
            }
            return { ...m, days: merged, failed };
        }

        async function loadWeek() {
            const seq = ++weekSeq;
            const days = weekDays();
            const a = days[0], b = days[6];
            $('weekTitle').textContent = `${pad(a.getDate())}/${pad(a.getMonth() + 1)} – ${pad(b.getDate())}/${pad(b.getMonth() + 1)}/${b.getFullYear()}`;
            $('thisWeek').style.display = ymd(weekStart) === THIS_MONDAY ? 'none' : 'block';
            $('weekChips').innerHTML = '';
            $('weekList').innerHTML = '<div class="empty">Đang tải lịch tuần...</div>';

            const months = [...new Set(days.map(d => ym(d)))];
            const r = await api(`${BASE}/bang-cong?thang=${months[0]}`);
            if (seq !== weekSeq) return;
            if (!r.ok) { $('weekList').innerHTML = errBox(errMsg(r)); return; }

            const list = r.data.rows || [];
            if (!list.length) { $('weekList').innerHTML = '<div class="empty">Chưa có nhân viên nào.</div>'; return; }

            const members = [];
            for (let i = 0; i < list.length; i += 5) {
                const part = await Promise.all(list.slice(i, i + 5).map(m => fetchMemberWeek(m, months)));
                if (seq !== weekSeq) return;
                members.push(...part);
            }

            weekRows = members.map(m => {
                const cells = days.map((d, i) => {
                    const key = ymd(d), x = (m.days || {})[key];
                    return { key, i, d, x, ...cellInfo(key, x, d.getDay()) };
                });
                return { ...m, cells, missing: cells.filter(c => c.miss) };
            });

            // Chọn ngày mặc định: hôm nay nếu nằm trong tuần, không thì thứ 2
            const keys = days.map(ymd);
            if (!keys.includes(selDay)) selDay = keys.includes(TODAY) ? TODAY : keys[0];
            renderWeek();
        }


        // Danh sách người có ca trong 1 ngày, người cần xử lý xếp trước
        function dayPeople(key) {
            return weekRows
                .map(r => ({ r, c: r.cells.find(c => c.key === key) }))
                .filter(p => p.c && p.c.st)
                .sort((a, b) => RANK[a.c.st] - RANK[b.c.st] || a.r.name.localeCompare(b.r.name, 'vi'));
        }

        function renderWeek() {
            const days = weekDays();

            let total = 0, issue = 0, empty = 0;
            days.forEach(d => {
                const k = ymd(d), ps = dayPeople(k);
                total += ps.length;
                issue += ps.filter(p => p.c.st === 'bad').length;
                if (!ps.length && isGap(d, k)) empty++;
            });
            $('weekChips').innerHTML = `
                        <div class="chip blue"><strong>${total}</strong>Lượt làm</div>
                        <div class="chip red"><strong>${issue}</strong>Cần xử lý</div>
                        <div class="chip"><strong>${empty}</strong>Ngày trống</div>`;

            $('weekList').innerHTML = weekView === 'people' ? renderPeopleView() : renderCalView(days);
        }

        // ---- Chế độ Lịch: 7 ngày, mỗi ngày hiện avatar người làm, bấm để xem chi tiết ----
        function renderCalView(days) {
            const cal = days.map((d, i) => {
                const key = ymd(d), ps = dayPeople(key), gap = isGap(d, key);
                const shown = ps.length > 4 ? ps.slice(0, 3) : ps;
                const more = ps.length > 4 ? ps.length - 3 : 0;
                const body = ps.length
                    ? shown.map(p => `<span class="av ${p.c.st}">${esc(initials(p.r.name))}</span>`).join('')
                    + (more ? `<span class="av more">+${more}</span>` : '')
                    : `<span class="cd-empty ${gap ? 'gap' : ''}">${gap ? 'Trống' : '—'}</span>`;
                const cls = ['cd', key === TODAY ? 'today' : '', key === selDay ? 'sel' : '', !ps.length && gap ? 'gapday' : ''].join(' ');
                return `<button class="${cls}" data-day="${key}" aria-label="${WD[i]} ${pad(d.getDate())}/${pad(d.getMonth() + 1)}: ${ps.length} người" aria-pressed="${key === selDay}">
                            <span class="wd">${WD[i]}</span><span class="dn">${pad(d.getDate())}</span>
                            <span class="stk">${body}</span><span class="cnt">${ps.length || ''}</span></button>`;
            }).join('');

            return `<div class="cal">${cal}</div>${renderDayDetail(days)}`;
        }

        // ---- Chi tiết 1 ngày: gom theo ca ----
        function renderDayDetail(days) {
            const idx = days.findIndex(d => ymd(d) === selDay);
            if (idx < 0) return '';
            const d = days[idx], ps = dayPeople(selDay);
            const bad = ps.filter(p => p.c.st === 'bad').length;
            const head = `<div class="dayhead"><strong>${WEEKDAYS[d.getDay()]}, ${pad(d.getDate())}/${pad(d.getMonth() + 1)}</strong>
                        <small>${ps.length} người${bad ? ` · <span style="color:#e11d48;font-weight:700">${bad} cần xử lý</span>` : ''}</small></div>`;

            if (!ps.length) {
                return `<div class="card">${head}<div class="empty">${selDay >= TODAY ? 'Chưa có ai đăng ký ca ngày này.' : 'Ngày này không có ai làm.'}</div></div>`;
            }

            const groups = {};
            ps.forEach(p => { (groups[(p.c.x && p.c.x.shift) || 'Chưa rõ ca'] ||= []).push(p); });

            const html = Object.keys(groups).sort((a, b) => a.localeCompare(b, 'vi')).map(name => `
                        <div class="grp">
                            <div class="grp-t"><span>${esc(name)}</span><span>${groups[name].length} người</span></div>
                            ${groups[name].map(p => {
                const x = p.c.x || {};
                let sub = p.c.st === 'book' ? 'Chưa tới giờ' : '';
                if (p.c.st !== 'book') {
                    const ci = x.checkIn ? String(x.checkIn).slice(0, 5) : '—';
                    const co = x.checkOut ? String(x.checkOut).slice(0, 5) : '—';
                    sub = `${ci} → ${co}${x.hours ? ' · ' + x.hours : ''}`;
                    if (x.late_minutes > 0) sub += ` · trễ ${num(x.late_minutes)}p`;
                }
                const pill = { book: 'blue', ok: 'green', work: 'orange', bad: 'red' }[p.c.st];
                return `<div class="prow">
                                    <span class="av ${p.c.st}">${esc(initials(p.r.name))}</span>
                                    <div class="info"><strong>${esc(p.r.name)}</strong><small>${esc(p.r.code || '')}${p.r.code && sub ? ' · ' : ''}${esc(sub)}</small></div>
                                    <span class="pill ${pill}">${esc(p.c.label)}</span>
                                </div>`;
            }).join('')}
                        </div>`).join('');

            return `<div class="card">${head}${html}</div>`;
        }

        // ---- Chế độ Theo người: thanh 7 ngày + nút nhắc, người thiếu xếp trước ----
        function renderPeopleView() {
            const rows = [...weekRows].sort((a, b) => b.missing.length - a.missing.length);
            return rows.map(r => `
                        <div class="card">
                            <div class="person">
                                <div class="info"><strong>${esc(r.name)}</strong><small>${esc(r.code || '')}</small></div>
                                ${r.missing.length ? `<span class="pill red">Thiếu ${r.missing.length}</span>` : '<span class="pill green">Đủ</span>'}
                            </div>
                            <div class="wk">${r.cells.map(c => `
                                <div class="wc ${c.cls} ${c.key === TODAY ? 'today' : ''}" title="${esc(c.miss || '')}">
                                    <span>${WD[c.i]}</span><b>${esc(c.text)}</b><small>${pad(c.d.getDate())}/${pad(c.d.getMonth() + 1)}</small>
                                </div>`).join('')}</div>
                            ${r.missing.length ? `<div class="actions"><button class="btn no" data-nudge="${esc(r.id)}">Nhắc đi làm</button></div>` : ''}
                        </div>`).join('');
        }

        $('prevW').addEventListener('click', () => { weekStart.setDate(weekStart.getDate() - 7); loadWeek(); });
        $('nextW').addEventListener('click', () => { weekStart.setDate(weekStart.getDate() + 7); loadWeek(); });
        $('thisWeek').addEventListener('click', () => { weekStart = mondayOf(TODAY_DATE); selDay = TODAY; loadWeek(); });

        document.querySelectorAll('#pane-week .seg button').forEach(b => b.addEventListener('click', () => {
            weekView = b.dataset.wf;
            document.querySelectorAll('#pane-week .seg button').forEach(x => x.classList.toggle('active', x === b));
            if (weekRows.length) renderWeek();
        }));

        $('weekList').addEventListener('click', async (e) => {
            // Chọn ngày trên lịch
            const dayBtn = e.target.closest('[data-day]');
            if (dayBtn) { selDay = dayBtn.dataset.day; renderWeek(); return; }

            // Nhắc nhân viên: soạn sẵn tin nhắn, chia sẻ hoặc sao chép để gửi qua Zalo/SMS
            const btn = e.target.closest('[data-nudge]');
            if (!btn) return;
            const r = weekRows.find(x => String(x.id) === btn.dataset.nudge);
            if (!r) return;

            const list = r.missing.map(c => `${WD[c.i]} ${pad(c.d.getDate())}/${pad(c.d.getMonth() + 1)} (${c.miss})`).join(', ');
            const text = `Chào ${r.name}, tuần này bạn còn thiếu lịch làm: ${list}. Bạn vui lòng đăng ký ca và đi làm đúng lịch nhé.`;

            try {
                if (navigator.share) { await navigator.share({ text }); return; }
            } catch (err) { if (err && err.name === 'AbortError') return; }

            try {
                await navigator.clipboard.writeText(text);
                toast('Đã sao chép tin nhắc, hãy dán gửi cho nhân viên.', 'success');
            } catch (err) {
                prompt('Sao chép tin nhắn này để gửi:', text);
            }
        });

        loadToday();
    </script>
@endpush