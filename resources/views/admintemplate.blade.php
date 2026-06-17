<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&family=Fredoka+One&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://code.highcharts.com/highcharts.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Open Sans', sans-serif;
            background: #121212;
            color: #e0e0e0;
            overflow-x: hidden;
        }

        img,
        table,
        input,
        select,
        textarea,
        button {
            max-width: 100%;
        }


        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #1c1c1c;
            padding-top: 20px;
            box-shadow: 2px 0 12px rgba(0, 0, 0, 0.7);
            border-right: 2px solid #DAA520;
            z-index: 1000;
            transition: width 0.3s ease, transform 0.3s ease;
        }

        .sidebar-backdrop {
            display: none;
        }

        .sidebar h2 {
            text-align: center;
            color: #DAA520;
            font-weight: 700;
            font-family: 'Great Vibes', cursive;
            font-size: 28px;
            margin-bottom: 30px;
            transition: opacity 0.3s ease, font-size 0.3s ease;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 25px;
            color: #e0e0e0;
            text-decoration: none;
            transition: 0.3s;
            font-weight: 500;
            overflow: hidden;
        }

        .sidebar a:hover {
            background: #DAA520;
            color: #000;
            font-weight: 600;
        }


        .sidebar .material-symbols-outlined {
            font-size: 22px;
            vertical-align: middle;
            min-width: 24px;
            text-align: center;
        }


        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar.collapsed h2 {
            opacity: 0;
            font-size: 0;
        }

        .sidebar.collapsed a {
            justify-content: center;
            gap: 0;
        }


        .sidebar a span.text {
            transition: opacity 0.2s ease;
        }

        .sidebar.collapsed a span.text {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }


        .navbar {
            height: 60px;
            background: #222;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: fixed;
            left: 230px;
            right: 0;
            top: 0;
            color: #DAA520;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            border-bottom: 2px solid #DAA520;
            z-index: 950;
            transition: left 0.3s ease;
        }

        .navbar h1 {
            font-size: 22px;
            font-size: 2.2rem;
            font-weight: 700;
            color: #DAA520;
            margin: 0;
            font-family: 'Great Vibes', cursive;
        }

        .navbar.collapsed {
            left: 70px;
        }

        .refresh-btn {
            background: transparent;
            border: 2px solid #DAA520;
            color: #DAA520;
            padding: 8px 18px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .refresh-btn:hover {
            background: #DAA520;
            color: #000;
            box-shadow: 0 0 10px rgba(218, 165, 32, 0.4);
        }

        .logout {
            color: #DAA520;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .logout:hover {
            color: #fff;
        }

        .content {
            margin-left: 230px;
            margin-top: 80px;
            padding: 20px 40px;
            background: #1a1a1a;
            border-radius: 12px;
            min-height: calc(100vh - 80px);
            transition: margin-left 0.3s ease;
        }

        .content.collapsed {
            margin-left: 70px;
        }

        .dashboard-container {
            width: 100%;
        }

        .menu-container,
        .chef-container,
        .orders-container,
        .user-list,
        .form-container,
        .mail-form,
        .chart-container {
            max-width: 100%;
        }

        .form-container input,
        .form-container select,
        .form-container textarea,
        .mail-form input,
        .mail-form select,
        .mail-form textarea,
        .search-bar input {
            min-width: 0;
        }

        .search-bar {
            width: 100%;
        }

        @media (max-width: 1024px) {
            .sidebar {
                width: 210px;
            }

            .navbar {
                left: 210px;
                padding: 0 20px;
            }

            .content {
                margin-left: 210px;
                padding: 18px 22px;
            }

            .dashboard-container {
                grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            }
        }

        @media (max-width: 820px) {
            .sidebar {
                width: min(82vw, 290px);
                transform: translateX(-100%);
                overflow-y: auto;
                z-index: 1100;
            }

            .sidebar.collapsed {
                width: min(82vw, 290px);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                display: block;
                background: rgba(0, 0, 0, 0.55);
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s ease;
                z-index: 1050;
            }

            .sidebar-backdrop.show {
                opacity: 1;
                pointer-events: auto;
            }

            .sidebar h2,
            .sidebar.collapsed h2 {
                opacity: 1;
                font-size: 28px;
            }

            .sidebar a,
            .sidebar.collapsed a {
                justify-content: flex-start;
                gap: 15px;
            }

            .sidebar a span.text,
            .sidebar.collapsed a span.text {
                opacity: 1;
                width: auto;
                overflow: visible;
            }

            .navbar,
            .navbar.collapsed {
                left: 0;
                padding: 0 14px;
            }

            .navbar h1 {
                font-size: 1.7rem;
            }

            .refresh-btn {
                padding: 7px 12px;
            }

            .content,
            .content.collapsed {
                margin-left: 0;
                margin-top: 60px;
                padding: 16px;
                border-radius: 0;
                min-height: calc(100vh - 60px);
            }

            table {
                display: block !important;
                width: 100% !important;
                min-width: 0 !important;
                overflow-x: auto !important;
                white-space: nowrap !important;
            }

            thead,
            tbody {
                display: table !important;
                width: 100% !important;
                min-width: 680px !important;
            }

            tr {
                display: table-row !important;
            }

            .menu-container,
            .chef-container,
            .orders-container,
            .user-list,
            .form-container,
            .mail-form,
            .chart-container {
                width: 100%;
                max-width: 100%;
                margin: 18px auto;
                padding: 20px;
                overflow-x: auto;
            }

            .dashboard-container {
                gap: 16px !important;
            }

            .dashboard-container .card {
                padding: 20px 16px !important;
            }

            .dashboard-container .card h3 {
                font-size: 1rem !important;
                line-height: 1.3;
                margin-bottom: 8px !important;
            }

            .dashboard-container .card p {
                font-size: 1.8rem !important;
            }

            .form-container,
            .mail-form {
                border-radius: 10px;
            }

            .mail-form:hover,
            .form-container:hover {
                transform: none !important;
            }
        }

        @media (max-width: 640px) {
            .responsive-card-table,
            .responsive-card-table thead,
            .responsive-card-table tbody,
            .responsive-card-table tr,
            .responsive-card-table th,
            .responsive-card-table td {
                display: block !important;
                width: 100% !important;
                min-width: 0 !important;
                white-space: normal !important;
            }

            .responsive-card-table {
                overflow: visible !important;
                border-collapse: separate !important;
                border-spacing: 0 !important;
                background: transparent !important;
            }

            .responsive-card-table thead {
                display: none !important;
            }

            .responsive-card-table tr {
                margin-bottom: 14px;
                padding: 14px;
                border: 1px solid rgba(218, 165, 32, 0.2);
                border-radius: 10px;
                background: #181818 !important;
            }

            .responsive-card-table td {
                display: flex !important;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding: 10px 0 !important;
                border: 0 !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
                text-align: right !important;
                overflow-wrap: anywhere;
                word-break: break-word;
            }

            .responsive-card-table td:last-child {
                border-bottom: 0 !important;
            }

            .responsive-card-table td::before {
                content: attr(data-label);
                flex: 0 0 42%;
                color: #DAA520;
                font-weight: 700;
                text-align: left;
            }

            .responsive-card-table td img {
                margin-left: auto;
            }

            .responsive-card-table .user-actions,
            .responsive-card-table td[data-label="Action"],
            .responsive-card-table td[data-label="Actions"] {
                align-items: flex-start;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .responsive-card-table td[data-label="Action"]::before,
            .responsive-card-table td[data-label="Actions"]::before {
                flex: 1 0 100%;
                margin-bottom: 6px;
            }

            .responsive-card-table .action-btn,
            .responsive-card-table .user-actions button {
                min-width: 92px;
                text-align: center;
            }

            .responsive-card-table td[data-label="Action"] form,
            .responsive-card-table td[data-label="Actions"] form {
                display: inline-flex !important;
                justify-content: flex-end;
            }
        }

        @media (max-width: 520px) {
            .navbar {
                height: 60px;
                display: grid;
                grid-template-columns: 44px minmax(0, 1fr) auto;
                gap: 8px;
                padding: 0 10px !important;
            }

            .navbar h1 {
                font-size: 1.35rem;
                text-align: center;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .logout {
                font-size: 0.9rem;
                white-space: nowrap;
            }

            .refresh-btn {
                width: 44px;
                height: 40px;
                padding: 0 !important;
            }

            .content,
            .content.collapsed {
                margin-top: 60px;
                padding: 10px;
            }

            .dashboard-container {
                grid-template-columns: 1fr;
                gap: 12px !important;
            }

            .dashboard-container .card {
                padding: 18px 14px !important;
                border-radius: 8px !important;
            }

            .menu-header,
            .chef-header,
            .btn-container,
            .search-bar {
                flex-direction: column;
                align-items: stretch !important;
                gap: 12px !important;
            }

            .menu-header h2,
            .chef-header h2,
            .orders-container h2,
            .user-list h2,
            .form-container h2,
            .mail-form h2,
            .chart-title {
                text-align: center;
                font-size: 1.45rem !important;
                line-height: 1.25;
            }

            .add-menu-btn,
            .add-chef-btn,
            .submit-btn,
            .update-btn,
            .back-btn {
                width: 100% !important;
                text-align: center;
                justify-content: center;
            }

            #container {
                height: 360px !important;
            }

            .menu-container,
            .chef-container,
            .orders-container,
            .user-list,
            .form-container,
            .mail-form,
            .chart-container {
                margin: 12px auto;
                padding: 16px !important;
                border-radius: 8px !important;
            }

            .form-container input,
            .form-container select,
            .form-container textarea,
            .mail-form input,
            .mail-form select,
            .mail-form textarea,
            .search-bar input {
                width: 100% !important;
            }

            .btn-container {
                width: 100%;
            }
        }

        @media (max-width: 380px) {
            .navbar {
                grid-template-columns: 40px minmax(0, 1fr) auto;
            }

            .navbar h1 {
                font-size: 1.15rem;
            }

            .logout {
                font-size: 0.82rem;
            }

            .content,
            .content.collapsed {
                padding: 8px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Admin</h2>
        <a href="{{ route('admin') }}"><span class="material-symbols-outlined">dashboard</span><span
                class="text">Dashboard</span></a>
        <a href="{{ route('search') }}"><span class="material-symbols-outlined">search</span><span class="text">Search
                Menu</span></a>
        <a href="{{ route('menulist') }}"><span class="material-symbols-outlined">restaurant_menu</span><span
                class="text">Food Menu</span></a>
        <a href="{{ route('orders') }}"><span class="material-symbols-outlined">receipt_long</span><span
                class="text">Orders</span></a>
        <a href="{{ route('chefs') }}"><span class="material-symbols-outlined">chef_hat</span><span
                class="text">Chefs</span></a>
        <a href="{{ route('messages') }}"><span class="material-symbols-outlined">mail</span><span
                class="text">Messages</span></a>
        <a href="{{ route('regusers') }}"><span class="material-symbols-outlined">group</span><span class="text">Reg
                Users</span></a>
        <a href="{{ route('chart') }}"><span class="material-symbols-outlined">bar_chart</span><span
                class="text">Ordering Chart</span></a>
        <a href="{{ route('admin.mail.form') }}"><span class="material-symbols-outlined">email</span><span
                class="text">Send Mail</span></a>

    </div>
    <div class="sidebar-backdrop"></div>

    <div class="navbar">
        <button id="toggleSidebar" class="refresh-btn">☰</button>
        <h1>R Menu</h1>
        <a href="{{ route('logout') }}" class="logout">Log out</a>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <script>
        const sidebar = document.querySelector('.sidebar');
        const content = document.querySelector('.content');
        const navbar = document.querySelector('.navbar');
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebarBackdrop = document.querySelector('.sidebar-backdrop');

        function closeMobileSidebar() {
            sidebar.classList.remove('open');
            sidebarBackdrop.classList.remove('show');
        }

        if (window.innerWidth > 820 && localStorage.getItem('sidebarCollapsed') === 'true') {
            sidebar.classList.add('collapsed');
            content.classList.add('collapsed');
            navbar.classList.add('collapsed');
        }

        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth <= 820) {
                sidebar.classList.toggle('open');
                sidebarBackdrop.classList.toggle('show', sidebar.classList.contains('open'));
                return;
            }

            sidebar.classList.toggle('collapsed');
            content.classList.toggle('collapsed');
            navbar.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        });

        sidebar.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 820) {
                    closeMobileSidebar();
                }
            });
        });

        sidebarBackdrop.addEventListener('click', closeMobileSidebar);
    </script>

</body>

</html>
