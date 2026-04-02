<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($page_title ?? 'MyKPI Track') ?></title>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        html {
            font-size: 13px;
            overflow-x: hidden;
        }

        /* --- CSS Variables for Theming --- */
        :root {
            --theme-primary: #0d6efd;
            --theme-primary-dark: #0a58ca;
            --theme-success: #198754;
            --theme-warning: #ffc107;
            --sidebar-bg: #1a253c;
            --sidebar-logo-text: #ffffff;
            --sidebar-link-text: #adb5bd;
            --sidebar-link-active-text: #ffffff;
            --sidebar-link-active-bg: #0d6efd;
            --sidebar-link-hover-bg: #2a3b5a;
            --sidebar-border: #3a4b6c;
            --sidebar-width-open: 230px;
            --sidebar-width-collapsed: 72px;
            --text-color: #212529;
            --text-color-light: #6c757d;
            --border-color: #dee2e6;
            --card-bg: #ffffff;
            --shadow-sm: 0 .125rem .25rem rgba(0,0,0,.075);
            --shadow-lg: 0 1rem 3rem rgba(0,0,0,.175);
            --border-radius: .375rem;
        }
        
        body.theme-dean {
            --theme-primary: #6f42c1;
            --theme-primary-dark: #59359a;
            --sidebar-bg: #2d1e44;
            --sidebar-logo-text: #ffffff;
            --sidebar-link-text: #c0b8cd;
            --sidebar-link-active-text: #ffffff;
            --sidebar-link-active-bg: #6f42c1;
            --sidebar-link-hover-bg: #402f5a;
            --sidebar-border: #503f6a;
        }
        
        body.theme-hr {
            --theme-primary: #fd7e14;
            --theme-primary-dark: #e67312;
            --sidebar-bg: #883300;
            --sidebar-logo-text: #ffffff;
            --sidebar-link-text: #c9bbae;
            --sidebar-link-active-text: #ffffff;
            --sidebar-link-active-bg: #e65600;
            --sidebar-link-hover-bg: #4a3a2a;
            --sidebar-border: #5a4a3a;
        }

        body.theme-admin {
            --theme-primary: #28a745;          /* green (distinct from all other roles) */
            --theme-primary-dark: #218838;
            --sidebar-bg: #1b3a1b;             /* deep green sidebar */
            --sidebar-logo-text: #ffffff;
            --sidebar-link-text: #c3e6cb;
            --sidebar-link-active-text: #ffffff;
            --sidebar-link-active-bg: #28a746ff;
            --sidebar-link-hover-bg: #21883791;
            --sidebar-border: #218838;
        }
        /* --- End of Theming --- */


        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.45;
        }

        /* --- Sidebar Layout --- */
        .sidebar {
            width: var(--sidebar-width-open);
            min-width: var(--sidebar-width-open);
            background-color: var(--sidebar-bg);
            color: var(--sidebar-link-text);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            z-index: 100;
            transition: width 0.3s ease, min-width 0.3s ease;
        }

        .sidebar-header {
            padding: 0.75rem 1.5rem; /* give more room for a taller logo */
            border-bottom: 1px solid var(--sidebar-border);
            transition: padding 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        
        .logo-wrapper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
            text-decoration: none;
            color: var(--sidebar-logo-text);
            transition: all 0.3s ease;
        }
        .logo-img {
            height: 95px;
            width: auto;
            margin-bottom: 0;
            transition: all 0.3s ease;
            filter: brightness(1.1) drop-shadow(0 4px 10px rgba(0, 0, 0, 0.45));
        }
        .logo-wrapper span {
            font-size: 1.15rem;
            font-weight: 600;
            transition: all 0.3s ease;
            white-space: nowrap;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.6);
        }

        .sidebar-toggle-wrapper {
            padding: 0;
            text-align: center;
        }
        .sidebar-toggle {
            height: 40px;
            width: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            background-color: transparent;
            color: var(--sidebar-link-text);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.4rem;
        }
        .sidebar-toggle:hover {
            background-color: var(--sidebar-link-hover-bg);
            color: var(--sidebar-link-active-text);
        }
        .sidebar-toggle i {
            transition: transform 0.3s ease;
        }

        .sidebar-nav {
            flex-grow: 1;
            padding-top: 1rem;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-item {
            display: block;
            margin: 0.25rem 1rem;
            border-radius: 0.375rem;
            transition: all 0.2s ease;
        }
        
        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: flex-start; /* align items left; arrow will use auto margin */
            padding: 0.65rem 1.2rem;
            color: var(--sidebar-link-text);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            position: relative;
            white-space: normal; /* allow label wrapping */
        }
        .sidebar-link-main {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0; /* allow flex children to shrink so truncation works */
            width: 100%;
            justify-content: flex-start;
        }
        .sidebar-link-main i { font-size: 1.1rem; line-height: 1; transition: all 0.3s ease; margin-right: 0.6rem; }
        /* Ensure icon and label always have spacing, even when markup omits .sidebar-link-main */
        .sidebar-link > i, .sidebar-link .bi { margin-right: 0.6rem; flex-shrink: 0; }
        .sidebar-link-main span {
            transition: opacity 0.3s ease;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            line-clamp: 2; /* standard property */
            -webkit-line-clamp: 2; /* limit to 2 lines */
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: calc(var(--sidebar-width-open) - 120px);
            line-height: 1.1rem;
        }

        /* Put arrow to the far right when present */
        .sidebar-link .arrow { margin-left: auto; }
        
        .sidebar-item:hover { 
            background-color: var(--sidebar-link-hover-bg); 
        }
        .sidebar-item:hover > .sidebar-link {
            color: #fff;
        }
        
        .sidebar-item.active > .sidebar-link {
            color: var(--sidebar-link-active-text);
            font-weight: 600;
        }
        .sidebar-item.active > .sidebar-link:not(.has-arrow) {
            background-color: var(--sidebar-link-hover-bg);
        }
        .sidebar-item.active > .sidebar-link:not(.has-arrow)::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 70%; 
            width: 4px;
            background-color: var(--theme-primary);
            border-radius: 0 2px 2px 0;
            transition: all 0.3s ease;
        }
        

        /* === SUB-MENU STYLES === */
        .sidebar-link .arrow {
            font-family: 'bootstrap-icons';
            font-size: 0.8rem;
            transition: transform 0.3s ease;
        }
        .sidebar-link .arrow::before {
            content: '\F282'; /* bi-chevron-right */
        }
        .sidebar-item.open > .sidebar-link .arrow {
            transform: rotate(90deg);
        }
        
        .sub-menu {
            list-style: none;
            padding: 0.25rem 0 0.25rem 2.5rem; /* Indent */
            display: none; /* Hidden by default */
            background-color: rgba(0,0,0,0.1);
            margin: 0 0.5rem 0.25rem 0.5rem;
            border-radius: 0.375rem;
        }
        .sidebar-item.open > .sub-menu {
            display: block;
        }
        .sub-menu-item {
            position: relative;
            padding: 0.5rem 1.75rem;
        }
        .sub-menu-link {
            color: var(--sidebar-link-text);
            text-decoration: none;
            font-size: 0.9rem;
            display: block;
        }
        .sub-menu-item:hover {
            color: #fff;
        }
        .sub-menu-item.active > .sub-menu-link {
            color: var(--sidebar-link-active-text);
            font-weight: 600;
        }
        .sub-menu-item.active::before {
             content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 8px;
            width: 8px;
            background-color: var(--theme-primary);
            border-radius: 50%;
        }
        /* === END SUB-MENU === */


        .sidebar-footer {
            padding: 0.75rem 1.2rem;
            border-top: 1px solid var(--sidebar-border);
            display: flex;
            justify-content: flex-end;
            align-items: center;
            transition: all 0.3s ease;
        }
        .user-info {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
            transition: opacity 0.3s ease, width 0.3s ease, visibility 0.3s ease;
            white-space: nowrap;
        }
        .user-info strong {
            color: #fff;
            font-weight: 500;
        }
        .user-info small {
            text-transform: capitalize;
        }
        .logout-btn {
            color: var(--sidebar-link-text);
            font-size: 1.25rem;
            text-decoration: none;
            padding: 0.25rem;
            transition: all 0.3s ease;
        }
        .logout-btn:hover {
            color: #fff;
        }
        

        /* --- Main Content Area --- */
        .main-content {
            flex-grow: 1;
            margin-left: var(--sidebar-width-open);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            max-width: 100vw;
            overflow-x: hidden;
            transition: margin-left 0.3s ease;
        }

        .content-header {
            background: #d3d3d3;
            padding: 0.6rem 1rem;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            z-index: 50;
        }
        .header-controls {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .notification-icon {
            position: relative;
            font-size: 1.5rem;
            color: #6c757d;
            text-decoration: none;
        }
        .notification-icon:hover { color: #333; }
        .notification-icon .badge {
            position: absolute;
            top: -5px;
            right: -10px;
            font-size: 0.6rem;
        }

        .content-body {
            flex-grow: 1;
            padding: 1rem;
            max-width: 100%;
            overflow-x: hidden;
        }
        
        
        /* === Page Header (Title & Breadcrumbs) === */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        .page-title {
            font-size: 1.6rem;
            font-weight: 600;
            color: var(--text-color);
            margin: 0;
            line-height: 1.2;
        }
        .page-subtitle {
            margin-bottom: 0;
            font-size: 0.95rem;
        }
        .breadcrumbs-nav ol {
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            font-size: 0.9rem;
        }
        .breadcrumbs-nav li { 
            color: var(--text-color-light); 
        }
        .breadcrumbs-nav li:not(:last-child)::after { 
            content: '>'; 
            margin: 0 0.5rem; 
            color: #adb5bd; 
        }
        .breadcrumbs-nav li.active { 
            color: var(--text-color); 
            font-weight: 500; 
        }
        .breadcrumbs-nav a { 
            color: var(--theme-primary); 
            text-decoration: none; 
        }
        .breadcrumbs-nav a:hover { 
            text-decoration: underline; 
        }
        /* === END Page Header === */


        .btn-theme-primary {
            background-color: var(--theme-primary);
            border-color: var(--theme-primary);
            color: #fff;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-theme-primary:hover {
            background-color: var(--theme-primary-dark);
            border-color: var(--theme-primary-dark);
            color: #fff;
        }

        .card-header {
            font-weight: 600;
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
            padding: 0.7rem 0.95rem;
        }

        .main-content .card {
            border-radius: 0.5rem;
        }
        .main-content .card-body {
            padding: 0.8rem;
        }
        .main-content .table > :not(caption) > * > * {
            padding: 0.45rem 0.6rem;
        }
        .main-content .btn {
            font-size: 0.88rem;
            padding: 0.3rem 0.65rem;
        }
        .main-content .form-control,
        .main-content .form-select,
        .main-content .input-group-text {
            font-size: 0.88rem;
            padding-top: 0.35rem;
            padding-bottom: 0.35rem;
        }
        .main-content canvas {
            max-height: 200px;
        }
        
        /* --- Notification Panel Styles --- */
        .notification-panel {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            max-width: 90vw;
            height: 100vh;
            background: #fff;
            box-shadow: -4px 0 12px rgba(0,0,0,0.1);
            z-index: 1051;
            transition: right 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
        }
        .notification-panel.open { right: 0; }
        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #dee2e6;
        }
        .notification-header h5 { margin: 0; font-weight: 600; }
        .notification-body { flex-grow: 1; overflow-y: auto; padding: 1.5rem; }
        .notification-item {
            display: flex;
            gap: 1rem;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid #f1f1f1;
        }
        .notification-item:last-child { border-bottom: 0; margin-bottom: 0; }
        .notification-icon-wrapper { font-size: 1.5rem; color: var(--theme-primary); }
        .notification-content p { margin: 0; font-weight: 500; color: #333; font-size: 0.95rem; }
        .notification-content small { color: #6c757d; font-size: 0.85rem; }
        
        .notification-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.3);
            z-index: 1050;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease;
        }
        .notification-overlay.open { opacity: 1; visibility: visible; }


        /* --- COLLAPSED SIDEBAR STYLES --- */
        .sidebar-collapsed .sidebar {
            width: var(--sidebar-width-collapsed);
            min-width: var(--sidebar-width-collapsed);
        }
        .sidebar-collapsed .main-content {
            margin-left: var(--sidebar-width-collapsed);
        }
        .sidebar-collapsed .sidebar-header {
            justify-content: center;
            padding: 0.75rem 0.4rem;
            height: 78px;
            align-items: center;
        }
        .sidebar-collapsed .logo-wrapper {
            opacity: 0;
            visibility: hidden;
            width: 0;
            height: 0;
        }
        .sidebar-collapsed .sidebar-toggle {
            opacity: 1;
            visibility: visible;
        }
        .sidebar-collapsed .sidebar-toggle i {
            transform: rotate(180deg);
        }
        .sidebar-collapsed .sidebar-link-main span,
        .sidebar-collapsed .sidebar-link .arrow {
            opacity: 0;
            width: 0;
            visibility: hidden;
        }
        .sidebar-collapsed .sidebar-link {
            justify-content: center;
            padding: 0.5rem 0.7rem;
            border-radius: 0.5rem;
        }
        .sidebar-collapsed .sidebar-item {
             margin: 0.25rem 0.5rem;
        }
        .sidebar-collapsed .sidebar-link-main i {
            font-size: 1.15rem;
            gap: 0;
        }
        .sidebar-collapsed .sidebar-item.active > .sidebar-link:not(.has-arrow)::before {
            height: 100%;
            border-radius: 0;
        }
        .sidebar-collapsed .sidebar-footer {
            padding: 1rem 0.5rem;
            justify-content: center;
        }
        .sidebar-collapsed .user-info {
            opacity: 0;
            width: 0;
            visibility: hidden;
        }
        .sidebar-collapsed .sub-menu {
            display: none !important; /* Sub-menus are always hidden when collapsed */
        }
        .sidebar-collapsed .sidebar-item.open > .sidebar-link .arrow {
            transform: none; /* Don't rotate arrow when collapsed */
        }


        /* ... (Vertical Timeline CSS remains the same) ... */
        .timeline-container { padding: 20px 0; }
        .timeline { list-style: none; padding: 0; margin: 0; position: relative; }
        .timeline::before { content: ''; position: absolute; top: 10px; bottom: 10px; left: 20px; width: 3px; background-color: #e9ecef; border-radius: 3px; }
        .timeline-item { margin-bottom: 20px; position: relative; padding-left: 55px; }
        .timeline-icon { position: absolute; left: 0; top: 0; width: 40px; height: 40px; border-radius: 50%; background-color: #ffc107 !important; color: #333 !important; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; font-weight: bold; z-index: 2; border: 3px solid #ffffff; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .timeline-card { background: var(--card-bg); border: 1px solid var(--border-color); border-radius: var(--border-radius); padding: 20px; position: relative; box-shadow: var(--shadow-sm); transition: all 0.3s ease; }
        .timeline-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
        .timeline-card-title { font-weight: 600; font-size: 1.1rem; color: var(--theme-primary); margin-bottom: 5px; }
        .timeline-card-body { font-size: 0.95rem; color: var(--text-color-light); }
        .timeline-card-link { text-decoration: none; font-weight: 500; }
        .timeline-card-link i { transition: transform 0.2s ease; }
        .timeline-card-link:hover i { transform: translateX(4px); }
        ul.timeline .timeline-item.status-done .timeline-icon { background-color: #28a745 !important; color: #fff !important; }
        ul.timeline .timeline-item.status-pending .timeline-icon { background-color: #ffc107 !important; color: #333 !important; }

        /* ... (Stepper Timeline CSS remains the same) ... */
        .stepper-wrapper { display: flex; justify-content: space-between; margin-bottom: 2rem; }
        .stepper-item { position: relative; display: flex; flex-direction: column; align-items: center; flex: 1; }
        .stepper-item::before { position: absolute; content: ""; border-bottom: 3px solid #e0e0e0; width: 100%; top: 20px; left: -50%; z-index: 2; }
        .stepper-item::after { position: absolute; content: ""; border-bottom: 3px solid #e0e0e0; width: 100%; top: 20px; left: 50%; z-index: 2; }
        .stepper-counter { position: relative; z-index: 5; display: flex; justify-content: center; align-items: center; width: 40px; height: 40px; border-radius: 50%; background: #e0e0e0; border: 3px solid #e0e0e0; color: #fff; font-weight: 600; transition: all 0.3s ease; }
        .stepper-title { margin-top: 0.5rem; font-size: 0.8rem; font-weight: 500; text-align: center; color: #6c757d; transition: all 0.3s ease; }
        .stepper-item.active .stepper-counter { background-color: #fff; border-color: var(--theme-primary); color: var(--theme-primary); }
        .stepper-item.active .stepper-title { color: var(--theme-primary); font-weight: 600; }
        .stepper-item.active::after { border-color: var(--theme-primary); }
        .stepper-item.completed .stepper-counter { background-color: var(--theme-success); border-color: var(--theme-success); color: #fff; }
        .stepper-item.completed .stepper-title { color: #333; }
        .stepper-item.completed::after { border-color: var(--theme-success); }
        .stepper-item.completed .stepper-counter::before { content: '\F26E'; font-family: 'bootstrap-icons'; font-size: 1.2rem; font-weight: bold; }
        .stepper-item:first-child::before { content: none; }
        .stepper-item:last-child::after { content: none; }
        
        .stepper-item a { text-decoration: none; transition: all 0.3s ease; }
        .stepper-item a:hover .stepper-counter { transform: scale(1.1); box-shadow: 0 0 12px rgba(0,0,0,0.1); }
        .stepper-item a:hover .stepper-title { color: var(--theme-primary-dark); }
        .stepper-item:not(.active):not(.completed) a { opacity: 0.7; }
        .stepper-item:not(.active):not(.completed) a:hover { opacity: 1.0; }

        /* Hide numeric counter when complete and show check icon */
        .stepper-item.step-complete .stepper-counter .stepper-num,
        .stepper-item.completed .stepper-counter .stepper-num { visibility: hidden; }
        .stepper-item.step-complete .stepper-counter::after,
        .stepper-item.completed .stepper-counter::after {
            content: '\F26E'; font-family: 'bootstrap-icons'; font-size: 1.15rem;
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #fff;
        }

        /* Connector coloring */
        .stepper-item::before { background-color: #e9ecef; }
        .stepper-item.step-complete::before, .stepper-item.step-complete::after { background-color: #198754; }
        .stepper-item.active::before { background-color: #198754; }
        .stepper-item.active::after { background-color: #e9ecef; }

    </style>
</head>

<?php
    $themeClass = 'theme-lecturer'; // Default
    if (isset($role) && $role === 'dean') {
        $themeClass = 'theme-dean';
    } elseif (isset($role) && $role === 'hr') {
        $themeClass = 'theme-hr';
    } elseif (isset($role) && $role === 'admin') {
        $themeClass = 'theme-admin';
    }

    // Variables for sidebar active state
    $current_path = $current_path ?? '';
    $current_sub_path = $current_sub_path ?? '';
    // Fallback: If on any admin/departments page, force sidebar highlight
    if ($role === 'admin' && empty($current_path)) {
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        if (strpos($requestUri, '/admin/departments') === 0) {
            $current_path = 'admin/departments';
        }
    }
    
    // Ensure notifications array is set to avoid errors
    if (!isset($notifications)) {
        $notifications = [];
    }
?>
<body class="<?= $themeClass ?>">

    <div class="sidebar">
        
        <div class="sidebar-header">
            <a href="/dashboard" class="logo-wrapper">
                <img src="/assets/img/mykpi-logo.png" 
                     alt="MyKPI Track Logo" 
                     class="logo-img"
                     onerror="this.src='https://placehold.co/100x100/FFFFFF/333333?text=Logo'">
                <span>MyKPI Track</span>
            </a>
            
            <div class="sidebar-toggle-wrapper">
                <button class="sidebar-toggle" id="sidebar-toggle" title="Toggle Sidebar">
                    <i class="bi bi-chevron-left"></i>
                </button>
            </div>
        </div>


        <nav class="sidebar-nav">
            <?php if (isset($role) && $role === 'lecturer'): ?>
                <li class="sidebar-item <?= ($current_path == 'dashboard') ? 'active' : '' ?>">
                    <a href="/dashboard" class="sidebar-link">
                        <div class="sidebar-link-main">
                            <i class="bi bi-grid-fill"></i> <span>Dashboard</span>
                        </div>
                    </a>
                </li>

                <li class="sidebar-item <?= ($current_path == 'promotion/workflow') ? 'active' : '' ?>">
                        <a class="sidebar-link" href="/promotion/workflow">
                            <div class="sidebar-link-main">
                                <i class="bi bi-diagram-3-fill"></i><span>Application Status</span>
                            </div>
                        </a>
                </li>

                <li class="sidebar-item <?= ($current_path == 'applications') ? 'active' : '' ?>">
                    <a href="/applications" class="sidebar-link">
                        <div class="sidebar-link-main">
                            <i class="bi bi-clock-history"></i> <span>Application List</span>
                        </div>
                    </a>
                </li>
                
                <li class="sidebar-item <?= ($current_path == 'document') ? 'active' : '' ?>">
                    <a href="/document" class="sidebar-link">
                        <div class="sidebar-link-main">
                            <i class="bi bi-file-earmark-text"></i> <span>Promotion Workflow</span>
                        </div>
                    </a>
                </li>

                <li class="sidebar-item <?= ($current_path == 'profile') ? 'active' : '' ?>">
                    <a href="/profile" class="sidebar-link sidebar-link-profile-direct">
                        <div class="sidebar-link-main">
                            <i class="bi bi-person-circle"></i> <span>My Profile</span>
                        </div>
                    </a>
                    <a href="#" class="sidebar-link has-arrow sidebar-link-profile-menu" data-bs-toggle="collapse" data-bs-target="#profile-submenu" aria-expanded="<?= ($current_path == 'profile') ? 'true' : 'false' ?>">
                        <div class="sidebar-link-main" style="width:100%; display:flex; align-items:center; justify-content:space-between;">
                            <span style="display:flex; align-items:center;"><i class="bi bi-person-circle"></i> <span>My Profile</span></span>
                            <i class="arrow"></i>
                        </div>
                    </a>
                    <ul class="sub-menu collapse sidebar-profile-submenu" id="profile-submenu">
                        <li class="sub-menu-item <?= ($current_sub_path == 'profile') ? 'active' : '' ?>">
                            <a href="/profile" class="sub-menu-link">Edit Profile</a>
                        </li>
                        <li class="sub-menu-item <?= ($current_sub_path == 'profile/details') ? 'active' : '' ?>">
                            <a href="/profile/details" class="sub-menu-link">Details Information</a>
                        </li>
                    </ul>
                    <style>
                    /* Show direct profile link only in collapsed mode, submenu only in expanded */
                    .sidebar-link-profile-direct { display: none; }
                    .sidebar-link-profile-menu, .sidebar-profile-submenu { display: block; }
                    body.sidebar-collapsed .sidebar-link-profile-direct { display: block !important; }
                    body.sidebar-collapsed .sidebar-link-profile-menu, body.sidebar-collapsed .sidebar-profile-submenu { display: none !important; }
                    </style>
                </li>

                <?php elseif (isset($role) && $role == 'dean'): ?>
                    <li class="sidebar-item <?= ($current_path == 'dashboard') ? 'active' : '' ?>">
                        <a class="sidebar-link" href="/dashboard">
                            <div class="sidebar-link-main">
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </div>
                        </a>
                    </li>

                    <li class="sidebar-item <?= ($current_path == 'application/document') ? 'active' : '' ?>">
                        <a class="sidebar-link" href="/application/document">
                            <div class="sidebar-link-main">
                                <i class="bi bi-folder-check"></i>
                                <span>Application and Document</span>
                            </div>
                        </a>
                    </li>

                <?php elseif ($role === 'hr'): ?>
                    <li class="sidebar-item <?= ($current_path == 'dashboard') ? 'active' : '' ?>">
                        <a class="sidebar-link" href="/dashboard">
                            <div class="sidebar-link-main">
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </div>
                        </a>
                    </li>
                    
                    <li class="sidebar-item <?= ($current_path == 'application/document') ? 'active' : '' ?>">
                        <a class="sidebar-link" href="/application/document">
                            <div class="sidebar-link-main">
                                <i class="bi bi-folder-check"></i>
                                <span>Application and Document</span>
                            </div>
                        </a>
                    </li>

                <?php elseif ($role === 'admin'): ?>
                    <li class="sidebar-item <?= ($current_path == 'admin') ? 'active' : '' ?>">
                        <a class="sidebar-link" href="/admin">
                            <div class="sidebar-link-main">
                                <i class="bi bi-speedometer2"></i>
                                <span>Admin Dashboard</span>
                            </div>
                        </a>
                    </li>
                    <li class="sidebar-item <?= ($current_path == 'admin/users') ? 'active' : '' ?>">
                        <a class="sidebar-link" href="/admin/users">
                            <div class="sidebar-link-main">
                                <i class="bi bi-people-fill"></i>
                                <span>User Information</span>
                            </div>
                        </a>
                    </li>
                    <li class="sidebar-item <?= ($current_path == 'admin/kpi-criteria') ? 'active' : '' ?>">
                        <a class="sidebar-link" href="/admin/kpi-criteria">
                            <div class="sidebar-link-main">
                                <i class="bi bi-graph-up-arrow"></i>
                                <span>KPI Promotion Criteria</span>
                            </div>
                        </a>
                    </li>

                    <li class="sidebar-item <?= ($current_path == 'admin/faculties') ? 'active' : '' ?>">
                        <a class="sidebar-link" href="/admin/faculties">
                            <div class="sidebar-link-main">
                                <i class="bi bi-building"></i>
                                <span>Faculties</span>
                            </div>
                        </a>
                    </li>
                    <li class="sidebar-item <?= ($current_path == 'admin/disciplines') ? 'active' : '' ?>">
                        <a class="sidebar-link" href="/admin/disciplines">
                            <div class="sidebar-link-main">
                                <i class="bi bi-diagram-3"></i>
                                <span>Disciplines</span>
                            </div>
                        </a>
                    </li>
                    <li class="sidebar-item <?= ($current_path == 'admin/tracks') ? 'active' : '' ?>">
                        <a class="sidebar-link" href="/admin/tracks">
                            <div class="sidebar-link-main">
                                <i class="bi bi-signpost-split"></i>
                                <span>Tracks</span>
                            </div>
                        </a>
                    </li>
                <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            
            <a href="/logout" class="logout-btn" title="Sign Out" style="margin-left: auto;">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="main-content">
        
        <header class="content-header">
            <div class="header-controls" style="display: flex; align-items: center; gap: 1.2rem;">
                <div class="user-info-header" style="display: flex; flex-direction: column; align-items: flex-end; justify-content: center; line-height: 1.1;">
                    <strong style="font-size: 1.08rem; font-weight: 700; color: #212529; letter-spacing: 0.01em;"><?= esc($name) ?></strong>
                    <?php
                        $rawFaculty = session()->get('faculty') ?? '';
                        // Remove trailing "UPSI" if present
                        $displayFaculty = trim(preg_replace('/\s*UPSI$/', '', $rawFaculty));
                    ?>
                    <?php if (($role ?? '') === 'lecturer' || ($role ?? '') === 'dean'): ?>
                        <span style="font-size: 0.9rem; color: #6c757d; font-weight: 400;">
                            <?= ucfirst($role) ?> | <?= esc($displayFaculty) ?>
                        </span>
                    <?php elseif (($role ?? '') === 'hr'): ?>
                        <span style="font-size: 0.97rem; color: #6c757d; font-weight: 400;">HR</span>
                    <?php elseif (($role ?? '') === 'admin'): ?>
                        <span style="font-size: 0.97rem; color: #6c757d; font-weight: 400;">Admin</span>
                    <?php else: ?>
                        <span style="font-size: 0.97rem; color: #6c757d; font-weight: 400;">User</span>
                    <?php endif; ?>
                </div>
                <a href="#" class="notification-icon" id="notification-toggle" title="Notifications" style="font-size: 2rem; color: #d3ab3eff;">
                    <i class="bi bi-bell-fill"></i>
                    <?php if (count($notifications) > 0): ?>
                        <span class="badge rounded-pill bg-danger" style="font-size: 0.7rem; top: -7px; right: -12px; padding: 0.25em 0.5em;"><?= count($notifications) ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </header>
        
        <div class="content-body">
            
            <div class="page-header">
                <div>
                    <h1 class="page-title"><?= esc($page_title ?? 'Dashboard') ?></h1>
                    <p class="page-subtitle"><?= esc($page_subtitle ?? 'Welcome') ?></p>
                </div>
                <div>
                    <nav class="breadcrumbs-nav">
                        <ol>
                            <?php if (isset($breadcrumbs)): ?>
                                <?php foreach ($breadcrumbs as $crumb): ?>
                                    <?php if (isset($crumb['active']) && $crumb['active']): ?>
                                        <li class="active"><?= esc($crumb['name']) ?></li>
                                    <?php else: ?>
                                        <li><a href="<?= esc($crumb['url']) ?>"><?= esc($crumb['name']) ?></a></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ol>
                    </nav>
                </div>
            </div>
            <?php
            if (isset($page_content)) {
                $view_path = APPPATH . 'Views/' . $page_content . '.php';
                if (file_exists($view_path)) {
                    include($page_content . '.php');
                } else {
                    echo "<div class='alert alert-danger'>View file not found: " 
                         . esc($view_path) 
                         . "</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>
                        <strong>Error:</strong> Content page not specified by controller.
                      </div>";
            }
            ?>

        </div>

    </div>
    
    <div class="notification-panel" id="notification-panel">
        <div class="notification-header">
            <h5>Notifications</h5>
            <button type="button" class="btn-close" id="notification-close"></button>
        </div>
        <div class="notification-body">
            <?php if (count($notifications) > 0): ?>
                <?php foreach ($notifications as $notif): ?>
                    <?php $isRead = isset($notif['is_read']) && $notif['is_read']; ?>
                    <div class="notification-item<?= $isRead ? ' notification-read' : ' notification-unread' ?>" data-notif-id="<?= esc($notif['id'] ?? '') ?>">
                        <div class="notification-icon-wrapper">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>
                        <div class="notification-content">
                            <p><?= esc($notif['message']) ?></p>
                            <small><?= esc($notif['time']) ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center p-4 text-muted">
                    <i class="bi bi-bell-slash fs-1 mb-2"></i>
                    <p>No new notifications</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="notification-overlay" id="notification-overlay"></div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Notification Panel JS
        (function() {
            // CSRF tokens for AJAX (kept in sync with server responses)
            var CI_CSRF_NAME = '<?= csrf_token() ?>';
            var CI_CSRF_HASH = '<?= csrf_hash() ?>';

            const toggleBtn = document.getElementById('notification-toggle');
            const closeBtn = document.getElementById('notification-close');
            const overlay = document.getElementById('notification-overlay');
            const panel = document.getElementById('notification-panel');

            function openPanel(e) {
                if (e) e.preventDefault();
                panel.classList.add('open');
                overlay.classList.add('open');

                    // Attach click handlers to notification items to mark individually when clicked
                    try {
                        document.querySelectorAll('#notification-panel .notification-item').forEach(function(item){
                            item.addEventListener('click', function(e){
                                var nid = this.getAttribute('data-notif-id');
                                if (!nid) return;
                                // if already marked read, do nothing
                                if (this.classList.contains('notification-read')) return;

                                var fd = new FormData();
                                fd.set(CI_CSRF_NAME, CI_CSRF_HASH);

                                fetch('/notifications/mark-read/' + encodeURIComponent(nid), {
                                    method: 'POST',
                                    body: fd,
                                    credentials: 'same-origin',
                                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                                }).then(function(res){
                                    return res.text().then(function(text){
                                        var json = {};
                                        try { json = text ? JSON.parse(text) : {}; } catch(e) { json = {}; }
                                        if (json && json.csrf_name && json.csrf_hash) {
                                            CI_CSRF_NAME = json.csrf_name;
                                            CI_CSRF_HASH = json.csrf_hash;
                                        }
                                        if (res.ok) {
                                            // mark this item as read visually
                                            item.classList.remove('notification-unread');
                                            item.classList.add('notification-read');
                                            item.style.opacity = '0.6';
                                            // decrement badge count
                                            var badge = toggleBtn.querySelector('.badge');
                                            if (badge) {
                                                var count = parseInt(badge.textContent || '0', 10);
                                                if (!isNaN(count)) {
                                                    count = Math.max(0, count - 1);
                                                    if (count === 0) badge.remove();
                                                    else badge.textContent = count;
                                                        try {
                                                            // Broadcast updated count to other open pages/tabs
                                                            localStorage.setItem('notifications-updated', JSON.stringify({ time: Date.now(), unread: count }));
                                                        } catch (e) { console.error(e); }
                                                }
                                            }
                                        }
                                    });
                                }).catch(function(err){
                                    console.error('Failed to mark notification read', err);
                                });
                            });
                        });
                    } catch(e){ console.error(e); }
            }

            function closePanel() {
                panel.classList.remove('open');
                overlay.classList.remove('open');
                // Mark all notifications as read when the panel is closed
                try {
                    var fd = new FormData();
                    fd.set(CI_CSRF_NAME, CI_CSRF_HASH);
                    fetch('/notifications/mark-read', {
                        method: 'POST',
                        body: fd,
                        credentials: 'same-origin',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    }).then(function(res){
                        return res.text().then(function(text){
                            var json = {};
                            try { json = text ? JSON.parse(text) : {}; } catch(e) { json = {}; }
                            if (json && json.csrf_name && json.csrf_hash) {
                                CI_CSRF_NAME = json.csrf_name;
                                CI_CSRF_HASH = json.csrf_hash;
                            }
                            if (res.ok) {
                                // remove badge
                                var badge = toggleBtn ? toggleBtn.querySelector('.badge') : null;
                                if (badge) badge.remove();
                                // mark all items visually read
                                document.querySelectorAll('#notification-panel .notification-item').forEach(function(it){
                                    it.classList.remove('notification-unread');
                                    it.classList.add('notification-read');
                                    it.style.opacity = '0.6';
                                });
                                try { localStorage.setItem('notifications-updated', JSON.stringify({ time: Date.now(), unread: 0 })); } catch(e) {}
                            }
                        });
                    }).catch(function(err){ console.error('Failed to mark notifications read', err); });
                } catch(e) { console.error(e); }
            }

            if(toggleBtn) toggleBtn.addEventListener('click', openPanel);
            if(closeBtn) closeBtn.addEventListener('click', closePanel);
            if(overlay) overlay.addEventListener('click', closePanel);
        })();
        // Listen for notification updates made in other tabs/pages and sync badge
        (function(){
            window.addEventListener('storage', function(e){
                if (!e || !e.key) return;
                if (e.key !== 'notifications-updated') return;
                try {
                    var data = JSON.parse(e.newValue || '{}');
                    var newCount = parseInt(data.unread || 0, 10);
                    var toggle = document.getElementById('notification-toggle');
                    if (!toggle) return;
                    var badge = toggle.querySelector('.badge');
                    if (newCount > 0) {
                        if (badge) {
                            badge.textContent = newCount;
                        } else {
                            var span = document.createElement('span');
                            span.className = 'badge rounded-pill bg-danger';
                            span.style.fontSize = '0.7rem';
                            span.style.top = '-7px';
                            span.style.right = '-12px';
                            span.style.padding = '0.25em 0.5em';
                            span.textContent = newCount;
                            toggle.appendChild(span);
                        }
                    } else {
                        if (badge) badge.remove();
                    }
                } catch (err) { console.error('Failed to apply notifications-updated', err); }
            });
        })();
    </script>
    <?php $flashSuccess = session()->getFlashdata('success'); $flashError = session()->getFlashdata('error'); ?>
    <script>
        (function(){
            var msg = <?= json_encode($flashSuccess ?? $flashError ?? '') ?>;
            var isSuccess = <?= json_encode((bool)$flashSuccess) ?>;
            if (!msg) return;

            // If this page has its own submission success modal,
            // skip showing the generic flash modal to avoid double popups.
            if (isSuccess && document.getElementById('submissionSuccessModal')) {
                return;
            }

            // Use Bootstrap modal if available to show a centered big message
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var modalEl = document.createElement('div');
                modalEl.className = 'modal fade';
                modalEl.tabIndex = -1;
                modalEl.innerHTML = '<div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header '+(isSuccess? 'bg-success text-white':'bg-danger text-white')+'"><h5 class="modal-title">'+(isSuccess? 'Success':'Error')+'</h5></div><div class="modal-body text-center"><p class="mb-0">'+msg+'</p></div></div></div>';
                document.body.appendChild(modalEl);
                try {
                    var m = new bootstrap.Modal(modalEl, {backdrop: 'static', keyboard: false});
                    m.show();
                    setTimeout(function(){ try{ m.hide(); modalEl.remove(); }catch(e){} }, 3000);
                } catch(e) {
                    console.error(e);
                }
                return;
            }

            // Fallback: centered overlay box
            var overlay = document.createElement('div');
            overlay.style.position = 'fixed';
            overlay.style.left = 0;
            overlay.style.top = 0;
            overlay.style.width = '100%';
            overlay.style.height = '100%';
            overlay.style.display = 'flex';
            overlay.style.alignItems = 'center';
            overlay.style.justifyContent = 'center';
            overlay.style.zIndex = 1080;
            var box = document.createElement('div');
            box.style.background = '#fff';
            box.style.padding = '30px';
            box.style.borderRadius = '8px';
            box.style.boxShadow = '0 10px 30px rgba(0,0,0,0.2)';
            box.style.maxWidth = '600px';
            box.style.textAlign = 'center';
            var title = document.createElement('h4');
            title.textContent = isSuccess? 'Success' : 'Error';
            title.style.marginBottom = '10px';
            title.style.color = isSuccess? '#155724' : '#721c24';
            var p = document.createElement('p');
            p.innerHTML = msg;
            p.style.margin = 0;
            box.appendChild(title);
            box.appendChild(p);
            overlay.appendChild(box);
            document.body.appendChild(overlay);
            setTimeout(function(){ try{ overlay.remove(); }catch(e){} }, 3000);
        })();
    </script>
    
    <script>
        // Main Sidebar Toggle JS
        (function() {
            const toggleBtn = document.getElementById('sidebar-toggle');
            const body = document.body;
            const sidebarStateKey = 'sidebarState';
            if (toggleBtn) {
                const currentState = localStorage.getItem(sidebarStateKey);
                if (currentState === 'collapsed') {
                    body.classList.add('sidebar-collapsed');
                }
                toggleBtn.addEventListener('click', function() {
                    body.classList.toggle('sidebar-collapsed');
                    
                    if (body.classList.contains('sidebar-collapsed')) {
                        localStorage.setItem(sidebarStateKey, 'collapsed');
                        // Close all sub-menus when collapsing sidebar
                        document.querySelectorAll('.sidebar-item.open').forEach(item => {
                            item.classList.remove('open');
                            item.querySelector('.sub-menu').classList.remove('show');
                        });
                    } else {
                        localStorage.setItem(sidebarStateKey, 'expanded');
                    }
                });
            }
        })();
        
        // Sidebar Sub-menu JS
        // Sidebar Sub-menu JS (Bootstrap handles collapse, no custom toggle needed)
        (function() {
            // On page load, if a sub-menu is active, make sure its parent is open
            const activeSubItem = document.querySelector('.sub-menu-item.active');
            if (activeSubItem && !document.body.classList.contains('sidebar-collapsed')) {
                const parentItem = activeSubItem.closest('.sidebar-item');
                if (parentItem) {
                    parentItem.classList.add('open');
                    const subMenu = parentItem.querySelector('.sub-menu');
                    if (subMenu) subMenu.classList.add('show');
                }
            }
        })();

        // Ensure clicking a parent sidebar link toggles its submenu reliably
        (function(){
            document.querySelectorAll('.sidebar-link.has-arrow').forEach(function(link){
                link.addEventListener('click', function(e){
                    // prevent navigation
                    e.preventDefault();
                    var targetSelector = link.getAttribute('data-bs-target');
                    if (!targetSelector) return;
                    var target = document.querySelector(targetSelector);
                    var parent = link.closest('.sidebar-item');
                    if (!target) return;
                    try {
                        var bsCollapse = bootstrap.Collapse.getInstance(target);
                        if (!bsCollapse) bsCollapse = new bootstrap.Collapse(target, {toggle:false});
                        if (target.classList.contains('show')) {
                            bsCollapse.hide();
                            if (parent) parent.classList.remove('open');
                            link.setAttribute('aria-expanded','false');
                        } else {
                            bsCollapse.show();
                            if (parent) parent.classList.add('open');
                            link.setAttribute('aria-expanded','true');
                        }
                    } catch(err) {
                        // fallback: toggle classes directly
                        if (target.classList.contains('show')) {
                            target.classList.remove('show');
                            if (parent) parent.classList.remove('open');
                            link.setAttribute('aria-expanded','false');
                        } else {
                            target.classList.add('show');
                            if (parent) parent.classList.add('open');
                            link.setAttribute('aria-expanded','true');
                        }
                    }
                });
            });
        })();
    </script>
</body>
</html>

