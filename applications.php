<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Main Content -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Application Management</h1>
    </div>

    <!-- Application Management Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Application Management</h5>
                    <div class="server-export-buttons">
                        <button class="btn btn-sm btn-success me-2" data-bs-toggle="modal" data-bs-target="#addAppModal">
                            <i class="fas fa-plus"></i> Add Application
                        </button>
                        <button class="btn btn-sm server-export-btn btn-outline-primary" id="bulkImportAppBtn">
                            <i class="fas fa-upload"></i> Bulk Import
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Action Buttons Row -->
                    <div class="server-filters-premium mb-3">
                        <div class="server-filter-row">
                            <div class="server-filter-group">
                                <button class="btn btn-warning btn-sm me-2" id="updateAppBtn" disabled>
                                    <i class="fas fa-edit"></i> Update Selected
                                </button>
                                <button class="btn btn-danger btn-sm" id="deleteAppBtn" disabled>
                                    <i class="fas fa-trash"></i> Delete Selected
                                </button>
                            </div>
                            <div class="server-filter-group text-end">
                                <button class="btn server-export-btn btn-outline-success" id="exportAppsCSV">
                                    <i class="fas fa-file-csv"></i> Export CSV
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Options -->
                    <div class="server-filters-premium mb-3">
                        <div class="server-filter-row">
                            <div class="server-filter-group">
                                <label class="form-label">Filter by Criticality</label>
                                <select class="form-select" id="filterCriticality">
                                    <option value="">All</option>
                                    <option value="critical">Critical</option>
                                    <option value="business">Business</option>
                                    <option value="non-critical">Non-Critical</option>
                                </select>
                            </div>
                            <div class="server-filter-group">
                                <label class="form-label">Filter by Type</label>
                                <select class="form-select" id="filterType">
                                    <option value="">All</option>
                                    <option value="database">Database</option>
                                    <option value="ml_training">ML Training</option>
                                    <option value="batch_job">Batch Job</option>
                                    <option value="api">API</option>
                                </select>
                            </div>
                            <div class="server-filter-group">
                                <label class="form-label">Filter by Assignment</label>
                                <select class="form-select" id="filterAssignment">
                                    <option value="">All</option>
                                    <option value="assigned">Assigned</option>
                                    <option value="unassigned">Unassigned</option>
                                </select>
                            </div>
                            <div class="server-filter-group">
                                <label class="form-label">Search Applications</label>
                                <input type="text" class="form-control" id="searchApp" placeholder="Search applications...">
                            </div>
                        </div>
                    </div>

                    <!-- All Applications Table -->
                    <div class="table-responsive">
                        <table class="table server-table-premium" id="appsTable">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAllApps"></th>
                                    <th>App ID</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Criticality</th>
                                    <th>CPU Demand</th>
                                    <th>RAM Demand</th>
                                    <th>Storage Demand</th>
                                    <th>Server</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->query("
                                    SELECT a.*, s.server_id as server_name 
                                    FROM applications a 
                                    LEFT JOIN servers s ON a.server_id = s.id 
                                    ORDER BY a.created_at DESC
                                ");
                                while ($app = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $criticality_class = '';
                                    switch($app['criticality']) {
                                        case 'critical': $criticality_class = 'danger'; break;
                                        case 'business': $criticality_class = 'warning'; break;
                                        case 'non-critical': $criticality_class = 'success'; break;
                                    }
                                ?>
                                <tr>
                                    <td><input type="checkbox" class="app-checkbox" value="<?php echo $app['id']; ?>"></td>
                                    <td><strong><?php echo htmlspecialchars($app['app_id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($app['name'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?php echo ucfirst(str_replace('_', ' ', $app['type'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="utilization-badge bg-<?php echo $criticality_class; ?>">
                                            <?php echo ucfirst($app['criticality']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="utilization-badge">
                                            <?php echo $app['cpu_demand']; ?> cores
                                        </span>
                                    </td>
                                    <td>
                                        <span class="utilization-badge">
                                            <?php echo $app['ram_demand']; ?> GB
                                        </span>
                                    </td>
                                    <td>
                                        <span class="utilization-badge">
                                            <?php echo $app['storage_demand']; ?> GB
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($app['server_name']): ?>
                                            <span class="badge bg-primary"><?php echo $app['server_name']; ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Unassigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo $app['status'] == 'running' ? 'success' : ($app['status'] == 'stopped' ? 'danger' : 'warning'); ?>">
                                            <?php echo ucfirst($app['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-outline-primary inspect-app" 
                                                    data-app-id="<?php echo $app['id']; ?>"
                                                    title="Inspect Application">
                                                <i class="fas fa-search"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning edit-app" 
                                                    data-app-id="<?php echo $app['id']; ?>"
                                                    title="Edit Application">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inspect Application Section -->
    <div class="row mb-4" id="inspectAppSection" style="display: none;">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Application Inspection</h5>
                    <div class="server-export-buttons">
                        <button class="btn btn-sm server-export-btn btn-outline-primary me-2" id="exportInspectAppCSV">
                            <i class="fas fa-file-csv"></i> Export CSV
                        </button>
                        <button class="btn btn-sm server-export-btn btn-outline-danger" id="exportInspectAppPDF">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </button>
                    </div>
                </div>
                <div class="card-body" id="inspectAppContent">
                    <!-- Content will be loaded via AJAX -->
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Add Application Modal -->
<div class="modal fade premium-modal" id="addAppModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addAppForm">
                <div class="modal-body">
                    <!-- Basic Information -->
                    <div class="modal-form-section">
                        <h6>Basic Information</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Application ID *</label>
                                    <input type="text" class="form-control" name="app_id" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Application Name</label>
                                    <input type="text" class="form-control" name="name">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Type *</label>
                                    <select class="form-select" name="type" required>
                                        <option value="database">Database</option>
                                        <option value="ml_training">ML Training</option>
                                        <option value="batch_job">Batch Job</option>
                                        <option value="api">API</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Criticality *</label>
                                    <select class="form-select" name="criticality" required>
                                        <option value="critical">Critical</option>
                                        <option value="business">Business</option>
                                        <option value="non-critical">Non-Critical</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Resource Demands -->
                    <div class="modal-form-section">
                        <h6>Resource Demands</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">CPU Demand (cores) *</label>
                                    <input type="number" step="0.01" class="form-control" name="cpu_demand" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">RAM Demand (GB) *</label>
                                    <input type="number" step="0.01" class="form-control" name="ram_demand" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Storage Demand (GB) *</label>
                                    <input type="number" step="0.01" class="form-control" name="storage_demand" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Assignment & Status -->
                    <div class="modal-form-section">
                        <h6>Assignment & Status</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Assign to Server (Optional)</label>
                                    <select class="form-select" name="server_id">
                                        <option value="">Unassigned</option>
                                        <?php
                                        $servers = $pdo->query("SELECT id, server_id FROM servers ORDER BY server_id");
                                        while ($server = $servers->fetch(PDO::FETCH_ASSOC)) {
                                            echo "<option value='{$server['id']}'>{$server['server_id']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="running">Running</option>
                                        <option value="stopped">Stopped</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn modal-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn modal-btn-primary">Add Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Update Application Modal -->
<div class="modal fade premium-modal" id="updateAppModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="updateAppForm">
                <input type="hidden" name="id" value="">
                <div class="modal-body">
                    <!-- Basic Information -->
                    <div class="modal-form-section">
                        <h6>Basic Information</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Application ID *</label>
                                    <input type="text" class="form-control" name="app_id" readonly>
                                    <small class="form-text text-muted">Application ID cannot be changed</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Application Name</label>
                                    <input type="text" class="form-control" name="name">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Type *</label>
                                    <select class="form-select" name="type" required>
                                        <option value="database">Database</option>
                                        <option value="ml_training">ML Training</option>
                                        <option value="batch_job">Batch Job</option>
                                        <option value="api">API</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Criticality *</label>
                                    <select class="form-select" name="criticality" required>
                                        <option value="critical">Critical</option>
                                        <option value="business">Business</option>
                                        <option value="non-critical">Non-Critical</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Resource Demands -->
                    <div class="modal-form-section">
                        <h6>Resource Demands</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">CPU Demand (cores) *</label>
                                    <input type="number" step="0.01" class="form-control" name="cpu_demand" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">RAM Demand (GB) *</label>
                                    <input type="number" step="0.01" class="form-control" name="ram_demand" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Storage Demand (GB) *</label>
                                    <input type="number" step="0.01" class="form-control" name="storage_demand" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Assignment & Status -->
                    <div class="modal-form-section">
                        <h6>Assignment & Status</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Assign to Server (Optional)</label>
                                    <select class="form-select" name="server_id">
                                        <option value="">Unassigned</option>
                                        <?php
                                        $servers = $pdo->query("SELECT id, server_id FROM servers ORDER BY server_id");
                                        while ($server = $servers->fetch(PDO::FETCH_ASSOC)) {
                                            echo "<option value='{$server['id']}'>{$server['server_id']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="running">Running</option>
                                        <option value="stopped">Stopped</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn modal-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn modal-btn-primary">Update Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Application Confirmation Modal -->
<div class="modal fade premium-modal" id="deleteAppConfirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Are you sure you want to delete the selected application(s)? This action cannot be undone.</p>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="confirmAppDelete">
                    <label class="form-check-label" for="confirmAppDelete">
                        I confirm that I want to delete these applications
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn modal-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn modal-btn-danger" id="confirmAppDeleteBtn" disabled>Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Import Applications Modal -->
<div class="modal fade premium-modal" id="bulkImportAppModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bulk Import Applications</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bulkImportAppForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="modal-form-section">
                        <h6>Import Configuration</h6>
                        <div class="mb-3">
                            <label class="form-label">Upload CSV File</label>
                            <input type="file" class="form-control" name="csv_file" accept=".csv" required>
                            <small class="form-text text-muted">
                                Download the <a href="templates/app_template.csv" download>CSV template</a> for proper formatting.
                            </small>
                        </div>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="overwrite" id="overwriteExistingApps">
                            <label class="form-check-label" for="overwriteExistingApps">
                                Overwrite existing applications with same App ID
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn modal-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn modal-btn-primary">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>