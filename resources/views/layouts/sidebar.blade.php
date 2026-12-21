@php
$isMasterActive = request()->is('document-type*', 'document-category*', 'department*', 'stamps*');
$isDocumentActive = request()->is('documents*', 'document-*');
$isrbacActive = request()->is('role*', 'permission-*');
$istrainingActive = request()->is('training*');
$isTrainingReportActive = request()->is('training-reports*');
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
                    <a href="#rbacSubmenu" class="sidebar-menu-link {{ $isrbacActive ? 'active' : '' }}"
                        data-bs-toggle="collapse" role="button" aria-expanded="{{ $isrbacActive ? 'true' : 'false' }}"
                        aria-controls="rbacSubmenu" id="menu-rbac" title="rbac">
                        <i class="bi bi-folder2-open"></i>
                        <span>RBAC Management</span>
                        <i class="bi bi-chevron-down dropdown-caret"></i>
                    </a>

                    <ul class="sidebar-submenu collapse {{ $isrbacActive ? 'show' : '' }}" id="rbacSubmenu">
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


                <li class="sidebar-menu-item">
                    <a href="#trainingSubmenu" class="sidebar-menu-link {{ $istrainingActive ? 'active' : '' }}"
                        data-bs-toggle="collapse" role="button"
                        aria-expanded="{{ $istrainingActive ? 'true' : 'false' }}" aria-controls="trainingSubmenu"
                        id="menu-training" title="training">
                        <i class="bi bi-folder2-open"></i>
                        <span>Training</span>
                        <i class="bi bi-chevron-down dropdown-caret"></i>
                    </a>

                    <ul class="sidebar-submenu collapse {{ $istrainingActive ? 'show' : '' }}" id="trainingSubmenu">
                        <li>
                            <a href="{{ route('training-types.index') }}"
                                class="sidebar-submenu-link {{ request()->is('training-type*') ? 'active' : '' }}">
                                <span>Training Type</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('training-masters.index') }}"
                                class="sidebar-submenu-link {{ request()->is('training-master*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <span>Training Master</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('training-schedules.index') }}"
                                class="sidebar-submenu-link {{ request()->is('training-schedules*') ? 'active' : '' }}">

                                <i class="far fa-calendar nav-icon"></i>
                                <span>Training Scheduling</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('training-allocations.index') }}"
                                class="sidebar-submenu-link {{ request()->is('training-allocations*') ? 'active' : '' }}">
                                <i class="fas fa-users nav-icon"></i>
                                <span> Training Allocation</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('training-questionnaires.index') }}"
                                class="sidebar-submenu-link {{ request()->is('training-questionnaires*') ? 'active' : '' }}">
                                <i class="fas fa-file-alt nav-icon"></i>
                                <span>Training Questionnaire</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('training-questions.index') }}"
                                class="sidebar-submenu-link {{ request()->is('training-questions*') ? 'active' : '' }}">

                                <i class="fas fa-question-circle nav-icon"></i>
                                <span> Training Question</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('training-exams.index') }}"
                                class="sidebar-submenu-link {{ request()->is('training-exams*') ? 'active' : '' }}">

                                <i class="fas fa-file-alt"></i>
                                <span>
                                    Training Exams
                                </span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('training-certificates.index') }}"
                                class="sidebar-submenu-link {{ request()->is('training-certificates*') ? 'active' : '' }}">

                                <i class="fas fa-certificate"></i>
                                <span>
                                    Training Certificates
                                </span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('training-matrix.index') }}"
                                class="sidebar-submenu-link {{ request()->is('training-matrix*') ? 'active' : '' }}">
                                <i class="fas fa-th-large"></i>
                                <span>
                                    Training Matrix
                                </span>
                            </a>
                        </li>

                        @if(\App\Helpers\PermissionHelper::can('training-report.view'))

                        <li class="sidebar-menu-item">
                            <a href="#trainingReportSubmenu"
                                class="sidebar-menu-link {{ $isTrainingReportActive ? 'active' : '' }}"
                                data-bs-toggle="collapse" role="button"
                                aria-expanded="{{ $isTrainingReportActive ? 'true' : 'false' }}"
                                aria-controls="trainingReportSubmenu" id="menu-document" title="Document"
                                style="padding-left: 0rem !important">
                                Training Report
                                <i class="bi bi-chevron-down dropdown-caret"></i>
                            </a>

                            <ul class="sidebar-submenu collapse {{ $isTrainingReportActive ? 'show' : '' }}"
                                id="trainingReportSubmenu" style="padding-left:1.5rem  !important">



                                @if(\App\Helpers\PermissionHelper::can('training-report.compliance'))
                                <li>
                                    <a href="{{ route('training-reports.compliance') }}"
                                        class="sidebar-submenu-link {{ request()->is('training-reports.compliance') ? 'active' : '' }}">
                                        <span> Compliance Report </span>
                                    </a>
                                </li>
                                @endif

                                @if(\App\Helpers\PermissionHelper::can('training-report.employee-history'))
                                <li>
                                    <a href="{{ route('training-reports.employee-history') }}"
                                        class="sidebar-submenu-link {{ request()->is('training-reports.employee-history') ? 'active' : '' }}">
                                        Employee Training History
                                    </a>
                                </li>
                                @endif

                                @if(\App\Helpers\PermissionHelper::can('training-report.expiry'))
                                <li>
                                    <a href="{{ route('training-reports.expiry') }}"
                                        class="sidebar-submenu-link {{ request()->is('training-reports.expiry') ? 'active' : '' }}">
                                        Certificate Expiry Report
                                    </a>
                                </li>
                                @endif

                                @if(\App\Helpers\PermissionHelper::can('training-report.effectiveness'))
                                <li>
                                    <a href="{{ route('training-reports.effectiveness') }}"
                                        class="sidebar-submenu-link {{ request()->is('training-reports.effectiveness') ? 'active' : '' }}">
                                        Training Effectiveness
                                    </a>
                                </li>
                                @endif


                            </ul>
                        </li>
                        @endif

                        <li>
                            <a href="{{ route('training.activity-logs.index') }}"
                                class="sidebar-submenu-link {{ request()->is('training.activity-logs.index') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <span>Activity Logs</span>
                            </a>
                        </li>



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