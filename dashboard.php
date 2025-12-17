<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Main Content -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Overview</h1>
    </div>

    <!-- Premium Metrics Dashboard -->
    <div class="metrics-dashboard">
        <div class="metrics-grid">
            <!-- Total Servers -->
            <div class="metric-card-premium primary">
                <div class="metric-content">
                    <div class="metric-header">
                        <div class="metric-icon">
                            <i class="fas fa-server"></i>
                        </div>
                        <h5 class="metric-title">Total Servers</h5>
                    </div>
                    <div class="metric-value-row">
                        <h2 class="metric-value"><?php echo getTotalServers($pdo); ?></h2>
                        <div class="metric-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>2.3%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Workloads -->
            <div class="metric-card-premium success">
                <div class="metric-content">
                    <div class="metric-header">
                        <div class="metric-icon">
                            <i class="fas fa-cube"></i>
                        </div>
                        <h5 class="metric-title">Total Workloads</h5>
                    </div>
                    <div class="metric-value-row">
                        <h2 class="metric-value"><?php echo getTotalApplications($pdo); ?></h2>
                        <div class="metric-trend trend-up">
                            <i class="fas fa-arrow-up"></i>
                            <span>5.1%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CPU Utilization -->
            <div class="metric-card-premium warning">
                <div class="metric-content">
                    <div class="metric-header">
                        <div class="metric-icon">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <h5 class="metric-title">CPU Utilization</h5>
                    </div>
                    <div class="metric-value-row">
                        <h2 class="metric-value"><?php echo getCPUUtilization($pdo); ?></h2>
                        <div class="metric-trend trend-neutral">
                            <i class="fas fa-minus"></i>
                            <span>0.2%</span>
                        </div>
                    </div>
                    <div class="metric-progress">
                        <div class="progress-bar-container">
                            <div class="progress-bar"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RAM Utilization -->
            <div class="metric-card-premium info">
                <div class="metric-content">
                    <div class="metric-header">
                        <div class="metric-icon">
                            <i class="fas fa-memory"></i>
                        </div>
                        <h5 class="metric-title">RAM Utilization</h5>
                    </div>
                    <div class="metric-value-row">
                        <h2 class="metric-value"><?php echo getRAMUtilization($pdo); ?></h2>
                        <div class="metric-trend trend-down">
                            <i class="fas fa-arrow-down"></i>
                            <span>1.7%</span>
                        </div>
                    </div>
                    <div class="metric-progress">
                        <div class="progress-bar-container">
                            <div class="progress-bar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Premium Aggregate Resource Utilization Section with Horizontal Overflow -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card aggregate-resource-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Aggregate Resource Utilization</h5>
                    <div class="export-buttons">
                        <button class="btn btn-sm export-btn" id="exportAggregateCSV">
                            <i class="fas fa-file-csv"></i> Export CSV
                        </button>
                        <button class="btn btn-sm export-btn" id="exportAggregatePDF">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="resource-content-wrapper">
                        <div class="resource-main-content">
                            <div class="aggregate-chart-container">
                                <canvas id="aggregateResourceChart"></canvas>
                            </div>
                            <div class="resource-stats-premium">
                                <h6>Resource Summary</h6>
                                <?php
                                $aggData = getAggregateResourceData($pdo);
                                $cpuFree = $aggData['total_cpu'] - $aggData['used_cpu'];
                                $ramFree = $aggData['total_ram'] - $aggData['used_ram'];
                                $storageFree = $aggData['total_storage'] - $aggData['used_storage'];
                                
                                $cpuUtil = $aggData['total_cpu'] > 0 ? ($aggData['used_cpu'] / $aggData['total_cpu']) * 100 : 0;
                                $ramUtil = $aggData['total_ram'] > 0 ? ($aggData['used_ram'] / $aggData['total_ram']) * 100 : 0;
                                $storageUtil = $aggData['total_storage'] > 0 ? ($aggData['used_storage'] / $aggData['total_storage']) * 100 : 0;
                                ?>
                                
                                <!-- Enhanced Resource Table with Horizontal Scroll -->
                                <div class="resource-table-container">
                                    <table class="table table-sm resource-table-premium">
                                        <thead>
                                            <tr>
                                                <th>Resource</th>
                                                <th>Used</th>
                                                <th>Free</th>
                                                <th>Total</th>
                                                <th>Utilization</th>
                                                <!-- Additional columns can be added here -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>CPU</td>
                                                <td><?php echo round($aggData['used_cpu'], 1); ?> cores</td>
                                                <td><?php echo round($cpuFree, 1); ?> cores</td>
                                                <td><?php echo round($aggData['total_cpu'], 1); ?> cores</td>
                                                <td>
                                                    <span class="utilization-badge bg-<?php echo $cpuUtil > 85 ? 'danger' : ($cpuUtil > 70 ? 'warning' : 'success'); ?>">
                                                        <?php echo round($cpuUtil, 1); ?>%
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>RAM</td>
                                                <td><?php echo round($aggData['used_ram'], 1); ?> GB</td>
                                                <td><?php echo round($ramFree, 1); ?> GB</td>
                                                <td><?php echo round($aggData['total_ram'], 1); ?> GB</td>
                                                <td>
                                                    <span class="utilization-badge bg-<?php echo $ramUtil > 85 ? 'danger' : ($ramUtil > 70 ? 'warning' : 'success'); ?>">
                                                        <?php echo round($ramUtil, 1); ?>%
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Storage</td>
                                                <td><?php echo round($aggData['used_storage'], 1); ?> GB</td>
                                                <td><?php echo round($storageFree, 1); ?> GB</td>
                                                <td><?php echo round($aggData['total_storage'], 1); ?> GB</td>
                                                <td>
                                                    <span class="utilization-badge bg-<?php echo $storageUtil > 85 ? 'danger' : ($storageUtil > 70 ? 'warning' : 'success'); ?>">
                                                        <?php echo round($storageUtil, 1); ?>%
                                                    </span>
                                                </td>
                                            </tr>
                                            <!-- Additional rows can be added here -->
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Visual Utilization Bars -->
                                <div class="resource-util-bars">
                                    <div class="util-bar cpu">
                                        <div class="util-bar-label">
                                            <span>CPU Utilization</span>
                                            <span><?php echo round($cpuUtil, 1); ?>%</span>
                                        </div>
                                        <div class="util-bar-container">
                                            <div class="util-bar-fill" style="width: <?php echo $cpuUtil; ?>%"></div>
                                        </div>
                                    </div>
                                    <div class="util-bar ram">
                                        <div class="util-bar-label">
                                            <span>RAM Utilization</span>
                                            <span><?php echo round($ramUtil, 1); ?>%</span>
                                        </div>
                                        <div class="util-bar-container">
                                            <div class="util-bar-fill" style="width: <?php echo $ramUtil; ?>%"></div>
                                        </div>
                                    </div>
                                    <div class="util-bar storage">
                                        <div class="util-bar-label">
                                            <span>Storage Utilization</span>
                                            <span><?php echo round($storageUtil, 1); ?>%</span>
                                        </div>
                                        <div class="util-bar-container">
                                            <div class="util-bar-fill" style="width: <?php echo $storageUtil; ?>%"></div>
                                        </div>
                                    </div>
                                    <!-- Additional utilization bars can be added here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Premium Server Insights Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Server Insights</h5>
                    <div class="server-export-buttons">
                        <button class="btn btn-sm server-export-btn btn-outline-primary" id="exportServerCSV">
                            <i class="fas fa-file-csv"></i> Export CSV
                        </button>
                        <button class="btn btn-sm server-export-btn btn-outline-danger" id="exportServerPDF">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Enhanced Filter Controls -->
                    <div class="server-filters-premium">
                        <div class="server-filter-row">
                            <div class="server-filter-group">
                                <label>Sort By:</label>
                                <select class="form-select" id="serverSort">
                                    <option value="cpu">CPU Utilization</option>
                                    <option value="ram">RAM Utilization</option>
                                    <option value="storage">Storage Utilization</option>
                                </select>
                            </div>
                            <div class="server-filter-group">
                                <label>View:</label>
                                <select class="form-select" id="serverView">
                                    <option value="busiest">Busiest Servers</option>
                                    <option value="freest">Freest Servers</option>
                                </select>
                            </div>
                            <div class="server-filter-group">
                                <label>Number of Servers: <span class="server-count-display" id="serverCount"><?php echo getTotalServers($pdo); ?></span></label>
                                <div class="server-slider-container">
                                    <input type="range" class="form-range" id="serverSlider" min="1" max="<?php echo getTotalServers($pdo); ?>" value="<?php echo getTotalServers($pdo); ?>">
                                </div>
                                <small class="text-muted">Max: <?php echo getTotalServers($pdo); ?> servers</small>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Chart Container -->
                    <div class="server-chart-container">
                        <canvas id="serverInsightsChart"></canvas>
                    </div>
                    
                    <!-- Enhanced Server Details Table -->
                    <div class="server-details-section" id="serverDetails" style="display: none;">
                        <h6>Server Performance Details</h6>
                        <div class="table-responsive">
                            <table class="table table-sm server-table-premium" id="serverTable">
                                <thead>
                                    <tr>
                                        <th>Server ID</th>
                                        <th>CPU Utilization</th>
                                        <th>RAM Utilization</th>
                                        <th>Storage Utilization</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Premium Workload Insights Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card workload-insights-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Workload Insights</h5>
                    <div class="workload-export-buttons">
                        <button class="btn btn-sm workload-export-btn btn-outline-primary" id="exportWorkloadCSV">
                            <i class="fas fa-file-csv"></i> Export CSV
                        </button>
                        <button class="btn btn-sm workload-export-btn btn-outline-danger" id="exportWorkloadPDF">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Enhanced Filter Controls -->
                    <div class="workload-filters-premium">
                        <div class="workload-filter-row">
                            <div class="workload-filter-group">
                                <label>Sort By:</label>
                                <select class="form-select" id="workloadSort">
                                    <option value="cpu">CPU Demand</option>
                                    <option value="ram">RAM Demand</option>
                                    <option value="storage">Storage Demand</option>
                                    <option value="combined">Combined Intensity</option>
                                </select>
                            </div>
                            <div class="workload-filter-group">
                                <label>View:</label>
                                <select class="form-select" id="workloadView">
                                    <option value="most_intensive">Most Intensive</option>
                                    <option value="least_intensive">Least Intensive</option>
                                </select>
                            </div>
                            <div class="workload-filter-group">
                                <label>Filter by Status:</label>
                                <select class="form-select" id="workloadStatus">
                                    <option value="all">All Status</option>
                                    <option value="running">Running Only</option>
                                    <option value="stopped">Stopped Only</option>
                                </select>
                            </div>
                            <div class="workload-filter-group">
                                <label>Number of Workloads: <span class="workload-count-display" id="workloadCount"><?php echo getTotalApplications($pdo); ?></span></label>
                                <div class="workload-slider-container">
                                    <input type="range" class="form-range" id="workloadSlider" min="1" max="<?php echo getTotalApplications($pdo); ?>" value="<?php echo getTotalApplications($pdo); ?>">
                                </div>
                                <small class="text-muted">Max: <?php echo getTotalApplications($pdo); ?> workloads</small>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Chart Container -->
                    <div class="workload-chart-container">
                        <canvas id="workloadInsightsChart"></canvas>
                    </div>
                    
                    <!-- Enhanced Workload Details Table -->
                    <div class="workload-details-section" id="workloadDetails" style="display: none;">
                        <h6>Workload Performance Details</h6>
                        <div class="table-responsive">
                            <table class="table table-sm workload-table-premium" id="workloadTable">
                                <thead>
                                    <tr>
                                        <th>App ID</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Criticality</th>
                                        <th>CPU Demand</th>
                                        <th>RAM Demand</th>
                                        <th>Storage Demand</th>
                                        <th>Combined Intensity</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Workload by Criticality Section -->
    <div class="row">
        <div class="col-12">
            <div class="card criticality-insights-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Workload by Criticality</h5>
                    <div class="criticality-export-buttons">
                        <button class="btn btn-sm criticality-export-btn btn-outline-primary" id="exportCriticalityCSV">
                            <i class="fas fa-file-csv"></i> Export CSV
                        </button>
                        <button class="btn btn-sm criticality-export-btn btn-outline-danger" id="exportCriticalityPDF">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Enhanced Filter Controls -->
                    <div class="criticality-filters-premium">
                        <div class="criticality-filter-row">
                            <div class="criticality-filter-group">
                                <label>View By:</label>
                                <select class="form-select" id="criticalityView">
                                    <option value="count">Number of Applications</option>
                                    <option value="cpu">CPU Demand</option>
                                    <option value="ram">RAM Demand</option>
                                    <option value="storage">Storage Demand</option>
                                </select>
                            </div>
                            <div class="criticality-filter-group">
                                <label>Chart Type:</label>
                                <select class="form-select" id="criticalityChartType">
                                    <option value="bar">Bar Chart</option>
                                    <option value="pie">Pie Chart</option>
                                    <option value="doughnut">Doughnut Chart</option>
                                </select>
                            </div>
                            <div class="criticality-filter-group">
                                <label>Filter by Status:</label>
                                <select class="form-select" id="criticalityStatus">
                                    <option value="all">All Status</option>
                                    <option value="running">Running Only</option>
                                    <option value="stopped">Stopped Only</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Chart Container -->
                    <div class="criticality-chart-container chart-type-transition">
                        <canvas id="criticalityChart"></canvas>
                    </div>
                    
                    <!-- Enhanced Criticality Details Table -->
                    <div class="criticality-details-section" id="criticalityDetails">
                        <h6>Criticality Performance Breakdown</h6>
                        <div class="table-responsive">
                            <table class="table table-sm criticality-table-premium" id="criticalityTable">
                                <thead>
                                    <tr>
                                        <th>Criticality</th>
                                        <th>Number of Applications</th>
                                        <th>Percentage</th>
                                        <th>Total CPU Demand</th>
                                        <th>Total RAM Demand</th>
                                        <th>Total Storage Demand</th>
                                        <th>Average CPU per App</th>
                                        <th>Average RAM per App</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>