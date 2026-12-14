<header id="header" class="fixed-top d-flex align-items-center">
    <div class="container-fluid px-3 px-lg-5">
      <div class="header-container d-flex align-items-center justify-content-between">
        <div class="logo">
          <h1 class="d-flex align-items-center">
            <img src="assets/img/logo-stt.png" alt="logo" style="height:50px; margin-right:10px;">
            <a href="/" style="text-decoration: none;">
              <span style="font-size: 13px; display: block; line-height: 1.3; color: #1a3a6b;">Penerimaan Mahasiswa Baru</span>
              <span style="font-size: 17px; display: block; line-height: 1.3; font-weight: bold; color: #1a3a6b;">Sekolah Tinggi Teknik Pati</span>
            </a>
          </h1>
        </div>

        <nav id="navbar" class="navbar ms-auto">
          <ul>
            <li><a class="nav-link scrollto" href="/">Beranda</a></li>
            <li><a class="nav-link scrollto" href="/program-studi">Program Studi</a></li>

            <!-- Dropdown Informasi -->
            <li class="dropdown-custom">
              <a class="nav-link scrollto" href="#" style="cursor: pointer;">
                Informasi <i class="bi bi-chevron-down"></i>
              </a>
              <ul class="submenu">
                <li><a href="/alur-pendaftaran">Alur Pendaftaran</a></li>
                <li><a href="/biaya-kuliah">Biaya Kuliah</a></li>
                <li><a href="/beasiswa">Beasiswa</a></li>
                <li><a href="/pemberkasan">Pemberkasan</a></li>
              </ul>
            </li>

            <!-- Tombol Daftar -->
            <li>
              <a class="getstarted scrollto" href="/daftar-akun">Daftar</a>
            </li>
            <!-- Tombol Login -->
            <li>
              <a class="getstarted scrollto btn-login-kuning" href="/login-pendaftar">Login</a>
            </li>
          </ul>
          <i class="bi bi-list mobile-nav-toggle"></i>
        </nav><!-- .navbar -->

      </div><!-- End Header Container -->
    </div>
  </header>

  <style>
    /* ============================================================
       NAVBAR PMB STT PATI
       ============================================================ */

    /* --- Bar putih full-width --- */
    #header {
      top: 0 !important;
      left: 0;
      right: 0;
      width: 100%;
      padding: 0;
      background: #ffffff !important;
      box-shadow: 0 2px 12px rgba(26, 58, 107, 0.10);
    }

    #header.header-scrolled {
      top: 0 !important;
      background: #ffffff !important;
      box-shadow: 0 2px 15px rgba(26, 58, 107, 0.16);
    }

    #header .container-fluid {
      padding-left: 40px !important;
      padding-right: 40px !important;
    }

    #header .header-container {
      width: 100%;
      background: transparent !important;
      box-shadow: none;
      padding: 0;
      display: flex;
      align-items: center;
      justify-content: space-between !important;
    }

    /* --- Logo --- */
    #header .logo {
      background: transparent !important;
      padding: 16px 0 12px 0;
      overflow: visible;
      flex-shrink: 0;
    }

    #header .logo h1 {
      margin: 0;
      font-size: 26px;
      line-height: 1;
      font-weight: 700;
    }

    #header .logo h1 img {
      display: block;
      max-height: 50px;
    }

    #header .logo h1 a span {
      white-space: nowrap;
    }

    /* --- Menu utama --- */
    #header .navbar {
      padding: 0;
      display: flex;
      align-items: center;
    }

    #header .navbar > ul {
      display: flex;
      align-items: center;
      margin: 0;
      padding: 0;
      list-style: none;
    }

    #header .navbar > ul > li {
      position: relative;
      margin-left: 30px;          /* JARAK SERAGAM antar menu */
    }

    /* Menu pertama tidak perlu margin kiri */
    #header .navbar > ul > li:first-child {
      margin-left: 0;
    }

    #header .navbar a,
    #header .navbar a:focus {
      display: inline-flex;
      align-items: center;
      padding: 10px 0;            /* jarak antar menu pakai margin li */
      color: #1a3a6b !important;
      font-family: "Poppins", sans-serif;
      font-size: 13px;
      font-weight: 600;
      text-transform: uppercase;
      text-decoration: none;
      white-space: nowrap;
      transition: color 0.3s ease;
    }

    #header .navbar a i {
      font-size: 12px;
      line-height: 0;
      margin-left: 5px;
    }

    #header .navbar > ul > li > a:hover,
    #header .navbar > ul > li > a.active,
    #header .navbar .dropdown-custom:hover > a {
      color: #f4b400 !important;
    }

    /* --- Tombol DAFTAR (navy, hover kuning) --- */
    #header .navbar .getstarted,
    #header .navbar .getstarted:focus {
      background: #1a3a6b !important;
      color: #ffffff !important;
      padding: 10px 25px !important;
      margin: 0;
      border-radius: 50px;
      box-shadow: 0 4px 12px rgba(26, 58, 107, 0.25);
    }

    #header .navbar .getstarted:hover,
    #header .navbar .getstarted:focus:hover {
      background: #f4b400 !important;
      color: #1a3a6b !important;
    }

    /* --- Tombol LOGIN (kuning, hover/klik jadi navy) --- */
    #header .navbar .getstarted.btn-login-kuning,
    #header .navbar .getstarted.btn-login-kuning:focus {
      background: #f4b400 !important;
      color: #1a3a6b !important;
      box-shadow: 0 4px 12px rgba(244, 180, 0, 0.30);
    }

    /* Saat hover (desktop) */
    #header .navbar .getstarted.btn-login-kuning:hover,
    #header .navbar .getstarted.btn-login-kuning:focus:hover {
      background: #1a3a6b !important;
      color: #ffffff !important;
    }

    /* Saat di-klik / active (efek ditekan) */
    #header .navbar .getstarted.btn-login-kuning:active,
    #header .navbar .getstarted.btn-login-kuning.active {
      background: #1a3a6b !important;
      color: #ffffff !important;
      box-shadow: 0 2px 6px rgba(26, 58, 107, 0.30);
      transform: translateY(1px);
    }

    /* --- Dropdown Informasi --- */
    #header .navbar .dropdown-custom > .submenu {
      position: absolute;
      top: 100%;
      left: 0;
      min-width: 210px;
      display: block;
      margin: 6px 0 0 0;
      padding: 8px 0;
      list-style: none;
      background: #ffffff;
      border-radius: 10px;
      border-top: 3px solid #f4b400;
      box-shadow: 0 12px 30px rgba(26, 58, 107, 0.15);
      opacity: 0;
      visibility: hidden;
      transform: translateY(10px);
      transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s ease;
      z-index: 99;
    }

    #header .navbar .dropdown-custom:hover > .submenu,
    #header .navbar .dropdown-custom:focus-within > .submenu {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    #header .navbar .dropdown-custom > .submenu li {
      width: 100%;
      margin-left: 0;              /* reset margin li submenu */
    }

    #header .navbar .dropdown-custom > .submenu a,
    #header .navbar .dropdown-custom > .submenu a:focus {
      display: block;
      padding: 10px 20px;
      color: #1a3a6b !important;
      font-size: 13px;
      font-weight: 500;
      text-transform: none;
    }

    #header .navbar .dropdown-custom > .submenu a:hover {
      background: #f6f8fc;
      color: #f4b400 !important;
    }

    /* --- Tombol hamburger (mobile) --- */
    #header .mobile-nav-toggle {
      color: #1a3a6b;
      font-size: 28px;
    }

    /* ============================================================
       Mobile
       ============================================================ */
    @media (max-width: 991px) {
      #header .container-fluid {
        padding-left: 20px !important;
        padding-right: 20px !important;
      }

      #header,
      #header.header-scrolled {
        background: #ffffff !important;
      }

      #header .header-container {
        background: #ffffff !important;
      }

      #header .logo {
        padding: 10px 0;
      }

      #header .logo h1 {
        font-size: 20px;
      }

      #header .logo h1 img {
        max-height: 42px;
      }

      #header .navbar-mobile {
        background: rgba(26, 58, 107, 0.97);
      }

      #header .navbar-mobile .mobile-nav-toggle {
        color: #ffffff;
      }

      #header .navbar-mobile ul {
        display: block;
        background: #ffffff;
        border-radius: 10px;
      }

      #header .navbar-mobile ul li {
        padding: 0 10px;
        margin-left: 0;            /* reset margin di mobile */
      }

      #header .navbar-mobile a,
      #header .navbar-mobile a:focus {
        display: flex;
        padding: 12px 10px;
      }

      /* Dropdown Informasi di mode mobile tampil statis */
      #header .navbar-mobile .dropdown-custom > .submenu {
        position: static;
        min-width: 0;
        opacity: 1;
        visibility: visible;
        transform: none;
        margin: 0 0 8px 0;
        box-shadow: none;
        border-top: 0;
        border-left: 3px solid #f4b400;
        border-radius: 0 8px 8px 0;
        background: #f6f8fc;
      }

      #header .navbar-mobile .dropdown-custom > .submenu a,
      #header .navbar-mobile .dropdown-custom > .submenu a:focus {
        padding: 9px 18px;
      }

      #header .navbar-mobile .getstarted,
      #header .navbar-mobile .getstarted:focus {
        display: inline-flex;
        margin: 10px 10px 10px 0;
      }

      /* Pastikan tombol Login kuning tetap terlihat di mobile */
      #header .navbar-mobile .getstarted.btn-login-kuning {
        background: #f4b400 !important;
        color: #1a3a6b !important;
      }
    }
  </style>