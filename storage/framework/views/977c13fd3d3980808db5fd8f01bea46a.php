<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Go Good Co'); ?> - College Event Information System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Custom Fonts CSS -->
    <link href="<?php echo e(asset('css/custom-fonts.css')); ?>" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --admin-black: #000000;
            --admin-soft-black: #1a1a1a;
            --admin-dark-black: #0d0d0d;
            --admin-gold: #f7efe7;
            --admin-dark-gold: #fff2d1ff;
            --admin-light-gold: #fff5cfff;
            --admin-white: #FFFFFF;
            --admin-gray: #333333;
        }

        body {
            background: #F8F0EB !important; /* Light cream background */
            font-family: 'Gilroy', 'Inter', sans-serif;
            color: #000000 !important;
            min-height: 100vh;
        }

        .sidebar {
            min-height: 100vh;
            background: #F8F0EB !important; /* Light cream sidebar */
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            border-right: 1px solid #d3d3d3;
        }

        .sidebar .nav-link {
            color: #000000 !important;
            font-family: 'Gilroy', sans-serif;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            background: rgba(0, 0, 0, 0.1) !important;
            color: #000000 !important;
        }

        .sidebar .nav-link.active {
            background: #000000 !important;
            color: #ffffff !important;
        }

        .sidebar .nav-link {
            color: #000000 !important;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin: 0.25rem 1rem;
            transition: all 0.3s ease;
            font-weight: 500;
            font-family: 'Gilroy', sans-serif;
        }

        .sidebar .nav-link:hover {
            color: #ffffff !important;
            background: #000000 !important;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            color: #ffffff !important;
            background: #000000 !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }

        .sidebar-brand {
            color: #000000 !important;
            font-family: 'Futura', 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            padding: 1.5rem;
            border-bottom: 2px solid #000000;
            margin-bottom: 1rem;
        }

        .main-content {
            background: #F8F0EB !important;
            min-height: 100vh;
            color: #000000 !important;
        }

        .navbar-brand {
            font-weight: 600;
            font-family: 'Futura', 'Playfair Display', serif;
            color: #000000 !important;
        }

        .card {
            background: #F8F0EB !important;
            border: 1px solid #d3d3d3;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: #000000 !important;
            color: #ffffff !important;
            border: none;
            border-radius: 15px 15px 0 0 !important;
            padding: 1.25rem 1.5rem;
        }

        .badge {
            font-size: 0.75em;
            border-radius: 20px;
            padding: 0.5rem 1rem;
            font-weight: 500;
        }

        .btn {
            border-radius: 25px;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary, .btn-gold {
            background: linear-gradient(45deg, var(--admin-gold), var(--admin-dark-gold));
            border: none;
            color: var(--admin-black);
            font-weight: 600;
        }

        .btn-primary:hover, .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
            color: var(--admin-black);
        }

        .btn-outline-gold {
            border: 1px solid var(--admin-gold);
            color: var(--admin-gold);
            background: transparent;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-gold:hover {
            background: var(--admin-gold);
            color: var(--admin-black);
            transform: translateY(-2px);
        }

        .border-gold {
            border: 1px solid var(--admin-gold) !important;
        }

        .text-gold {
            color: var(--admin-gold) !important;
        }

        .btn-outline-primary {
            border: 2px solid var(--admin-gold);
            color: var(--admin-gold);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--admin-gold);
            color: var(--admin-black);
            transform: translateY(-2px);
        }

        .table {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            overflow: hidden;
        }

        .table th {
            background: var(--admin-black);
            color: var(--admin-cream);
            border: none;
            font-weight: 600;
        }

        .text-gray-800 {
            color: var(--admin-black) !important;
        }

        .border-left-primary {
            border-left: 0.25rem solid var(--admin-gold) !important;
        }

        .border-left-success {
            border-left: 0.25rem solid #28a745 !important;
        }

        .border-left-info {
            border-left: 0.25rem solid #17a2b8 !important;
        }

        .border-left-warning {
            border-left: 0.25rem solid #ffc107 !important;
        }

        .shadow {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
        }

        .shadow-sm {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08) !important;
        }

        .alert {
            border: none;
            border-radius: 10px;
            padding: 1rem 1.5rem;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--admin-cream);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--admin-gold);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--admin-black);
        }

        /* COMPREHENSIVE DASHBOARD TEXT COLOR FIXES */
        /* Force all dashboard content to have black text on white/cream backgrounds */

        /* Dashboard Cards */
        .card, .dashboard-card, .stat-card {
            background: #FFFFFF !important;
            color: #000000 !important;
            border: 1px solid #e3e6f0 !important;
        }

        .card-header, .dashboard-card .card-header {
            background: #F8F0EB !important;
            color: #000000 !important;
            border-bottom: 2px solid #333333 !important;
        }

        .card-body, .dashboard-card .card-body, .stat-card .card-body {
            color: #000000 !important;
        }

        /* Statistics Cards Text */
        .stat-card .stat-number, .dashboard-card .stat-number {
            color: #000000 !important;
            font-weight: bold;
        }

        .stat-card .stat-label, .dashboard-card .stat-label {
            color: #666666 !important;
        }

        /* Tables - Force black text */
        .table, .table-custom, .dataTable {
            color: #000000 !important;
            background-color: #FFFFFF !important;
        }

        .table th, .table-custom th, .dataTable th {
            background: #F8F0EB !important;
            color: #000000 !important;
            border-color: #333333 !important;
        }

        .table td, .table-custom td, .dataTable td {
            color: #000000 !important;
            border-color: #e3e6f0 !important;
        }

        .table tbody tr:hover, .dataTable tbody tr:hover {
            background-color: #F8F0EB !important;
            color: #000000 !important;
        }

        /* All text elements - Force black */
        .text-white, .text-light {
            color: #000000 !important;
        }

        .text-muted {
            color: #666666 !important;
        }

        .text-gray-800, .text-dark {
            color: #000000 !important;
        }

        /* Typography - Force black */
        h1, h2, h3, h4, h5, h6 {
            color: #000000 !important;
        }

        p, span, div, label, small {
            color: #000000 !important;
        }

        /* Forms */
        .form-control, .form-select {
            color: #000000 !important;
            background-color: #FFFFFF !important;
            border-color: #e3e6f0 !important;
        }

        .form-label, .form-text {
            color: #000000 !important;
        }

        /* List items */
        .list-group-item {
            background-color: #FFFFFF !important;
            color: #000000 !important;
            border-color: #e3e6f0 !important;
        }

        .list-group-item:hover {
            background-color: #F8F0EB !important;
            color: #000000 !important;
        }

        /* Dropdowns */
        .dropdown-menu {
            background-color: #FFFFFF !important;
            border-color: #e3e6f0 !important;
        }

        .dropdown-item {
            color: #000000 !important;
        }

        .dropdown-item:hover, .dropdown-item:focus {
            background-color: #F8F0EB !important;
            color: #000000 !important;
        }

        /* Modal content */
        .modal-content {
            background-color: #FFFFFF !important;
            color: #000000 !important;
        }

        .modal-header {
            background-color: #F8F0EB !important;
            color: #000000 !important;
            border-bottom: 2px solid #333333 !important;
        }

        .modal-body, .modal-footer {
            color: #000000 !important;
        }

        /* Breadcrumbs */
        .breadcrumb {
            background-color: #F8F0EB !important;
        }

        .breadcrumb-item a {
            color: #333333 !important;
        }

        .breadcrumb-item.active {
            color: #666666 !important;
        }

        /* Pagination */
        .pagination .page-link {
            color: #333333 !important;
            background-color: #FFFFFF !important;
            border-color: #e3e6f0 !important;
        }

        .pagination .page-link:hover {
            color: #F8F0EB !important;
            background-color: #333333 !important;
            border-color: #333333 !important;
        }

        .pagination .page-item.active .page-link {
            color: #F8F0EB !important;
            background-color: #333333 !important;
            border-color: #333333 !important;
        }

        /* Force any remaining white text to black */
        * {
            color: inherit;
        }

        .container-fluid, .container {
            color: #000000 !important;
        }

        /* Specific dashboard elements */
        .dashboard-stats .stat-value {
            color: #000000 !important;
        }

        .dashboard-stats .stat-title {
            color: #666666 !important;
        }

        /* Chart containers */
        .chart-container {
            background: #FFFFFF !important;
            color: #000000 !important;
        }

        /* Any remaining elements that might have white text */
        .bg-primary, .bg-secondary, .bg-success, .bg-danger, .bg-warning, .bg-info, .bg-dark {
            color: #FFFFFF !important;
        }

        .bg-light, .bg-white {
            color: #000000 !important;
        }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <!-- Brand -->
                    <div class="sidebar-brand text-center">
                        <i class="fas fa-graduation-cap me-2"></i>Event Sphere
                        <div style="font-size: 0.8rem; opacity: 0.8; font-family: 'Inter', sans-serif; font-weight: 400;">
                            <?php if(auth()->guard()->check()): ?>
                                <?php if(auth()->user()->isAdmin()): ?>
                                    Admin Dashboard
                                <?php elseif(auth()->user()->canOrganizeEvents()): ?>
                                    Organizer Dashboard
                                <?php else: ?>
                                    Student Dashboard
                                <?php endif; ?>
                            <?php else: ?>
                                Dashboard
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- User Info -->
                    <?php if(auth()->guard()->check()): ?>
                    <div class="text-center mb-4 pb-3 border-bottom border-white-50">
                        <div class="text-white">
                            <i class="fas fa-user-circle fa-2x mb-2"></i>
                            <div class="fw-bold"><?php echo e(auth()->user()->name); ?></div>
                            <small class="text-white-50"><?php echo e(ucfirst(auth()->user()->role)); ?></small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Navigation -->
                    <ul class="nav flex-column">
                        <?php if(auth()->user()->isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">
                                    <i class="fas fa-tachometer-alt"></i>
                                    Dashboard
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                                    <i class="fas fa-tachometer-alt"></i>
                                    Dashboard
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('events.*') ? 'active' : ''); ?>" href="<?php echo e(route('events.index')); ?>">
                                <i class="fas fa-calendar"></i>
                                Events
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('public.gallery') || request()->routeIs('gallery.*') ? 'active' : ''); ?>" href="<?php echo e(route('public.gallery')); ?>">
                                <i class="fas fa-images"></i>
                                Gallery
                            </a>
                        </li>


                        
                        <?php if(auth()->guard()->check()): ?>
                            <?php if(auth()->user()->isParticipant()): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('registrations.my-registrations') ? 'active' : ''); ?>" href="<?php echo e(route('registrations.my-registrations')); ?>">
                                        <i class="fas fa-list"></i>
                                        My Registrations
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('certificates.my') ? 'active' : ''); ?>" href="<?php echo e(route('certificates.my')); ?>">
                                        <i class="fas fa-certificate"></i>
                                        My Certificates
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('participant.feedback*') ? 'active' : ''); ?>" href="<?php echo e(route('participant.feedback')); ?>">
                                        <i class="fas fa-comments"></i>
                                        Feedback
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('registrations.my-registrations') ? 'active' : ''); ?>" href="<?php echo e(route('registrations.my-registrations')); ?>">
                                        <i class="fas fa-history"></i>
                                        Event History
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php if(auth()->user()->canOrganizeEvents() && !auth()->user()->isAdmin()): ?>
                                <!-- Dashboard -->
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('organizer.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('organizer.dashboard')); ?>">
                                        <i class="fas fa-tachometer-alt"></i>
                                        Dashboard
                                    </a>
                                </li>

                                <!-- Create Event -->
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('events.create') ? 'active' : ''); ?>" href="<?php echo e(route('events.create')); ?>">
                                        <i class="fas fa-plus-circle"></i>
                                        Create Event
                                    </a>
                                </li>

                                <!-- Manage Events -->
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('organizer.events.*') ? 'active' : ''); ?>" href="<?php echo e(route('organizer.events.manage')); ?>">
                                        <i class="fas fa-calendar-alt"></i>
                                        Manage Events
                                    </a>
                                </li>

                                <!-- Registrations -->
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('organizer.registrations*') ? 'active' : ''); ?>" href="<?php echo e(route('organizer.registrations')); ?>">
                                        <i class="fas fa-user-check"></i>
                                        Registrations
                                    </a>
                                </li>

                                <!-- Attendance -->
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('organizer.attendance*') ? 'active' : ''); ?>" href="<?php echo e(route('organizer.attendance')); ?>">
                                        <i class="fas fa-qrcode"></i>
                                        Attendance
                                    </a>
                                </li>

                                <!-- Certificates -->
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('organizer.certificates*') ? 'active' : ''); ?>" href="<?php echo e(route('organizer.certificates')); ?>">
                                        <i class="fas fa-certificate"></i>
                                        Certificates
                                    </a>
                                </li>

                            

                                <!-- Announcements -->
                                

                                <!-- Reports -->
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('organizer.reports*') ? 'active' : ''); ?>" href="<?php echo e(route('organizer.reports')); ?>">
                                        <i class="fas fa-chart-bar"></i>
                                        Reports
                                    </a>
                                </li>

                                <!-- Notifications -->
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('organizer.notifications*') ? 'active' : ''); ?>" href="<?php echo e(route('organizer.notifications')); ?>">
                                        <i class="fas fa-bell"></i>
                                        Notifications
                                    </a>
                                </li>

                                <!-- Wishlist -->
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('organizer.wishlist*') ? 'active' : ''); ?>" href="<?php echo e(route('organizer.wishlist')); ?>">
                                        <i class="fas fa-heart"></i>
                                        Wishlist
                                    </a>
                                </li>

                                <!-- Profile -->
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>" href="<?php echo e(route('profile.index')); ?>">
                                        <i class="fas fa-user"></i>
                                        Profile
                                    </a>
                                </li>

                                <!-- Logout -->
                                <li class="nav-item">
                                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="nav-link btn btn-link text-start w-100" style="border: none; background: none; color: inherit;">
                                            <i class="fas fa-sign-out-alt"></i>
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            <?php endif; ?>
                            
                            <?php if(auth()->user()->isAdmin()): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.users.index')); ?>">
                                        <i class="fas fa-users-cog"></i>
                                        Manage Users
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.events.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.events.index')); ?>">
                                        <i class="fas fa-calendar"></i>
                                        Manage Events
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.registrations.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.registrations.index')); ?>">
                                        <i class="fas fa-user-check"></i>
                                        Registrations
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.attendance.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.attendance.index')); ?>">
                                        <i class="fas fa-clipboard-check"></i>
                                        Attendance
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('moderation.*') ? 'active' : ''); ?>" href="<?php echo e(route('moderation.index')); ?>">
                                        <i class="fas fa-shield-alt"></i>
                                        Media Moderation
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('moderation.feedback-queue') ? 'active' : ''); ?>" href="<?php echo e(route('moderation.feedback-queue')); ?>">
                                        <i class="fas fa-comment-dots"></i>
                                        Feedback Moderation
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('announcements.*') ? 'active' : ''); ?>" href="<?php echo e(route('announcements.manage')); ?>">
                                        <i class="fas fa-bullhorn"></i>
                                        Announcements
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('settings.*') ? 'active' : ''); ?>" href="<?php echo e(route('settings.index')); ?>">
                                        <i class="fas fa-cogs"></i>
                                        System Settings
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.reports.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.reports.index')); ?>">
                                        <i class="fas fa-chart-bar"></i>
                                        Reports
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo e(route('home')); ?>" target="_blank">
                                        <i class="fas fa-external-link-alt"></i>
                                        View Website
                                    </a>
                                </li>
                            <?php endif; ?>

                            <!-- Notifications for non-organizers -->
                            <?php if(!auth()->user()->canOrganizeEvents() || auth()->user()->isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('notifications.*') ? 'active' : ''); ?>" href="<?php echo e(route('notifications.index')); ?>">
                                    <i class="fas fa-bell"></i>
                                    Notifications
                                    <?php if(auth()->user()->unreadNotifications->count() > 0): ?>
                                        <span class="badge bg-danger ms-1"><?php echo e(auth()->user()->unreadNotifications->count()); ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                            <?php endif; ?>

                            
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>" href="<?php echo e(route('profile.index')); ?>">
                                    <i class="fas fa-user"></i>
                                    Profile
                                </a>
                            </li>

                            <!-- Help & Support -->
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('help.*') ? 'active' : ''); ?>" href="<?php echo e(route('help.index')); ?>">
                                    <i class="fas fa-question-circle"></i>
                                    Help & Support
                                </a>
                            </li>

                            <!-- Sitemap -->
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('sitemap.*') ? 'active' : ''); ?>" href="<?php echo e(route('sitemap.index')); ?>">
                                    <i class="fas fa-sitemap"></i>
                                    Sitemap
                                </a>
                            </li>

                            <li class="nav-item mt-3 pt-3 border-top border-white-50">
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="nav-link border-0 bg-transparent text-start w-100">
                                        <i class="fas fa-sign-out-alt"></i>
                                        Logout
                                    </button>
                                </form>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('login')); ?>">
                                    <i class="fas fa-sign-in-alt"></i>
                                    Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('register')); ?>">
                                    <i class="fas fa-user-plus"></i>
                                    Register
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <!-- Top Navigation Bar -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h1>
                    
                    <?php if(auth()->guard()->check()): ?>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo e(auth()->user()->name); ?>

                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo e(route('profile.show')); ?>">
                                    <i class="fas fa-user"></i> Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Flash Messages -->
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if(session('warning')): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo e(session('warning')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if(session('info')): ?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle"></i> <?php echo e(session('info')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Main Content Area -->
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\asp.APTECHNK1\Desktop\evenetsphere\resources\views/layouts/app.blade.php ENDPATH**/ ?>