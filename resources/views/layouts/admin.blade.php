<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <style>
        /* ================= RESET ================= */
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
        }

        /* ================= NAVBAR ================= */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: #3A5F50;
            color: white;
            padding: 0 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-logo {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            object-fit: cover;
        }

        .navbar .title {
            font-size: 22px;
            font-weight: bold;
        }

        .navbar .logout {
            background: #dc2626;
            color: #fff !important;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            transition: background 0.2s ease;
        }

        /* HOVER */
        .navbar .logout:hover {
            background: #b91c1c;
            color: #fff !important;
            text-decoration: none;
        }

        /* VISITED (INI BIANG KELADI) */
        .navbar .logout:visited {
            color: #fff !important;
        }

        /* ACTIVE / FOCUS */
        .navbar .logout:active,
        .navbar .logout:focus {
            color: #fff !important;
            outline: none;
        }


        /* ================= SIDEBAR ================= */
        .sidebar {
            position: fixed;
            top: 80px;
            left: 0;
            width: 220px;
            height: calc(100vh - 80px);
            background: #22493e;
            color: white;
            padding: 20px;
            overflow-y: auto;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 5px;
            font-size: 16px;
        }

        .sidebar a:hover {
            background: #3A5F50;
        }

        /* ================= CONTENT ================= */
        .content {
            margin-left: 220px;
            padding: 30px;
            padding-top: 120px;
            width: calc(100% - 220px);
            min-height: 100vh;
        }

        /* ================= CARD ================= */
        .card,
        .form-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
        }

        .form-card {
            max-width: 100%;
        }

        /* ================= ACTION BUTTON ================= */
        .action {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: nowrap;
        }

        .action form {
            margin: 0;
        }

        .action .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 36px;
            padding: 0 14px;
            font-size: 13px;
            line-height: 1;
        }


        /* ================= BUTTON ================= */
        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn-add {
            background: #16a34a;
            color: white;
        }

        .btn-edit {
            background: #2563eb;
            color: white;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        .btn-back {
            background: #6b7280;
            color: white;
        }

        /* ================= FORM ================= */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .form-action {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        /* ================= TABLE ================= */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
        }

        .table th {
            background: #e5e7eb;
            padding: 12px;
            text-align: left;
        }

        .table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        /* ================= LAYOUT TAMBAH PERSEWAAN ================= */
        .sewa-layout {
            display: flex;
            gap: 25px;
            align-items: flex-start;
        }

        .sewa-left {
            flex: 2;
        }

        .sewa-right {
            flex: 1;
        }

        /* ================= PAYMENT PANEL ================= */
        .payment-wrapper {
            background: #ededed;
            padding: 20px;
            border-radius: 18px;
            position: sticky;
            top: 120px;
        }

        .payment-title {
            text-align: center;
            margin-bottom: 15px;
            font-size: 22px;
        }

        .payment-box {
            background: #00e284ef;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .payment-list {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .payment-total {
            font-size: 18px;
            font-weight: bold;
        }

        .payment-method select {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 3px solid black;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .payment-badge {
            background: #00e284ef;
            padding: 10px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .payment-tunai input {
            width: 100%;
            padding: 10px;
            border-radius: 12px;
            border: none;
            margin-bottom: 10px;
        }

        .payment-kembali {
            font-size: 18px;
            font-weight: bold;
        }

        .payment-qris,
        .payment-note {
            background: #00e284ef;
            padding: 12px;
            border-radius: 12px;
            text-align: center;
            font-size: 14px;
            margin-bottom: 10px;
        }

        /* ================= QRIS IMAGE ================= */
        .payment-qris-img {
            text-align: center;
            margin-bottom: 10px;
        }

        .payment-qris-img img {
            width: 100%;
            max-width: 220px;
            border-radius: 12px;
            border: 2px solid #000;
            background: #fff;
        }


        /* ================= FOOTER ================= */
        .footer {
            margin-top: 40px;
            padding: 15px;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            background: #f9fafb;
        }

        .btn:disabled {
            background: #9ca3af !important;
            cursor: not-allowed;
            opacity: 0.7;
        }

        /* ================= STRUK CARD ================= */
        .struk-wrapper {
            position: sticky;
            top: 100px;
        }

        .struk-card {
            background: #ffffff;
            border: 1px dashed #999;
            border-radius: 10px;
            padding: 20px;
            max-width: 360px;
            font-size: 14px;
        }

        .struk-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .struk-info div {
            margin-bottom: 4px;
        }

        .struk-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .struk-table th,
        .struk-table td {
            padding: 6px 0;
            border-bottom: 1px dashed #ccc;
        }

        .struk-total {
            margin-top: 10px;
            font-weight: bold;
        }

        .struk-badge {
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 12px;
        }

        .struk-badge.lunas {
            background: #16a34a;
            color: white;
        }

        .struk-badge.belum {
            background: #dc2626;
            color: white;
        }

        .struk-badge.menunggu {
            background: #facc15;
            color: black;
        }

        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }

        .modal-content {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            width: 360px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .3);
        }

        .modal-action {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        /* ================= CETAK THERMAL ================= */
        @media print {

            body {
                background: white;
                margin: 0;
                padding: 0;
                font-family: Arial, Helvetica, sans-serif;
            }

            /* SEMBUNYIKAN UI ADMIN */
            .navbar,
            .sidebar,
            .content,
            .btn,
            footer {
                display: none !important;
            }

            /* AREA STRUK */
            #printArea {
                display: block !important;
            }

            /* ===== STRUK 58MM ===== */
            .struk-58mm {
                width: 58mm;
                padding: 5mm;
                font-size: 11px;
            }

            /* ===== STRUK 80MM ===== */
            .struk-80mm {
                width: 80mm;
                padding: 6mm;
                font-size: 12px;
            }

            .struk-title {
                text-align: center;
                font-weight: bold;
                font-size: 14px;
                margin-bottom: 5px;
            }

            .struk-subtitle {
                text-align: center;
                font-size: 11px;
                margin-bottom: 8px;
            }

            .struk-line {
                border-top: 1px dashed #000;
                margin: 6px 0;
            }

            .struk-table {
                width: 100%;
                border-collapse: collapse;
            }

            .struk-table td {
                padding: 2px 0;
                vertical-align: top;
            }

            .text-right {
                text-align: right;
            }

            .text-center {
                text-align: center;
            }

            .bold {
                font-weight: bold;
            }
        }

        /* ================= PREVIEW IMAGE BARANG ================= */
        .preview-img {
            margin-top: 10px;
        }

        .img-preview {
            width: 180px;
            /* ukuran PAS */
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            border: 1px solid #ddd;
            object-fit: cover;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .modal-box {
            background: white;
            width: 420px;
            max-height: 80vh;
            overflow-y: auto;
            padding: 20px;
            border-radius: 10px;
        }

        .unit-row {
            border-bottom: 1px solid #eee;
            padding: 8px 0;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="navbar-left">
            <img src="{{ asset('FIX 2.jpg') }}" class="navbar-logo">
            <span class="title">Duta Outdoor Collection</span>
        </div>
        <form method="POST" action="/admin/logout" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-danger logout">
                Logout
            </button>
        </form>

    </div>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="/admin/dashboard">Dashboard</a>
        <a href="/admin/kategori">Kategori</a>
        <a href="/admin/barang">Barang</a>
        <a href="/admin/persewaan">Persewaan</a>
        <a href="/admin/persewaan/riwayat">Riwayat Transaksi</a>
    </div>

    <!-- CONTENT -->
    <div class="content">
        @yield('content')

        <footer class="footer">
            © {{ date('Y') }} Duta Outdoor Collection
        </footer>
    </div>

    <!-- MODAL KONFIRMASI -->
    <div class="modal" id="confirmModal" style="display:none;">
        <div class="modal-content">
            <h3 id="modalTitle">Konfirmasi</h3>
            <p id="modalMessage">Apakah Anda yakin?</p>

            <div class="modal-action">
                <button class="btn btn-back" onclick="closeModal()">
                    Batal
                </button>
                <button class="btn btn-delete" onclick="submitConfirm()">
                    Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        let activeForm = null;

        function openConfirmModal(form, title, message) {
            activeForm = form;
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalMessage').innerText = message;
            document.getElementById('confirmModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('confirmModal').style.display = 'none';
            activeForm = null;
        }

        function submitConfirm() {
            if (activeForm) {
                activeForm.submit();
            }
        }
    </script>

</body>

</html>