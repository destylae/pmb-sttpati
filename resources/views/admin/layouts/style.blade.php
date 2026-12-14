  <!-- Custom fonts for this template-->
  <link href="{{ url('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
  <link
    href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800&display=swap"
    rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="{{ url('sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">

  <!-- ============================================================
       TEMA ADMIN PMB STT PATI
       Biru dongker #1a3a6b (utama) + Emas #f4b400 (aksen)
       Gaya: elegan, simpel, mudah dipahami
       ============================================================ -->
  <style>
      :root {
          --stt-biru: #1a3a6b;
          --stt-biru-terang: #2c5282;
          --stt-emas: #f4b400;
          --stt-emas-lembut: #fff8e1;
          --stt-abu-bg: #f6f8fb;
          --stt-abu-garis: #e6ebf2;
          --stt-teks: #2f3b4c;
          --stt-teks-lembut: #7b8a9e;
          --stt-hijau: #1cc88a;
          --stt-merah: #e74a3b;
      }

      body {
          font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
          background: var(--stt-abu-bg);
          color: var(--stt-teks);
      }

      /* ---------- SIDEBAR ---------- */
      .sidebar {
          background: linear-gradient(180deg, var(--stt-biru) 0%, #142d52 100%);
      }

      .sidebar-dark .sidebar-brand {
          color: #ffffff;
          height: auto;
          padding: 22px 16px;
          border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      }

      .sidebar-dark .sidebar-brand-icon i {
          color: var(--stt-emas);
      }

      .sidebar-dark .sidebar-brand-text {
          font-weight: 800;
          letter-spacing: 0.6px;
          font-size: 15px;
      }

      .sidebar-dark .nav-item .nav-link {
          color: rgba(255, 255, 255, 0.72);
          font-size: 13.5px;
          font-weight: 500;
          padding: 11px 16px;
          border-left: 3px solid transparent;
          transition: all 0.25s ease;
      }

      .sidebar-dark .nav-item .nav-link:hover {
          color: #ffffff;
          background: rgba(255, 255, 255, 0.06);
          border-left-color: var(--stt-emas);
      }

      .sidebar-dark .nav-item.active .nav-link,
      .sidebar-dark .nav-item .nav-link.active {
          color: #ffffff;
          background: rgba(244, 180, 0, 0.12);
          border-left-color: var(--stt-emas);
      }

      .sidebar-dark .nav-item .nav-link i {
          color: rgba(244, 180, 0, 0.85);
          font-size: 14px;
      }

      .sidebar-dark .nav-item.active .nav-link i {
          color: var(--stt-emas);
      }

      .sidebar hr.sidebar-divider {
          border-top: 1px solid rgba(255, 255, 255, 0.08);
          margin: 10px 16px;
      }

      .sidebar-dark .sidebar-heading {
          color: rgba(244, 180, 0, 0.65);
          font-size: 10.5px;
          font-weight: 700;
          letter-spacing: 1.2px;
          text-transform: uppercase;
          padding: 6px 16px;
      }

      .sidebar .collapse-inner {
          background: #142d52;
          border-radius: 8px;
          box-shadow: none;
      }

      .sidebar .collapse-header {
          color: rgba(244, 180, 0, 0.6);
          font-size: 10px;
          letter-spacing: 0.8px;
          text-transform: uppercase;
      }

      .sidebar .collapse-item {
          color: rgba(255, 255, 255, 0.72);
          font-size: 13px;
          border-radius: 6px;
          padding: 8px 12px;
          margin: 2px 8px;
          transition: all 0.2s ease;
      }

      .sidebar .collapse-item:hover,
      .sidebar .collapse-item.active {
          background: rgba(244, 180, 0, 0.15);
          color: #ffffff;
      }

      #sidebarToggle::after {
          color: rgba(244, 180, 0, 0.8);
      }

      /* ---------- TOPBAR ---------- */
      .topbar {
          min-height: 62px;
          background: #ffffff !important;
          box-shadow: 0 2px 12px rgba(26, 58, 107, 0.07);
      }

      .topbar .nav-link {
          color: var(--stt-teks);
      }

      .topbar .img-profile {
          border: 2px solid var(--stt-emas);
      }

      /* ---------- KARTU ---------- */
      .card {
          border: none;
          border-radius: 12px;
          box-shadow: 0 3px 16px rgba(26, 58, 107, 0.07);
          transition: box-shadow 0.25s ease, transform 0.25s ease;
      }

      .card:hover {
          box-shadow: 0 8px 26px rgba(26, 58, 107, 0.11);
      }

      .card-header {
          background: #ffffff;
          border-bottom: 1px solid var(--stt-abu-garis);
          border-radius: 12px 12px 0 0 !important;
      }

      .card-header h6 {
          letter-spacing: 0.2px;
          font-weight: 700;
      }

      /* Kartu statistik: kolom kiri sebagai garis aksen, BUKAN blok warna penuh */
      .border-left-primary {
          border-left: 4px solid var(--stt-biru) !important;
      }
      .border-left-info {
          border-left: 4px solid #4e73df !important;
      }
      .border-left-success {
          border-left: 4px solid var(--stt-hijau) !important;
      }
      .border-left-warning {
          border-left: 4px solid var(--stt-emas) !important;
      }
      .border-left-danger {
          border-left: 4px solid var(--stt-merah) !important;
      }

      .text-primary {
          color: var(--stt-biru) !important;
      }
      .text-warning {
          color: #c99700 !important;
      }

      /* Ikon kartu statistik dibuat lembut, tidak mencolok */
      .card .fa-2x {
          opacity: 0.22;
      }

      /* ---------- TABEL ---------- */
      .table {
          color: var(--stt-teks);
          font-size: 13.5px;
      }

      .table thead th {
          background: var(--stt-biru);
          color: #ffffff;
          border-color: var(--stt-biru);
          font-size: 12.5px;
          font-weight: 600;
          letter-spacing: 0.3px;
          text-transform: uppercase;
          vertical-align: middle;
          white-space: nowrap;
      }

      .table tbody td {
          border-color: var(--stt-abu-garis);
          vertical-align: middle;
      }

      .table tbody tr:hover {
          background: #f8fafd;
      }

      .table-bordered {
          border-color: var(--stt-abu-garis);
      }

      .table-bordered th,
      .table-bordered td {
          border-color: var(--stt-abu-garis);
      }

      .table-striped tbody tr:nth-of-type(odd) {
          background-color: #fbfcfe;
      }

      /* ---------- TOMBOL ---------- */
      .btn-primary {
          background: var(--stt-biru);
          border-color: var(--stt-biru);
          font-weight: 600;
          border-radius: 8px;
      }

      .btn-primary:hover,
      .btn-primary:focus {
          background: var(--stt-biru-terang);
          border-color: var(--stt-biru-terang);
      }

      .btn-warning {
          background: var(--stt-emas);
          border-color: var(--stt-emas);
          color: var(--stt-biru);
          font-weight: 600;
          border-radius: 8px;
      }

      .btn-warning:hover {
          background: #e0a800;
          border-color: #e0a800;
          color: var(--stt-biru);
      }

      .btn-info {
          background: var(--stt-biru-terang);
          border-color: var(--stt-biru-terang);
          font-weight: 600;
          border-radius: 8px;
      }

      .btn-info:hover {
          background: var(--stt-biru);
          border-color: var(--stt-biru);
      }

      .btn {
          border-radius: 8px;
      }

      .btn-sm {
          border-radius: 6px;
          font-size: 12.5px;
      }

      /* ---------- BADGE STATUS ---------- */
      .badge {
          font-weight: 600;
          font-size: 11.5px;
          padding: 5px 10px;
          border-radius: 6px;
          letter-spacing: 0.2px;
      }

      span.btn.btn-sm {
          pointer-events: none;
          cursor: default;
      }

      .btn-info.btn-sm,
      span.btn-info.btn-sm {
          background: rgba(28, 200, 138, 0.12) !important;
          color: #0f9b6c !important;
          border: 1px solid rgba(28, 200, 138, 0.35) !important;
      }

      .btn-danger.btn-sm,
      span.btn-danger.btn-sm {
          background: rgba(231, 74, 59, 0.10) !important;
          color: #c53030 !important;
          border: 1px solid rgba(231, 74, 59, 0.30) !important;
      }

      .btn-warning.btn-sm,
      span.btn-warning.btn-sm {
          background: rgba(244, 180, 0, 0.15) !important;
          color: #a97c00 !important;
          border: 1px solid rgba(244, 180, 0, 0.45) !important;
      }

      /* ---------- JUDUL HALAMAN ---------- */
      .container-fluid h1.h3 {
          color: var(--stt-biru);
          font-weight: 700;
          font-size: 1.45rem;
      }

      /* ---------- ALERT ---------- */
      .alert {
          border-radius: 10px;
          border: 1px solid transparent;
          font-size: 13.5px;
      }

      .alert-light,
      .alert-light.border {
          background: #ffffff;
          border-color: var(--stt-abu-garis) !important;
          color: var(--stt-teks);
      }

      .alert-warning {
          background: var(--stt-emas-lembut);
          border-color: #ffe9a8;
          color: #8a6400;
      }

      /* ---------- FORM ---------- */
      .form-control {
          border-radius: 8px;
          border: 1.5px solid var(--stt-abu-garis);
          font-size: 13.5px;
          padding: 9px 12px;
          color: var(--stt-teks);
      }

      .form-control:focus {
          border-color: var(--stt-emas);
          box-shadow: 0 0 0 3px rgba(244, 180, 0, 0.15);
      }

      .form-label {
          font-size: 13px;
          font-weight: 600;
          color: var(--stt-biru);
      }

      /* ---------- FOOTER ---------- */
      .footer-bawah {
          background: #ffffff;
          border-top: 1px solid var(--stt-abu-garis);
          color: var(--stt-teks-lembut);
          font-size: 13px;
          padding: 18px 0;
      }

      /* ---------- SCROLL TO TOP ---------- */
      .scroll-to-top {
          background: var(--stt-biru);
          border-radius: 10px;
      }

      .scroll-to-top:hover {
          background: var(--stt-emas);
          color: var(--stt-biru);
      }

      /* ---------- DATATABLES ---------- */
      .dataTables_wrapper .dataTables_filter input {
          border-radius: 8px;
          border: 1.5px solid var(--stt-abu-garis);
          padding: 6px 12px;
          font-size: 13px;
      }

      .dataTables_wrapper .dataTables_filter input:focus {
          border-color: var(--stt-emas);
          outline: none;
          box-shadow: 0 0 0 3px rgba(244, 180, 0, 0.15);
      }

      .page-item.active .page-link {
          background: var(--stt-biru);
          border-color: var(--stt-biru);
      }

      .page-link {
          color: var(--stt-biru);
          border-radius: 6px;
          margin: 0 2px;
      }

      .page-link:hover {
          color: var(--stt-biru);
          background: #eef3fb;
      }
  </style>
