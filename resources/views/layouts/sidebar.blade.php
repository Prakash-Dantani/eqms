@php
$isMasterActive = request()->is('document-type*', 'document-category*', 'department*', 'stamps*');
$isDocumentActive = request()->is('documents*', 'document-*');
@endphp

<div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <i class="bi bi-asterisk"></i>
        <span>EQMS Admin</span>
    </a>

    <div class="flex-grow-1 overflow-y-auto">
        <!-- Group: Menu -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu</div>
            <ul class="sidebar-menu-list">
                <!-- Dashboard -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        id="menu-overview" title="Overview">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @if(\App\Helpers\RoleHelper::hasAnyRole([
                'Administrator',
                'QA'
                ]))
                <!-- menu show with multiple role users   -->
                @endif

                @if(\App\Helpers\RoleHelper::hasRole('Administrator'))

                <li class="sidebar-menu-item">
                    <a href="#masterSubmenu" class="sidebar-menu-link {{ $isMasterActive ? 'active' : '' }}"
                        data-bs-toggle="collapse" role="button" aria-expanded="{{ $isMasterActive ? 'true' : 'false' }}"
                        aria-controls="masterSubmenu" id="menu-master" title="Master">
                        <i class="bi bi-folder2-open"></i>
                        <span>Master</span>
                        <i class="bi bi-chevron-down dropdown-caret"></i>
                    </a>

                    <ul class="sidebar-submenu collapse {{ $isMasterActive ? 'show' : '' }}" id="masterSubmenu">
                        <li>
                            <a href="{{ url('document-type') }}"
                                class="sidebar-submenu-link {{ request()->is('document-type*') ? 'active' : '' }}">
                                Document Type
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('document-category') }}"
                                class="sidebar-submenu-link {{ request()->is('document-category*') ? 'active' : '' }}">
                                Category
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('department') }}"
                                class="sidebar-submenu-link {{ request()->is('department*') ? 'active' : '' }}">
                                Department
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('stamps') }}"
                                class="sidebar-submenu-link {{ request()->is('stamps*') ? 'active' : '' }}">
                                Stamps
                            </a>
                        </li>

                    </ul>
                </li>
                @endif

                @if(\App\Helpers\PermissionHelper::can('role.manage') ||
                \App\Helpers\PermissionHelper::can('permission.manage'))
                <li class="sidebar-menu-item">
                    <a href="#masterSubmenu" class="sidebar-menu-link {{ $isMasterActive ? 'active' : '' }}"
                        data-bs-toggle="collapse" role="button" aria-expanded="{{ $isMasterActive ? 'true' : 'false' }}"
                        aria-controls="masterSubmenu" id="menu-master" title="Master">
                        <i class="bi bi-folder2-open"></i>
                        <span>RBAC Management</span>
                        <i class="bi bi-chevron-down dropdown-caret"></i>
                    </a>

                    <ul class="sidebar-submenu collapse {{ $isMasterActive ? 'show' : '' }}" id="masterSubmenu">
                        @if(\App\Helpers\PermissionHelper::can('role.manage'))
                        <li>

                            <a href="{{ route('roles.index') }}"
                                class="sidebar-submenu-link {{ request()->is('roles*') ? 'active' : '' }}">

                                <i class="bi bi-person-badge" style="padding-right: 10px !important;"></i>
                                Roles
                            </a>

                        </li>
                        @endif

                        @if(\App\Helpers\PermissionHelper::can('permission.manage'))

                        <li>
                            <a href="{{ route('permissions.index') }}"
                                class="sidebar-submenu-link {{ request()->is('permissions*') ? 'active' : '' }}">
                                <i class="bi bi-key" style="padding-right: 10px !important;"></i>
                                Permissions
                            </a>
                        </li>
                        @endif

                        @if(\App\Helpers\PermissionHelper::can('user.role.manage'))
                        <li>
                            <a href="{{ route('user-roles.index') }}"
                                class="sidebar-submenu-link {{ request()->is('department*') ? 'active' : '' }}">
                                <i class="bi bi-people" style="padding-right: 10px !important;"></i> User Roles
                            </a>
                        </li>
                        @endif


                    </ul>
                </li>

                @endif





                <li class="sidebar-menu-item">
                    <a href="#documentSubmenu" class="sidebar-menu-link {{ $isDocumentActive ? 'active' : '' }}"
                        data-bs-toggle="collapse" role="button"
                        aria-expanded="{{ $isDocumentActive ? 'true' : 'false' }}" aria-controls="documentSubmenu"
                        id="menu-document" title="Document">
                        <i class="bi bi-folder2-open"></i>
                        <span>Document</span>
                        <i class="bi bi-chevron-down dropdown-caret"></i>
                    </a>

                    <ul class="sidebar-submenu collapse {{ $isDocumentActive ? 'show' : '' }}" id="documentSubmenu">
                        <li>
                            <a href="{{ route('documents.index') }}"
                                class="sidebar-submenu-link {{ request()->is('document-type*') ? 'active' : '' }}">
                                Documents
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item has-treeview">

                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>
                            Training
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('training-types.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Training Types</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('training.activity-logs.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Activity Logs</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('training-masters.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Training Master </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('training-schedules.index') }}" class="nav-link">
                                <i class="far fa-calendar nav-icon"></i>
                                <p> Training Scheduling </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('training-allocations.index') }}" class="nav-link">
                                <i class="fas fa-users nav-icon"></i>
                                <p>
                                    Training Allocation
                                </p>
                            </a>
                        </li>

                        <!-- <li class="nav-item">
                            <a href="{{ route('training-questions.index') }}" class="nav-link">
                                <i class="fas fa-question-circle nav-icon"></i>
                                <p>
                                    Training Questionnaire
                                </p>
                            </a>
                        </li> -->

                        <li class="nav-item">
                            <a href="{{ route('training-questionnaires.index') }}" class="nav-link">
                                <i class="fas fa-file-alt nav-icon"></i>
                                <p>
                                    Training Questionnaire
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('training-exams.index') }}" class="nav-link">
                                <i class="fas fa-file-alt"></i>
                                <span>
                                    Training Exams
                                </span>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a href="{{ route('training-certificates.index') }}" class="nav-link">
                                <i class="fas fa-certificate"></i>
                                <span>
                                    Training Certificates
                                </span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('training-matrix.index') }}" class="nav-link">
                                <i class="fas fa-th-large"></i>
                                <span>
                                    Training Matrix
                                </span>
                            </a>
                        </li>


                        @if(
                        \App\Helpers\PermissionHelper::can('training-report.view')
                        )

                        <li class="nav-item">

                            <a class="nav-link collapsed" data-bs-toggle="collapse" href="#trainingReportsMenu">

                                <i class="fa fa-chart-bar"></i>

                                <span>
                                    Training Reports
                                </span>

                            </a>


                            <div class="collapse" id="trainingReportsMenu">


                                <ul class="nav flex-column ms-3">

                                    @if(\App\Helpers\PermissionHelper::can('training-report.view'))

                                    <li class="nav-item">

                                        <a class="nav-link" href="{{ route('training-reports.completion') }}">

                                            Completion Report
                                        </a>
                                    </li>
                                    @endif

                                    @if(\App\Helpers\PermissionHelper::can('training-report.compliance'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('training-reports.compliance') }}">
                                            Compliance Report
                                        </a>
                                    </li>
                                    @endif

                                    @if(\App\Helpers\PermissionHelper::can('training-report.employee-history'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('training-reports.employee-history') }}">
                                            Employee Training History
                                        </a>
                                    </li>
                                    @endif

                                    @if(\App\Helpers\PermissionHelper::can('training-report.expiry'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('training-reports.expiry') }}">
                                            Certificate Expiry Report
                                        </a>
                                    </li>
                                    @endif

                                    @if(\App\Helpers\PermissionHelper::can('training-report.effectiveness'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('training-reports.effectiveness') }}">
                                            Training Effectiveness
                                        </a>
                                    </li>
                                    @endif
                                </ul>
                            </div>
                        </li>

                        @endif








                    </ul>

                </li>


            </ul>
        </div>

    </div>

    <!-- Sidebar Profile Card (Dynamic Footer) -->
    <div class="sidebar-profile">
        <img src="{{ asset('assets/images/avatar.png') }}" alt="Administrator" class="sidebar-profile-img"
            onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">{{ Auth::user()->name }}</div>
            <div class="sidebar-profile-email" title="{{ Auth::user()->email }}">{{ Auth::user()->email }}</div>
        </div>
    </div>
</div>