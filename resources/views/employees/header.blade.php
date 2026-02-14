<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
        QIMS Dashboard
    </title>

    <meta name="description"
        content="SmartHR - An advanced Bootstrap 5 admin dashboard template for HRM and CRM. Ideal for managing employee records, payroll, attendance, recruitment, and team performance with an intuitive and responsive design. Perfect for HR teams and business managers looking to streamline workforce management." />
    <meta name="keywords"
        content="HR dashboard template, HRM admin template, Bootstrap 5 HR dashboard, workforce management dashboard, employee management system, payroll dashboard, HR analytics, admin dashboard, CRM admin template, human resources management, HR admin template, team management dashboard, recruitment dashboard, employee attendance system, performance management, HR CRM, HR dashboard HTML, Bootstrap HR template, employee engagement, HR software, project management dashboard" />
    <meta name="author" content="Dreams Technologies" />
    <meta name="robots" content="index, follow" />

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/apple-touch-icon.png')}}" />

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/img/favicon.png')}}" type="image/x-icon" />
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon.png')}}" type="image/x-icon" />

    <!-- Theme Script js -->
    <script src="{{ asset('assets/js/theme-script.js')}}"></script>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css')}}" />

    <!-- Feather CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/icons/feather/feather.css')}}" />

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css')}}" />

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css')}}" />

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css')}}" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css')}}" />

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css')}}" />

    <!-- Bootstrap Tagsinput CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css')}}" />

    <!-- Summernote CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/summernote/summernote-lite.min.css')}}" />

    <!-- Daterangepikcer CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/daterangepicker/daterangepicker.css')}}" />

    <!-- Color Picker Css -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/flatpickr/flatpickr.min.css')}}" />
    <link rel="stylesheet" href="{{ asset('assets/plugins/%40simonwep/pickr/themes/nano.min.css')}}" />

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css')}}" />
</head>

<body>

    <div id="global-loader" style="display:none;">
        <div class="page-loader"></div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <div class="header">
            <div class="main-header">

                <div class="header-left">
                    <a href="./index.html" class="logo">
                        <img src="{{ asset('assets/img/logo.svg')}}" alt="Logo">
                    </a>
                    <a href="./index.html" class="dark-logo">
                        <img src="{{ asset('assets/img/logo-white.svg')}}" alt="Logo">
                    </a>
                </div>

                <a id="mobile_btn" class="mobile_btn" href="#sidebar">
                    <span class="bar-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </a>

                <div class="header-user">
                    <div class="nav user-menu nav-list">

                        <div class="me-auto d-flex align-items-center" id="header-search">
                                                    </div>

                       

                        <div class="d-flex align-items-center">
                            <div class="me-1">
                                <a href="#" class="btn btn-menubar btnFullscreen">
                                    <i class="ti ti-maximize"></i>
                                </a>
                            </div>
                            <div class="dropdown me-1">
                                <a href="#" class="btn btn-menubar" data-bs-toggle="dropdown">
                                    <i class="ti ti-layout-grid-remove"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <div class="card mb-0 border-0 shadow-none">
                                        <div class="card-header">
                                            <h4>Applications</h4>
                                        </div>
                                        <div class="card-body">
                                            <a href="./calendar.html" class="d-block pb-2">
                                                <span class="avatar avatar-md bg-transparent-dark me-2"><i
                                                        class="ti ti-calendar text-gray-9"></i></span>Calendar
                                            </a>
                                            <a href="./todo.html" class="d-block py-2">
                                                <span class="avatar avatar-md bg-transparent-dark me-2"><i
                                                        class="ti ti-subtask text-gray-9"></i></span>To Do
                                            </a>
                                            <a href="./notes.html" class="d-block py-2">
                                                <span class="avatar avatar-md bg-transparent-dark me-2"><i
                                                        class="ti ti-notes text-gray-9"></i></span>Notes
                                            </a>
                                            <a href="./file-manager.html" class="d-block py-2">
                                                <span class="avatar avatar-md bg-transparent-dark me-2"><i
                                                        class="ti ti-folder text-gray-9"></i></span>File Manager
                                            </a>
                                            <a href="./kanban-view.html" class="d-block py-2">
                                                <span class="avatar avatar-md bg-transparent-dark me-2"><i
                                                        class="ti ti-layout-kanban text-gray-9"></i></span>Kanban
                                            </a>
                                            <a href="./invoices.html" class="d-block py-2 pb-0">
                                                <span class="avatar avatar-md bg-transparent-dark me-2"><i
                                                        class="ti ti-file-invoice text-gray-9"></i></span>Invoices
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="me-1">
                                <a href="./chat.html" class="btn btn-menubar position-relative">
                                    <i class="ti ti-brand-hipchat"></i>
                                    <span
                                        class="badge bg-info rounded-pill d-flex align-items-center justify-content-center header-badge">5</span>
                                </a>
                            </div>
                            <div class="me-1">
                                <a href="./email.html" class="btn btn-menubar">
                                    <i class="ti ti-mail"></i>
                                </a>
                            </div>
                            <div class="me-1 notification_item">
                                <a href="#" class="btn btn-menubar position-relative me-1" id="notification_popup"
                                    data-bs-toggle="dropdown">
                                    <i class="ti ti-bell"></i>
                                    <span class="notification-status-dot"></span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end notification-dropdown p-4">
                                    <div
                                        class="d-flex align-items-center justify-content-between border-bottom p-0 pb-3 mb-3">
                                        <h4 class="notification-title">Notifications (2)</h4>
                                        <div class="d-flex align-items-center">
                                            <a href="#" class="text-primary fs-15 me-3 lh-1">Mark all as read</a>
                                            <div class="dropdown">
                                                <a href="javascript:void(0);" class="bg-white dropdown-toggle"
                                                    data-bs-toggle="dropdown">
                                                    <i class="ti ti-calendar-due me-1"></i>Today
                                                </a>
                                                <ul class="dropdown-menu mt-2 p-3">
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">
                                                            This Week
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">
                                                            Last Week
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item rounded-1">
                                                            Last Month
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="noti-content">
                                        <div class="d-flex flex-column">
                                            <div class="border-bottom mb-3 pb-3">
                                                <a href="./activity.html">
                                                    <div class="d-flex">
                                                        <span class="avatar avatar-lg me-2 flex-shrink-0">
                                                            <img src="{{ asset('assets/img/profiles/avatar-27.jpg')}}"
                                                                alt="Profile">
                                                        </span>
                                                        <div class="flex-grow-1">
                                                            <p class="mb-1"><span
                                                                    class="text-dark fw-semibold">Shawn</span>
                                                                performance in Math is below the threshold.</p>
                                                            <span>Just Now</span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="border-bottom mb-3 pb-3">
                                                <a href="./activity.html" class="pb-0">
                                                    <div class="d-flex">
                                                        <span class="avatar avatar-lg me-2 flex-shrink-0">
                                                            <img src="{{ asset('assets/img/profiles/avatar-23.jpg')}}"
                                                                alt="Profile">
                                                        </span>
                                                        <div class="flex-grow-1">
                                                            <p class="mb-1"><span
                                                                    class="text-dark fw-semibold">Sylvia</span> added
                                                                appointment on 02:00 PM</p>
                                                            <span>10 mins ago</span>
                                                            <div
                                                                class="d-flex justify-content-start align-items-center mt-1">
                                                                <span class="btn btn-light btn-sm me-2">Deny</span>
                                                                <span class="btn btn-primary btn-sm">Approve</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="border-bottom mb-3 pb-3">
                                                <a href="./activity.html">
                                                    <div class="d-flex">
                                                        <span class="avatar avatar-lg me-2 flex-shrink-0">
                                                            <img src="{{ asset('assets/img/profiles/avatar-25.jpg')}}"
                                                                alt="Profile">
                                                        </span>
                                                        <div class="flex-grow-1">
                                                            <p class="mb-1">New student record <span
                                                                    class="text-dark fw-semibold"> George</span>
                                                                is created by <span
                                                                    class="text-dark fw-semibold">Teressa</span>
                                                            </p>
                                                            <span>2 hrs ago</span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="border-0 mb-3 pb-0">
                                                <a href="./activity.html">
                                                    <div class="d-flex">
                                                        <span class="avatar avatar-lg me-2 flex-shrink-0">
                                                            <img src="{{ asset('assets/img/profiles/avatar-01.jpg')}}"
                                                                alt="Profile">
                                                        </span>
                                                        <div class="flex-grow-1">
                                                            <p class="mb-1">A new teacher record for <span
                                                                    class="text-dark fw-semibold">Elisa</span> </p>
                                                            <span>09:45 AM</span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex p-0">
                                        <a href="#" class="btn btn-light w-100 me-2">Cancel</a>
                                        <a href="./activity.html" class="btn btn-primary w-100">View All</a>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown profile-dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle d-flex align-items-center"
                                    data-bs-toggle="dropdown">
                                    <span class="avatar avatar-sm online">
                                        <img src="{{ asset('assets/img/profiles/avatar.png')}}" alt="Img"
                                            class="img-fluid rounded-circle">
                                    </span>
                                </a>
                                <div class="dropdown-menu shadow-none">
                                    <div class="card mb-0">
                                        <div class="card-header">
                                            <div class="d-flex align-items-center">
                                                <span class="avatar avatar-lg me-2 avatar-rounded">
                                                    <img src="{{ asset('assets/img/profiles/avatar.png')}}" alt="img">
                                                </span>
                                                <div>
                                                    <h5 class="mb-0">Admin</h5>
                                                    <p class="fs-12 fw-medium mb-0">
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <a class="dropdown-item d-inline-flex align-items-center p-0 py-2" href="#">
                                                <i class="ti ti-user-circle me-1"></i>My Profile
                                            </a>
                                        </div>
                                        <div class="card-footer py-1">
                                            <a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
                                                href="{{route('logout')}}"><i class="ti ti-login me-2"></i>Logout</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div class="dropdown mobile-user-menu">
                    <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="fa fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="./profile.html">My Profile</a>
                        <a class="dropdown-item" href="./profile-settings.html">Settings</a>
                        <a class="dropdown-item" href="{{route('logout')}}">Logout</a>
                    </div>
                </div>
                <!-- /Mobile Menu -->

            </div>

        </div>
        <!-- /Header -->

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <!-- Logo -->
            <div class="sidebar-logo">
                <a href="./index.html" class="logo logo-normal">
                    <img src="{{ asset('assets/img/logo.svg')}}" alt="Logo">
                </a>
                <a href="./index.html" class="logo-small">
                    <img src="{{ asset('assets/img/logo-small.svg')}}" alt="Logo">
                </a>
                <a href="./index.html" class="dark-logo">
                    <img src="{{ asset('assets/img/logo-white.svg')}}" alt="Logo">
                </a>
            </div>
            <!-- /Logo -->
            <div class="modern-profile p-3 pb-0">
                <div class="text-center rounded bg-light p-3 mb-4 user-profile">
                    <div class="avatar avatar-lg online mb-3">
                        <img src="{{ asset('assets/img/profiles/avatar-02.jpg')}}" alt="Img"
                            class="img-fluid rounded-circle">
                    </div>
                    <h6 class="fs-12 fw-normal mb-1">Adrian Herman</h6>
                    <p class="fs-10">System Admin</p>
                </div>
                <div class="sidebar-nav mb-3">
                    <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent"
                        role="tablist">
                        <li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
                        <li class="nav-item"><a class="nav-link border-0" href="./chat.html">Chats</a></li>
                        <li class="nav-item"><a class="nav-link border-0" href="./email.html">Inbox</a></li>
                    </ul>
                </div>
            </div>
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="menu-title"><span>MAIN MENU</span></li>
                        <li>
                            <ul>
                                <li class="submenu">
                                    <a href="./employee-dashboard.html" class="active subdrop">
                                        <i class="ti ti-smart-home"></i><span>Dashboard</span><span
                                            class="badge badge-danger fs-10 fw-medium text-white p-1">Hot</span>
                                    </a>
                                    <ul>
                                        <!-- <li><a href="./index.html">Admin Dashboard</a></li> -->
                                        <!-- <li><a href="./employee-dashboard.html" class="active">Employee Dashboard</a></li> -->
                                        <!-- <li><a href="./deals-dashboard.html">Deals Dashboard</a></li> -->
                                        <!-- <li><a href="./leads-dashboard.html">Leads Dashboard</a></li> -->
                                    </ul>
                                </li>

                            </ul>
                        </li>
                        <li class="menu-title"><span>CRM</span></li>
                        <li>
                            <ul>
                                <!-- <li>
                                    <a href="{{url('user/employee/contacts')}}">
                                        <i class="ti ti-user-shield"></i><span>Contacts</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{url('user/employee/companies')}}">
                                        <i class="ti ti-building"></i><span>Companies</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{url('user/employee/rep-activity')}}">
                                        <i class="ti ti-users"></i><span>Rep Activity</span>
                                    </a>
                                </li> -->
                                  <li>
                                    <a href="{{url('user/employee/manager-activity')}}">
                                        <i class="ti ti-users"></i><span>Manager Activity</span>
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <li class="menu-title"><span>PROJECTS</span></li>
                            <li>
                                
                            <ul>
                                <li> 
                                    <a href="{{route('employee.tasks.index')}}">
                                        <i class="ti ti-file-check"></i><span>Task Management</span>
                                    </a>
                                </li>
                            </ul>
						  <!--  <li>-->
							 <!--   <ul>-->
								<!-- <li>-->
								<!--	<a href="#">-->
								<!--		<i class="ti ti-users-group"></i><span>Clients</span>-->
								<!--	</a>-->
								<!--</li> -->
								<!--    <li class="submenu">-->
								<!--	    <a href="javascript:void(0);">-->
								<!--		<i class="ti ti-box"></i><span>Projects444</span>-->
								<!--		<span class="menu-arrow"></span></a>-->
								<!--	    <ul>-->
								<!--		<li><a href="{{route('task.index')}}">Tasks</a></li>-->
								<!--	    </ul>-->
								<!--    </li> -->
                                <!--     <li class="submenu">-->
								<!--	<a href="javascript:void(0);">-->
								<!--		<i class="ti ti-box"></i><span>Projects</span>-->
								<!--		<span class="menu-arrow"></span>-->
								<!--	</a>-->
								<!--	<ul>-->
								<!--		<li><a href="#">Projects</a></li> -->
                                <!--        <li><a href="{{ route('projects.index') }}">Projects6</a></li> -->
								<!--		<li><a href="{{route('employee.tasks.index')}}">Tasks</a></li>-->
								<!--		 <li><a href="#">Task Board</a></li> -->
								<!--	</ul>-->
								<!--</li>-->
							    <!--</ul>-->
						        <!--</li>-->
                            </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- /Sidebar -->     
