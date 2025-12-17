<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Main Content -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Activity History</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <button class="btn btn-sm server-export-btn btn-outline-primary me-2" id="exportHistoryCSV">
                <i class="fas fa-file-csv"></i> Export CSV
            </button>
            <button class="btn btn-sm server-export-btn btn-outline-danger" id="exportHistoryPDF">
                <i class="fas fa-file-pdf"></i> Export PDF
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="metric-card-premium primary">
                <div class="metric-content">
                    <div class="metric-header">
                        <div class="metric-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h5 class="metric-title">Total Activities</h5>
                    </div>
                    <div class="metric-value-row">
                        <h2 class="metric-value" id="totalActivities">0</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card-premium success">
                <div class="metric-content">
                    <div class="metric-header">
                        <div class="metric-icon">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <h5 class="metric-title">Today's Activities</h5>
                    </div>
                    <div class="metric-value-row">
                        <h2 class="metric-value" id="todayActivities">0</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card-premium warning">
                <div class="metric-content">
                    <div class="metric-header">
                        <div class="metric-icon">
                            <i class="fas fa-server"></i>
                        </div>
                        <h5 class="metric-title">Server Actions</h5>
                    </div>
                    <div class="metric-value-row">
                        <h2 class="metric-value" id="serverActions">0</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="metric-card-premium info">
                <div class="metric-content">
                    <div class="metric-header">
                        <div class="metric-icon">
                            <i class="fas fa-cube"></i>
                        </div>
                        <h5 class="metric-title">App Actions</h5>
                    </div>
                    <div class="metric-value-row">
                        <h2 class="metric-value" id="appActions">0</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header">
                    <h5>Filter History</h5>
                </div>
                <div class="card-body">
                    <form id="historyFilters">
                        <div class="server-filters-premium">
                            <div class="server-filter-row">
                                <div class="server-filter-group">
                                    <label class="form-label">Action Type</label>
                                    <select class="form-select" name="action_type" id="actionTypeFilter">
                                        <option value="">All Actions</option>
                                        <option value="server_add">Server Added</option>
                                        <option value="server_update">Server Updated</option>
                                        <option value="server_delete">Server Deleted</option>
                                        <option value="app_add">Application Added</option>
                                        <option value="app_update">Application Updated</option>
                                        <option value="app_delete">Application Deleted</option>
                                        <option value="move_app">Application Moved</option>
                                        <option value="move_vm">VM Moved</option>
                                        <option value="move_apps_only">Applications Moved</option>
                                        <option value="bulk_import">Bulk Import</option>
                                        <option value="bulk_export">Bulk Export</option>
                                    </select>
                                </div>
                                <div class="server-filter-group">
                                    <label class="form-label">Target Type</label>
                                    <select class="form-select" name="target_type" id="targetTypeFilter">
                                        <option value="">All Types</option>
                                        <option value="server">Server</option>
                                        <option value="application">Application</option>
                                    </select>
                                </div>
                                <div class="server-filter-group">
                                    <label class="form-label">Date From</label>
                                    <input type="date" class="form-control" name="date_from" id="dateFromFilter">
                                </div>
                                <div class="server-filter-group">
                                    <label class="form-label">Date To</label>
                                    <input type="date" class="form-control" name="date_to" id="dateToFilter">
                                </div>
                            </div>
                            <div class="server-filter-row">
                                <div class="server-filter-group">
                                    <label class="form-label">Search Description</label>
                                    <input type="text" class="form-control" name="search" id="searchFilter" placeholder="Search in descriptions...">
                                </div>
                                <div class="server-filter-group">
                                    <label class="form-label">Actions</label>
                                    <div class="move-action-buttons">
                                        <button type="button" class="btn btn-primary me-2" id="applyFilters">
                                            <i class="fas fa-filter"></i> Apply Filters
                                        </button>
                                        <button type="button" class="btn btn-secondary" id="resetFilters">
                                            <i class="fas fa-redo"></i> Reset Filters
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="row">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Activity Log</h5>
                    <div class="d-flex align-items-center gap-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="autoRefresh" checked>
                            <label class="form-check-label" for="autoRefresh">Auto Refresh</label>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-info-circle me-1"></i>
                            Real-time activity monitoring
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table server-table-premium" id="historyTable">
                            <thead>
                                <tr>
                                    <th>Timestamp</th>
                                    <th>Action Type</th>
                                    <th>Description</th>
                                    <th>Target Type</th>
                                    <th>Target ID</th>
                                    <th>User</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <nav aria-label="History pagination" class="mt-4">
                        <ul class="pagination justify-content-center" id="historyPagination">
                            <!-- Pagination will be populated by JavaScript -->
                        </ul>
                    </nav>
                    
                    <!-- Loading State -->
                    <div id="historyLoading" class="text-center py-5">
                        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">Loading activity history...</p>
                    </div>

                    <!-- Empty State -->
                    <div id="historyEmpty" class="text-center py-5" style="display: none;">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No activity history found</h5>
                        <p class="text-muted">Activities will appear here as they occur</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Details Modal -->
<div class="modal fade premium-modal" id="historyDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Activity Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="historyDetailsContent">
                <!-- Content will be populated by JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn modal-btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>