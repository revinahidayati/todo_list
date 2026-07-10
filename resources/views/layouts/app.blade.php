<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Today') - Todo List</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    @vite(['resources/css/app.css'])
    @stack('styles')
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 62px;
            --bg-primary: #F8F9FB;
            --bg-card: #FFFFFF;
            --text-primary: #0F172A;
            --text-secondary: #64748B;
            --border-color: #E5E7EB;
            --accent: #1E293B;
            --success: #22C55E;
            --warning: #FACC15;
            --danger: #EF4444;
            --blue: #7DD3FC;
            --purple: #C4B5FD;
            --pink: #F9A8D4;
            --orange: #FDBA74;
        }
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #9CA3AF; }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-card);
            border-right: 1px solid var(--border-color);
            z-index: 1030;
            display: flex;
            flex-direction: column;
            transition: width 250ms ease;
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
        }
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }
        .sidebar.hidden {
            transform: translateX(-100%);
        }

        /* Collapsed: hide text elements */
        .sidebar.collapsed .sidebar-brand span,
        .sidebar.collapsed .sidebar-link span,
        .sidebar.collapsed .sidebar-section-title,
        .sidebar.collapsed .sidebar-search {
            display: none;
        }

        /* Collapsed: brand */
        .sidebar.collapsed .sidebar-brand {
            justify-content: center;
            padding: 0.85rem 0;
            gap: 0;
        }
        .sidebar.collapsed .sidebar-brand .brand-icon {
            margin: 0;
        }

        /* Collapsed: nav sections - remove extra padding */
        .sidebar.collapsed .sidebar-nav {
            padding: 0.35rem 0;
        }

        /* Collapsed: link - icon centered */
        .sidebar.collapsed .sidebar-link {
            justify-content: center;
            padding: 0.55rem 0;
            margin: 2px auto;
            width: 36px;
            border-radius: 10px;
            gap: 0;
        }
        .sidebar.collapsed .sidebar-link i {
            margin: 0;
            font-size: 1.2rem;
        }

        /* Tooltip on collapsed sidebar links */
        .sidebar.collapsed .sidebar-link {
            position: relative;
        }
        .sidebar.collapsed .sidebar-link::after {
            content: attr(data-tooltip);
            position: absolute;
            left: calc(100% + 10px);
            top: 50%;
            transform: translateY(-50%);
            background: var(--accent);
            color: #fff;
            font-size: 0.78rem;
            font-weight: 500;
            padding: 0.35rem 0.7rem;
            border-radius: 6px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 150ms ease;
            z-index: 1100;
            font-family: 'Inter', sans-serif;
        }
        .sidebar.collapsed .sidebar-link:hover::after {
            opacity: 1;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1.25rem 1.25rem;
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
            flex-shrink: 0;
            transition: padding 250ms ease, gap 250ms ease;
        }
        .sidebar-brand .brand-icon {
            width: 36px;
            height: 36px;
            background: var(--accent);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .sidebar-search {
            padding: 0.85rem 1.25rem;
            border-bottom: 1px solid var(--border-color);
        }
        .sidebar-search .input-group {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            transition: border-color 0.2s;
        }
        .sidebar-search .input-group:focus-within {
            border-color: var(--accent);
        }
        .sidebar-search .input-group-text {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: 0.85rem;
            padding-left: 0.75rem;
        }
        .sidebar-search .form-control {
            border: none;
            background: transparent;
            font-size: 0.85rem;
            padding: 0.5rem 0.75rem 0.5rem 0.25rem;
            font-family: 'Inter', sans-serif;
        }
        .sidebar-search .form-control:focus {
            box-shadow: none;
        }

        .sidebar-nav {
            padding: 0.75rem 0.85rem;
            transition: padding 250ms ease;
        }
        .sidebar-section-title {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-secondary);
            padding: 0.4rem 0.65rem;
            margin-bottom: 0.25rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.55rem 0.65rem;
            border-radius: 10px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 250ms ease;
            white-space: nowrap;
            margin-bottom: 2px;
        }
        .sidebar-link:hover {
            background: var(--bg-primary);
            color: var(--text-primary);
        }
        .sidebar-link.active {
            background: var(--accent);
            color: white;
        }
        .sidebar-link i {
            font-size: 1rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }
        .sidebar-link.logout-link:hover {
            background: #FEF2F2;
            color: var(--danger);
        }

        .sidebar-nav.mt-auto {
            margin-top: auto;
            border-top: 1px solid var(--border-color);
            padding-top: 0.75rem;
        }

        /* Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.3);
            z-index: 1029;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 250ms ease;
        }
        .main-content.sidebar-collapsed {
            margin-left: var(--sidebar-collapsed-width);
        }
        .main-content.sidebar-hidden {
            margin-left: 0;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.75rem;
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 1020;
            backdrop-filter: blur(12px);
            background: rgba(255,255,255,0.92);
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .header-left h4 {
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--text-primary);
        }
        .header-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .toggle-btn {
            width: 36px;
            height: 36px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            background: transparent;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .toggle-btn:hover {
            background: var(--bg-primary);
            color: var(--text-primary);
        }
        .toggle-btn-mobile {
            display: none;
        }

        .task-count {
            font-size: 0.8rem;
            color: var(--text-secondary);
            font-weight: 500;
            background: var(--bg-primary);
            padding: 0.25rem 0.65rem;
            border-radius: 6px;
        }

        .btn-add-task {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 0.5rem 1.15rem;
            font-weight: 600;
            font-size: 0.88rem;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .btn-add-task:hover {
            background: #2D3A4F;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30,41,59,0.25);
            color: white;
        }
        .btn-add-task i {
            font-size: 1rem;
        }

        /* Custom Tags Dropdown */
        .custom-tags-dropdown { position: relative; }
        .custom-tags-dropdown .tags-trigger {
            display: flex; align-items: center; gap: 0.5rem;
            min-height: 38px; cursor: pointer; position: relative; overflow: hidden;
        }
        .custom-tags-dropdown .tags-placeholder { color: var(--text-secondary); font-size: 0.9rem; white-space: nowrap; }
        .custom-tags-dropdown .tags-selected {
            display: flex; align-items: center; gap: 0.35rem;
            flex-wrap: nowrap; overflow: hidden; flex: 1; min-width: 0;
        }
        .custom-tags-dropdown .tags-selected .tag-pill {
            display: inline-flex; align-items: center; gap: 0.25rem;
            background: var(--bg-primary); border: 1px solid var(--border-color);
            border-radius: 6px; padding: 0.1rem 0.5rem;
            font-size: 0.78rem; font-weight: 500; white-space: nowrap;
            max-width: 120px; overflow: hidden; text-overflow: ellipsis;
        }
        .custom-tags-dropdown .tags-selected .tag-pill .tag-remove { cursor: pointer; font-size: 0.65rem; opacity: 0.5; transition: opacity 0.15s; flex-shrink: 0; }
        .custom-tags-dropdown .tags-selected .tag-pill .tag-remove:hover { opacity: 1; }
        .custom-tags-dropdown .tags-arrow { position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); font-size: 0.7rem; color: var(--text-secondary); pointer-events: none; transition: transform 0.2s; }
        .custom-tags-dropdown.open .tags-arrow { transform: translateY(-50%) rotate(180deg); }
        .custom-tags-dropdown .tags-menu { display: none; position: absolute; top: 100%; left: 0; right: 0; margin-top: 4px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.1); z-index: 9999; max-height: 200px; overflow-y: auto; padding: 0.35rem; }
        .custom-tags-dropdown.open .tags-menu { display: block; }
        .custom-tags-dropdown .tags-menu .tag-option { display: flex; align-items: center; gap: 0.6rem; padding: 0.5rem 0.65rem; border-radius: 8px; cursor: pointer; transition: background 0.15s; font-size: 0.875rem; }
        .custom-tags-dropdown .tags-menu .tag-option:hover { background: var(--bg-primary); }
        .custom-tags-dropdown .tags-menu .tag-option .tag-checkbox { width: 16px; height: 16px; border: 2px solid var(--border-color); border-radius: 4px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: all 0.15s; }
        .custom-tags-dropdown .tags-menu .tag-option.selected .tag-checkbox { background: var(--accent); border-color: var(--accent); color: #fff; }
        .custom-tags-dropdown .tags-menu .tag-option .tag-color { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
        .custom-tags-dropdown .tags-menu .tag-option .tag-name { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        /* Custom List Dropdown */
        .custom-list-dropdown { position: relative; }
        .custom-list-dropdown .list-trigger { display: flex; align-items: center; gap: 0.5rem; min-height: 38px; cursor: pointer; position: relative; overflow: hidden; }
        .custom-list-dropdown .list-placeholder { color: var(--text-secondary); font-size: 0.9rem; white-space: nowrap; }
        .custom-list-dropdown .list-selected { display: flex; align-items: center; gap: 0.35rem; flex-wrap: nowrap; overflow: hidden; flex: 1; min-width: 0; }
        .custom-list-dropdown .list-selected .list-pill { display: inline-flex; align-items: center; gap: 0.35rem; background: var(--bg-primary); border: 1px solid var(--border-color); border-radius: 6px; padding: 0.1rem 0.5rem; font-size: 0.85rem; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .custom-list-dropdown .list-selected .list-pill .list-color-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
        .custom-list-dropdown .list-arrow { position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); font-size: 0.7rem; color: var(--text-secondary); pointer-events: none; transition: transform 0.2s; }
        .custom-list-dropdown.open .list-arrow { transform: translateY(-50%) rotate(180deg); }
        .custom-list-dropdown .list-menu { display: none; position: absolute; top: 100%; left: 0; right: 0; margin-top: 4px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 10px; box-shadow: 0 8px 24px rgba(0,0,0,0.1); z-index: 9999; max-height: 200px; overflow-y: auto; padding: 0.35rem; }
        .custom-list-dropdown.open .list-menu { display: block; }
        .custom-list-dropdown .list-menu .list-option { display: flex; align-items: center; gap: 0.6rem; padding: 0.5rem 0.65rem; border-radius: 8px; cursor: pointer; transition: background 0.15s; font-size: 0.875rem; }
        .custom-list-dropdown .list-menu .list-option:hover { background: var(--bg-primary); }
        .custom-list-dropdown .list-menu .list-option .list-color-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
        .custom-list-dropdown .list-menu .list-option .list-name { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .custom-list-dropdown .list-menu .list-option .list-check { display: none; color: var(--accent); font-size: 0.8rem; }
        .custom-list-dropdown .list-menu .list-option.selected .list-check { display: inline; }

        /* Content Area */
        .content-area {
            flex: 1;
            padding: 1.5rem 1.75rem;
        }

        /* Cards */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            transition: all 0.2s ease;
        }
        .card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .card-header { background: transparent; border-bottom: 1px solid var(--border-color); padding: 1rem 1.25rem; font-weight: 600; }
        .card-body { padding: 1.25rem; }

        /* Task items */
        .task-item {
            display: flex; align-items: flex-start; gap: 0.85rem;
            padding: 0.85rem 1rem; border-radius: 12px;
            border: 1px solid var(--border-color); background: var(--bg-card);
            transition: all 0.2s ease; cursor: pointer; margin-bottom: 0.5rem;
        }
        .task-item:hover { border-color: #D1D5DB; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transform: translateY(-1px); }
        .task-item.completed { opacity: 0.6; }
        .task-item.completed .task-title { text-decoration: line-through; color: var(--text-secondary); }
        .task-check {
            width: 20px; height: 20px; border: 2px solid var(--border-color);
            border-radius: 6px; flex-shrink: 0; display: flex; align-items: center;
            justify-content: center; cursor: pointer; transition: all 0.2s ease; margin-top: 2px;
        }
        .task-check:hover { border-color: var(--success); }
        .task-check.checked { background: var(--success); border-color: var(--success); color: white; }
        .task-check.checked i { font-size: 0.7rem; }
        .task-content { flex: 1; min-width: 0; }
        .task-title { font-weight: 600; font-size: 0.92rem; color: var(--text-primary); margin-bottom: 0.15rem; }
        .task-meta { display: flex; align-items: center; gap: 0.5rem; font-size: 0.78rem; color: var(--text-secondary); }
        .task-meta i { font-size: 0.75rem; }
        .task-priority { display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.7rem; font-weight: 600; padding: 0.15rem 0.5rem; border-radius: 4px; }
        .task-priority.high { background: #FEF2F2; color: var(--danger); }
        .task-priority.medium { background: #FFFBEB; color: #D97706; }
        .task-priority.low { background: #F0FDF4; color: var(--success); }
        .task-tag { display: inline-block; font-size: 0.65rem; font-weight: 600; padding: 0.1rem 0.45rem; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.03em; }
        .task-actions { display: flex; gap: 0.35rem; flex-shrink: 0; opacity: 0; transition: opacity 0.2s ease; }
        .task-item:hover .task-actions { opacity: 1; }
        .task-actions .btn-icon { width: 28px; height: 28px; border: none; border-radius: 6px; background: transparent; color: var(--text-secondary); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease; font-size: 0.8rem; }
        .task-actions .btn-icon:hover { background: var(--bg-primary); }
        .task-actions .btn-icon.delete:hover { background: #FEF2F2; color: var(--danger); }
        .task-actions .btn-icon.edit:hover { background: #EFF6FF; color: #2563EB; }
        .task-arrow { display: flex; align-items: center; flex-shrink: 0; color: var(--text-secondary); font-size: 0.85rem; padding-left: 0.5rem; }

        /* Detail Panel */
        .detail-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.2); z-index: 1040; opacity: 0; transition: opacity 0.3s ease; }
        .detail-overlay.show { display: block; opacity: 1; }
        .detail-panel { position: fixed; top: 0; right: -400px; width: 400px; height: 100vh; background: var(--bg-card); border-left: 1px solid var(--border-color); z-index: 1041; transition: right 0.3s ease; display: flex; flex-direction: column; box-shadow: -4px 0 24px rgba(0,0,0,0.08); }
        .detail-panel.open { right: 0; }
        .detail-panel.static { position: relative; right: 0; width: 100%; height: auto; border-left: none; border-top: 1px solid var(--border-color); box-shadow: none; }
        .detail-header { display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-color); }
        .detail-header h5 { font-weight: 700; margin: 0; }
        .btn-icon { width: 34px; height: 34px; border: 1px solid var(--border-color); border-radius: 8px; background: transparent; color: var(--text-secondary); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s ease; }
        .btn-icon:hover { background: var(--bg-primary); color: var(--text-primary); }
        .detail-body { flex: 1; padding: 1.5rem; overflow-y: auto; }

        /* Loading Spinner */
        .loading-spinner { width: 40px; height: 40px; border: 3px solid var(--border-color); border-top-color: var(--accent); border-radius: 50%; animation: spin 0.8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Stats Cards */
        .stat-card { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; padding: 1.25rem; transition: all 0.2s ease; }
        .stat-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.06); transform: translateY(-2px); }
        .stat-icon { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; margin-bottom: 0.75rem; }
        .stat-value { font-size: 1.75rem; font-weight: 800; color: var(--text-primary); line-height: 1; margin-bottom: 0.25rem; }
        .stat-label { font-size: 0.82rem; color: var(--text-secondary); font-weight: 500; }

        .badge-list { font-size: 0.7rem; font-weight: 600; padding: 0.25rem 0.55rem; border-radius: 6px; }

        /* Form overrides */
        .form-label { font-size: 0.85rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.35rem; }
        .form-control, .form-select { border: 1px solid var(--border-color); border-radius: 10px; padding: 0.55rem 0.85rem; font-size: 0.88rem; font-family: 'Inter', sans-serif; color: var(--text-primary); }
        .form-control:focus, .form-select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(30,41,59,0.1); }
        .form-select { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748B' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e"); }

        /* Calendar styles */
        .calendar-day { aspect-ratio: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; border-radius: 12px; border: 1px solid var(--border-color); cursor: pointer; transition: all 0.2s ease; padding: 0.25rem; min-height: 80px; }
        .calendar-day:hover { border-color: var(--accent); background: rgba(30,41,59,0.03); }
        .calendar-day.today { border-color: var(--accent); background: rgba(30,41,59,0.05); }
        .calendar-day.other-month { opacity: 0.4; }
        .calendar-day .day-num { font-weight: 700; font-size: 0.9rem; color: var(--text-primary); }
        .calendar-day .day-dot { width: 5px; height: 5px; border-radius: 50%; margin-top: 2px; }

        /* Sticky Wall */
        .sticky-note { background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 14px; padding: 1.25rem; min-height: 180px; position: relative; transition: all 0.2s ease; cursor: pointer; }
        .sticky-note:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .sticky-note .note-text { font-size: 0.88rem; color: var(--text-primary); line-height: 1.5; word-wrap: break-word; }
        .sticky-note .note-date { font-size: 0.7rem; color: var(--text-secondary); position: absolute; bottom: 0.85rem; right: 1rem; }

        /* Animations */
        .fade-in { animation: fadeIn 0.35s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .slide-in { animation: slideIn 0.3s ease; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }

        /* Empty state */
        .empty-state { text-align: center; padding: 3rem 1.5rem; }
        .empty-state i { font-size: 3rem; color: var(--border-color); margin-bottom: 1rem; }
        .empty-state h5 { font-weight: 700; color: var(--text-primary); margin-bottom: 0.35rem; }
        .empty-state p { color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 1rem; }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px !important;
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .sidebar.collapsed {
                width: 280px !important;
            }
            .sidebar.collapsed .sidebar-brand span,
            .sidebar.collapsed .sidebar-link span,
            .sidebar.collapsed .sidebar-section-title,
            .sidebar.collapsed .sidebar-search {
                display: inline;
            }
            .sidebar.collapsed .sidebar-link {
                justify-content: flex-start;
                padding: 0.55rem 0.65rem;
                width: auto;
                margin: 0;
                gap: 0.75rem;
            }
            .sidebar.collapsed .sidebar-link::after {
                display: none;
            }
            .sidebar.collapsed .sidebar-link i {
                margin: 0;
                font-size: 1rem;
            }
            .sidebar.collapsed .sidebar-brand {
                justify-content: flex-start;
                padding: 1.25rem 1.25rem;
                gap: 0.75rem;
            }
            .sidebar.collapsed .sidebar-nav {
                padding: 0.75rem 0.85rem;
            }
            .main-content {
                margin-left: 0 !important;
            }
            .toggle-btn-mobile {
                display: flex;
            }
            #sidebarToggle {
                display: none;
            }
            .header {
                padding: 0.85rem 1rem;
            }
            .content-area {
                padding: 1rem;
            }
            .detail-panel {
                width: 100%;
                right: -100%;
            }
            .detail-panel.open {
                right: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-check-lg"></i></div>
            <span>Todo List</span>
        </div>

        <div class="sidebar-nav">
            <div class="sidebar-section-title">Menu</div>
            <a href="{{ route('today') }}" class="sidebar-link {{ request()->routeIs('today') ? 'active' : '' }}" data-tooltip="Today">
                <i class="bi bi-list-check"></i> <span>Today</span>
            </a>
            <a href="{{ route('upcoming') }}" class="sidebar-link {{ request()->routeIs('upcoming') ? 'active' : '' }}" data-tooltip="Upcoming">
                <i class="bi bi-calendar-event"></i> <span>Upcoming</span>
            </a>
            <a href="{{ route('calendar') }}" class="sidebar-link {{ request()->routeIs('calendar') ? 'active' : '' }}" data-tooltip="Calendar">
                <i class="bi bi-calendar3"></i> <span>Calendar</span>
            </a>
            <a href="{{ route('sticky-wall') }}" class="sidebar-link {{ request()->routeIs('sticky-wall') ? 'active' : '' }}" data-tooltip="Sticky Wall">
                <i class="bi bi-stickies"></i> <span>Sticky Wall</span>
            </a>
        </div>

        <div class="sidebar-nav">
            <div class="sidebar-section-title">Lists</div>
            <div id="sidebarLists">
                <!-- Dynamic lists loaded via JS -->
            </div>
            <a href="{{ route('lists') }}" class="sidebar-link" data-tooltip="Manage Lists">
                <i class="bi bi-folder2-open"></i> <span>Manage Lists</span>
            </a>
        </div>

        <div class="sidebar-nav">
            <div class="sidebar-section-title">Tags</div>
            <div id="sidebarTags">
                <!-- Dynamic tags loaded via JS -->
            </div>
            <a href="{{ route('tags') }}" class="sidebar-link" data-tooltip="Manage Tags">
                <i class="bi bi-tags"></i> <span>Manage Tags</span>
            </a>
        </div>

        <div class="sidebar-nav mt-auto">
            <a href="{{ route('settings') }}" class="sidebar-link {{ request()->routeIs('settings') ? 'active' : '' }}" data-tooltip="Settings">
                <i class="bi bi-gear"></i> <span>Settings</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                @csrf
                <button type="submit" class="sidebar-link logout-link" style="border:none;background:none;width:100%;cursor:pointer;" onclick="event.preventDefault(); confirmLogout();" data-tooltip="Logout">
                    <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <button class="toggle-btn toggle-btn-mobile" id="mobileToggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
                <button class="toggle-btn" id="sidebarToggle" type="button">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <h4 class="mb-0">@yield('title', 'Today')</h4>
                <span class="task-count" id="headerTaskCount">0 task</span>
            </div>
            <div class="header-right">
                @stack('header_action')
            </div>
        </header>

        <!-- Content Area -->
        <div class="content-area">
            @yield('content')
        </div>
    </div>

    <!-- Detail Panel -->
    <div class="detail-overlay" id="detailOverlay"></div>
    <div class="detail-panel" id="detailPanel">
        <div class="detail-header">
            <h5 id="detailTitle">Task Details</h5>
            <button class="btn-icon" id="closeDetail"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="detail-body" id="detailBody">
            <!-- Dynamic content loaded via JS -->
        </div>
    </div>

    <!-- Add/Edit Task Modal -->
    <div class="modal fade" id="taskModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius:16px;border:1px solid var(--border-color);">
                <div class="modal-header" style="border-bottom:1px solid var(--border-color);padding:1.25rem 1.5rem;">
                    <h5 class="modal-title fw-bold" id="taskModalTitle">New Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:1.5rem;">
                    <form id="taskForm">
                        <input type="hidden" id="taskId">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" id="taskTitle" required placeholder="Enter task title...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" id="taskDescription" rows="3" placeholder="Add description..."></textarea>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="form-label">Due Date</label>
                                <input type="text" class="form-control" id="taskDueDate" placeholder="Select date">
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="form-label">Due Time</label>
                                <input type="text" class="form-control" id="taskDueTime" placeholder="Select time">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Priority</label>
                                <select class="form-select" id="taskPriority">
                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label">List</label>
                                <div class="custom-list-dropdown" id="listDropdown">
                                    <input type="hidden" id="taskList" value="">
                                    <div class="list-trigger form-select" id="listTrigger" tabindex="0">
                                        <span class="list-placeholder">None</span>
                                        <span class="list-selected"></span>
                                        <i class="bi bi-chevron-down list-arrow"></i>
                                    </div>
                                    <div class="list-menu" id="listMenu"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tags</label>
                                <div class="custom-tags-dropdown" id="tagsDropdown">
                                    <input type="hidden" id="taskTags" value="">
                                    <div class="tags-trigger form-select" id="tagsTrigger" tabindex="0">
                                        <span class="tags-placeholder">Select Tags</span>
                                        <span class="tags-selected"></span>
                                        <i class="bi bi-chevron-down tags-arrow"></i>
                                    </div>
                                    <div class="tags-menu" id="tagsMenu"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label">Reminder</label>
                                <select class="form-select" id="taskReminder">
                                    <option value="none">None</option>
                                    <option value="on_day">On the day</option>
                                    <option value="1_hour_before">1 hour before</option>
                                    <option value="1_day_before">1 day before</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Repeat</label>
                                <select class="form-select" id="taskRepeat">
                                    <option value="none">None</option>
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border-color);padding:1rem 1.5rem;">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px;font-weight:500;">Cancel</button>
                    <button type="button" class="btn" id="saveTaskBtn" style="background:var(--accent);color:white;border-radius:10px;font-weight:600;padding:0.5rem 1.5rem;">
                        <i class="bi bi-check-lg"></i> Save Task
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingOverlay" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,0.7);z-index:9999;display:none;align-items:center;justify-content:center;">
        <div class="loading-spinner"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    @vite(['resources/js/app.js'])
    @stack('scripts')
    <script>
        function confirmLogout() {
            Swal.fire({
                title: 'Logout?',
                text: 'Are you sure you want to logout?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1E293B',
                cancelButtonColor: '#EF4444',
                confirmButtonText: 'Yes, logout',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logoutForm').submit();
                }
            });
        }

        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').style.display = 'none';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileToggle = document.getElementById('mobileToggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            sidebarToggle?.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('sidebar-collapsed');
                const icon = this.querySelector('i');
                if (sidebar.classList.contains('collapsed')) {
                    icon.className = 'bi bi-chevron-right';
                } else {
                    icon.className = 'bi bi-chevron-left';
                }
            });

            mobileToggle?.addEventListener('click', function() {
                sidebar.classList.toggle('mobile-open');
                sidebarOverlay.classList.toggle('show');
            });

            sidebarOverlay?.addEventListener('click', function() {
                sidebar.classList.remove('mobile-open');
                this.classList.remove('show');
            });

            document.getElementById('closeDetail')?.addEventListener('click', closeDetailPanel);
            document.getElementById('detailOverlay')?.addEventListener('click', closeDetailPanel);

            function closeDetailPanel() {
                document.getElementById('detailPanel').classList.remove('open');
                document.getElementById('detailOverlay').classList.remove('show');
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (token) {
                if (window.axios) {
                    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
                }
            }
        });
    </script>
</body>
</html>
