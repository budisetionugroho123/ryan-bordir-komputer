<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Prediksi Durasi Produksi Bordir – Random Forest')</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap"
    rel="stylesheet">
  <style>
    :root {
      --green-dark: #1a3a2a;
      --green-mid: #2d6a4f;
      --green-light: #52b788;
      --green-soft: #b7e4c7;
      --green-pale: #d8f3dc;
      --cream: #f8f4ef;
      --brown: #6b4226;
      --text: #1c2b22;
      --text-muted: #5a7a68;
      --white: #ffffff;
      --shadow: 0 4px 24px rgba(26, 58, 42, 0.12);
      --shadow-lg: 0 12px 48px rgba(26, 58, 42, 0.18);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--cream);
      color: var(--text);
      min-height: 100vh;
    }

    /* ─── SIDEBAR ─── */
    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      bottom: 0;
      width: 260px;
      background: var(--green-dark);
      display: flex;
      flex-direction: column;
      z-index: 100;
      overflow: hidden;
    }

    .sidebar::before {
      content: '';
      position: absolute;
      bottom: -80px;
      right: -80px;
      width: 220px;
      height: 220px;
      border-radius: 50%;
      background: rgba(82, 183, 136, 0.08);
    }

    .sidebar-logo {
      padding: 32px 24px 24px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .sidebar-logo .brand {
      font-family: 'DM Serif Display', serif;
      font-size: 20px;
      color: var(--green-soft);
      line-height: 1.2;
    }

    .sidebar-logo .sub {
      font-size: 11px;
      color: rgba(255, 255, 255, 0.4);
      margin-top: 4px;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .nav-section {
      padding: 20px 16px 8px;
      font-size: 10px;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.3);
      font-weight: 600;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 20px;
      margin: 2px 8px;
      border-radius: 10px;
      cursor: pointer;
      color: rgba(255, 255, 255, 0.6);
      font-size: 14px;
      font-weight: 500;
      transition: all 0.2s;
      text-decoration: none;
    }

    .nav-item:hover {
      background: rgba(255, 255, 255, 0.06);
      color: var(--white);
    }

    .nav-item.active {
      background: var(--green-mid);
      color: var(--white);
      box-shadow: 0 4px 12px rgba(45, 106, 79, 0.4);
    }

    .nav-item .icon {
      width: 18px;
      text-align: center;
      font-size: 16px;
    }

    .sidebar-footer {
      margin-top: auto;
      padding: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    .user-card {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .avatar {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: var(--green-light);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      color: var(--green-dark);
      font-size: 14px;
    }

    .user-info .name {
      color: var(--white);
      font-size: 13px;
      font-weight: 600;
    }

    .user-info .role {
      color: rgba(255, 255, 255, 0.4);
      font-size: 11px;
    }

    /* ─── MAIN ─── */
    .main {
      margin-left: 260px;
      min-height: 100vh;
    }

    /* ─── TOPBAR ─── */
    .topbar {
      background: var(--white);
      padding: 16px 36px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid rgba(26, 58, 42, 0.06);
      position: sticky;
      top: 0;
      z-index: 50;
    }

    .page-title h1 {
      font-size: 20px;
      font-weight: 700;
      color: var(--green-dark);
    }

    .page-title p {
      font-size: 12px;
      color: var(--text-muted);
      margin-top: 2px;
    }

    .topbar-actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .badge-status {
      background: var(--green-pale);
      color: var(--green-mid);
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      border: 1px solid var(--green-soft);
    }

    /* ─── CONTENT ─── */
    .content {
      padding: 32px 36px;
    }

    /* ─── SECTION: PAGES ─── */
    .page {
      display: none;
    }

    .page.active {
      display: block;
    }

    /* ─── STATS STRIP ─── */
    .stats-strip {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 32px;
    }

    .stat-card {
      background: var(--white);
      border-radius: 16px;
      padding: 22px 24px;
      box-shadow: var(--shadow);
      position: relative;
      overflow: hidden;
    }

    .stat-card::after {
      content: '';
      position: absolute;
      top: -20px;
      right: -20px;
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: var(--green-pale);
      opacity: 0.6;
    }

    .stat-label {
      font-size: 12px;
      color: var(--text-muted);
      font-weight: 500;
      margin-bottom: 8px;
    }

    .stat-value {
      font-size: 28px;
      font-weight: 800;
      color: var(--green-dark);
    }

    .stat-sub {
      font-size: 12px;
      color: var(--green-light);
      margin-top: 4px;
      font-weight: 500;
    }

    .stat-icon {
      font-size: 22px;
      margin-bottom: 10px;
    }

    /* ─── TWO COL ─── */
    .two-col {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
    }

    .three-col {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 20px;
    }

    /* ─── CARD ─── */
    .card {
      background: var(--white);
      border-radius: 20px;
      padding: 28px;
      box-shadow: var(--shadow);
    }

    .card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 24px;
    }

    .card-title {
      font-size: 16px;
      font-weight: 700;
      color: var(--green-dark);
    }

    .card-sub {
      font-size: 12px;
      color: var(--text-muted);
      margin-top: 2px;
    }

    /* ─── FORM ─── */
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 7px;
    }

    .form-group.full {
      grid-column: 1/-1;
    }

    label {
      font-size: 13px;
      font-weight: 600;
      color: var(--green-dark);
    }

    input,
    select,
    textarea {
      border: 1.5px solid #d4e8dc;
      border-radius: 10px;
      padding: 11px 14px;
      font-size: 14px;
      font-family: inherit;
      color: var(--text);
      background: var(--cream);
      outline: none;
      transition: all 0.2s;
    }

    input:focus,
    select:focus,
    textarea:focus {
      border-color: var(--green-light);
      background: var(--white);
      box-shadow: 0 0 0 3px rgba(82, 183, 136, 0.15);
    }

    .hint {
      font-size: 11px;
      color: var(--text-muted);
    }

    /* ─── BUTTONS ─── */
    .btn {
      padding: 12px 24px;
      border-radius: 10px;
      border: none;
      cursor: pointer;
      font-family: inherit;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-primary {
      background: var(--green-mid);
      color: var(--white);
      box-shadow: 0 4px 14px rgba(45, 106, 79, 0.35);
    }

    .btn-primary:hover {
      background: var(--green-dark);
      transform: translateY(-1px);
      box-shadow: 0 6px 20px rgba(26, 58, 42, 0.3);
    }

    .btn-secondary {
      background: var(--green-pale);
      color: var(--green-dark);
      border: 1.5px solid var(--green-soft);
    }

    .btn-secondary:hover {
      background: var(--green-soft);
    }

    .btn-outline {
      background: transparent;
      color: var(--green-mid);
      border: 1.5px solid var(--green-light);
    }

    .btn-sm {
      padding: 8px 16px;
      font-size: 12px;
    }

    /* ─── RESULT BOX ─── */
    .result-box {
      background: linear-gradient(135deg, var(--green-dark) 0%, var(--green-mid) 100%);
      border-radius: 16px;
      padding: 28px;
      color: var(--white);
      text-align: center;
      display: none;
      animation: fadeIn 0.4s ease;
    }

    .result-box.show {
      display: block;
    }

    .result-box .result-label {
      font-size: 13px;
      opacity: 0.7;
      margin-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .result-box .result-value {
      font-family: 'DM Serif Display', serif;
      font-size: 52px;
      line-height: 1;
    }

    .result-box .result-unit {
      font-size: 18px;
      opacity: 0.8;
      margin-top: 4px;
    }

    .result-box .result-range {
      margin-top: 16px;
      font-size: 13px;
      opacity: 0.7;
      background: rgba(255, 255, 255, 0.1);
      display: inline-block;
      padding: 6px 16px;
      border-radius: 20px;
    }

    .confidence-bar {
      margin-top: 20px;
    }

    .conf-label {
      display: flex;
      justify-content: space-between;
      font-size: 12px;
      margin-bottom: 6px;
      opacity: 0.8;
    }

    .bar-track {
      background: rgba(255, 255, 255, 0.15);
      border-radius: 10px;
      height: 8px;
      overflow: hidden;
    }

    .bar-fill {
      height: 100%;
      border-radius: 10px;
      background: var(--green-soft);
      transition: width 1s ease;
    }

    /* ─── UTILITIES ─── */
    .text-center { text-align: center !important; }
    .text-right { text-align: right !important; }
    .font-bold { font-weight: 700 !important; }
    .text-green-dark { color: var(--green-dark) !important; }

    /* ─── TABLE ─── */
    .table-wrap {
      overflow-x: auto;
      margin-top: 10px;
    }

    table.dataTable, table {
      width: 100% !important;
      border-collapse: collapse !important;
      border-spacing: 0;
      margin-bottom: 0 !important;
    }

    th {
      text-align: left;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: var(--text-muted);
      padding: 14px 16px;
      border-bottom: 2px solid var(--green-pale);
      background: #fafaf9;
      white-space: nowrap;
    }

    /* Maintain header alignment for centered columns */
    th.text-center { text-align: center !important; }
    th.text-right { text-align: right !important; }

    td {
      padding: 12px 16px;
      font-size: 13px;
      border-bottom: 1px solid rgba(26, 58, 42, 0.05);
      vertical-align: middle;
      white-space: nowrap;
    }

    tr:last-child td {
      border-bottom: none;
    }

    tr:hover td {
      background: var(--green-pale);
      transition: background 0.2s;
    }

    /* Fixed DataTables misaligned header style */
    .dataTables_scrollHeadInner, .dataTables_scrollHeadInner table {
      width: 100% !important;
    }

    .tag {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 600;
    }

    .tag-green {
      background: var(--green-pale);
      color: var(--green-mid);
    }

    .tag-brown {
      background: #f5e6dc;
      color: var(--brown);
    }

    .tag-blue {
      background: #ddeeff;
      color: #1a4a7a;
    }

    /* ─── FLOWCHART ─── */
    .flow-wrap {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0;
    }

    .flow-node {
      background: var(--green-pale);
      border: 2px solid var(--green-soft);
      border-radius: 12px;
      padding: 12px 24px;
      font-size: 13px;
      font-weight: 600;
      color: var(--green-dark);
      text-align: center;
      min-width: 220px;
      position: relative;
    }

    .flow-node.oval {
      border-radius: 50px;
      background: var(--green-mid);
      color: var(--white);
      border-color: var(--green-mid);
    }

    .flow-node.diamond {
      transform: none;
      background: #fff9e6;
      border-color: #f0c040;
      color: #7a5000;
    }

    .flow-arrow {
      width: 2px;
      height: 24px;
      background: var(--green-light);
      position: relative;
    }

    .flow-arrow::after {
      content: '▼';
      position: absolute;
      bottom: -8px;
      left: 50%;
      transform: translateX(-50%);
      color: var(--green-light);
      font-size: 10px;
    }

    /* ─── CHART BAR ─── */
    .bar-chart {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .bar-row {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .bar-row-label {
      font-size: 12px;
      font-weight: 600;
      color: var(--text-muted);
      width: 80px;
      text-align: right;
      flex-shrink: 0;
    }

    .bar-row-track {
      flex: 1;
      background: var(--green-pale);
      border-radius: 6px;
      height: 28px;
      overflow: hidden;
      position: relative;
    }

    .bar-row-fill {
      height: 100%;
      border-radius: 6px;
      background: linear-gradient(90deg, var(--green-mid), var(--green-light));
      display: flex;
      align-items: center;
      padding-left: 10px;
      font-size: 11px;
      font-weight: 700;
      color: white;
      transition: width 1.2s ease;
    }

    /* ─── ALERT ─── */
    .alert {
      padding: 14px 18px;
      border-radius: 12px;
      font-size: 13px;
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-bottom: 20px;
    }

    .alert-info {
      background: #e8f4fd;
      border: 1px solid #b3d8f5;
      color: #1a4a7a;
    }

    .alert-success {
      background: var(--green-pale);
      border: 1px solid var(--green-soft);
      color: var(--green-dark);
    }

    /* ─── PROGRESS RING ─── */
    .metrics-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .metric-ring {
      text-align: center;
      padding: 20px;
      background: var(--cream);
      border-radius: 14px;
    }

    .ring-value {
      font-size: 26px;
      font-weight: 800;
      color: var(--green-mid);
    }

    .ring-label {
      font-size: 11px;
      color: var(--text-muted);
      margin-top: 4px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* ─── DIVIDER ─── */
    .section-gap {
      margin-bottom: 24px;
    }

    /* ─── ANIMATIONS ─── */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(8px);
      }

      to {
        opacity: 1;
        transform: none;
      }
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateX(-16px);
      }

      to {
        opacity: 1;
        transform: none;
      }
    }

    .card {
      animation: fadeIn 0.35s ease both;
    }

    /* ─── HAMBURGER BUTTON ─── */
    .hamburger {
      display: none;
      background: transparent;
      border: none;
      cursor: pointer;
      padding: 6px;
      border-radius: 8px;
      flex-direction: column;
      gap: 5px;
      transition: background 0.2s;
    }
    .hamburger:hover { background: var(--green-pale); }
    .hamburger span {
      display: block;
      width: 22px;
      height: 2px;
      border-radius: 2px;
      background: var(--green-dark);
      transition: all 0.3s;
    }

    /* ─── SIDEBAR OVERLAY (mobile) ─── */
    .sidebar-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.45);
      z-index: 99;
      opacity: 0;
      transition: opacity 0.3s;
    }
    .sidebar-overlay.open {
      display: block;
      opacity: 1;
    }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 900px) {
      /* Sidebar becomes off-canvas drawer */
      .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
        width: 260px;
        overflow-y: auto;
      }
      .sidebar.open {
        transform: translateX(0);
        box-shadow: 8px 0 32px rgba(0,0,0,0.25);
      }

      .main {
        margin-left: 0;
      }

      .topbar {
        padding: 14px 18px;
      }

      .hamburger {
        display: flex;
      }

      .stats-strip {
        grid-template-columns: 1fr 1fr;
      }

      .two-col,
      .three-col,
      .form-grid {
        grid-template-columns: 1fr;
      }

      .content {
        padding: 16px;
      }

      .badge-status {
        display: none;
      }
    }

    @media (max-width: 480px) {
      .stats-strip {
        grid-template-columns: 1fr;
      }
      .card {
        padding: 18px 14px;
      }
    }
  </style>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <style>
    /* ─── DATATABLE THEME OVERRIDES ─── */
    .dataTables_wrapper { font-size: 13px; }
    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
      border: 1.5px solid #d4e8dc;
      border-radius: 8px;
      padding: 6px 10px;
      font-size: 13px;
      font-family: inherit;
      background: var(--cream);
      color: var(--text);
      outline: none;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
      border-color: var(--green-light);
      box-shadow: 0 0 0 3px rgba(82,183,136,0.15);
    }
    .dataTables_wrapper .dataTables_info {
      font-size: 12px;
      color: var(--text-muted);
      padding-top: 12px;
    }
    .dataTables_wrapper .dataTables_paginate { padding-top: 12px; }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      border-radius: 8px !important;
      border: none !important;
      padding: 5px 12px !important;
      font-size: 13px !important;
      color: var(--green-mid) !important;
      background: transparent !important;
      cursor: pointer;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
      background: var(--green-mid) !important;
      color: var(--white) !important;
      box-shadow: 0 2px 8px rgba(45,106,79,0.3) !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
      background: var(--green-pale) !important;
      color: var(--green-dark) !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
      opacity: 0.4 !important;
      cursor: default !important;
    }
    .dataTables_processing {
      background: var(--white) !important;
      border: 1px solid var(--green-soft) !important;
      border-radius: 10px !important;
      color: var(--green-mid) !important;
      font-weight: 600 !important;
    }
  </style>
  <!-- jQuery & DataTables loaded in <head> to avoid $ is not defined errors -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  @stack('styles')
</head>

<body>
  <!-- OVERLAY (mobile) -->
  <div class="sidebar-overlay" id="sidebar-overlay" onclick="closeSidebar()"></div>

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="brand">Ryan Bordir<br>Komputer</div>
      <div class="sub">Production System</div>
    </div>
    <div class="nav-section">Menu</div>
    <a class="nav-item active" onclick="showPage('dashboard', this)"><span class="icon">🏠</span><span>Dashboard</span></a>
    <a class="nav-item" onclick="showPage('prediksi', this)"><span class="icon">🤖</span><span>Prediksi Durasi</span></a>
    <a class="nav-item" onclick="showPage('riwayat', this)"><span class="icon">📋</span><span>Riwayat Produksi</span></a>
    <a class="nav-item" onclick="showPage('alur', this)"><span class="icon">🔄</span><span>Alur Sistem</span></a>
    
    @if(Auth::check() && Auth::user()->role === 'admin')
    <a class="nav-item" onclick="showPage('model', this)"><span class="icon">📊</span><span>Model &amp; Evaluasi</span></a>
    <div class="nav-section">Pengaturan</div>
    <a class="nav-item" onclick="showPage('laporan', this)"><span class="icon">📄</span><span>Laporan</span></a>
    <a class="nav-item" onclick="showPage('operator', this)"><span class="icon">👥</span><span>Kelola Operator</span></a>
    @endif

    <div class="sidebar-footer">
      <div class="user-card">
        <div class="avatar">{{ substr(Auth::user()->name ?? 'U', 0, 1) }}</div>
        <div class="user-info">
          <div class="name">{{ Auth::user()->name ?? 'User' }}</div>
          <div class="role">{{ ucfirst(Auth::user()->role ?? 'Operator') }}</div>
        </div>
      </div>
      <form method="POST" action="{{ route('logout') }}" id="logout-form" style="margin-top: 16px;">
        @csrf
        <button type="button" onclick="confirmLogout()" style="background:transparent;border:none;color:rgba(255,255,255,0.6);cursor:pointer;font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;"><span class="icon">🚪</span> Logout</button>
      </form>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="main">
    <div class="topbar">
      <div style="display:flex;align-items:center;gap:14px;">
        <button class="hamburger" id="hamburger-btn" onclick="toggleSidebar()" aria-label="Toggle menu">
          <span></span><span></span><span></span>
        </button>
        <div class="page-title">
          <h1 id="page-heading">@yield('page_heading', 'Dashboard')</h1>
          <p id="page-sub">@yield('page_sub', 'Sistem Prediksi Durasi Produksi Bordir – Random Forest')</p>
        </div>
      </div>
      <div class="topbar-actions">
        <span class="badge-status">🟢 Model Aktif</span>
      </div>
    </div>

    <div class="content">
      @yield('content')
    </div>
  </div>

  <script>
    // ─── SIDEBAR MOBILE TOGGLE ───
    function toggleSidebar() {
      var sidebar  = document.getElementById('sidebar');
      var overlay  = document.getElementById('sidebar-overlay');
      var isOpen   = sidebar.classList.contains('open');
      if (isOpen) {
        closeSidebar();
      } else {
        sidebar.classList.add('open');
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
      }
    }
    function closeSidebar() {
      document.getElementById('sidebar').classList.remove('open');
      document.getElementById('sidebar-overlay').classList.remove('open');
      document.body.style.overflow = '';
    }
    // Close sidebar on ESC key
    document.addEventListener('keydown', function(e){
      if (e.key === 'Escape') closeSidebar();
    });

    // ─── NAVIGATION ───
    const headings = {
      dashboard: ['Dashboard', 'Ikhtisar sistem prediksi durasi produksi bordir'],
      prediksi: ['Prediksi Durasi Produksi', 'Masukkan parameter produksi untuk mendapatkan estimasi durasi'],
      riwayat: ['Riwayat Produksi', 'Data historis produksi bordir'],
      model: ['Model & Evaluasi', 'Konfigurasi dan performa model Random Forest'],
      alur: ['Alur Sistem', 'Diagram alur sistem berjalan dan sistem usulan'],
      laporan: ['Laporan', 'Cetak dan unduh laporan produksi'],
      operator: ['Kelola Operator', 'Manajemen akun operator produksi']
    };

    function showPage(id, el) {
      document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
      document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
      const activePage = document.getElementById('page-' + id);
      if (activePage) activePage.classList.add('active');
      if (el) el.classList.add('active');
      if (document.getElementById('page-heading') && headings[id]) {
        document.getElementById('page-heading').textContent = headings[id][0];
        document.getElementById('page-sub').textContent = headings[id][1];
      }
      
      // Fix DataTables header misalignment when scaling/switching pages
      setTimeout(() => {
        if ($.fn.DataTable.isDataTable('.dataTable')) {
          $('.dataTable').DataTable().columns.adjust();
        }
      }, 50);

      // Auto-close sidebar on mobile after navigation
      if (window.innerWidth <= 900) closeSidebar();
    }

    function confirmLogout() {
      Swal.fire({
        icon: 'question',
        title: 'Keluar dari Sistem?',
        text: 'Sesi Anda akan diakhiri dan Anda akan diarahkan ke halaman login.',
        showCancelButton: true,
        confirmButtonColor: '#991b1b',
        cancelButtonColor: '#2d6a4f',
        confirmButtonText: '🚪 Ya, Logout',
        cancelButtonText: 'Batal',
        reverseButtons: true,
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('logout-form').submit();
        }
      });
    }
  </script>
  @stack('scripts')
</body>

</html>
