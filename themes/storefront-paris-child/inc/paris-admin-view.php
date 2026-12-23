<?php defined('ABSPATH') || exit; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة تحكم مدير المتجر والأقسام | متجر باريس التجاري</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    :root {
      --paris-forest: #133e29;
      --paris-forest-dark: #0a2417;
      --paris-forest-light: #1b5338;
      --paris-gold: #c59b27;
      --paris-coral: #eb6b47;
      --paris-cream: #faf8f5;
      --paris-border: #e6e2d8;
      --paris-text: #242926;
      --paris-muted: #6b7570;
      --radius: 16px;
      --shadow: 0 4px 20px rgba(19, 62, 41, 0.08);
      --transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Cairo', Arial, sans-serif;
      background: #f4f6f4;
      color: var(--paris-text);
      line-height: 1.6;
      min-height: 100vh;
    }

    /* Top Nav */
    .admin-navbar {
      background: var(--paris-forest);
      color: #fff;
      padding: 14px 28px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 12px rgba(0,0,0,0.18);
    }
    .admin-brand {
      display: flex;
      align-items: center;
      gap: 12px;
      color: #fff;
      text-decoration: none;
    }
    .admin-brand-icon {
      width: 40px;
      height: 40px;
      background: #fff;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .admin-brand-title {
      font-size: 18px;
      font-weight: 800;
      color: #fff;
    }
    .admin-brand-sub {
      font-size: 11px;
      color: #c59b27;
      font-weight: 700;
    }

    .admin-user-pill {
      background: rgba(255, 255, 255, 0.12);
      padding: 6px 16px;
      border-radius: 50px;
      font-size: 13px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .admin-main {
      max-width: 1360px;
      margin: 25px auto 60px;
      padding: 0 20px;
    }

    /* Role Header Banner */
    .role-banner {
      background: linear-gradient(135deg, var(--paris-forest) 0%, #1a5137 100%);
      color: #fff;
      border-radius: var(--radius);
      padding: 24px 30px;
      margin-bottom: 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 8px 25px rgba(19, 62, 41, 0.2);
    }
    .role-info h2 { font-size: 1.6rem; font-weight: 800; margin-bottom: 4px; }
    .role-info p { color: #d4e0d9; font-size: 13.5px; margin: 0; }
    .role-chip {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.4);
      color: #fff;
      padding: 6px 16px;
      border-radius: 50px;
      font-size: 13px;
      font-weight: 700;
    }

    /* ===================== VIEW SWITCHER (Master Tabs) ===================== */
    .admin-view-switcher {
      display: flex;
      gap: 12px;
      background: #e8ece8;
      padding: 6px;
      border-radius: 50px;
      max-width: 920px;
      flex-wrap: wrap;
      margin: 0 auto 25px;
      box-shadow: inset 0 2px 6px rgba(0,0,0,0.06);
    }
    .view-switch-btn {
      flex: 1;
      padding: 12px 18px;
      white-space: nowrap;
      border: none;
      border-radius: 50px;
      font-family: inherit;
      font-size: 15px;
      font-weight: 800;
      color: var(--paris-muted);
      background: transparent;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: var(--transition);
    }
    .view-switch-btn:hover {
      color: var(--paris-forest);
      background: rgba(255, 255, 255, 0.6);
    }
    .view-switch-btn.active {
      background: var(--paris-forest) !important;
      color: #ffffff !important;
      box-shadow: 0 4px 15px rgba(19, 62, 41, 0.25);
    }
    .view-tab-badge {
      background: rgba(255, 255, 255, 0.25);
      font-size: 11.5px;
      padding: 2px 8px;
      border-radius: 50px;
    }
    .view-switch-btn:not(.active) .view-tab-badge {
      background: #ded7c8;
      color: var(--paris-forest);
    }

    /* Stats Grid */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 16px;
      margin-bottom: 24px;
    }
    .stat-card {
      background: #fff;
      padding: 18px 20px;
      border-radius: var(--radius);
      border: 1px solid var(--paris-border);
      box-shadow: var(--shadow);
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .stat-icon {
      width: 46px;
      height: 46px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      background: var(--paris-cream);
    }
    .stat-number {
      font-size: 1.6rem;
      font-weight: 900;
      color: var(--paris-forest);
      line-height: 1.2;
    }
    .stat-label {
      color: var(--paris-muted);
      font-size: 12.5px;
      font-weight: 700;
    }

    /* Toolbar */
    .toolbar-card {
      background: #fff;
      padding: 18px 24px;
      border-radius: var(--radius);
      border: 1px solid var(--paris-border);
      box-shadow: var(--shadow);
      margin-bottom: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 15px;
    }
    .toolbar-left, .toolbar-right {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .search-input {
      padding: 9px 16px;
      border: 1.5px solid var(--paris-border);
      border-radius: 50px;
      font-family: inherit;
      font-size: 13.5px;
      width: 240px;
      outline: none;
    }
    .search-input:focus { border-color: var(--paris-forest); }
    .filter-select {
      padding: 9px 14px;
      border: 1.5px solid var(--paris-border);
      border-radius: 50px;
      font-family: inherit;
      font-size: 13px;
      background: #fff;
      outline: none;
    }

    /* Table */
    .table-container {
      background: #fff;
      border-radius: var(--radius);
      border: 1px solid var(--paris-border);
      box-shadow: var(--shadow);
      overflow-x: auto;
    }
    .products-table {
      width: 100%;
      border-collapse: collapse;
      text-align: right;
      font-size: 13.5px;
    }
    .products-table th {
      background: #faf8f5;
      padding: 14px 18px;
      font-weight: 800;
      color: var(--paris-forest);
      border-bottom: 2px solid var(--paris-border);
    }
    .products-table td {
      padding: 14px 18px;
      border-bottom: 1px solid #f0ede6;
      vertical-align: middle;
    }
    .products-table tr:hover { background: #fdfcf9; }
    .table-thumb {
      width: 52px;
      height: 52px;
      object-fit: cover;
      border-radius: 10px;
      border: 1px solid #e0dbce;
    }

    /* ===================== ON-SCREEN UPLOAD STUDIO ===================== */
    .upload-studio-card {
      background: #ffffff;
      border-radius: var(--radius);
      border: 1.5px solid var(--paris-border);
      box-shadow: 0 10px 35px rgba(19, 62, 41, 0.08);
      padding: 36px 32px;
      margin-bottom: 30px;
    }
    .studio-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
      border-bottom: 2px solid #f4f1ea;
      padding-bottom: 18px;
    }
    .studio-title {
      font-size: 1.55rem;
      font-weight: 900;
      color: var(--paris-forest);
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .studio-subhead {
      font-size: 13.5px;
      color: var(--paris-muted);
      margin-top: 4px;
    }

    /* Department Selector Cards */
    .mall-cards-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      margin-bottom: 28px;
    }
    @media (max-width: 820px) {
      .mall-cards-grid { grid-template-columns: 1fr; }
    }
    .mall-select-box {
      border: 2px solid var(--paris-border);
      background: #fbf9f4;
      border-radius: 14px;
      padding: 18px 20px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 16px;
      transition: var(--transition);
      position: relative;
    }
    .mall-select-box:hover {
      border-color: var(--paris-forest);
      background: #fff;
      transform: translateY(-2px);
    }
    .mall-select-box.active {
      border-color: var(--paris-forest);
      background: #f0f7f2;
      box-shadow: 0 4px 15px rgba(19, 62, 41, 0.15);
    }
    .mall-box-icon {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .mall-box-title {
      font-size: 15px;
      font-weight: 800;
      color: var(--paris-forest);
      margin-bottom: 2px;
    }
    .mall-box-desc {
      font-size: 11.5px;
      color: var(--paris-muted);
    }

    /* Studio Form Layout */
    .studio-form-layout {
      display: grid;
      grid-template-columns: 1.5fr 1fr;
      gap: 30px;
    }
    @media (max-width: 991px) {
      .studio-form-layout { grid-template-columns: 1fr; }
    }

    .form-group { margin-bottom: 18px; }
    .form-group label {
      display: block;
      font-size: 13.5px;
      font-weight: 800;
      color: var(--paris-forest);
      margin-bottom: 6px;
    }
    .form-control {
      width: 100%;
      padding: 11px 14px;
      border: 1.5px solid var(--paris-border);
      border-radius: 10px;
      font-family: inherit;
      font-size: 14px;
      outline: none;
      background: #fff;
      transition: var(--transition);
    }
    .form-control:focus {
      border-color: var(--paris-forest);
      box-shadow: 0 0 0 3px rgba(19, 62, 41, 0.1);
    }
    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }
    .form-row-3 {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 12px;
    }

    /* Variations Pills */
    .variation-pill-group {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      margin-top: 6px;
    }
    .size-btn-pill, .color-btn-pill {
      background: #f4f1ea;
      border: 1.5px solid #ded7c8;
      color: var(--paris-forest);
      padding: 5px 12px;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 800;
      cursor: pointer;
      transition: var(--transition);
      user-select: none;
    }
    .size-btn-pill:hover, .color-btn-pill:hover {
      background: #fff;
      border-color: var(--paris-forest);
    }
    .size-btn-pill.selected, .color-btn-pill.selected {
      background: var(--paris-forest);
      color: #fff;
      border-color: var(--paris-forest);
    }

    /* ===================== IMAGE UPLOADER COMPONENT (Device + Studio + URL) ===================== */
    .image-uploader-box {
      border: 1.5px solid var(--paris-border);
      border-radius: 14px;
      background: #faf8f5;
      padding: 18px;
      margin-bottom: 20px;
    }
    .image-source-nav {
      display: flex;
      gap: 8px;
      margin-bottom: 16px;
      border-bottom: 1.5px solid #eae5db;
      padding-bottom: 10px;
    }
    .img-source-tab-btn {
      background: transparent;
      border: none;
      padding: 7px 14px;
      border-radius: 8px;
      font-family: inherit;
      font-size: 13px;
      font-weight: 800;
      color: var(--paris-muted);
      cursor: pointer;
      transition: var(--transition);
    }
    .img-source-tab-btn:hover { color: var(--paris-forest); background: #eee; }
    .img-source-tab-btn.active {
      background: var(--paris-forest);
      color: #fff;
    }

    /* Dropzone */
    .device-dropzone {
      border: 2px dashed #b5a995;
      background: #fff;
      border-radius: 12px;
      padding: 24px 20px;
      text-align: center;
      cursor: pointer;
      transition: var(--transition);
    }
    .device-dropzone:hover, .device-dropzone.dragover {
      border-color: var(--paris-forest);
      background: #f0f7f2;
    }
    .dropzone-icon { font-size: 36px; margin-bottom: 6px; }
    .dropzone-text { font-size: 14px; color: var(--paris-forest); margin-bottom: 4px; }
    .dropzone-hint { font-size: 11.5px; color: var(--paris-muted); }

    .upload-spinner-bar {
      margin-top: 10px;
      background: #e8f5e9;
      color: #2e7d32;
      padding: 10px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    /* Live Preview Column */
    .studio-preview-col {
      background: #faf8f5;
      border: 1.5px solid var(--paris-border);
      border-radius: 14px;
      padding: 24px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .preview-card-wrap {
      width: 100%;
      max-width: 320px;
      background: #fff;
      border-radius: 16px;
      border: 1.5px solid var(--paris-border);
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      margin-top: 15px;
    }
    .preview-card-img-box {
      width: 100%;
      height: 220px;
      background: #eee;
      position: relative;
      overflow: hidden;
    }
    .preview-card-img-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .preview-card-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      background: var(--paris-coral);
      color: #fff;
      font-size: 11px;
      font-weight: 900;
      padding: 3px 8px;
      border-radius: 50px;
    }
    .preview-card-dept {
      position: absolute;
      top: 10px;
      right: 10px;
      background: rgba(255,255,255,0.9);
      font-size: 11px;
      font-weight: 800;
      color: var(--paris-forest);
      padding: 3px 8px;
      border-radius: 50px;
    }
    .preview-card-body {
      padding: 16px;
    }
    .preview-card-title {
      font-size: 14px;
      font-weight: 800;
      color: var(--paris-forest);
      height: 38px;
      overflow: hidden;
      margin-bottom: 6px;
    }
    .preview-card-price-row {
      display: flex;
      align-items: baseline;
      gap: 8px;
      margin-top: 10px;
    }
    .preview-card-current-price {
      font-size: 18px;
      font-weight: 900;
      color: var(--paris-forest);
    }
    .preview-card-old-price {
      font-size: 12px;
      color: #888;
      text-decoration: line-through;
    }
    .preview-card-save {
      font-size: 11px;
      font-weight: 800;
      color: #107c41;
      background: #e8f5e9;
      padding: 1px 6px;
      border-radius: 4px;
    }

    /* Buttons */
    .admin-btn {
      padding: 10px 20px;
      border-radius: 50px;
      font-family: inherit;
      font-size: 13.5px;
      font-weight: 800;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      border: none;
      transition: var(--transition);
      text-decoration: none;
    }
    .admin-btn:hover { transform: translateY(-2px); }
    .admin-btn-primary {
      background: var(--paris-forest);
      color: #fff;
      box-shadow: 0 4px 15px rgba(19, 62, 41, 0.2);
    }
    .admin-btn-primary:hover { background: var(--paris-forest-light); }
    .admin-btn-gold {
      background: var(--paris-gold);
      color: #0a2417;
      font-weight: 900;
    }
    .admin-btn-gold:hover { background: #d4af37; }
    .admin-btn-outline {
      background: #fff;
      border: 1.5px solid var(--paris-border);
      color: var(--paris-forest);
    }
    .admin-btn-outline:hover { background: #fbf9f4; border-color: var(--paris-forest); }
    .admin-btn-danger {
      background: #fee2e2;
      color: #b91c1c;
    }
    .admin-btn-danger:hover { background: #fca5a5; }

    /* Modal Backdrop */
    .modal-backdrop {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.65);
      backdrop-filter: blur(5px);
      z-index: 100000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      box-sizing: border-box;
    }
    .modal-box {
      background: #fff;
      border-radius: var(--radius);
      width: 100%;
      max-width: 780px;
      max-height: 90vh;
      overflow-y: auto;
      padding: 28px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
      position: relative;
    }
    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1.5px solid #f0ede6;
      padding-bottom: 15px;
      margin-bottom: 20px;
    }
    .modal-title { font-size: 1.35rem; font-weight: 800; color: var(--paris-forest); display: flex; align-items: center; gap: 10px; }
    .modal-close { background: none; border: none; font-size: 24px; cursor: pointer; color: #888; }
    .modal-close:hover { color: #000; }

    /* Gallery Grid */
    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
      gap: 12px;
      max-height: 480px;
      overflow-y: auto;
      padding: 10px;
    }
    .gallery-item {
      border: 2px solid #ddd;
      border-radius: 10px;
      overflow: hidden;
      cursor: pointer;
      transition: var(--transition);
      position: relative;
    }
    .gallery-item:hover {
      border-color: var(--paris-forest);
      transform: scale(1.04);
    }
    .gallery-item img {
      width: 100%;
      height: 110px;
      object-fit: cover;
      display: block;
    }

    /* Toast */
    .admin-toast {
      position: fixed;
      bottom: 30px;
      left: 30px;
      background: var(--paris-forest);
      color: #fff;
      padding: 14px 24px;
      border-radius: 50px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.25);
      font-size: 14px;
      font-weight: 800;
      z-index: 1000000;
      display: none;
      align-items: center;
      gap: 10px;
      border: 1.5px solid var(--paris-gold);
    }
  </style>
</head>
<body>

  <!-- Top Navbar -->
  <header class="admin-navbar">
    <a href="/admin" class="admin-brand">
      <div class="admin-brand-icon">
        <svg viewBox="0 0 40 40" width="26" height="26" fill="none">
          <path d="M12 30V12C12 9.5 14 7.5 16.5 7.5C19 7.5 21 9.5 21 12V30" stroke="#c59b27" stroke-width="3.5" stroke-linecap="round"/>
          <path d="M21 17C21 14.5 23 12.5 25.5 12.5C28 12.5 30 14.5 30 17V30" stroke="#133e29" stroke-width="3.5" stroke-linecap="round"/>
        </svg>
      </div>
      <div>
        <div class="admin-brand-title">لوحة تحكم متجر باريس</div>
        <div class="admin-brand-sub" id="adminMallSubtext">الإدارة العامة لجميع الأقسام</div>
      </div>
    </a>

    <div style="display:flex; align-items:center; gap:12px;">
      <a href="/" target="_blank" class="admin-btn admin-btn-outline" style="background:rgba(255,255,255,0.15); color:#fff; border-color:rgba(255,255,255,0.3); font-size:12.5px;">
        🌐 عرض المتجر
      </a>

      <button type="button" class="admin-btn admin-btn-outline" style="background:rgba(255,255,255,0.15); color:#fff; border-color:rgba(255,255,255,0.3); font-size:12.5px;" onclick="openSettingsModal()">
        ⚙️ حسابي
      </button>

      <div class="admin-user-pill">
        <span>👤</span>
        <span id="adminCurrentEmailText">admin@paris-store.com</span>
      </div>

      <button type="button" class="admin-btn admin-btn-danger" style="padding:7px 16px; font-size:12px;" onclick="logoutAdmin()">
        خروج
      </button>
    </div>
  </header>

  <main class="admin-main">

    <!-- Role Header Banner -->
    <div class="role-banner">
      <div class="role-info">
        <h2 id="departmentHeaderTitle">الإدارة العامة لمتجر باريس 🛍️</h2>
        <p id="departmentHeaderDesc">لوحة تحكم سهلة وسريعة لإدارة معروضات المتجر، رفع وتحديث المنتجات وضبط الأقسام.</p>
      </div>
      <div>
        <span class="role-chip" id="departmentBadge">
          <span>👑</span>
          <span id="departmentBadgeText">صلاحية كاملة (Super Admin)</span>
        </span>
      </div>
    </div>

    <!-- Master View Switcher (List vs On-Screen Studio) -->
    <div class="admin-view-switcher">
      <button type="button" class="view-switch-btn active" id="btnViewList" onclick="switchAdminView('list')">
        <span>📦</span>
        <span>جدول ومعروضات المتجر</span>
        <span class="view-tab-badge" id="tabBadgeCount">25</span>
      </button>

      <button type="button" class="view-switch-btn" id="btnViewStudio" onclick="switchAdminView('studio')">
        <span>➕</span>
        <span>إضافة ورفع منتج جديد</span>
        <span class="view-tab-badge" style="background:#25d366; color:#fff;">سريع وسهل ⚡</span>
      </button>

      <button type="button" class="view-switch-btn" id="btnViewOrders" onclick="switchAdminView('orders')">
        <span>📊</span>
        <span>الطلبات والمبيعات</span>
        <span class="view-tab-badge" id="ordersBadgeCount" style="background:#c59b27; color:#fff;">0</span>
      </button>
    </div>

    <!-- ===================== VIEW 1: PRODUCTS LIST ===================== -->
    <div id="productsListView">

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">📦</div>
          <div>
            <div class="stat-number" id="statTotal">0</div>
            <div class="stat-label">إجمالي المنتجات</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background:#e8f5e9;">✅</div>
          <div>
            <div class="stat-number" id="statPublished" style="color:#2e7d32;">0</div>
            <div class="stat-label">معروض بالمتجر للزبائن</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background:#fff3e0;">🚫</div>
          <div>
            <div class="stat-number" id="statHidden" style="color:#e65100;">0</div>
            <div class="stat-label">مخفي / مسودة</div>
          </div>
        </div>
        <div class="stat-card" id="cardClothesStat">
          <div class="stat-icon">👗</div>
          <div>
            <div class="stat-number" id="statClothes">0</div>
            <div class="stat-label">منتجات الملابس</div>
          </div>
        </div>
        <div class="stat-card" id="cardHomeStat">
          <div class="stat-icon">🍳</div>
          <div>
            <div class="stat-number" id="statHome">0</div>
            <div class="stat-label">أدوات منزلية وديكور</div>
          </div>
        </div>
      </div>

      <!-- Action Toolbar -->
      <div class="toolbar-card">
        <div class="toolbar-left" id="toolbarActionButtons">
          <button type="button" class="admin-btn admin-btn-gold" id="btnUploadClothes" onclick="switchAdminView('studio', 'clothes')">
            👗 إضافة منتج ملابس جديد
          </button>
          <button type="button" class="admin-btn admin-btn-gold" id="btnUploadHome" style="background:#2e7d32; color:#fff;" onclick="switchAdminView('studio', 'home')">
            🍳 إضافة منتج أدوات منزلية جديد
          </button>
          <button type="button" class="admin-btn admin-btn-outline" style="background:#f2f5f2; color:#133e29; border:1px solid #c5d1cb;" onclick="openImportModal()">
            📁 استيراد شيت CSV
          </button>
          <button type="button" class="admin-btn admin-btn-outline" style="background:#f2f5f2; color:#133e29; border:1px solid #c5d1cb;" onclick="exportCSV()">
            📥 تصدير المنتجات (CSV)
          </button>
        </div>

        <div class="toolbar-right">
          <input type="text" id="filterSearch" class="search-input" placeholder="ابحث باسم المنتج..." oninput="filterProductsTable()">
          <select id="filterMall" class="filter-select" onchange="filterProductsTable()">
            <option value="all">كل الأقسام</option>
            <option value="clothes">مول الملابس</option>
            <option value="home">مول الأدوات المنزلية</option>
          </select>
          <select id="filterStatus" class="filter-select" onchange="filterProductsTable()">
            <option value="all">كل الحالات</option>
            <option value="published">المعروض فقط (مفعل)</option>
            <option value="hidden">المخفي فقط</option>
          </select>
        </div>
      </div>

      <!-- Products Table -->
      <div class="table-container">
        <table class="products-table">
          <thead>
            <tr>
              <th style="width:60px;">#</th>
              <th style="width:70px;">الصورة</th>
              <th>اسم وموديل المنتج</th>
              <th>القسم (المول)</th>
              <th>التصنيف والوسم</th>
              <th>المقاسات</th>
              <th>السعر</th>
              <th>الخصم</th>
              <th>الحالة</th>
              <th style="text-align:left;">إجراءات</th>
            </tr>
          </thead>
          <tbody id="productsTableBody">
            <!-- Dynamically populated -->
          </tbody>
        </table>
      </div>

      <!-- Server-Side Pagination Controls (Supports 3,260+ Products) -->
      <div id="adminPaginationBar" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-top:16px; padding:14px 18px; background:#fff; border:1px solid #e6e2d8; border-radius:14px;">
        <div id="adminPaginationInfo" style="font-size:13.5px; font-weight:700; color:#4b5563;">جاري التحميل...</div>
        <div style="display:flex; align-items:center; gap:8px;">
          <button type="button" class="admin-btn admin-btn-outline" id="btnPrevPage" onclick="changeAdminPage(-1)" style="padding:7px 16px; font-size:13px;">&rarr; السابق</button>
          <span id="adminPageIndicator" style="font-size:13.5px; font-weight:800; color:var(--paris-forest); padding:0 8px;">صفحة 1 من 1</span>
          <button type="button" class="admin-btn admin-btn-outline" id="btnNextPage" onclick="changeAdminPage(1)" style="padding:7px 16px; font-size:13px;">التالي &larr;</button>
        </div>
      </div>

    </div>

    <!-- ===================== VIEW 2: ON-SCREEN UPLOAD STUDIO ===================== -->
    <div id="uploadStudioView" style="display:none;">
      
      <div class="upload-studio-card">
        
        <div class="studio-header">
          <div>
            <h3 class="studio-title">
              <span>➕</span>
              <span>إضافة منتج جديد للمتجر</span>
            </h3>
            <p class="studio-subhead">خطوات سريعة وسهلة: حدد القسم، اكتب اسم المنتج وسعره، وارفع الصورة من جهازك بضغطة واحدة.</p>
          </div>
          <div>
            <button type="button" class="admin-btn admin-btn-outline" onclick="resetStudioForm()">
              🔄 تفريغ الحقول
            </button>
          </div>
        </div>

        <!-- 1. Department Selection (Visual Cards) -->
        <div class="form-group" style="margin-bottom:20px;">
          <label style="font-size:13.5px; font-weight:800; color:var(--paris-forest);">1. اختر قسم المنتج:</label>
          <div class="mall-cards-grid" id="studioMallCards">
            
            <div class="mall-select-box active" id="mallCard_clothes" onclick="selectStudioMall('clothes')">
              <div class="mall-box-icon">👗</div>
              <div>
                <div class="mall-box-title">قسم الملابس والأزياء</div>
                <div class="mall-box-desc">ملابس رجالية، ملابس نسائية، أطفال</div>
              </div>
            </div>

            <div class="mall-select-box" id="mallCard_home" onclick="selectStudioMall('home')">
              <div class="mall-box-icon">🏠</div>
              <div>
                <div class="mall-box-title">قسم الأدوات والديكور</div>
                <div class="mall-box-desc">أدوات المطبخ، ديكورات، مفروشات، تنظيم، تنظيف</div>
              </div>
            </div>

          </div>
        </div>

        <!-- Layout: Form + Live Card Preview -->
        <div class="studio-form-layout">
          
          <!-- Left: Form Fields -->
          <div>
            <input type="hidden" id="studioEditId" value="">
            <input type="hidden" id="studioSelectedMall" value="clothes">

            <!-- 2. اسم المنتج -->
            <div class="form-group">
              <label style="font-size:13.5px; font-weight:800;">2. اسم وموديل المنتج:</label>
              <input type="text" id="studioTitle" class="form-control" placeholder="مثال: قميص كتان صيفي فاخر أو طقم سكاكين مطبخ ياباني" oninput="updateStudioLivePreview()" required>
            </div>

            <!-- 3. التصنيف والأسعار -->
            <div class="form-row-3" style="margin-bottom:14px;">
              <div class="form-group">
                <label style="font-size:13px; font-weight:700;">التصنيف الفرعي:</label>
                <select id="studioCategory" class="form-control" onchange="onStudioCategoryChange()">
                  <!-- Dynamically populated -->
                </select>
              </div>

              <div class="form-group">
                <label style="font-size:13px; font-weight:700;">سعر البيع (ج.م):</label>
                <input type="number" id="studioPrice" class="form-control" placeholder="مثال: 350" oninput="autoCalculateStudioDiscount()" required>
              </div>

              <div class="form-group">
                <label style="font-size:13px; font-weight:700;">السعر قبل الخصم (اختياري):</label>
                <input type="number" id="studioRegularPrice" class="form-control" placeholder="مثال: 450" oninput="autoCalculateStudioDiscount()">
              </div>
            </div>

            <input type="hidden" id="studioDiscountBadge" value="">
            <input type="hidden" id="studioChip" value="">

            <!-- 4. صورة المنتج (رفع من الجهاز كخيار أول وأساسي) -->
            <div class="form-group">
              <label style="font-size:13.5px; font-weight:800;">3. صورة المنتج:</label>
              
              <div class="image-uploader-box">
                <div class="image-source-nav">
                  <button type="button" class="img-source-tab-btn active" id="imgTabBtn_device" onclick="switchStudioImageTab('device')">
                    📁 رفع صورة من جهازك (مباشر)
                  </button>
                  <button type="button" class="img-source-tab-btn" id="imgTabBtn_gallery" onclick="switchStudioImageTab('gallery')">
                    🖼️ من مكتبة الصور الجاهزة
                  </button>
                  <button type="button" class="img-source-tab-btn" id="imgTabBtn_url" onclick="switchStudioImageTab('url')">
                    🔗 إدخال رابط خارجي
                  </button>
                </div>

                <!-- Option A: Device File Upload Dropzone -->
                <div id="imgPanel_device">
                  <div class="device-dropzone" id="studioDropzone" onclick="document.getElementById('studioFileInput').click()" ondragover="onDropzoneDragOver(event)" ondragleave="onDropzoneDragLeave(event)" ondrop="onDropzoneDrop(event)">
                    <input type="file" id="studioFileInput" accept="image/*" style="display:none;" onchange="onStudioFileSelected(this)">
                    <div class="dropzone-icon">📷</div>
                    <div class="dropzone-text"><strong>اضغط لاختيار صورة من جهازك / هاتفك</strong> أو اسحب الصورة وأفلتها هنا</div>
                    <div class="dropzone-hint">يدعم JPG, PNG, WebP (تُحفظ في المتجر فوراً)</div>
                  </div>
                  <div id="studioUploadStatus" class="upload-spinner-bar" style="display:none;"></div>
                </div>

                <!-- Option B: Studio Gallery -->
                <div id="imgPanel_gallery" style="display:none; text-align:center; padding:15px; background:#fff; border-radius:10px;">
                  <p style="font-size:13px; color:#555; margin-bottom:12px;">اختر من بين 83 صورة احترافية جاهزة بمتجر باريس:</p>
                  <button type="button" class="admin-btn admin-btn-gold" onclick="openStudioGalleryModal('studio')">
                    🖼️ فتح معرض صور المتجر (83 صورة)
                  </button>
                </div>

                <!-- Option C: Direct URL -->
                <div id="imgPanel_url" style="display:none;">
                  <input type="url" id="studioImageUrlInput" class="form-control" placeholder="https://..." oninput="onStudioUrlInput(this.value)">
                </div>

                <!-- Hidden Input holding Final Image URL -->
                <input type="hidden" id="studioFinalImage" value="">
              </div>
            </div>

            <!-- 5. المقاسات (تظهر للملابس والأحذية وتختفي تلقائياً للأدوات المنزلية) -->
            <div class="form-group" id="studioSizesSection" style="margin-top:12px;">
              <label style="font-size:13px; font-weight:700;">المقاسات المتاحة (انقر للتحديد، اختياري):</label>
              <div class="variation-pill-group" id="studioQuickSizesPills">
                <!-- Injected based on mall -->
              </div>
              <input type="hidden" id="studioSizesInput" value="">
            </div>

            <!-- 6. الألوان المتاحة (اختياري) -->
            <div class="form-group" id="studioColorsSection" style="margin-top:10px;">
              <label style="font-size:13px; font-weight:700;">الألوان المتاحة (انقر للتحديد، اختياري):</label>
              <div class="variation-pill-group" id="studioQuickColorsPills">
                <span class="color-btn-pill" onclick="toggleStudioColorPill(this, 'أسود')">⚫ أسود</span>
                <span class="color-btn-pill" onclick="toggleStudioColorPill(this, 'أبيض')">⚪ أبيض</span>
                <span class="color-btn-pill" onclick="toggleStudioColorPill(this, 'كحلي')">🔵 كحلي</span>
                <span class="color-btn-pill" onclick="toggleStudioColorPill(this, 'بني')">🟤 بني</span>
                <span class="color-btn-pill" onclick="toggleStudioColorPill(this, 'رمادي')">🔘 رمادي</span>
                <span class="color-btn-pill" onclick="toggleStudioColorPill(this, 'بيج')">🟡 بيج</span>
                <span class="color-btn-pill" onclick="toggleStudioColorPill(this, 'هافان')">🟠 هافان</span>
                <span class="color-btn-pill" onclick="toggleStudioColorPill(this, 'أزرق')">🔷 أزرق</span>
              </div>
              <input type="hidden" id="studioColorsInput" value="">
            </div>

            <!-- 7. خيارات وتفاصيل إضافية (أكورديون اختياري غير معقد) -->
            <details style="margin-top:14px; background:#f9fbf9; border:1px solid #e1e9e3; border-radius:10px; padding:10px 14px;">
              <summary style="font-size:13px; font-weight:700; color:var(--paris-forest); cursor:pointer; user-select:none;">
                ⚙️ خيارات ومواصفات إضافية (اختياري)
              </summary>
              <div style="margin-top:12px;">
                <div class="form-row">
                  <div class="form-group">
                    <label style="font-size:12.5px; font-weight:700;">الماركة / البراند (اختياري):</label>
                    <input type="text" id="studioBrand" class="form-control" placeholder="مثال: Paris Collection" oninput="updateStudioLivePreview()">
                  </div>
                  <div class="form-group">
                    <label style="font-size:12.5px; font-weight:700;">شارة تميز ترويجية (اختياري):</label>
                    <select id="studioBadge" class="form-control" onchange="updateStudioLivePreview()">
                      <option value="">بدون شارة إضافية</option>
                      <option value="الأكثر مبيعاً #1">الأكثر مبيعاً 🔥</option>
                      <option value="مميز وموصى به">مميز وموصى به ⭐</option>
                      <option value="شحن مجاني وسريع">شحن مجاني وسريع ⚡</option>
                      <option value="عرض حصري">عرض حصري لفترة محدودة 🏷️</option>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label style="font-size:12.5px; font-weight:700;">أهم مميزات المنتج (اختياري):</label>
                  <input type="text" id="studioHighlight1" class="form-control" placeholder="ميزة 1: خامة ممتازة ومريحة في الاستخدام" style="margin-bottom:6px;">
                  <input type="text" id="studioHighlight2" class="form-control" placeholder="ميزة 2: ضمان استبدال واسترجاع لمدة 14 يوماً">
                  <input type="hidden" id="studioHighlight3" value="">
                </div>
              </div>
            </details>

            <!-- Publish Active Checkbox -->
            <div class="form-group" style="margin-top:16px;">
              <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer;">
                <input type="checkbox" id="studioPublished" checked style="width:18px; height:18px; accent-color:#0d5c3a;">
                <span style="font-weight:800; color:var(--paris-forest); font-size:13.5px;">نشر المنتج بالمتجر فوراً لجميع العملاء (نشط ومتاح للطلب)</span>
              </label>
            </div>

            <!-- Save / Publish Button -->
            <div style="margin-top:20px;">
              <button type="button" class="admin-btn admin-btn-primary" style="padding:15px 36px; font-size:16px; width:100%; justify-content:center; background:#0d5c3a; border-radius:10px; font-weight:800;" onclick="saveStudioProduct()">
                <span>🚀 حفظ ونشر المنتج فوراً بالمتجر</span>
              </button>
            </div>

          </div>

          <!-- Right: Live Card Preview -->
          <div class="studio-preview-col">
            <h4 style="font-size:15px; font-weight:800; color:var(--paris-forest); margin-bottom:4px;">معاينة حية لبطاقة المنتج في المتجر</h4>
            <p style="font-size:12px; color:var(--paris-muted); margin-bottom:12px;">هكذا سيظهر المنتج لزوار المتجر في الصفحة الرئيسية:</p>

            <div class="preview-card-wrap">
              <div class="preview-card-img-box">
                <img id="livePreviewImg" src="https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800" alt="معاينة">
                <span class="preview-card-badge" id="livePreviewBadge">خصم 15%</span>
                <span class="preview-card-dept" id="livePreviewDept">الأزياء والملابس</span>
              </div>

              <div class="preview-card-body">
                <div style="font-size:11px; font-weight:800; color:var(--paris-gold); margin-bottom:4px;" id="livePreviewChip">ملابس رجالي</div>
                <h5 class="preview-card-title" id="livePreviewTitle">اسم وموديل المنتج يظهر هنا</h5>
                
                <div style="font-size:11.5px; color:#f5a623; margin-bottom:6px;">⭐⭐⭐⭐⭐ <span style="color:#777;">4.9 (تقييم ممتاز)</span></div>

                <div id="livePreviewSizes" style="font-size:11px; color:#555; margin-bottom:6px; display:flex; gap:4px; flex-wrap:wrap;"></div>

                <div class="preview-card-price-row">
                  <span class="preview-card-current-price" id="livePreviewPrice">0 ج.م</span>
                  <span class="preview-card-old-price" id="livePreviewOldPrice"></span>
                  <span class="preview-card-save" id="livePreviewSave"></span>
                </div>

                <div style="display:grid; grid-template-columns: 1.2fr 1fr; gap:6px; margin-top:12px;">
                  <span style="background:var(--paris-forest); color:#fff; text-align:center; padding:7px; border-radius:6px; font-size:12px; font-weight:800;">أضف للسلة 🛒</span>
                  <span style="background:#25d366; color:#fff; text-align:center; padding:7px; border-radius:6px; font-size:12px; font-weight:800;">واتساب 📱</span>
                </div>
              </div>
            </div>

            <div style="margin-top:18px; width:100%; background:#fff; border:1px solid #ded7c8; border-radius:10px; padding:12px; font-size:12px; color:#555;">
              <strong style="color:var(--paris-forest);">💡 نصيحة لرفع المنتجات:</strong><br>
              الصور ذات الإضاءة البيضاء الطبيعية والخلفية الواضحة ترفع نسبة المبيعات بأكثر من 40%. يمكنك رفع الصور مباشرة من هاتفك أو جهازك أو اختيار أحد موديلات الاستوديو الجاهزة.
            </div>
          </div>

        </div>

      </div>

    </div>

    <!-- ===================== VIEW 3: ORDERS & SALES ANALYTICS ===================== -->
    <div id="ordersAnalyticsView" style="display:none;">

      <!-- 4 Live Sales & Orders KPI Cards -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon" style="background:#e8f5e9;">💰</div>
          <div>
            <div class="stat-number" id="ordStatRevenue" style="color:#1b5e20;">0 ج.م</div>
            <div class="stat-label">إجمالي المبيعات</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background:#fff8e1;">📈</div>
          <div>
            <div class="stat-number" id="ordStatToday" style="color:#b28704;">0 ج.م</div>
            <div class="stat-label">مبيعات اليوم</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background:#e3f2fd;">⏳</div>
          <div>
            <div class="stat-number" id="ordStatPending" style="color:#1565c0;">0</div>
            <div class="stat-label">طلبات قيد التنفيذ</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon" style="background:#e8f5e9;">✅</div>
          <div>
            <div class="stat-number" id="ordStatCompleted" style="color:#2e7d32;">0</div>
            <div class="stat-label">طلبات مكتملة</div>
          </div>
        </div>
      </div>

      <!-- Filter & Refresh Bar -->
      <div class="toolbar-card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
          <strong style="color:var(--paris-forest); font-size:15px;">📋 سجل طلبات العملاء المباشر</strong>
          <select id="filterOrderStatus" class="form-control" style="width:auto; min-width:170px;" onchange="loadOrdersAnalytics()">
            <option value="all">كل حالات الطلبات</option>
            <option value="processing">قيد التجهيز</option>
            <option value="on-hold">قيد الانتظار</option>
            <option value="pending">بانتظار الدفع</option>
            <option value="completed">مكتمل ✅</option>
            <option value="cancelled">ملغي</option>
          </select>
        </div>
        <button type="button" class="admin-btn admin-btn-outline" onclick="loadOrdersAnalytics()">🔄 تحديث الطلبات</button>
      </div>

      <!-- Orders Table -->
      <div class="table-container">
        <table class="products-table">
          <thead>
            <tr>
              <th>رقم الطلب</th>
              <th>التاريخ</th>
              <th>العميل والهاتف</th>
              <th>المدينة / العنوان</th>
              <th>المنتجات</th>
              <th>الإجمالي</th>
              <th>حالة الطلب</th>
              <th>تواصل</th>
            </tr>
          </thead>
          <tbody id="ordersTableBody">
            <tr><td colspan="8" style="text-align:center; padding:30px; color:#888;">جاري تحميل الطلبات...</td></tr>
          </tbody>
        </table>
      </div>

    </div>

  </main>

  <!-- ===================== MODAL: EDIT PRODUCT ===================== -->
  <div class="modal-backdrop" id="productModal">
    <div class="modal-box">
      <div class="modal-header">
        <h3 class="modal-title" id="productModalTitle">
          <span>📦</span>
          <span>تعديل المنتج</span>
        </h3>
        <button class="modal-close" onclick="closeProductModal()">&times;</button>
      </div>

      <input type="hidden" id="editProductId">

      <div class="form-group">
        <label>اسم وموديل المنتج الكامل:</label>
        <input type="text" id="prodTitle" class="form-control" required>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>الماركة / البراند:</label>
          <input type="text" id="prodBrand" class="form-control">
        </div>
        <div class="form-group">
          <label>شارة تميز ترويجية (اختياري):</label>
          <select id="prodBadge" class="form-control">
            <option value="">بدون شارة</option>
            <option value="الأكثر مبيعاً #1">الأكثر مبيعاً 🔥</option>
            <option value="مميز وموصى به">مميز وموصى به ⭐</option>
            <option value="شحن مجاني وسريع">شحن مجاني وسريع ⚡</option>
            <option value="عرض حصري">عرض حصري 🏷️</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>القسم (المول):</label>
          <select id="prodMall" class="form-control" onchange="onModalMallChange()">
            <option value="clothes">مول باريس للملابس</option>
            <option value="home">مول باريس للأدوات المنزلية</option>
          </select>
        </div>
        <div class="form-group">
          <label>التصنيف الفرعي:</label>
          <select id="prodCategory" class="form-control"></select>
        </div>
      </div>

      <div class="form-group">
        <label>المقاسات:</label>
        <input type="text" id="prodSizesInput" class="form-control" placeholder="41, 42, 43, 44">
      </div>

      <div class="form-group">
        <label>الألوان:</label>
        <input type="text" id="prodColorsInput" class="form-control" placeholder="أسود, بني, أبيض">
      </div>

      <div class="form-row-3">
        <div class="form-group">
          <label>سعر البيع (ج.م):</label>
          <input type="number" id="prodPrice" class="form-control" oninput="autoCalculateModalDiscount()" required>
        </div>
        <div class="form-group">
          <label>السعر الأصلي:</label>
          <input type="number" id="prodRegularPrice" class="form-control" oninput="autoCalculateModalDiscount()">
        </div>
        <div class="form-group">
          <label>شارة الخصم:</label>
          <input type="text" id="prodDiscountBadge" class="form-control">
        </div>
      </div>

      <div class="form-group">
        <label>صورة المنتج (رفع من الجهاز / استوديو / رابط):</label>
        <div style="display:flex; gap:12px; align-items:center; margin-bottom:8px;">
          <button type="button" class="admin-btn admin-btn-outline" style="font-size:12px; padding:6px 14px;" onclick="document.getElementById('modalFileInput').click()">
            📁 رفع صورة من جهازك
          </button>
          <input type="file" id="modalFileInput" accept="image/*" style="display:none;" onchange="onModalFileSelected(this)">
          <button type="button" class="admin-btn admin-btn-outline" style="font-size:12px; padding:6px 14px;" onclick="openStudioGalleryModal('modal')">
            📸 اختيار من صور الاستوديو
          </button>
        </div>
        <input type="url" id="prodImage" class="form-control" placeholder="https://..." oninput="updateModalImagePreview(this.value)">
      </div>

      <div class="form-group">
        <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer;">
          <input type="checkbox" id="prodPublished" checked style="width:18px; height:18px;">
          <span style="font-weight:700;">نشر المنتج بالمتجر فوراً</span>
        </label>
      </div>

      <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px; border-top:1px solid #f0ede6; padding-top:15px;">
        <button type="button" class="admin-btn admin-btn-outline" onclick="closeProductModal()">إلغاء</button>
        <button type="button" class="admin-btn admin-btn-primary" onclick="saveModalProduct()">حفظ التعديلات</button>
      </div>
    </div>
  </div>

  <!-- ===================== MODAL: STUDIO GALLERY (83 Images) ===================== -->
  <div class="modal-backdrop" id="studioGalleryModal">
    <div class="modal-box" style="max-width:850px;">
      <div class="modal-header">
        <h3 class="modal-title">
          <span>🖼️</span>
          <span>معرض صور الاستوديو المرفوعة بالمتجر (83 صورة احترافية)</span>
        </h3>
        <button class="modal-close" onclick="closeStudioGalleryModal()">&times;</button>
      </div>
      <p style="font-size:13px; color:#666; margin-bottom:15px;">انقر على أي صورة لتحديدها مباشرة للمنتج:</p>
      <div class="gallery-grid" id="studioGalleryGrid"></div>
    </div>
  </div>

  <!-- ===================== MODAL: SETTINGS (Password & Email) ===================== -->
  <div class="modal-backdrop" id="settingsModal">
    <div class="modal-box" style="max-width:500px;">
      <div class="modal-header">
        <h3 class="modal-title">إعدادات حساب الأدمن وكلمة المرور</h3>
        <button class="modal-close" onclick="closeSettingsModal()">&times;</button>
      </div>

      <div class="form-group">
        <label>البريد الإلكتروني للأدمن:</label>
        <input type="email" id="settingsAdminEmail" class="form-control" required>
      </div>

      <div class="form-group">
        <label>اسم المشرف:</label>
        <input type="text" id="settingsAdminName" class="form-control" required>
      </div>

      <div class="form-group">
        <label>كلمة المرور الجديدة (اتركه فارغاً للإبقاء على الحالية):</label>
        <input type="password" id="settingsNewPassword" class="form-control" placeholder="••••••••">
      </div>

      <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
        <button type="button" class="admin-btn admin-btn-outline" onclick="closeSettingsModal()">إلغاء</button>
        <button type="button" class="admin-btn admin-btn-primary" onclick="saveSettings()">حفظ الإعدادات</button>
      </div>
    </div>
  </div>

  <!-- ===================== MODAL: IMPORT CSV ===================== -->
  <div class="modal-backdrop" id="importModal">
    <div class="modal-box" style="max-width:520px;">
      <div class="modal-header">
        <h3 class="modal-title">📁 استيراد المنتجات من ملف CSV</h3>
        <button class="modal-close" onclick="closeImportModal()">&times;</button>
      </div>
      <p style="font-size:13.5px; color:#666; margin-bottom:15px;">اختر ملف CSV يحتوي على بيانات المنتجات لإضافتها دفعة واحدة:</p>
      
      <input type="file" id="csvFileInput" accept=".csv" class="form-control" style="margin-bottom:15px;">
      
      <div style="display:flex; justify-content:flex-end; gap:10px;">
        <button type="button" class="admin-btn admin-btn-outline" onclick="closeImportModal()">إلغاء</button>
        <button type="button" class="admin-btn admin-btn-gold" onclick="handleCSVUpload()">بدء الاستيراد</button>
      </div>
    </div>
  </div>

  <!-- Toast -->
  <div class="admin-toast" id="adminToast">
    <span>✅</span>
    <span id="toastMsg">تمت العملية بنجاح</span>
  </div>

  <!-- Client-side Logic -->
  <script>
    let productsList = [];
    let currentAdmin = {
      email: 'admin@paris-store.com',
      name: 'المدير العام لمتجر باريس',
      role: 'super_admin',
      mall: 'all',
      departmentName: 'الإدارة العامة'
    };
    let galleryTarget = 'studio'; // 'studio' or 'modal'

    const categoriesOptions = {
      clothes: [
        { slug: 'men', label: 'ملابس رجالية' },
        { slug: 'women', label: 'ملابس نسائية' },
        { slug: 'kids', label: 'أطفال' },
        { slug: 'clothes', label: 'كل الملابس' }
      ],
      home: [
        { slug: 'kitchen', label: 'أدوات المطبخ' },
        { slug: 'serving', label: 'تقديم وضيافة' },
        { slug: 'appliances', label: 'أجهزة كهربائية' },
        { slug: 'organization', label: 'تنظيم' },
        { slug: 'cleaning', label: 'تنظيف' },
        { slug: 'decor', label: 'ديكورات' },
        { slug: 'textiles', label: 'مفروشات' },
        { slug: 'home', label: 'كل الأدوات المنزلية' }
      ]
    };

    const quickSizesMap = {
      clothes: ['S', 'M', 'L', 'XL', '2XL', '3XL'],
      home: ['ستاندرد', 'طقم 3 قطع', 'طقم 6 قطع', 'كبير', 'وسط']
    };

    function showToast(msg) {
      const toast = document.getElementById('adminToast');
      document.getElementById('toastMsg').innerText = msg;
      toast.style.display = 'flex';
      setTimeout(() => { toast.style.display = 'none'; }, 2600);
    }

    // Initialize Auth
    async function initAuth() {
      try {
        const res = await fetch('/wp-json/paris/v1/auth/check');
        if (!res.ok) { window.location.href = '/paris-login'; return; }
        const data = await res.json();
        if (!data.authenticated) { window.location.href = '/paris-login'; return; }

        currentAdmin = data;
        document.getElementById('adminCurrentEmailText').innerText = data.email;
        document.getElementById('settingsAdminEmail').value = data.email;
        document.getElementById('settingsAdminName').value = data.name;

        applyRoleUI();
        loadProducts();
        loadOrdersAnalytics();
      } catch (err) {
        window.location.href = '/paris-login';
      }
    }

    function applyRoleUI() {
      const role = currentAdmin.role;
      const mall = currentAdmin.mall;

      const btnUploadClothes = document.getElementById('btnUploadClothes');
      const btnUploadHome = document.getElementById('btnUploadHome');
      const mallCardClothes = document.getElementById('mallCard_clothes');
      const mallCardHome = document.getElementById('mallCard_home');
      const filterMall = document.getElementById('filterMall');

      if (role === 'clothes_admin') {
        document.getElementById('departmentHeaderTitle').innerText = 'لوحة إدارة قسم الملابس والأزياء 👗';
        document.getElementById('departmentHeaderDesc').innerText = 'إدارة وإضافة وتحديث تشكيلات الملابس الرجالية والنسائية وملابس الأطفال.';
        document.getElementById('departmentBadgeText').innerText = 'مشرف قسم الملابس';
        document.getElementById('adminMallSubtext').innerText = 'مشرف قسم الملابس والأزياء';
        
        document.getElementById('cardHomeStat').style.display = 'none';
        document.getElementById('cardClothesStat').style.display = 'flex';
        
        if (btnUploadClothes) btnUploadClothes.style.display = 'inline-flex';
        if (btnUploadHome) btnUploadHome.style.display = 'none';

        if (mallCardClothes) mallCardClothes.style.display = 'flex';
        if (mallCardHome) mallCardHome.style.display = 'none';

        if (filterMall) {
          filterMall.value = 'clothes';
          filterMall.style.display = 'none';
        }

        selectStudioMall('clothes', true);
      } else if (role === 'home_admin') {
        document.getElementById('departmentHeaderTitle').innerText = 'لوحة إدارة قسم الأدوات المنزلية والديكور 🍳';
        document.getElementById('departmentHeaderDesc').innerText = 'إدارة وإضافة مستلزمات المطبخ، الديكورات، المفروشات، المنظمات وأدوات التنظيف.';
        document.getElementById('departmentBadgeText').innerText = 'مشرف قسم الأدوات المنزلية';
        document.getElementById('adminMallSubtext').innerText = 'مشرف الأدوات المنزلية والديكور';
        
        document.getElementById('cardClothesStat').style.display = 'none';
        document.getElementById('cardHomeStat').style.display = 'flex';

        if (btnUploadClothes) btnUploadClothes.style.display = 'none';
        if (btnUploadHome) btnUploadHome.style.display = 'inline-flex';

        if (mallCardClothes) mallCardClothes.style.display = 'none';
        if (mallCardHome) mallCardHome.style.display = 'flex';

        if (filterMall) {
          filterMall.value = 'home';
          filterMall.style.display = 'none';
        }

        selectStudioMall('home', true);
      } else {
        // Super Admin
        document.getElementById('departmentHeaderTitle').innerText = 'الإدارة العامة لمتجر باريس 🛍️';
        document.getElementById('departmentHeaderDesc').innerText = 'لوحة تحكم كاملة للإدارة العامة للمتجر: الملابس والأدوات المنزلية.';
        document.getElementById('departmentBadgeText').innerText = 'المدير العام (Super Admin)';
        document.getElementById('adminMallSubtext').innerText = 'الإدارة العامة لمتجر باريس';

        document.getElementById('cardClothesStat').style.display = 'flex';
        document.getElementById('cardHomeStat').style.display = 'flex';

        if (btnUploadClothes) btnUploadClothes.style.display = 'inline-flex';
        if (btnUploadHome) btnUploadHome.style.display = 'inline-flex';

        if (mallCardClothes) mallCardClothes.style.display = 'flex';
        if (mallCardHome) mallCardHome.style.display = 'flex';

        if (filterMall) filterMall.style.display = 'inline-block';

        selectStudioMall('clothes', false);
      }
    }

    async function logoutAdmin() {
      await fetch('/wp-json/paris/v1/auth/logout', { method: 'POST' });
      window.location.href = '/paris-login';
    }

    // View Switching (List vs Studio)
    function switchAdminView(view, targetMall) {
      const btnList = document.getElementById('btnViewList');
      const btnStudio = document.getElementById('btnViewStudio');
      const btnOrders = document.getElementById('btnViewOrders');
      const viewList = document.getElementById('productsListView');
      const viewStudio = document.getElementById('uploadStudioView');
      const viewOrders = document.getElementById('ordersAnalyticsView');

      [btnList, btnStudio, btnOrders].forEach(b => { if (b) b.classList.remove('active'); });
      [viewList, viewStudio, viewOrders].forEach(v => { if (v) v.style.display = 'none'; });

      if (view === 'studio') {
        if (btnStudio) btnStudio.classList.add('active');
        if (viewStudio) viewStudio.style.display = 'block';
        if (targetMall) selectStudioMall(targetMall);
        window.scrollTo({ top: 120, behavior: 'smooth' });
      } else if (view === 'orders') {
        if (btnOrders) btnOrders.classList.add('active');
        if (viewOrders) viewOrders.style.display = 'block';
        loadOrdersAnalytics();
      } else {
        if (btnList) btnList.classList.add('active');
        if (viewList) viewList.style.display = 'block';
      }
    }

    async function loadOrdersAnalytics() {
      const statusEl = document.getElementById('filterOrderStatus');
      const statusVal = statusEl ? statusEl.value : 'all';
      const tbody = document.getElementById('ordersTableBody');
      if (tbody) tbody.style.opacity = '0.5';
      try {
        const res = await fetch('/wp-json/paris/v1/orders?status=' + encodeURIComponent(statusVal), { credentials: 'same-origin' });
        if (!res.ok) return;
        const data = await res.json();
        const s = data.summary || {};
        const elRev = document.getElementById('ordStatRevenue');
        const elToday = document.getElementById('ordStatToday');
        const elPend = document.getElementById('ordStatPending');
        const elComp = document.getElementById('ordStatCompleted');
        const elBadge = document.getElementById('ordersBadgeCount');
        if (elRev) elRev.innerText = Number(s.total_revenue || 0).toLocaleString('en-US') + ' ج.م';
        if (elToday) elToday.innerText = Number(s.today_revenue || 0).toLocaleString('en-US') + ' ج.م';
        if (elPend) elPend.innerText = Number(s.pending_orders || 0).toLocaleString('en-US');
        if (elComp) elComp.innerText = Number(s.completed_orders || 0).toLocaleString('en-US');
        if (elBadge) elBadge.innerText = Number(s.total_orders || 0).toLocaleString('en-US');

        const orders = data.orders || [];
        if (!tbody) return;
        if (orders.length === 0) {
          tbody.innerHTML = '<tr><td colspan="8" style="text-align:center; padding:36px; color:#7d8c85; font-weight:700;">لا توجد طلبات مسجلة حالياً في هذا العرض.</td></tr>';
          return;
        }
        tbody.innerHTML = orders.map(o => {
          const waBtn = o.wa_phone
            ? `<a href="https://wa.me/${o.wa_phone}?text=${encodeURIComponent('أهلاً ' + o.customer + '، بخصوص طلبك رقم #' + o.id + ' من مول باريس التجاري')}" target="_blank" rel="noopener" class="admin-btn admin-btn-outline" style="background:#e8f5e9; color:#1b5e20; border-color:#c8e6c9; padding:5px 10px; font-size:12px; text-decoration:none;">💬 واتساب</a>`
            : '-';
          return `
            <tr>
              <td><strong>#${o.id}</strong></td>
              <td style="font-size:12px; color:#666; white-space:nowrap;">${o.date}</td>
              <td>
                <div style="font-weight:800; color:var(--paris-forest);">${o.customer}</div>
                <div style="font-size:12px; color:#666;">${o.phone}</div>
              </td>
              <td style="font-size:12.5px; color:#444; max-width:190px;">${o.city}</td>
              <td style="font-size:12.5px; color:#333; max-width:230px;">${o.items}</td>
              <td><strong style="font-size:14.5px; color:var(--paris-forest); white-space:nowrap;">${Number(o.total).toLocaleString('en-US')} ج.م</strong></td>
              <td>
                <select class="form-control" style="padding:5px 8px; font-size:12px; min-width:125px;" onchange="updateOrderStatus(${o.id}, this.value)">
                  <option value="processing" ${o.status === 'processing' ? 'selected' : ''}>قيد التجهيز</option>
                  <option value="on-hold" ${o.status === 'on-hold' ? 'selected' : ''}>قيد الانتظار</option>
                  <option value="pending" ${o.status === 'pending' ? 'selected' : ''}>بانتظار الدفع</option>
                  <option value="completed" ${o.status === 'completed' ? 'selected' : ''}>مكتمل ✅</option>
                  <option value="cancelled" ${o.status === 'cancelled' ? 'selected' : ''}>ملغي</option>
                </select>
              </td>
              <td>${waBtn}</td>
            </tr>
          `;
        }).join('');
      } catch (e) {
        console.error('Error loading orders:', e);
      } finally {
        if (tbody) tbody.style.opacity = '1';
      }
    }

    async function updateOrderStatus(orderId, newStatus) {
      try {
        const res = await fetch('/wp-json/paris/v1/orders/status', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ order_id: orderId, status: newStatus })
        });
        const data = await res.json();
        if (res.ok && data.ok) {
          showToast('✅ ' + (data.message || 'تم تحديث حالة الطلب'));
          loadOrdersAnalytics();
        } else {
          showToast('تعذر تحديث حالة الطلب');
        }
      } catch (e) {
        showToast('حدث خطأ أثناء تحديث الحالة');
      }
    }

    // Load Products
    let adminCurrentPage = 1;
    let adminMaxPages = 1;
    let adminTotalFiltered = 0;
    let adminSearchTimer = null;
    let adminLiveStats = { total: 0, published: 0, hidden: 0, clothes: 0, home: 0 };

    async function loadProducts(page) {
      if (typeof page === 'number' && page >= 1) adminCurrentPage = page;
      const qEl = document.getElementById('filterSearch');
      const mEl = document.getElementById('filterMall');
      const sEl = document.getElementById('filterStatus');

      const params = new URLSearchParams({
        page: String(adminCurrentPage),
        per_page: '30',
        search: qEl ? qEl.value.trim() : '',
        mall: mEl ? mEl.value : 'all',
        status: sEl ? sEl.value : 'all'
      });

      const tbody = document.getElementById('productsTableBody');
      if (tbody) tbody.style.opacity = '0.5';

      try {
        const res = await fetch('/wp-json/paris/v1/products?' + params.toString(), { credentials: 'same-origin' });
        if (res.status === 401) { window.location.href = '/paris-login'; return; }
        if (res.ok) {
          const data = await res.json();
          productsList = data.items || [];
          adminCurrentPage = data.page || 1;
          adminMaxPages = data.max_pages || 1;
          adminTotalFiltered = data.total || 0;
          if (data.stats) adminLiveStats = data.stats;

          updateStats();
          renderProductsTable(productsList);
          updatePaginationUI();
          const badge = document.getElementById('tabBadgeCount');
          if (badge) badge.innerText = Number(adminLiveStats.total || 0).toLocaleString('en-US');
        }
      } catch (e) {
        console.error('Error loading products:', e);
      } finally {
        if (tbody) tbody.style.opacity = '1';
      }
    }

    function updatePaginationUI() {
      const info = document.getElementById('adminPaginationInfo');
      const ind  = document.getElementById('adminPageIndicator');
      const prev = document.getElementById('btnPrevPage');
      const next = document.getElementById('btnNextPage');
      if (info) {
        const start = adminTotalFiltered === 0 ? 0 : ((adminCurrentPage - 1) * 30) + 1;
        const end   = Math.min(adminTotalFiltered, adminCurrentPage * 30);
        info.innerHTML = 'عرض <strong>' + start + ' - ' + end + '</strong> من أصل <strong>' + Number(adminTotalFiltered).toLocaleString('en-US') + '</strong> منتج';
      }
      if (ind) ind.innerText = 'صفحة ' + adminCurrentPage + ' من ' + adminMaxPages;
      if (prev) prev.disabled = (adminCurrentPage <= 1);
      if (next) next.disabled = (adminCurrentPage >= adminMaxPages);
    }

    function changeAdminPage(delta) {
      const target = adminCurrentPage + delta;
      if (target < 1 || target > adminMaxPages) return;
      loadProducts(target);
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function updateStats() {
      const elTotal = document.getElementById('statTotal');
      if (elTotal) elTotal.innerText = Number(adminLiveStats.total || 0).toLocaleString('en-US');
      const elPub = document.getElementById('statPublished');
      if (elPub) elPub.innerText = Number(adminLiveStats.published || 0).toLocaleString('en-US');
      const elHid = document.getElementById('statHidden');
      if (elHid) elHid.innerText = Number(adminLiveStats.hidden || 0).toLocaleString('en-US');
      const elClothes = document.getElementById('statClothes');
      if (elClothes) elClothes.innerText = Number(adminLiveStats.clothes || 0).toLocaleString('en-US');
      const elHome = document.getElementById('statHome');
      if (elHome) elHome.innerText = Number(adminLiveStats.home || 0).toLocaleString('en-US');
    }

    function renderProductsTable(prods) {
      const tbody = document.getElementById('productsTableBody');
      if (prods.length === 0) {
        tbody.innerHTML = '<tr><td colspan="10" style="text-align:center; padding:30px; color:#888;">لا توجد منتجات مطابقة للبحث أو القسم.</td></tr>';
        return;
      }

      tbody.innerHTML = prods.map(p => {
        let mallBadge = '<span style="background:#e8f5e9; color:#1b5e20; padding:3px 10px; border-radius:50px; font-size:12px; font-weight:700;">ملابس</span>';
        if (p.mall === 'home') mallBadge = '<span style="background:#fff3e0; color:#e65100; padding:3px 10px; border-radius:50px; font-size:12px; font-weight:700;">أدوات منزلية</span>';
        if (p.mall === 'shoes') mallBadge = '<span style="background:#e3f2fd; color:#0d47a1; padding:3px 10px; border-radius:50px; font-size:12px; font-weight:700;">أحذية</span>';

        const isPub = (p.published !== false);
        const statusBtn = isPub
          ? '<button type="button" class="admin-btn admin-btn-outline" style="background:#e8f5e9; color:#2e7d32; border:none; padding:4px 10px; font-size:11.5px;" onclick="togglePublish(' + p.id + ', false)">معروض ✅</button>'
          : '<button type="button" class="admin-btn admin-btn-outline" style="background:#ffebee; color:#c62828; border:none; padding:4px 10px; font-size:11.5px;" onclick="togglePublish(' + p.id + ', true)">مخفي 🚫</button>';

        const sizesStr = (p.sizes && p.sizes.length) ? p.sizes.slice(0, 4).join(', ') : '-';

        return `
          <tr>
            <td><strong>#${p.id}</strong></td>
            <td><img src="${p.image || ''}" class="table-thumb" alt=""></td>
            <td>
              <div style="font-weight:800; color:var(--paris-forest);">${p.title}</div>
              ${p.brand ? `<span style="font-size:11px; color:#888;">الماركة: ${p.brand}</span>` : ''}
              ${p.badge ? `<span style="background:#232f3e; color:#ff9900; font-size:10.5px; padding:1px 6px; border-radius:4px; font-weight:800; margin-inline-start:6px;">${p.badge}</span>` : ''}
            </td>
            <td>${mallBadge}</td>
            <td>
              <span style="background:#f4f1ea; padding:2px 8px; border-radius:4px; font-size:11.5px; font-weight:700;">${p.chip || p.category}</span>
            </td>
            <td><span style="font-size:12px; color:#555;">${sizesStr}</span></td>
            <td><strong style="font-size:15px; color:var(--paris-forest);">${Number(p.price).toLocaleString('en-US')} ج.م</strong></td>
            <td>${p.discountBadge ? `<span style="background:#fee2e2; color:#b91c1c; padding:2px 6px; border-radius:4px; font-size:11px; font-weight:800;">${p.discountBadge}</span>` : '-'}</td>
            <td>${statusBtn}</td>
            <td style="text-align:left;">
              <div style="display:flex; gap:6px; justify-content:flex-end;">
                <button type="button" class="admin-btn admin-btn-outline" style="padding:5px 12px; font-size:12px;" onclick="openEditProductModal(${p.id})">✏️ تعديل</button>
                <button type="button" class="admin-btn admin-btn-danger" style="padding:5px 12px; font-size:12px;" onclick="deleteProduct(${p.id})">🗑️</button>
              </div>
            </td>
          </tr>
        `;
      }).join('');
    }

    function filterProductsTable() {
      clearTimeout(adminSearchTimer);
      adminSearchTimer = setTimeout(() => {
        loadProducts(1);
      }, 260);
    }

    async function togglePublish(id, newStatus) {
      const p = productsList.find(x => x.id === id);
      if (!p) return;
      p.published = newStatus;
      await fetch('/wp-json/paris/v1/sync-product', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ ...p, wp_id: id })
      });
      showToast(newStatus ? 'تم تفعيل وعرض المنتج بالمتجر' : 'تم إخفاء المنتج من المتجر');
      loadProducts();
    }

    // ===================== ON-SCREEN STUDIO LOGIC =====================
    function selectStudioMall(mall, lockRole) {
      if (currentAdmin && currentAdmin.role === 'clothes_admin') mall = 'clothes';
      else if (currentAdmin && currentAdmin.role === 'home_admin') mall = 'home';

      document.getElementById('studioSelectedMall').value = mall;
      
      ['clothes', 'home'].forEach(m => {
        const card = document.getElementById('mallCard_' + m);
        if (card) {
          card.classList.toggle('active', m === mall);
          if (lockRole && currentAdmin.role !== 'super_admin' && currentAdmin.mall !== m) {
            card.style.display = 'none';
          } else {
            card.style.display = 'flex';
          }
        }
      });

      // Populate categories
      const catSelect = document.getElementById('studioCategory');
      const cats = categoriesOptions[mall] || [];
      catSelect.innerHTML = cats.map(c => `<option value="${c.slug}">${c.label}</option>`).join('');

      // Populate Quick Sizes
      const sizesContainer = document.getElementById('studioQuickSizesPills');
      const quickSizes = quickSizesMap[mall] || [];
      sizesContainer.innerHTML = quickSizes.map(s => `
        <span class="size-btn-pill" onclick="toggleStudioSizePill(this, '${s}')">${s}</span>
      `).join('');

      // Show/Hide Sizes Section (Clothes and Shoes have sizes, Home Tools do not)
      const sizesSec = document.getElementById('studioSizesSection');
      if (sizesSec) {
        sizesSec.style.display = (mall === 'home') ? 'none' : 'block';
      }

      // Update chip placeholder
      document.getElementById('studioChip').value = cats[0] ? cats[0].label : '';

      updateStudioLivePreview();
    }

    function onStudioCategoryChange() {
      const catSelect = document.getElementById('studioCategory');
      const selectedText = catSelect.selectedOptions[0] ? catSelect.selectedOptions[0].text : '';
      document.getElementById('studioChip').value = selectedText;
      updateStudioLivePreview();
    }

    function toggleStudioSizePill(el, size) {
      el.classList.toggle('selected');
      const input = document.getElementById('studioSizesInput');
      let currentSizes = input.value ? input.value.split(',').map(s => s.trim()).filter(Boolean) : [];
      
      if (el.classList.contains('selected')) {
        if (!currentSizes.includes(size)) currentSizes.push(size);
      } else {
        currentSizes = currentSizes.filter(s => s !== size);
      }
      input.value = currentSizes.join(', ');
      updateStudioLivePreview();
    }

    function toggleStudioColorPill(el, color) {
      el.classList.toggle('selected');
      const input = document.getElementById('studioColorsInput');
      let currentColors = input.value ? input.value.split(',').map(s => s.trim()).filter(Boolean) : [];
      
      if (el.classList.contains('selected')) {
        if (!currentColors.includes(color)) currentColors.push(color);
      } else {
        currentColors = currentColors.filter(s => s !== color);
      }
      input.value = currentColors.join(', ');
      updateStudioLivePreview();
    }

    function autoCalculateStudioDiscount() {
      const price = parseFloat(document.getElementById('studioPrice').value) || 0;
      const reg = parseFloat(document.getElementById('studioRegularPrice').value) || 0;
      const badgeInput = document.getElementById('studioDiscountBadge');

      if (reg > price && price > 0) {
        const pct = Math.round(((reg - price) / reg) * 100);
        badgeInput.value = 'خصم ' + pct + '%';
      } else {
        badgeInput.value = '';
      }
      updateStudioLivePreview();
    }

    // Image Source Tabs
    function switchStudioImageTab(tab) {
      ['device', 'gallery', 'url'].forEach(t => {
        document.getElementById('imgTabBtn_' + t).classList.toggle('active', t === tab);
        document.getElementById('imgPanel_' + t).style.display = (t === tab) ? 'block' : 'none';
      });
    }

    // Drag and Drop handlers
    function onDropzoneDragOver(e) {
      e.preventDefault();
      document.getElementById('studioDropzone').classList.add('dragover');
    }
    function onDropzoneDragLeave(e) {
      e.preventDefault();
      document.getElementById('studioDropzone').classList.remove('dragover');
    }
    function onDropzoneDrop(e) {
      e.preventDefault();
      document.getElementById('studioDropzone').classList.remove('dragover');
      if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
        uploadFileFromDevice(e.dataTransfer.files[0], 'studio');
      }
    }

    function onStudioFileSelected(input) {
      if (input.files && input.files.length > 0) {
        uploadFileFromDevice(input.files[0], 'studio');
      }
    }

    function onModalFileSelected(input) {
      if (input.files && input.files.length > 0) {
        uploadFileFromDevice(input.files[0], 'modal');
      }
    }

    // Core Device Upload function
    async function uploadFileFromDevice(file, target) {
      if (!file || !file.type.startsWith('image/')) {
        showToast('يرجى اختيار ملف صورة صالح (JPG, PNG, WEBP)');
        return;
      }

      const statusBox = document.getElementById('studioUploadStatus');
      if (statusBox && target === 'studio') {
        statusBox.style.display = 'flex';
        statusBox.innerHTML = '<span>⏳</span> جاري رفع الصورة وحفظها على السيرفر...';
      }

      const reader = new FileReader();
      reader.onload = async () => {
        const base64Data = reader.result;

        // Instant local preview
        if (target === 'studio') {
          document.getElementById('livePreviewImg').src = base64Data;
        }

        try {
          const res = await fetch('/wp-json/paris/v1/upload-image', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              name: file.name,
              data: base64Data
            })
          });

          const result = await res.json();
          if (res.ok && result.ok) {
            showToast('✅ تم رفع الصورة بنجاح من جهازك!');
            if (target === 'studio') {
              document.getElementById('studioFinalImage').value = result.imageUrl;
              if (statusBox) {
                statusBox.innerHTML = '<span>✅</span> تم حفظ الصورة بالسيرفر: <strong>' + result.filename + '</strong>';
              }
              updateStudioLivePreview();
            } else {
              document.getElementById('prodImage').value = result.imageUrl;
            }
          } else {
            showToast('فشل الرفع: ' + (result.error || 'خطأ غير معروف'));
            if (statusBox && target === 'studio') statusBox.style.display = 'none';
          }
        } catch (err) {
          showToast('حدث خطأ أثناء رفع الصورة للسيرفر');
          if (statusBox && target === 'studio') statusBox.style.display = 'none';
        }
      };

      reader.readAsDataURL(file);
    }

    function onStudioUrlInput(url) {
      document.getElementById('studioFinalImage').value = url.trim();
      updateStudioLivePreview();
    }

    // Live Preview Update
    function updateStudioLivePreview() {
      const mall = document.getElementById('studioSelectedMall').value;
      const title = document.getElementById('studioTitle').value.trim() || 'اسم وموديل المنتج يظهر هنا';
      const chip = document.getElementById('studioChip').value.trim() || 'تصنيف المنتج';
      const badge = document.getElementById('studioBadge').value;
      const price = parseFloat(document.getElementById('studioPrice').value) || 0;
      const reg = parseFloat(document.getElementById('studioRegularPrice').value) || 0;
      const discBadge = document.getElementById('studioDiscountBadge').value;
      const imgUrl = document.getElementById('studioFinalImage').value;
      const sizes = document.getElementById('studioSizesInput').value.split(',').map(s => s.trim()).filter(Boolean);

      document.getElementById('livePreviewTitle').innerText = title;
      document.getElementById('livePreviewChip').innerText = chip;
      document.getElementById('livePreviewPrice').innerText = price ? (Number(price).toLocaleString('en-US') + ' ج.م') : '0 ج.م';
      
      let deptText = 'قسم الأزياء والملابس';
      if (mall === 'home') deptText = 'قسم الأدوات المنزلية';
      if (mall === 'shoes') deptText = 'قسم الأحذية والرياضة';
      document.getElementById('livePreviewDept').innerText = deptText;

      if (reg > price && price > 0) {
        document.getElementById('livePreviewOldPrice').innerText = Number(reg).toLocaleString('en-US') + ' ج.م';
        document.getElementById('livePreviewSave').innerText = 'وفّر ' + Number(reg - price).toLocaleString('en-US') + ' ج.م';
        document.getElementById('livePreviewBadge').style.display = 'inline-block';
        document.getElementById('livePreviewBadge').innerText = discBadge || 'خصم';
      } else {
        document.getElementById('livePreviewOldPrice').innerText = '';
        document.getElementById('livePreviewSave').innerText = '';
        document.getElementById('livePreviewBadge').style.display = 'none';
      }

      if (imgUrl) {
        document.getElementById('livePreviewImg').src = imgUrl;
      }

      const sizesBox = document.getElementById('livePreviewSizes');
      if (sizes.length) {
        sizesBox.innerHTML = '<span style="color:#777;font-weight:700;">المقاسات:</span> ' + sizes.slice(0, 5).map(s => `<span style="background:#eee;padding:1px 5px;border-radius:3px;">${s}</span>`).join(' ');
      } else {
        sizesBox.innerHTML = '';
      }
    }

    function resetStudioForm() {
      document.getElementById('studioEditId').value = '';
      document.getElementById('studioTitle').value = '';
      document.getElementById('studioBrand').value = '';
      document.getElementById('studioBadge').value = '';
      document.getElementById('studioChip').value = '';
      document.getElementById('studioPrice').value = '';
      document.getElementById('studioRegularPrice').value = '';
      document.getElementById('studioDiscountBadge').value = '';
      document.getElementById('studioSizesInput').value = '';
      document.getElementById('studioColorsInput').value = '';
      document.getElementById('studioHighlight1').value = '';
      document.getElementById('studioHighlight2').value = '';
      document.getElementById('studioHighlight3').value = '';
      document.getElementById('studioFinalImage').value = '';
      document.getElementById('studioImageUrlInput').value = '';
      document.getElementById('studioUploadStatus').style.display = 'none';
      document.querySelectorAll('#studioQuickSizesPills .size-btn-pill').forEach(b => b.classList.remove('selected'));
      document.querySelectorAll('#studioQuickColorsPills .color-btn-pill').forEach(b => b.classList.remove('selected'));
      updateStudioLivePreview();
    }

    // Save Studio Product
    async function saveStudioProduct() {
      const mall = document.getElementById('studioSelectedMall').value;
      const title = document.getElementById('studioTitle').value.trim();
      const price = parseFloat(document.getElementById('studioPrice').value);

      if (!title) { showToast('يرجى كتابة اسم وموديل المنتج'); return; }
      if (!price || isNaN(price)) { showToast('يرجى تحديد سعر بيع صحيح'); return; }

      const reg = parseFloat(document.getElementById('studioRegularPrice').value) || null;
      const category = document.getElementById('studioCategory').value;
      const chip = document.getElementById('studioChip').value.trim() || document.getElementById('studioCategory').selectedOptions[0].text;
      const brand = document.getElementById('studioBrand').value.trim();
      const badge = document.getElementById('studioBadge').value;
      const discountBadge = document.getElementById('studioDiscountBadge').value.trim();
      const image = document.getElementById('studioFinalImage').value || 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800';
      const sizes = document.getElementById('studioSizesInput').value.split(',').map(s => s.trim()).filter(Boolean);
      const colors = document.getElementById('studioColorsInput').value.split(',').map(s => s.trim()).filter(Boolean);
      const published = document.getElementById('studioPublished').checked;

      const highlights = [
        document.getElementById('studioHighlight1').value.trim(),
        document.getElementById('studioHighlight2').value.trim(),
        document.getElementById('studioHighlight3').value.trim()
      ].filter(Boolean);

      const payload = {
        mall,
        category,
        chip,
        title,
        price,
        regularPrice: reg,
        discountBadge,
        image,
        brand,
        badge,
        sizes,
        colors,
        highlights,
        sale: Boolean(reg && reg > price),
        published
      };

      try {
        const res = await fetch('/wp-json/paris/v1/sync-product', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (res.ok && data.ok) {
          showToast('🎉 تم حفظ ونشر المنتج بنجاح في المتجر!');
          resetStudioForm();
          await loadProducts();
          switchAdminView('list');
        } else {
          showToast('خطأ: ' + (data.error || 'تعذر حفظ المنتج'));
        }
      } catch (err) {
        showToast('حدث خطأ أثناء الاتصال بالسيرفر');
      }
    }

    // Modal Edit Functions
    function openEditProductModal(id) {
      const p = productsList.find(x => x.id === id);
      if (!p) return;

      document.getElementById('editProductId').value = p.id;
      document.getElementById('prodTitle').value = p.title || '';
      document.getElementById('prodBrand').value = p.brand || '';
      document.getElementById('prodBadge').value = p.badge || '';
      document.getElementById('prodMall').value = p.mall || 'clothes';
      onModalMallChange();
      document.getElementById('prodCategory').value = p.category || '';
      document.getElementById('prodPrice').value = p.price || '';
      document.getElementById('prodRegularPrice').value = p.regularPrice || '';
      document.getElementById('prodDiscountBadge').value = p.discountBadge || '';
      document.getElementById('prodSizesInput').value = (p.sizes || []).join(', ');
      document.getElementById('prodColorsInput').value = (p.colors || []).join(', ');
      document.getElementById('prodImage').value = p.image || '';
      document.getElementById('prodPublished').checked = (p.published !== false);

      document.getElementById('productModal').style.display = 'flex';
    }

    function closeProductModal() {
      document.getElementById('productModal').style.display = 'none';
    }

    function onModalMallChange() {
      const mall = document.getElementById('prodMall').value;
      const catSelect = document.getElementById('prodCategory');
      const cats = categoriesOptions[mall] || [];
      catSelect.innerHTML = cats.map(c => `<option value="${c.slug}">${c.label}</option>`).join('');
    }

    function autoCalculateModalDiscount() {
      const price = parseFloat(document.getElementById('prodPrice').value) || 0;
      const reg = parseFloat(document.getElementById('prodRegularPrice').value) || 0;
      const badgeInput = document.getElementById('prodDiscountBadge');
      if (reg > price && price > 0) {
        const pct = Math.round(((reg - price) / reg) * 100);
        badgeInput.value = 'خصم ' + pct + '%';
      } else {
        badgeInput.value = '';
      }
    }

    async function saveModalProduct() {
      const id = document.getElementById('editProductId').value;
      const p = productsList.find(x => x.id == id);
      if (!p) return;

      p.title = document.getElementById('prodTitle').value.trim();
      p.brand = document.getElementById('prodBrand').value.trim();
      p.badge = document.getElementById('prodBadge').value;
      p.mall = document.getElementById('prodMall').value;
      p.category = document.getElementById('prodCategory').value;
      p.price = parseFloat(document.getElementById('prodPrice').value);
      p.regularPrice = parseFloat(document.getElementById('prodRegularPrice').value) || null;
      p.discountBadge = document.getElementById('prodDiscountBadge').value.trim();
      p.sizes = document.getElementById('prodSizesInput').value.split(',').map(s => s.trim()).filter(Boolean);
      p.colors = document.getElementById('prodColorsInput').value.split(',').map(s => s.trim()).filter(Boolean);
      p.image = document.getElementById('prodImage').value.trim();
      p.published = document.getElementById('prodPublished').checked;
      p.sale = Boolean(p.regularPrice && p.regularPrice > p.price);

      const res = await fetch('/wp-json/paris/v1/sync-product', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ ...p, wp_id: id })
      });
      if (res.ok) {
        showToast('تم حفظ التعديلات بنجاح');
        closeProductModal();
        loadProducts();
      } else {
        showToast('تعذر حفظ التعديلات');
      }
    }

    async function deleteProduct(id) {
      if (!confirm('هل أنت متأكد من حذف هذا المنتج نهائياً من المتجر؟')) return;
      const res = await fetch('/wp-json/paris/v1/delete-product', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id })
      });
      if (res.ok) {
        showToast('تم حذف المنتج بنجاح');
        loadProducts();
      } else {
        showToast('تعذر حذف المنتج');
      }
    }

    // Studio Gallery Modal
    async function openStudioGalleryModal(target) {
      galleryTarget = target || 'studio';
      try {
        const res = await fetch('/wp-json/paris/v1/studio-images');
        if (res.ok) {
          const images = await res.json();
          const grid = document.getElementById('studioGalleryGrid');
          if (images.length === 0) {
            grid.innerHTML = '<div style="color:#888; text-align:center; padding:20px;">لم يتم العثور على صور استوديو.</div>';
          } else {
            grid.innerHTML = images.map(img => `
              <div class="gallery-item" onclick="selectStudioImage('${img}')">
                <img src="${img}" loading="lazy">
              </div>
            `).join('');
          }
          document.getElementById('studioGalleryModal').style.display = 'flex';
        }
      } catch (e) {
        showToast('تعذر تحميل صور الاستوديو');
      }
    }

    function closeStudioGalleryModal() {
      document.getElementById('studioGalleryModal').style.display = 'none';
    }

    function selectStudioImage(imgUrl) {
      if (galleryTarget === 'studio') {
        document.getElementById('studioFinalImage').value = imgUrl;
        updateStudioLivePreview();
        const statusBox = document.getElementById('studioUploadStatus');
        if (statusBox) {
          statusBox.style.display = 'flex';
          statusBox.innerHTML = '<span>✅</span> تم اختيار صورة الاستوديو: <strong>' + imgUrl.split('/').pop() + '</strong>';
        }
      } else {
        document.getElementById('prodImage').value = imgUrl;
      }
      closeStudioGalleryModal();
      showToast('تم تحديد صورة الاستوديو بنجاح');
    }

    // Settings Modal
    function openSettingsModal() {
      document.getElementById('settingsModal').style.display = 'flex';
    }
    function closeSettingsModal() {
      document.getElementById('settingsModal').style.display = 'none';
    }
    async function saveSettings() {
      const email = document.getElementById('settingsAdminEmail').value.trim();
      const name = document.getElementById('settingsAdminName').value.trim();
      const password = document.getElementById('settingsNewPassword').value;

      const payload = { email, name };
      if (password) payload.password = password;

      const res = await fetch('/wp-json/paris/v1/auth/change-credentials', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      if (res.ok) {
        showToast('تم تحديث بيانات الحساب بنجاح');
        closeSettingsModal();
        initAuth();
      } else {
        showToast('تعذر تحديث البيانات');
      }
    }

    // CSV Import / Export
    function openImportModal() { document.getElementById('importModal').style.display = 'flex'; }
    function closeImportModal() { document.getElementById('importModal').style.display = 'none'; }
    async function handleCSVUpload() {
      const fileInput = document.getElementById('csvFileInput');
      if (!fileInput.files.length) { showToast('يرجى اختيار ملف CSV أولاً'); return; }
      
      const file = fileInput.files[0];
      const text = await file.text();
      const lines = text.split('\n').map(l => l.trim()).filter(Boolean);
      if (lines.length < 2) { showToast('ملف CSV فارغ أو غير صالح'); return; }

      let imported = 0;
      for (let i = 1; i < lines.length; i++) {
        const cols = lines[i].split(',').map(c => c.trim().replace(/^"|"$/g, ''));
        if (cols.length >= 3) {
          const payload = {
            title: cols[0],
            mall: cols[1] || 'clothes',
            category: cols[2] || 'clothes',
            price: parseFloat(cols[3]) || 150,
            regularPrice: parseFloat(cols[4]) || null,
            image: cols[5] || 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800',
            sizes: cols[6] ? cols[6].split(';').map(s=>s.trim()) : [],
            colors: cols[7] ? cols[7].split(';').map(c=>c.trim()) : [],
            published: true
          };
          await fetch('/wp-json/paris/v1/sync-product', {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
          });
          imported++;
        }
      }
      showToast('تم استيراد ' + imported + ' منتج بنجاح!');
      closeImportModal();
      loadProducts();
    }

    function exportCSV() {
      let csv = 'Title,Mall,Category,Price,RegularPrice,Image,Sizes,Colors\n';
      productsList.forEach(p => {
        const sizes = (p.sizes || []).join(';');
        const colors = (p.colors || []).join(';');
        csv += `"${p.title.replace(/"/g, '""')}",${p.mall},${p.category},${p.price},${p.regularPrice || ''},"${p.image || ''}","${sizes}","${colors}"\n`;
      });
      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'paris_store_products_' + new Date().toISOString().slice(0, 10) + '.csv';
      a.click();
    }

    // Start
    initAuth();
  </script>
</body>
</html>
