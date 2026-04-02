<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link text-center">
            <span class="brand-text font-weight-light">Admin Panel</span>
        </a>

        <div class="sidebar">
            <nav>
                <ul class="nav nav-pills nav-sidebar flex-column">

                    <li class="nav-item">
                        <a href="{{ url('/dashboard') }}" class="nav-link active">
                            <i class="nav-icon fas fa-house"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    @can('role.view')
                    <li class="nav-item">
                        <a href="{{ url('/roles/index') }}" class="nav-link">
                            <i class="nav-icon fas fa-building"></i>
                            <p>Role Manage</p>
                        </a>
                    </li>
                    @endcan
                    @can('users.view')
                    <li class="nav-item">
                        <a href="{{ url('/users/index') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Users</p>
                        </a>
                    </li>
                    @endcan
                    @can('department.view')
                    <li class="nav-item">
                        <a href="{{ url('/departments/index') }}" class="nav-link">
                            <i class="nav-icon fas fa-building"></i>
                            <p>Departments</p>
                        </a>
                    </li>
                    @endcan
                    @can('employee.view')
                    <li class="nav-item">
                        <a href="{{ url('/employees/index') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Employees</p>
                        </a>
                    </li>
                    @endcan
                     @can('leave.view')
                    <li class="nav-item">
                        <a href="{{ url('/leaves/index') }}" class="nav-link">
                            <i class="nav-icon fas fa-calendar"></i>
                            <p>Leave</p>
                        </a>
                    </li>
                    @endcan

                    <li class="nav-item">
    <a class="nav-link" data-bs-toggle="collapse" href="#reportsMenu" role="button">
        📊 Reports
    </a>

    <div class="collapse" id="reportsMenu">
        <ul class="nav flex-column ms-3">

            <li class="nav-item">
                <a class="nav-link" href="{{ route('reports.leavesummary') }}">
                    Leave Summary
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('reports.leaveshistory') }}">
                    Leave History
                </a>
            </li>

         

        </ul>
    </div>
</li>

                     <li class="nav-item">
                        <a href="{{ url('/logout') }}" class="nav-link">
                            <i class="nav-icon fas fa-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>


                    

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
   

</div>

</body>