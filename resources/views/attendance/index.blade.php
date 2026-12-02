@extends('layouts.app')

@section('title', 'Chấm công')

@push('styles')
    <style>
        /* Chừa chỗ cho thanh check-in ghim + thanh điều hướng */
        .container {
            padding-bottom: 100px;
        }

        /* PROJECT CARD */
        .project-card {
            background: #fff;
            border: 1px solid #a9dcff;
            border-radius: 21px;
            padding: 20px 18px;
            box-shadow: 0 4px 12px rgba(0, 105, 190, 0.06);
            margin-bottom: 20px;
        }

        .project-top {
            display: flex;
            gap: 14px;
            align-items: center;
        }

        .project-info {
            flex: 1;
        }

        .project-label {
            font-size: 13px;
            color: #70829e;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .project-select {
            width: 100%;
            height: 49px;
            border: 2px solid #0783df;
            border-radius: 13px;
            padding: 0 13px;
            font-size: 17px;
            font-weight: bold;
            color: #17233b;
            background: white;
            outline: none;
        }

        .project-status {
            color: #079b67;
            font-size: 12px;
            background: #e9fff5;
            border: 1px solid #9cebc8;
            padding: 5px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .project-hint {
            font-size: 13px;
            color: #8ba0bd;
            margin: 8px 0 17px 0;
        }

        .working-info {
            border-top: 1px dashed #b7dfff;
            padding-top: 15px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .info-item {
            border: 1px solid #dce6f1;
            border-radius: 13px;
            padding: 10px 13px;
        }

        .info-item span {
            display: block;
            color: #71839e;
            font-size: 13px;
            margin-bottom: 3px;
        }

        .info-item strong {
            font-size: 16px;
        }

        /* CLOCK */
        .clock-card {
            background: linear-gradient(110deg, #064b78, #0876bd);
            border-radius: 21px;
            color: white;
            text-align: center;
            padding: 28px 15px;
            margin-bottom: 20px;
            box-shadow: 0 7px 17px rgba(0, 74, 130, 0.17);
        }

        .clock {
            font-size: clamp(40px, 8vw, 54px);
            font-weight: 800;
            letter-spacing: 2px;
        }

        .current-date {
            font-size: 17px;
            margin-top: 7px;
        }

        .work-status {
            display: inline-block;
            background: rgba(255, 255, 255, 0.22);
            border-radius: 25px;
            padding: 8px 16px;
            margin-top: 15px;
            font-size: 14px;
        }

        /* CARD CHUNG */
        .attendance-card {
            background: white;
            border: 1px solid #e0e8f1;
            border-radius: 21px;
            padding: 22px 19px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.03);
        }

        .attendance-card h3 {
            font-size: 20px;
            margin: 0 0 16px;
            color: #1e293b;
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .section-title .required {
            color: #e34242;
        }

        .section-title small {
            color: #7487a3;
            font-size: 12px;
            font-weight: normal;
        }

        /* CAMERA */
        .camera-area {
            width: 65%;
            min-height: 190px;
            margin: auto;
            background: #f0f5fa;
            border: 2px dashed #c4d2e2;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            overflow: hidden;
            padding: 15px;
        }

        .camera-area strong {
            color: #71839e;
            font-size: 15px;
        }

        .camera-area p {
            color: #9aacc4;
            font-size: 13px;
            margin-top: 8px;
        }

        .camera-area video,
        .camera-area img {
            width: 100%;
            border-radius: 10px;
            display: none;
        }

        .camera-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .camera-actions button {
            min-height: 44px;
        }

        button {
            border: none;
            cursor: pointer;
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 14px;
            font-weight: bold;
        }

        .camera-area {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .btn-camera {
            background: #e9f4ff;
            color: #0875c9;
        }

        .btn-check {
            width: 100%;
            background: #0875c9;
            color: white;
            margin-top: 4px;
            padding: 18px;
            font-size: 18px;
            border-radius: 16px;
        }

        .btn-check:disabled {
            background: #a8b8c9;
            cursor: not-allowed;
        }

        .check-hint {
            text-align: center;
            font-size: 13px;
            color: #e34242;
            margin-top: 10px;
            min-height: 18px;
        }

        .note {
            text-align: center;
            font-size: 12px;
            color: #8da0b9;
            margin-top: 12px;
        }

        /* VỊ TRÍ */
        .section-label {
            color: #64748b;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .location-address {
            font-size: 19px;
            font-weight: 700;
            color: #1e293b;
        }

        .location-coordinate {
            color: #64748b;
            margin-top: 8px;
            font-size: 14px;
        }

        /* CA LÀM VIỆC */
        .shift-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            border: 1px solid #dce4ef;
            border-radius: 12px;
            background: #f8fafc;
            margin-bottom: 28px;
        }

        .shift-info strong {
            flex: 1;
            font-size: 18px;
        }

        .shift-badge {
            background: #6c757d;
            color: white;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 13px;
        }

        .shift-badge.ok {
            background: #10b981;
        }

        .shift-badge.out {
            background: #f59e0b;
        }

        .field-group {
            margin-top: 22px;
        }

        .field-group label {
            display: block;
            font-weight: 600;
            font-size: 17px;
            margin-bottom: 12px;
            color: #1e293b;
        }

        .field-group select,
        .field-group textarea {
            width: 100%;
            border: 1px solid #dce4ef;
            border-radius: 12px;
            padding: 14px;
            font-size: 16px;
            background: white;
            color: #1e293b;
        }

        .field-group textarea {
            resize: vertical;
            min-height: 65px;
        }

        .field-group textarea.invalid {
            border-color: #e34242;
            background: #fff7f7;
        }

        .field-group small {
            display: block;
            margin-top: 8px;
            color: #64748b;
        }

        /* NÚT CHECK-IN GHIM PHÍA TRÊN THANH ĐIỀU HƯỚNG */
        .check-bar {
            position: fixed;
            left: 0;
            right: 0;
            bottom: calc(67px + env(safe-area-inset-bottom, 0px));
            z-index: 25;
            background: rgba(245, 248, 252, 0.96);
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
            border-top: 1px solid #e0e7ef;
            padding: 10px 12px 8px;
        }

        .check-bar-inner {
            max-width: 718px;
            margin: auto;
        }

        .check-bar .btn-check {
            margin-top: 0;
            min-height: 54px;
        }

        .check-bar .check-hint {
            margin-top: 6px;
            min-height: 0;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .project-card {
                padding: 15px 12px;
            }

            .project-status {
                font-size: 10px;
            }

            .working-info {
                grid-template-columns: 1fr;
            }

            .camera-area {
                width: 100%;
            }

            .section-title {
                font-size: 14px;
            }

            .attendance-card {
                padding: 18px;
            }

            .location-address {
                font-size: 16px;
            }

            .btn-check {
                font-size: 17px;
            }
        }
    </style>
@endpush

@section('content')

    <!-- DỰ ÁN -->
    <section class="project-card">
        <div class="project-top">
            <div class="project-info">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:5px;">
                    <span class="project-label">DỰ ÁN</span>
                    <span class="project-status">Đang hoạt động</span>
                </div>

                <select class="project-select" id="projectSelect">
                    <option value="DA039">DA039 - Đức Nhuận</option>
                    <option value="DA040">DA040 - Dự án khác</option>
                </select>
            </div>
        </div>

        <div class="project-hint">Chạm để đổi dự án</div>

        <div class="working-info">
            <div class="info-item">
                <span>Giờ cơ quan</span>
                <strong>07:30 - 23:30</strong>
            </div>
            <div class="info-item">
                <span>Nghỉ trưa</span>
                <strong>12:00 - 13:00</strong>
            </div>
        </div>
    </section>

    <!-- ĐỒNG HỒ -->
    <section class="clock-card">
        <div class="clock" id="clock">00:00:00</div>
        <div class="current-date" id="currentDate"></div>
        <div class="work-status" id="workStatus">Chưa vào ca làm việc</div>
    </section>

    <!-- ẢNH MINH CHỨNG -->
    <section class="attendance-card">
        <div class="section-title">
            <span>Ảnh chụp minh chứng <span class="required">*</span></span>
            <small>Bắt buộc để chấm công</small>
        </div>

        <div class="camera-area" id="cameraArea">
            <div id="cameraPlaceholder">
                <strong>Chưa có ảnh chụp minh chứng</strong>
                <p>Chạm vào đây hoặc nút bên dưới để mở camera</p>
            </div>

            <video id="cameraVideo" autoplay playsinline muted></video>
            <img id="capturedImage" alt="Ảnh minh chứng">
        </div>

        <div class="camera-actions">
            <button type="button" class="btn-camera" id="openCamera">Mở camera</button>
            <button type="button" class="btn-camera" id="takePhoto" style="display:none">Chụp ảnh</button>
            <button type="button" class="btn-camera" id="retakePhoto" style="display:none">Chụp lại</button>
            <button type="button" class="btn-camera" id="pickPhoto">Dùng camera máy</button>
            <input type="file" id="photoInput" accept="image/*" capture="environment" hidden>
        </div>

        <p class="note">Vui lòng bật GPS và chụp ảnh minh chứng trước khi chấm công.</p>
    </section>

    <!-- VỊ TRÍ HIỆN TẠI -->
    <div class="attendance-card">
        <div class="section-label">VỊ TRÍ HIỆN TẠI CỦA BẠN</div>
        <div class="location-address" id="locationAddress">Đang xác định vị trí...</div>
        <div class="location-coordinate" id="locationCoordinate">Đang lấy tọa độ GPS</div>
    </div>

    <!-- CA LÀM VIỆC + GHI CHÚ -->
    <div class="attendance-card">
        <h3>Ca làm việc</h3>

        <div class="shift-info">
            <strong id="shiftName">Ngoài lịch đăng ký</strong>
            <span class="shift-badge out" id="shiftBadge">Ngoài lịch</span>
        </div>

        <div class="field-group">
            <label for="workMode">Hình thức làm việc</label>
            <select id="workMode">
                <option value="onsite">Làm việc tại điểm</option>
                <option value="remote">Làm việc từ xa</option>
            </select>
        </div>

        <div class="field-group">
            <label for="attendanceNote">
                Ghi chú <span id="noteRequired"></span>
            </label>
            <textarea id="attendanceNote" placeholder="VD: Làm việc tại phòng kỹ thuật, onsite..." rows="2"></textarea>
            <small id="noteMessage">Ghi chú không bắt buộc khi làm đúng ca đã đăng ký.</small>
        </div>
    </div>

    <!-- NÚT CHECK-IN / CHECK-OUT (ghim cố định, luôn bấm được) -->
    <div class="check-bar">
        <div class="check-bar-inner">
            <button type="button" class="btn-check" id="checkButton" disabled>XÁC NHẬN CHECK-IN</button>
            <div class="check-hint" id="checkHint"></div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        const $ = (id) => document.getElementById(id);
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;
        const URLS = {
            data: "{{ url('/cham-cong/du-lieu') }}",
            checkIn: "{{ url('/cham-cong/check-in') }}",
            checkOut: "{{ url('/cham-cong/check-out') }}"
        };

        const clockEl = $('clock');
        const currentDateEl = $('currentDate');
        const workStatus = $('workStatus');

        const locationAddress = $('locationAddress');
        const locationCoordinate = $('locationCoordinate');

        const video = $('cameraVideo');
        const capturedImage = $('capturedImage');
        const placeholder = $('cameraPlaceholder');
        const cameraArea = $('cameraArea');
        const openCamera = $('openCamera');
        const takePhoto = $('takePhoto');
        const retakePhoto = $('retakePhoto');
        const pickPhoto = $('pickPhoto');
        const photoInput = $('photoInput');

        const shiftName = $('shiftName');
        const shiftBadge = $('shiftBadge');
        const workMode = $('workMode');
        const attendanceNote = $('attendanceNote');
        const noteRequired = $('noteRequired');
        const noteMessage = $('noteMessage');

        const checkButton = $('checkButton');
        const checkHint = $('checkHint');

        // ===== TRẠNG THÁI =====
        let gpsReady = false, photoReady = false, isCheckedIn = false, dayDone = false, busy = false;
        let cameraStream = null;
        let currentLatitude = null, currentLongitude = null, currentAccuracy = null, currentAddress = '';

        const PLACEHOLDER_HTML =
            '<strong>Chưa có ảnh chụp minh chứng</strong>' +
            '<p>Chạm vào đây hoặc nút bên dưới để mở camera</p>';

        // ===== ĐỒNG HỒ (chỉ để hiển thị; giờ chấm công do server ghi) =====
        function updateClock() {
            const now = new Date();
            clockEl.textContent = now.toLocaleTimeString('vi-VN', { hour12: false });
            currentDateEl.textContent = now.toLocaleDateString('vi-VN', {
                weekday: 'long', day: '2-digit', month: '2-digit', year: 'numeric'
            });
        }
        updateClock();
        setInterval(updateClock, 1000);

        // ===== NÚT CHECK-IN / CHECK-OUT =====
        function updateCheckButton() {
            const missing = [];
            if (!gpsReady) missing.push('chưa có GPS');
            if (!photoReady) missing.push('chưa chụp ảnh minh chứng');

            checkButton.disabled = dayDone || busy || missing.length > 0;
            checkHint.textContent = dayDone
                ? 'Hôm nay bạn đã hoàn thành ca làm việc.'
                : (missing.length ? 'Chưa thể chấm công: ' + missing.join(', ') + '.' : '');
        }

        // ===== GPS =====
        async function reverseGeocode(lat, lon) {
            const response = await fetch(
                `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}&accept-language=vi`
            );
            if (!response.ok) throw new Error('Không thể lấy địa chỉ');
            const data = await response.json();
            return data.display_name || '';
        }

        async function applyPosition(p) {
            currentLatitude = p.lat;
            currentLongitude = p.lon;
            currentAccuracy = p.acc;

            locationCoordinate.textContent = `${p.lat.toFixed(6)}, ${p.lon.toFixed(6)} (sai số ±${p.acc}m)`;
            gpsReady = true;
            updateCheckButton();

            if (p.address) {
                currentAddress = p.address;
                locationAddress.textContent = p.address;
                return;
            }

            try {
                currentAddress = await reverseGeocode(p.lat, p.lon);
                GPS.setAddress(currentAddress);
                locationAddress.textContent = currentAddress || 'Không tìm thấy địa chỉ';
            } catch (error) {
                currentAddress = '';
                locationAddress.textContent = 'Không thể chuyển tọa độ thành địa chỉ';
            }
        }

        GPS.onChange((p, err) => {
            if (p) {
                applyPosition(p);
            } else {
                gpsReady = false;
                updateCheckButton();
                locationAddress.textContent = 'Chưa xác định';
                locationCoordinate.textContent = err || 'Không thể xác định vị trí.';
            }
        });

        // ===== CAMERA =====
        function stopCamera() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
            }
        }

        async function startCamera() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                showToast('Trình duyệt không mở được camera trực tiếp, chuyển sang camera máy.', 'warn');
                photoInput.click();
                return;
            }

            stopCamera();

            try {
                try {
                    cameraStream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: { ideal: 'environment' } }, audio: false
                    });
                } catch (error) {
                    cameraStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                }

                video.srcObject = cameraStream;
                video.style.display = 'block';
                capturedImage.style.display = 'none';
                placeholder.style.display = 'none';

                openCamera.style.display = 'none';
                takePhoto.style.display = 'inline-block';
                retakePhoto.style.display = 'none';

                await video.play();
            } catch (error) {
                console.error('Camera error:', error);
                stopCamera();
                showToast('Không mở được camera. Hãy cấp quyền camera hoặc bấm "Dùng camera máy".', 'error');
            }
        }

        function resetPhotoArea() {
            stopCamera();

            photoReady = false;
            capturedImage.removeAttribute('src');
            capturedImage.style.display = 'none';
            video.style.display = 'none';

            placeholder.innerHTML = PLACEHOLDER_HTML;
            placeholder.style.display = 'block';

            openCamera.style.display = 'inline-block';
            takePhoto.style.display = 'none';
            retakePhoto.style.display = 'none';

            updateCheckButton();
        }

        function setPhoto(dataUrl) {
            stopCamera();

            capturedImage.src = dataUrl;
            capturedImage.style.display = 'block';
            video.style.display = 'none';
            placeholder.style.display = 'none';

            photoReady = true;
            updateCheckButton();

            openCamera.style.display = 'none';
            takePhoto.style.display = 'none';
            retakePhoto.style.display = 'inline-block';
        }

        function makeThumbnail(dataUrl, maxWidth = 800, quality = 0.7) {
            return new Promise((resolve) => {
                const img = new Image();
                img.onload = () => {
                    const scale = Math.min(1, maxWidth / img.width);
                    const canvas = document.createElement('canvas');
                    canvas.width = Math.round(img.width * scale);
                    canvas.height = Math.round(img.height * scale);
                    canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                    resolve(canvas.toDataURL('image/jpeg', quality));
                };
                img.onerror = () => resolve(dataUrl);
                img.src = dataUrl;
            });
        }

        pickPhoto.addEventListener('click', function (event) {
            event.stopPropagation();
            stopCamera();
            photoInput.click();
        });

        photoInput.addEventListener('change', function () {
            const file = photoInput.files && photoInput.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = async () => {
                setPhoto(await makeThumbnail(reader.result, 1280, 0.85));
                photoInput.value = '';
            };
            reader.onerror = () => showToast('Không đọc được ảnh. Vui lòng thử lại.', 'error');
            reader.readAsDataURL(file);
        });

        openCamera.addEventListener('click', startCamera);

        cameraArea.addEventListener('click', function () {
            if (!photoReady && !cameraStream) startCamera();
        });

        takePhoto.addEventListener('click', function (event) {
            event.stopPropagation();

            if (!video.videoWidth || !video.videoHeight) {
                showToast('Camera chưa sẵn sàng. Vui lòng thử lại.');
                return;
            }

            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

            capturedImage.src = canvas.toDataURL('image/jpeg', 0.85);
            capturedImage.style.display = 'block';
            video.style.display = 'none';

            stopCamera();

            photoReady = true;
            updateCheckButton();

            takePhoto.style.display = 'none';
            retakePhoto.style.display = 'inline-block';
        });

        retakePhoto.addEventListener('click', function (event) {
            event.stopPropagation();
            photoReady = false;
            updateCheckButton();
            startCamera();
        });

        window.addEventListener('pagehide', stopCamera);

        // ===== CA LÀM VIỆC =====
        function setOutsideShift(isOutside) {
            shiftName.textContent = isOutside ? 'Ngoài lịch đăng ký' : 'Ca làm việc đã đăng ký';
            shiftBadge.textContent = isOutside ? 'Ngoài lịch' : 'Đúng lịch';
            shiftBadge.className = 'shift-badge ' + (isOutside ? 'out' : 'ok');

            noteRequired.textContent = isOutside ? '(Bắt buộc)' : '(Tùy chọn)';
            attendanceNote.required = isOutside;

            noteMessage.textContent = isOutside
                ? 'Vui lòng nhập lý do làm việc ngoài ca đã đăng ký.'
                : 'Ghi chú không bắt buộc khi làm đúng ca đã đăng ký.';
        }

        attendanceNote.addEventListener('input', () => attendanceNote.classList.remove('invalid'));

        // ===== GỌI SERVER =====
        async function post(url, fd) {
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                    body: fd
                });
                let data = {};
                try { data = await res.json(); } catch (e) { }
                return { ok: res.ok, status: res.status, data };
            } catch (e) {
                return { ok: false, status: 0, data: {} };
            }
        }

        function errMsg(r) {
            if (r.status === 0) return 'Không kết nối được máy chủ. Kiểm tra mạng rồi thử lại.';
            if (r.status === 419) return 'Phiên làm việc đã hết hạn. Hãy tải lại trang.';
            if (r.status === 401) { location.reload(); return ''; }
            if (r.data.errors) return Object.values(r.data.errors)[0][0];
            return r.data.message || 'Có lỗi xảy ra. Vui lòng thử lại.';
        }

        // Đọc trạng thái hôm nay từ server
        async function loadToday() {
            try {
                const res = await fetch(URLS.data, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error();
                const j = await res.json();
                const r = (j.data || {})[j.today] || null;

                dayDone = false;
                isCheckedIn = false;

                if (r && r.type === 'pending') {
                    isCheckedIn = true;
                    setOutsideShift(!!r.is_outside_shift);
                    shiftName.textContent = r.shift;
                    attendanceNote.value = r.note || '';
                    workStatus.textContent = `Đã check-in lúc ${r.checkIn}`;
                } else if (r && r.type === 'done') {
                    dayDone = true;
                    setOutsideShift(!!r.is_outside_shift);
                    shiftName.textContent = r.shift;
                    workStatus.textContent = 'Đã hoàn thành ca làm việc';
                } else if (r && r.type === 'booked') {
                    setOutsideShift(false);
                    shiftName.textContent = r.shift;
                    workStatus.textContent = 'Chưa vào ca làm việc';
                } else {
                    setOutsideShift(true);
                    workStatus.textContent = 'Chưa vào ca làm việc';
                }

                checkButton.textContent = isCheckedIn ? 'XÁC NHẬN CHECK-OUT' : 'XÁC NHẬN CHECK-IN';
            } catch (e) {
                showToast('Không tải được trạng thái chấm công. Hãy kiểm tra mạng rồi tải lại trang.');
            }
            updateCheckButton();
        }

        // ===== CHECK-IN / CHECK-OUT =====
        checkButton.addEventListener('click', async function () {
            if (!photoReady) { showToast('Vui lòng chụp ảnh minh chứng trước.'); return; }
            if (!gpsReady) { showToast('Chưa xác định được vị trí GPS.'); return; }

            if (!isCheckedIn && attendanceNote.required && !attendanceNote.value.trim()) {
                attendanceNote.classList.add('invalid');
                showToast('Bạn cần nhập lý do làm việc ngoài ca đăng ký!');
                attendanceNote.focus();
                return;
            }

            busy = true;
            updateCheckButton();

            // Vị trí quá cũ (> 2 phút) thì lấy lại trước khi gửi
            const g = GPS.current();
            if (!g || Date.now() - g.ts > 120000) {
                showToast('Đang lấy lại vị trí mới...', 'warn');
                const fresh = await GPS.get(true);
                if (!fresh) {
                    busy = false;
                    updateCheckButton();
                    showToast('Không lấy được vị trí mới. Hãy thử lại.');
                    return;
                }
                currentLatitude = fresh.lat;
                currentLongitude = fresh.lon;
                currentAccuracy = fresh.acc;
            }

            const wasCheckedIn = isCheckedIn;
            const photo = await makeThumbnail(capturedImage.src);

            const fd = new FormData();
            fd.append('photo', await (await fetch(photo)).blob(), 'photo.jpg');
            fd.append('address', currentAddress || '');

            if (!wasCheckedIn) {
                fd.append('lat', currentLatitude);
                fd.append('lon', currentLongitude);
                fd.append('accuracy', currentAccuracy ?? '');
                fd.append('mode', workMode.options[workMode.selectedIndex].text);
                fd.append('project', $('projectSelect').value);
                fd.append('note', attendanceNote.value.trim());
            }

            const r = await post(wasCheckedIn ? URLS.checkOut : URLS.checkIn, fd);
            busy = false;

            if (!r.ok) {
                showToast(errMsg(r));
                updateCheckButton();
                return;
            }

            showToast(wasCheckedIn ? 'Check-out thành công!' : 'Check-in thành công!', 'success');
            if (wasCheckedIn) attendanceNote.value = '';
            resetPhotoArea();
            await loadToday();
        });

        setOutsideShift(true);
        updateCheckButton();
        loadToday();
    </script>
@endpush