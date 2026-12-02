<x-app-layout>
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">An easy way to track documents with care and precision.</p>
        </div>
        <button class="btn-date-picker" type="button" id="date-picker-trigger">
            <i class="bi bi-calendar4-event"></i>
            <span id="selected-date-range">January 12, 2026 - January 23, 2026</span>
            <i class="bi bi-chevron-down ms-1"></i>
        </button>
    </div>
    <!-- END: Dashboard Header Banner -->

    <!-- START: Main Layout Grid (2 Columns: Dashboard + Performance Pane) -->
    <div class="row g-4">
        <h3 class="text-primary">Documents</h3>
        <!-- TOP AREA: Quick Info Stat Cards Row (Full Width) -->
        <div class="col-12">
            <div class="row g-4">
                <!-- Stat Card 1: Green Alert Banner -->
                <div class="col-md-3">
                    <div class="card alert-green-card">
                        <div class="position-relative z-index-2">
                            <span class="alert-green-badge">Today's Update</span>
                            <!-- <div class="alert-green-date">Feb 14th 2026</div> -->
                            <div class="alert-green-text" style="font-size: 1rem;">
                                Welcome {{ Auth::user()->name }}
                            </div>
                        </div>
                        <a href="{{ url('documents') }}" class="alert-green-link z-index-2" id="alert-link-statistics">
                            <span>View Documents</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <!-- Inline SVG geometric decoration (Lime green 6-pointed star/asterisk with rounded caps) -->
                        <svg class="alert-green-bg-shape" viewBox="0 0 100 100" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <g transform="translate(50,50)">
                                <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105" />
                                <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105"
                                    transform="rotate(60)" />
                                <rect x="-6" y="-45" width="12" height="90" rx="6" ry="6" fill="#B4F105"
                                    transform="rotate(120)" />
                            </g>
                        </svg>
                    </div>
                </div>

                <!-- Stat Card 2: Total Documents -->
                <div class="col-md-3">
                    <div class="card card-stat d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-header">
                                <span class="stat-label">Total Documents</span>
                                <!-- <div class="dropdown">
                  <button class="card-more-btn" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false" aria-label="More Options" id="btn-more-income">
                    <i class="bi bi-three-dots"></i>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-arrow-repeat"></i>
                        Refresh</a></li>
                    <li><a class="dropdown-item" href="#"><i
                          class="bi bi-file-earmark-arrow-down"></i> Export
                        Report</a></li>
                    <li>
                      <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item text-danger" href="#"><i
                          class="bi bi-eye-slash"></i> Hide Details</a>
                    </li>
                  </ul>
                </div> -->
                            </div>
                            <div class="stat-value">10</div>
                            <div class="trend-badge trend-up">
                                <i class="bi bi-arrow-up-right"></i>
                                <span>+35% from last month</span>
                            </div>
                        </div>
                        <div class="sparkline-container sparkline-card-footer">
                            <div id="income-sparkline"></div>
                        </div>
                    </div>
                </div>

                <!-- Stat Card 3: Pending Approval  -->
                <div class="col-md-3">
                    <div class="card card-stat d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-header">
                                <span class="stat-label">Pending Approval </span>

                            </div>
                            <div class="stat-value">7</div>
                            <div class="trend-badge trend-down">
                                <i class="bi bi-arrow-down-left"></i>
                                <span>-24% from last month</span>
                            </div>
                        </div>
                        <div class="sparkline-container sparkline-card-footer">
                            <div id="return-sparkline"></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-stat d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-header">
                                <span class="stat-label">Draft </span>

                            </div>
                            <div class="stat-value">25</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-stat d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-header">
                                <span class="stat-label">Under Review </span>

                            </div>
                            <div class="stat-value">12</div>
                        </div>
                    </div>
                </div>


                <div class="col-md-3">
                    <div class="card card-stat d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-header">
                                <span class="stat-label">Effective </span>

                            </div>
                            <div class="stat-value">530</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-stat d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-header">
                                <span class="stat-label">Expired </span>

                            </div>
                            <div class="stat-value">4</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-stat d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-header">
                                <span class="stat-label">Due For Rivision </span>

                            </div>
                            <div class="stat-value">15</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="row g-4">
            <h3 class="text-primary">Training</h3>
            <!-- TOP AREA: Quick Info Stat Cards Row (Full Width) -->
            <div class="col-12">
                <div class="row g-4">

                    <div class="col-md-3">
                        <div class="card card-stat d-flex flex-column justify-content-between">
                            <div>
                                <div class="card-header">
                                    <span class="stat-label"> Upcomming </span>

                                </div>
                                <div class="stat-value">18</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat d-flex flex-column justify-content-between">
                            <div>
                                <div class="card-header">
                                    <span class="stat-label"> Scheduled </span>

                                </div>
                                <div class="stat-value">25</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card card-stat d-flex flex-column justify-content-between">
                            <div>
                                <div class="card-header">
                                    <span class="stat-label"> Pending </span>

                                </div>
                                <div class="stat-value">12</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat d-flex flex-column justify-content-between">
                            <div>
                                <div class="card-header">
                                    <span class="stat-label"> Completed </span>

                                </div>
                                <div class="stat-value">125</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat d-flex flex-column justify-content-between">
                            <div>
                                <div class="card-header">
                                    <span class="stat-label"> Failed </span>

                                </div>
                                <div class="stat-value">3</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row g-4">
            <h3 class="text-primary">Quality Events</h3>
            <!-- TOP AREA: Quick Info Stat Cards Row (Full Width) -->
            <div class="col-12">
                <div class="row g-4">

                    <div class="col-md-3">
                        <div class="card card-stat d-flex flex-column justify-content-between">
                            <div>
                                <div class="card-header">
                                    <span class="stat-label"> Open Deviations </span>

                                </div>
                                <div class="stat-value">12</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat d-flex flex-column justify-content-between">
                            <div>
                                <div class="card-header">
                                    <span class="stat-label"> Open CAPA </span>

                                </div>
                                <div class="stat-value">8</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card card-stat d-flex flex-column justify-content-between">
                            <div>
                                <div class="card-header">
                                    <span class="stat-label"> Open Change Ctrl </span>

                                </div>
                                <div class="stat-value">5</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat d-flex flex-column justify-content-between">
                            <div>
                                <div class="card-header">
                                    <span class="stat-label"> OOS </span>

                                </div>
                                <div class="stat-value">3</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat d-flex flex-column justify-content-between">
                            <div>
                                <div class="card-header">
                                    <span class="stat-label"> Complaints </span>

                                </div>
                                <div class="stat-value">2</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>



        <!-- LEFT AREA: Primary Dashboard Stats & Tables -->
        <div class="col-xl-12 col-lg-12">

            <div class="row g-4">
                <div class="col-12">
                    <div class="card mb-0">
                        <div class="card-header mb-2">
                            <h2 class="card-title">Document Activity</h2>
                            <!-- Custom Static Legends -->
                            <div class="d-flex gap-3 align-items-center">
                                <div class="chart-legend-item">
                                    <span class="legend-dot "></span>
                                    <span class="chart-legend-label">Draft</span>
                                </div>
                                <div class="chart-legend-item">
                                    <span class="legend-dot bg-lime-accent"></span>
                                    <span class="chart-legend-label">Under Review</span>
                                </div>
                                <div class="chart-legend-item">
                                    <span class="legend-dot bg-forest-medium"></span>
                                    <span class="chart-legend-label">Approved</span>
                                </div>
                                <div class="chart-legend-item">
                                    <span class="legend-dot bg-lime-accent"></span>
                                    <span class="chart-legend-label">Effective</span>
                                </div>
                                <div class="chart-legend-item">
                                    <span class="legend-dot bg-brand-orange"></span>
                                    <span class="chart-legend-label">Obsolete</span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-baseline gap-2 mb-3">
                            <span class="stat-value-amount">196</span>
                            <span class="trend-badge trend-up fs-xs">+35% from last month</span>
                        </div>
                        <div id="revenue-chart"></div>
                    </div>
                </div>



            </div>
        </div>



    </div>
    <script src="assets/js/dashboard.js"></script>

</x-app-layout>