@extends('layouts.app')

@section('title', 'Tôi')

@push('styles')
    <style>
        /* HỒ SƠ */
        .profile-card {
            background: #fff;
            border: 1px solid #e0e8f1;
            border-radius: 24px;
            padding: 28px 18px 24px;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .03);
        }

        .avatar {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            margin: 0 auto 14px;
            border: 4px solid #fff;
            box-shadow: 0 0 0 1px #e0e8f1, 0 4px 12px rgba(8, 117, 201, .12);
            background: #e8eef5;
            overflow: hidden;
            display: grid;
            place-items: center;
        }

        .avatar img,
        .avatar svg {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-name {
            font-size: 22px;
            font-weight: 800;
        }

        .badges {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            margin: 10px 0 18px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            background: #eef2f7;
            color: #475569;
        }

        .badge.blue {
            background: #e1f1fd;
            color: #0875c9;
        }

        .badge svg {
            width: 14px;
            height: 14px;
        }

        .badge .mono {
            font-family: "Courier New", monospace;
            letter-spacing: 1px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-width: 200px;
            border: 0;
            cursor: pointer;
            background: linear-gradient(110deg, #064b78, #0876bd);
            color: #fff;
            padding: 14px 28px;
            border-radius: 40px;
            font-size: 16px;
            font-weight: 700;
            box-shadow: 0 6px 14px rgba(0, 74, 130, .25);
        }

        .btn-primary svg {
            width: 18px;
            height: 18px;
        }

        /* CARD THÔNG TIN */
        .info-card {
            background: #fff;
            border: 1px solid #e0e8f1;
            border-radius: 21px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .03);
        }

        .info-card-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 18px;
            background: #f7fafd;
            border-bottom: 1px solid #edf1f6;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #475569;
            text-transform: uppercase;
        }

        .row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            border-bottom: 1px solid #f0f3f7;
        }

        .row:last-child {
            border-bottom: 0;
        }

        .ico {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .ico svg {
            width: 20px;
            height: 20px;
        }

        .ico.sm {
            width: 32px;
            height: 32px;
            border-radius: 10px;
        }

        .ico.sm svg {
            width: 16px;
            height: 16px;
        }

        .c-blue {
            background: #e1f1fd;
            color: #0875c9;
        }

        .c-green {
            background: #dcfce7;
            color: #16a34a;
        }

        .c-purple {
            background: #f1e6ff;
            color: #7c3aed;
        }

        .c-pink {
            background: #ffe4e8;
            color: #e11d48;
        }

        .c-yellow {
            background: #fef3c7;
            color: #d97706;
        }

        .c-orange {
            background: #ffedd5;
            color: #ea580c;
        }

        .c-teal {
            background: #ccfbf1;
            color: #0d9488;
        }

        .c-gray {
            background: #eef2f7;
            color: #64748b;
        }

        .c-red {
            background: #ffe4e6;
            color: #e11d48;
        }

        .row .key {
            color: #70829e;
            font-size: 16px;
            flex-shrink: 0;
        }

        .row .val {
            margin-left: auto;
            text-align: right;
            font-weight: 700;
            font-size: 16px;
            word-break: break-word;
            min-width: 0;
        }

        .row .val.mono {
            font-family: "Courier New", monospace;
            letter-spacing: 1px;
        }

        .row .val.link {
            text-decoration: underline;
            text-underline-offset: 4px;
            font-weight: 500;
        }

        .empty-pill {
            margin-left: auto;
            border: 1.5px dashed #c4d2e2;
            color: #94a3b8;
            background: #f8fafc;
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 14px;
            font-weight: 400;
            white-space: nowrap;
        }

        /* THẺ NGÂN HÀNG */
        .bank-card {
            position: relative;
            background: linear-gradient(135deg, #082f55, #0a4f8f 60%, #0875c9);
            color: #fff;
            border-radius: 24px;
            padding: 22px 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 24px rgba(0, 74, 130, .28);
            overflow: hidden;
        }

        .bank-card::after {
            content: "";
            position: absolute;
            right: -60px;
            top: -60px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .06);
        }

        .bank-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .bank-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, .13);
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 20px;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .bank-tag svg {
            width: 14px;
            height: 14px;
        }

        .bank-chip {
            width: 36px;
            height: 36px;
            color: #fbbf24;
        }

        .bank-name {
            font-size: 19px;
            font-weight: 700;
            margin: 20px 0 14px;
            position: relative;
            z-index: 1;
        }

        .bank-number-row {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .bank-number {
            font-family: "Courier New", monospace;
            font-size: clamp(20px, 6vw, 30px);
            font-weight: 700;
            letter-spacing: 4px;
        }

        .copy-btn {
            width: 42px;
            height: 42px;
            border: 0;
            cursor: pointer;
            border-radius: 12px;
            background: rgba(255, 255, 255, .15);
            color: #fff;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .copy-btn svg {
            width: 20px;
            height: 20px;
        }

        .bank-owner-label {
            font-size: 12px;
            letter-spacing: 2px;
            color: rgba(255, 255, 255, .65);
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }

        .bank-owner {
            font-size: 19px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-top: 6px;
            position: relative;
            z-index: 1;
        }

        /* MENU */
        .menu-item {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            text-align: left;
            border: 0;
            cursor: pointer;
            font: inherit;
            background: #fff;
            padding: 14px 18px;
            border-bottom: 1px solid #f0f3f7;
        }

        .menu-item:last-child {
            border-bottom: 0;
        }

        .menu-item:active {
            background: #f5f9ff;
        }

        .menu-text {
            flex: 1;
            min-width: 0;
        }

        .menu-text strong {
            display: block;
            font-size: 17px;
        }

        .menu-text small {
            display: block;
            margin-top: 4px;
            font-size: 14px;
            color: #94a3b8;
        }

        .menu-item.primary strong {
            color: #0d6efd;
        }

        .menu-item.danger strong,
        .menu-item.danger small {
            color: #dc2626;
        }

        .menu-item .chev {
            width: 18px;
            height: 18px;
            color: #cbd5e1;
            flex-shrink: 0;
        }

        .menu-item.primary .chev {
            color: #0d6efd;
        }

        .menu-item.danger .chev {
            color: #dc2626;
        }

        .version {
            text-align: center;
            font-size: 12px;
            color: #a3b3c9;
            margin: 4px 0 10px;
        }

        /* MODAL */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .45);
            display: none;
            align-items: flex-end;
            justify-content: center;
            z-index: 60;
        }

        .modal-backdrop.show {
            display: flex;
        }

        .modal {
            width: min(520px, 100%);
            max-height: 92vh;
            overflow-y: auto;
            background: #fff;
            border-radius: 22px 22px 0 0;
            padding: 22px 20px calc(22px + env(safe-area-inset-bottom, 0px));
        }

        @media (min-width: 600px) {
            .modal-backdrop {
                align-items: center;
                padding: 18px;
            }

            .modal {
                border-radius: 22px;
            }
        }

        .modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .modal-head h3 {
            font-size: 21px;
        }

        .close-btn {
            width: 36px;
            height: 36px;
            border: 0;
            cursor: pointer;
            border-radius: 50%;
            background: #f1f5f9;
            font-size: 22px;
            line-height: 1;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 700;
            font-size: 14px;
            color: #475569;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 13px;
            font-size: 16px;
            background: #fff;
            color: #17233b;
        }

        .form-group input.invalid {
            border-color: #dc2626;
            background: #fff7f7;
        }

        .form-group .err {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .form-group .hint {
            color: #8da0b9;
            font-size: 12px;
            margin-top: 5px;
        }

        .avatar-pick {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .avatar-pick .avatar {
            margin: 0;
            width: 64px;
            height: 64px;
        }

        .btn-light {
            border: 0;
            cursor: pointer;
            background: #e9f4ff;
            color: #0875c9;
            padding: 11px 16px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .modal-actions button {
            flex: 1;
            border: 0;
            cursor: pointer;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
        }

        .cancel-btn {
            background: #eef2f7;
            color: #475569;
        }

        .save-btn {
            background: #0875c9;
            color: #fff;
        }

        .save-btn.danger {
            background: #dc2626;
        }

        .confirm-text {
            color: #475569;
            line-height: 1.55;
            font-size: 15px;
        }

        .steps {
            padding-left: 20px;
            color: #475569;
            line-height: 1.8;
            font-size: 15px;
        }

        @media (max-width: 600px) {
            .profile-name {
                font-size: 20px;
            }

            .row .key,
            .row .val {
                font-size: 15px;
            }
        }
    </style>
@endpush

@section('content')

    <!-- HỒ SƠ -->
    <section class="profile-card">
        <div class="avatar" id="avatarBox"></div>
        <div class="profile-name" id="pName"></div>
        <div class="badges">
            <span class="badge"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm7 4a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zm-5 10h10v-.5c0-1.7-3.3-2.5-5-2.5s-5 .8-5 2.5V17z" />
                </svg><span class="mono" id="pCode"></span></span>
            <span class="badge blue"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zm7 0a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM9 13c-2.7 0-8 1.3-8 4v2h16v-2c0-2.7-5.3-4-8-4zm7 0c-.4 0-.9 0-1.4.1 1.6 1 2.4 2.3 2.4 3.9v2h6v-2c0-2.2-4.1-4-7-4z" />
                </svg><span id="pTeam"></span></span>
        </div>
        <button type="button" class="btn-primary" id="openEdit">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm0 2c-3.3 0-9 1.7-9 5v2h11.2a6 6 0 0 1 .9-4.5C10.8 14.6 9.9 13 9 13zm11.7-2.3-1.4-1.4a1 1 0 0 0-1.4 0l-6.2 6.2V19h2.5l6.5-6.5a1 1 0 0 0 0-1.4z"
                    transform="translate(1 0)" />
            </svg>
            Chỉnh sửa hồ sơ
        </button>
    </section>

    <!-- THÔNG TIN CÁ NHÂN -->
    <section class="info-card">
        <div class="info-card-head">
            <span class="ico sm c-blue"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm0 2c-3.3 0-8 1.7-8 5v1h16v-1c0-3.3-4.7-5-8-5z" />
                </svg></span>
            Thông tin cá nhân
        </div>
        <div class="row">
            <span class="ico c-blue"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm5 3a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-3 8h6v-.5C11 14.6 9.5 14 8 14s-3 .6-3 1.5V16zm9-6v1.5h6V10h-6zm0 3v1.5h5V13h-5z" />
                </svg></span>
            <span class="key">Họ và tên</span><span class="val" id="vName"></span>
        </div>
        <div class="row">
            <span class="ico c-green"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25c1.1.37 2.3.57 3.6.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z" />
                </svg></span>
            <span class="key">Số điện thoại</span><span class="val mono" id="vPhone"></span>
        </div>
        <div class="row">
            <span class="ico c-purple"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M3 5h18a1 1 0 0 1 1 1v.5l-10 6.2L2 6.5V6a1 1 0 0 1 1-1zm-1 4 10 6.2L22 9v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V9z" />
                </svg></span>
            <span class="key">Email</span><span class="val link" id="vEmail"></span>
        </div>
        <div class="row">
            <span class="ico c-pink"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M12 2c.8 1 1 1.8.5 2.6a1.5 1.5 0 0 1-2.5-1.6c.3-.5 1.2-.7 2-1zM5 11h14a2 2 0 0 1 2 2v2c-1 0-1.5.8-2.5.8S17 15 16 15s-1.5.8-2.5.8S12 15 11 15s-1.5.8-2.5.8S7 15 6 15s-1 .8-2 .8V13a2 2 0 0 1 1-2zM4 17c1 0 1.5.8 2.5.8S8 17 9 17s1.5.8 2.5.8S13 17 14 17s1.5.8 2.5.8S18 17 19 17c.5 0 1-.2 1-.2V21H4v-4z" />
                </svg></span>
            <span class="key">Ngày sinh</span><span class="val" id="vBirth"></span>
        </div>
        <div class="row">
            <span class="ico c-yellow"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm5 3a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-3 8h6v-.5C11 14.6 9.5 14 8 14s-3 .6-3 1.5V16zm9-6v1.5h6V10h-6zm0 3v1.5h5V13h-5z" />
                </svg></span>
            <span class="key">Số CCCD</span><span class="val mono" id="vCccd"></span>
        </div>
    </section>

    <!-- PHƯƠNG TIỆN -->
    <section class="info-card">
        <div class="info-card-head">
            <span class="ico sm c-orange"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M5 12a4 4 0 1 0 3.9 5H12l3-6h1.5l.7 1.4A4 4 0 1 0 19 12h-.3l-1.5-3H20V7h-4l1 2h-3.6l-1-2H8v2h2.2l.8 1.6L9.6 14A4 4 0 0 0 5 12z" />
                </svg></span>
            Phương tiện đi lại
        </div>
        <div class="row">
            <span class="ico c-orange"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zm1 4.5 3 3.2-1.4 1.3L12.4 10 13 7.5zM8 11a1.2 1.2 0 1 1 0 2.4A1.2 1.2 0 0 1 8 11zm3-2.5a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4z" />
                </svg></span>
            <span class="key">Loại xe</span><span class="val" id="vVehicle"></span>
        </div>
        <div class="row">
            <span class="ico c-teal"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm2 4v2h2V9H6zm4 0v2h8V9h-8zm-4 4v2h2v-2H6zm4 0v2h8v-2h-8z" />
                </svg></span>
            <span class="key">Biển số xe</span><span class="val mono" id="vPlate"></span>
        </div>
    </section>

    <!-- TÀI KHOẢN NHẬN LƯƠNG -->
    <section class="bank-card">
        <div class="bank-top">
            <span class="bank-tag"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2 4 5v6c0 5 3.4 9.3 8 11 4.6-1.7 8-6 8-11V5l-8-3z" />
                </svg>TÀI KHOẢN NHẬN LƯƠNG</span>
            <svg class="bank-chip" viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4zm1 5v8h8V8H8zm2 2h4v4h-4v-4zM1 9h2v2H1V9zm0 4h2v2H1v-2zm20-4h2v2h-2V9zm0 4h2v2h-2v-2z" />
            </svg>
        </div>
        <div class="bank-name" id="bBank"></div>
        <div class="bank-number-row">
            <span class="bank-number" id="bNumber"></span>
            <button type="button" class="copy-btn" id="copyBank" aria-label="Sao chép số tài khoản">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M16 1H5a2 2 0 0 0-2 2v13h2V3h11V1zm3 4H9a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm0 16H9V7h10v14z" />
                </svg>
            </button>
        </div>
        <div class="bank-owner-label">CHỦ TÀI KHOẢN</div>
        <div class="bank-owner" id="bOwner"></div>
    </section>

    <!-- CÀI ĐẶT & TIỆN ÍCH -->
    <section class="info-card">
        <div class="info-card-head">
            <span class="ico sm c-gray"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M19.4 13a7.7 7.7 0 0 0 0-2l2-1.6a.5.5 0 0 0 .1-.6l-1.9-3.3a.5.5 0 0 0-.6-.2l-2.4 1a7 7 0 0 0-1.7-1l-.4-2.5a.5.5 0 0 0-.5-.4h-3.8a.5.5 0 0 0-.5.4l-.4 2.5a7 7 0 0 0-1.7 1l-2.4-1a.5.5 0 0 0-.6.2L2.5 8.8a.5.5 0 0 0 .1.6l2 1.6a7.7 7.7 0 0 0 0 2l-2 1.6a.5.5 0 0 0-.1.6l1.9 3.3c.1.2.4.3.6.2l2.4-1a7 7 0 0 0 1.7 1l.4 2.5c0 .2.2.4.5.4h3.8c.3 0 .5-.2.5-.4l.4-2.5a7 7 0 0 0 1.7-1l2.4 1c.2.1.5 0 .6-.2l1.9-3.3a.5.5 0 0 0-.1-.6l-2-1.6zM12 15.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7z" />
                </svg></span>
            Cài đặt &amp; tiện ích
        </div>

        <button type="button" class="menu-item primary" id="btnInstall">
            <span class="ico c-blue"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M8 2h8a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm4 17a1 1 0 1 0 0 2 1 1 0 0 0 0-2zM8 5v11h8V5H8z" />
                </svg></span>
            <span class="menu-text"><strong>Cài đặt ứng dụng vào điện thoại</strong><small>Thêm ra màn hình chính để mở
                    nhanh</small></span>
            <svg class="chev" viewBox="0 0 24 24" fill="currentColor">
                <path d="m9 5 7 7-7 7-1.4-1.4L13.2 12 7.6 6.4z" />
            </svg>
        </button>

        <button type="button" class="menu-item" id="btnPassword">
            <span class="ico c-yellow"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M7 14a5 5 0 1 1 4.9-6H22v3h-2v3h-3v-3h-5.1A5 5 0 0 1 7 14zm0-7.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z" />
                </svg></span>
            <span class="menu-text"><strong>Đổi mật khẩu</strong><small>Bảo mật tài khoản đăng nhập</small></span>
            <svg class="chev" viewBox="0 0 24 24" fill="currentColor">
                <path d="m9 5 7 7-7 7-1.4-1.4L13.2 12 7.6 6.4z" />
            </svg>
        </button>

        <button type="button" class="menu-item danger" id="btnLogout">
            <span class="ico c-red"><svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M10 3h8a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-8v-2h8V5h-8V3zM8 7l-5 5 5 5v-3.5h8v-3H8V7z" />
                </svg></span>
            <span class="menu-text"><strong>Đăng xuất</strong><small>Thoát phiên làm việc trên thiết bị</small></span>
            <svg class="chev" viewBox="0 0 24 24" fill="currentColor">
                <path d="m9 5 7 7-7 7-1.4-1.4L13.2 12 7.6 6.4z" />
            </svg>
        </button>
    </section>

    <div class="version">digiTal • Dịch Vụ Số Hóa</div>

    <!-- MODAL: CHỈNH SỬA HỒ SƠ -->
    <div class="modal-backdrop" id="editModal">
        <div class="modal" role="dialog" aria-modal="true">
            <div class="modal-head">
                <h3>Chỉnh sửa hồ sơ</h3><button type="button" class="close-btn" data-close>×</button>
            </div>
            <form id="editForm" novalidate>
                <div class="avatar-pick">
                    <div class="avatar" id="avatarPreview"></div>
                    <div>
                        <button type="button" class="btn-light" id="pickAvatar">Đổi ảnh đại diện</button>
                        <input type="file" id="avatarInput" accept="image/*" hidden>
                    </div>
                </div>
                <div class="form-group"><label for="fName">Họ và tên</label><input id="fName" autocomplete="name">
                    <div class="err" data-err="name"></div>
                </div>
                <div class="form-group"><label for="fPhone">Số điện thoại</label><input id="fPhone" type="tel"
                        inputmode="numeric" maxlength="10" autocomplete="tel">
                    <div class="err" data-err="phone"></div>
                </div>
                <div class="form-group"><label for="fEmail">Email</label><input id="fEmail" type="email"
                        autocomplete="email">
                    <div class="err" data-err="email"></div>
                </div>
                <div class="form-group"><label for="fBirth">Ngày sinh</label><input id="fBirth" type="date">
                    <div class="err" data-err="birth"></div>
                </div>
                <div class="form-group"><label for="fCccd">Số CCCD</label><input id="fCccd" inputmode="numeric"
                        maxlength="12">
                    <div class="err" data-err="cccd"></div>
                </div>
                <div class="form-group"><label for="fVehicle">Loại xe</label>
                    <select id="fVehicle">
                        <option value="">Chưa cập nhật</option>
                        <option>Xe máy</option>
                        <option>Xe tay ga</option>
                        <option>Ô tô</option>
                        <option>Xe đạp</option>
                        <option>Khác</option>
                    </select>
                </div>
                <div class="form-group"><label for="fPlate">Biển số xe</label><input id="fPlate" autocapitalize="characters"
                        placeholder="VD: 79-A1 123.45"></div>
                <p class="hint" style="color:#8da0b9;font-size:12px">Mã nhân viên, đội và tài khoản nhận lương do bộ phận
                    nhân sự quản lý.</p>
                <div class="modal-actions">
                    <button type="button" class="cancel-btn" data-close>Hủy</button>
                    <button type="submit" class="save-btn">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: ĐỔI MẬT KHẨU -->
    <div class="modal-backdrop" id="pwdModal">
        <div class="modal" role="dialog" aria-modal="true">
            <div class="modal-head">
                <h3>Đổi mật khẩu</h3><button type="button" class="close-btn" data-close>×</button>
                @if ($forceChange)
                    <p class="confirm-text" style="margin-bottom:14px">Bạn đang dùng mật khẩu mặc định. Hãy đặt mật khẩu mới để
                        tiếp tục sử dụng.</p>
                @endif
            </div>
            <form id="pwdForm" novalidate>
                <div class="form-group"><label for="pOld">Mật khẩu hiện tại</label><input id="pOld" type="password"
                        autocomplete="current-password">
                    <div class="err" data-err="old"></div>
                </div>
                <div class="form-group"><label for="pNew">Mật khẩu mới</label><input id="pNew" type="password"
                        autocomplete="new-password">
                    <div class="hint">Tối thiểu 8 ký tự.</div>
                    <div class="err" data-err="new"></div>
                </div>
                <div class="form-group"><label for="pNew2">Nhập lại mật khẩu mới</label><input id="pNew2" type="password"
                        autocomplete="new-password">
                    <div class="err" data-err="new2"></div>
                </div>
                <div class="modal-actions">
                    <button type="button" class="cancel-btn" data-close>Hủy</button>
                    <button type="submit" class="save-btn">Đổi mật khẩu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: HƯỚNG DẪN CÀI APP -->
    <div class="modal-backdrop" id="iosModal">
        <div class="modal" role="dialog" aria-modal="true">
            <div class="modal-head">
                <h3>Cài ứng dụng</h3><button type="button" class="close-btn" data-close>×</button>
            </div>
            <ol class="steps" id="installSteps"></ol>
            <div class="modal-actions"><button type="button" class="save-btn" data-close>Đã hiểu</button></div>
        </div>
    </div>

    <!-- MODAL: ĐĂNG XUẤT -->
    <div class="modal-backdrop" id="logoutModal">
        <div class="modal" role="dialog" aria-modal="true">
            <div class="modal-head">
                <h3>Đăng xuất</h3><button type="button" class="close-btn" data-close>×</button>
            </div>
            <p class="confirm-text">Bạn có chắc muốn thoát phiên làm việc trên thiết bị này không?</p>
            <div class="modal-actions">
                <button type="button" class="cancel-btn" data-close>Ở lại</button>
                <button type="button" class="save-btn danger" id="confirmLogout">Đăng xuất</button>
            </div>
        </div>
    </div>
    <form id="logoutForm" method="POST" action="{{ route('logout') }}" hidden>@csrf</form>
@endsection

@push('scripts')
    <script>
        // Header, thanh dưới, toast (showToast) và GPS đã có sẵn trong layouts/app.blade.php
        const $ = (id) => document.getElementById(id);

        function escapeHtml(v) {
            return String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        function openModal(id) { $(id).classList.add('show'); }
        function closeAllModals() { document.querySelectorAll('.modal-backdrop.show').forEach(m => m.classList.remove('show')); }
        document.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', closeAllModals));
        document.querySelectorAll('.modal-backdrop').forEach(m => m.addEventListener('click', e => { if (e.target === m) closeAllModals(); }));

        // ===== DỮ LIỆU HỒ SƠ: lấy từ database (ProfileController) =====
        let profile = @json($profile);
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;

        async function post(url, body) {
            const isForm = body instanceof FormData;
            const headers = { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' };
            if (!isForm) headers['Content-Type'] = 'application/json';

            try {
                const res = await fetch(url, { method: 'POST', headers, body: isForm ? body : JSON.stringify(body) });
                let data = {};
                try { data = await res.json(); } catch (e) { }
                return { ok: res.ok, status: res.status, data };
            } catch (e) {
                return { ok: false, status: 0, data: {} };
            }
        }

        function failToast(r) {
            if (r.status === 0) showToast('Không kết nối được máy chủ. Kiểm tra mạng rồi thử lại.');
            else if (r.status === 419) showToast('Phiên làm việc đã hết hạn. Hãy tải lại trang.');
            else if (r.status === 401) window.location.reload();
            else showToast('Có lỗi xảy ra. Vui lòng thử lại.');
        }

        // ===== HIỂN THỊ =====
        const AVATAR_PLACEHOLDER =
            '<svg viewBox="0 0 100 100"><rect width="100" height="100" fill="#e8eef5"/><circle cx="50" cy="38" r="18" fill="#cbd5e1"/><path d="M14 100c0-22 16-34 36-34s36 12 36 34z" fill="#cbd5e1"/></svg>';

        function avatarHtml(src) {
            return src ? `<img src="${escapeHtml(src)}" alt="Ảnh đại diện">` : AVATAR_PLACEHOLDER;
        }

        function formatBirth(iso) {
            if (!iso) return '';
            const [y, m, d] = iso.split('-');
            return `${d}/${m}/${y}`;
        }

        function render() {
            $('avatarBox').innerHTML = avatarHtml(profile.avatar);
            $('pName').textContent = profile.name;
            $('pCode').textContent = profile.code;
            $('pTeam').textContent = profile.team || 'Chưa có phòng ban';
            const fields = [
                ['vName', profile.name, 'val'],
                ['vPhone', profile.phone, 'val mono'],
                ['vEmail', profile.email, 'val link'],
                ['vBirth', formatBirth(profile.birth), 'val'],
                ['vCccd', profile.cccd, 'val mono'],
                ['vVehicle', profile.vehicle, 'val'],
                ['vPlate', profile.plate, 'val mono']
            ];
            fields.forEach(([id, text, cls]) => {
                const el = $(id);
                el.className = text ? cls : 'empty-pill';
                el.textContent = text || 'Chưa cập nhật';
            });

            $('bBank').textContent = profile.bank.name || 'Chưa cập nhật';
            $('bNumber').textContent = profile.bank.number || '—';
            $('bOwner').textContent = profile.bank.owner || '—';
        }

        // ===== CHỈNH SỬA HỒ SƠ =====
        let newAvatar = null;

        function clearErrors() {
            document.querySelectorAll('.err').forEach(e => e.textContent = '');
            document.querySelectorAll('.modal input').forEach(i => i.classList.remove('invalid'));
        }
        function markInvalid(inputId, key, msg) {
            $(inputId).classList.add('invalid');
            const el = document.querySelector(`[data-err="${key}"]`);
            if (el) el.textContent = msg;
        }

        $('openEdit').addEventListener('click', () => {
            clearErrors();
            newAvatar = null;
            $('fName').value = profile.name;
            $('fPhone').value = profile.phone;
            $('fEmail').value = profile.email;
            $('fBirth').value = profile.birth;
            $('fBirth').max = new Date().toISOString().slice(0, 10);
            $('fCccd').value = profile.cccd;
            $('fVehicle').value = profile.vehicle;
            $('fPlate').value = profile.plate;
            $('avatarPreview').innerHTML = avatarHtml(profile.avatar);
            openModal('editModal');
        });

        ['fPhone', 'fCccd'].forEach(id => $(id).addEventListener('input', e => {
            e.target.value = e.target.value.replace(/\D/g, '');
        }));
        $('fPlate').addEventListener('input', e => { e.target.value = e.target.value.toUpperCase(); });

        function resizeImage(dataUrl, size = 240, quality = 0.8) {
            return new Promise(resolve => {
                const img = new Image();
                img.onload = () => {
                    const s = Math.min(img.width, img.height);
                    const canvas = document.createElement('canvas');
                    canvas.width = canvas.height = Math.min(size, s);
                    canvas.getContext('2d').drawImage(img, (img.width - s) / 2, (img.height - s) / 2, s, s, 0, 0, canvas.width, canvas.height);
                    resolve(canvas.toDataURL('image/jpeg', quality));
                };
                img.onerror = () => resolve(dataUrl);
                img.src = dataUrl;
            });
        }

        $('pickAvatar').addEventListener('click', () => $('avatarInput').click());
        $('avatarInput').addEventListener('change', () => {
            const file = $('avatarInput').files && $('avatarInput').files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = async () => {
                newAvatar = await resizeImage(reader.result);
                $('avatarPreview').innerHTML = avatarHtml(newAvatar);
                $('avatarInput').value = '';
            };
            reader.onerror = () => showToast('Không đọc được ảnh. Vui lòng thử lại.');
            reader.readAsDataURL(file);
        });

        $('editForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            clearErrors();

            const name = $('fName').value.trim().replace(/\s+/g, ' ');
            const phone = $('fPhone').value.trim();
            const email = $('fEmail').value.trim();
            const birth = $('fBirth').value;
            const cccd = $('fCccd').value.trim();
            let ok = true;

            if (name.length < 2) { markInvalid('fName', 'name', 'Vui lòng nhập họ và tên.'); ok = false; }
            if (!/^0\d{9}$/.test(phone)) { markInvalid('fPhone', 'phone', 'Số điện thoại gồm 10 số, bắt đầu bằng 0.'); ok = false; }
            if (email && !/^[^\s]+[@][^\s]+\.[^\s]+$/.test(email)) { markInvalid('fEmail', 'email', 'Email không hợp lệ.'); ok = false; }
            if (birth && new Date(birth) > new Date()) { markInvalid('fBirth', 'birth', 'Ngày sinh không hợp lệ.'); ok = false; }
            if (cccd && !/^\d{12}$/.test(cccd)) { markInvalid('fCccd', 'cccd', 'Số CCCD gồm đúng 12 chữ số.'); ok = false; }

            if (!ok) { showToast('Vui lòng kiểm tra lại các thông tin được đánh dấu.'); return; }

            const fd = new FormData();
            fd.append('name', name);
            fd.append('phone', phone);
            fd.append('email', email);
            fd.append('birth', birth);
            fd.append('cccd', cccd);
            fd.append('vehicle', $('fVehicle').value);
            fd.append('plate', $('fPlate').value.trim());
            if (newAvatar) fd.append('avatar', await (await fetch(newAvatar)).blob(), 'avatar.jpg');

            const btn = $('editForm').querySelector('.save-btn');
            btn.disabled = true;
            const r = await post("{{ route('profile.update') }}", fd);
            btn.disabled = false;

            if (r.ok) {
                profile = r.data.profile;
                render();
                closeAllModals();
                showToast('Đã cập nhật hồ sơ!', 'success');
            } else if (r.status === 422) {
                const map = { name: 'fName', phone: 'fPhone', email: 'fEmail', birth: 'fBirth', cccd: 'fCccd' };
                const errors = r.data.errors || {};
                Object.keys(errors).forEach(k => map[k] ? markInvalid(map[k], k, errors[k][0]) : showToast(errors[k][0]));
                showToast('Vui lòng kiểm tra lại các thông tin được đánh dấu.');
            } else {
                failToast(r);
            }
        });

        // ===== SAO CHÉP SỐ TÀI KHOẢN =====
        $('copyBank').addEventListener('click', async () => {
            const text = profile.bank.number;
            if (!text) { showToast('Chưa có số tài khoản.'); return; }

            try {
                await navigator.clipboard.writeText(text);
                showToast('Đã sao chép số tài khoản', 'success');
            } catch (e) {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.cssText = 'position:fixed;opacity:0';
                document.body.appendChild(ta);
                ta.select();
                let copied = false;
                try { copied = document.execCommand('copy'); } catch (_) { }
                ta.remove();
                showToast(copied ? 'Đã sao chép số tài khoản' : 'Không sao chép được. Hãy giữ vào số để chép thủ công.', copied ? 'success' : 'error');
            }
        });

        // ===== CÀI ỨNG DỤNG (PWA) =====
        let deferredPrompt = null;
        window.addEventListener('beforeinstallprompt', (e) => { e.preventDefault(); deferredPrompt = e; });
        window.addEventListener('appinstalled', () => { deferredPrompt = null; showToast('Đã cài ứng dụng!', 'success'); });

        $('btnInstall').addEventListener('click', async () => {
            const standalone = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone;
            if (standalone) { showToast('Ứng dụng đã được cài trên thiết bị này.', 'success'); return; }

            if (deferredPrompt) {
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                return;
            }

            const isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent);
            $('installSteps').innerHTML = isIOS
                ? '<li>Mở trang này bằng <b>Safari</b>.</li><li>Bấm nút <b>Chia sẻ</b> (ô vuông có mũi tên lên).</li><li>Chọn <b>Thêm vào MH chính</b> (Add to Home Screen).</li><li>Bấm <b>Thêm</b> để hoàn tất.</li>'
                : '<li>Bấm nút <b>⋮ Menu</b> của trình duyệt.</li><li>Chọn <b>Cài đặt ứng dụng</b> hoặc <b>Thêm vào màn hình chính</b>.</li><li>Xác nhận để hoàn tất.</li>';
            openModal('iosModal');
        });

        // ===== ĐỔI MẬT KHẨU (TODO: gọi API Laravel) =====
        $('btnPassword').addEventListener('click', () => {
            clearErrors();
            $('pwdForm').reset();
            openModal('pwdModal');
        });

        $('pwdForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            clearErrors();

            const oldPw = $('pOld').value, newPw = $('pNew').value, newPw2 = $('pNew2').value;
            let ok = true;

            if (!oldPw) { markInvalid('pOld', 'old', 'Nhập mật khẩu hiện tại.'); ok = false; }
            if (newPw.length < 8) { markInvalid('pNew', 'new', 'Mật khẩu mới tối thiểu 8 ký tự.'); ok = false; }
            else if (newPw === oldPw) { markInvalid('pNew', 'new', 'Mật khẩu mới phải khác mật khẩu cũ.'); ok = false; }
            if (newPw2 !== newPw) { markInvalid('pNew2', 'new2', 'Mật khẩu nhập lại không khớp.'); ok = false; }
            if (!ok) return;

            const r = await post("{{ route('profile.password') }}", {
                current_password: oldPw,
                password: newPw,
                password_confirmation: newPw2
            });

            if (r.ok) {
                closeAllModals();
                showToast('Đổi mật khẩu thành công!', 'success');
            } else if (r.status === 422) {
                const er = r.data.errors || {};
                if (er.current_password) markInvalid('pOld', 'old', er.current_password[0]);
                if (er.password) markInvalid('pNew', 'new', er.password[0]);
            } else {
                failToast(r);
            }
        });

        // ===== ĐĂNG XUẤT =====
        // Không xoá attendanceData để không mất dữ liệu chấm công.
        // TODO: dùng route logout thật của Laravel (form POST kèm @csrf).
        $('btnLogout').addEventListener('click', () => openModal('logoutModal'));
        $('confirmLogout').addEventListener('click', () => $('logoutForm').submit());
        @if ($forceChange)
            // Bắt buộc đổi mật khẩu: mở sẵn hộp đổi mật khẩu, không cho đóng
            $('pwdForm').reset();
            openModal('pwdModal');
            document.querySelectorAll('#pwdModal [data-close]').forEach(b => b.style.display = 'none');
            $('pwdModal').style.pointerEvents = 'none';
            $('pwdModal').querySelector('.modal').style.pointerEvents = 'auto';
        @endif
        render();
    </script>
@endpush