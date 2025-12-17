<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Main Content -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Server Management</h1>
    </div>

    <!-- Server Overview Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header">
                    <h5>Server Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Total Servers -->
                        <div class="col-md-3">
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
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Physical Servers -->
                        <div class="col-md-3">
                            <div class="metric-card-premium success">
                                <div class="metric-content">
                                    <div class="metric-header">
                                        <div class="metric-icon">
                                            <i class="fas fa-microchip"></i>
                                        </div>
                                        <h5 class="metric-title">Physical Servers</h5>
                                    </div>
                                    <div class="metric-value-row">
                                        <h2 class="metric-value">
                                            <?php 
                                            $stmt = $pdo->query("SELECT COUNT(*) as count FROM servers WHERE type = 'physical'");
                                            echo $stmt->fetch()['count'];
                                            ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Virtual Servers -->
                        <div class="col-md-3">
                            <div class="metric-card-premium info">
                                <div class="metric-content">
                                    <div class="metric-header">
                                        <div class="metric-icon">
                                            <i class="fas fa-cloud"></i>
                                        </div>
                                        <h5 class="metric-title">Virtual Servers</h5>
                                    </div>
                                    <div class="metric-value-row">
                                        <h2 class="metric-value">
                                            <?php 
                                            $stmt = $pdo->query("SELECT COUNT(*) as count FROM servers WHERE type = 'virtual'");
                                            echo $stmt->fetch()['count'];
                                            ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Average Utilization -->
                        <div class="col-md-3">
                            <div class="metric-card-premium warning">
                                <div class="metric-content">
                                    <div class="metric-header">
                                        <div class="metric-icon">
                                            <i class="fas fa-chart-line"></i>
                                        </div>
                                        <h5 class="metric-title">Avg Utilization</h5>
                                    </div>
                                    <div class="metric-value-row">
                                        <h2 class="metric-value">
                                            <?php 
                                            $stmt = $pdo->query("SELECT AVG((cpu_used/cpu_total + ram_used/ram_total)/2 * 100) as avg_util FROM servers");
                                            echo round($stmt->fetch()['avg_util'], 1) . '%';
                                            ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resource Utilization Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header">
                    <h5>Resource Utilization by Server</h5>
                </div>
                <div class="card-body">
                    <div class="server-chart-container">
                        <canvas id="serverUtilizationChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Server Management Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Server Management</h5>
                    <div class="server-export-buttons">
                        <button class="btn btn-sm btn-success me-2" data-bs-toggle="modal" data-bs-target="#addServerModal">
                            <i class="fas fa-plus"></i> Add Server
                        </button>
                        <button class="btn btn-sm server-export-btn btn-outline-primary" id="bulkImportBtn">
                            <i class="fas fa-upload"></i> Bulk Import
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Action Buttons Row -->
                    <div class="server-filters-premium mb-3">
                        <div class="server-filter-row">
                            <div class="server-filter-group">
                                <button class="btn btn-warning btn-sm me-2" id="updateServerBtn" disabled>
                                    <i class="fas fa-edit"></i> Update Selected
                                </button>
                                <button class="btn btn-danger btn-sm" id="deleteServerBtn" disabled>
                                    <i class="fas fa-trash"></i> Delete Selected
                                </button>
                            </div>
                            <div class="server-filter-group text-end">
                                <button class="btn server-export-btn btn-outline-success" id="exportServersCSV">
                                    <i class="fas fa-file-csv"></i> Export CSV
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- All Servers Table -->
                    <div class="table-responsive">
                        <table class="table server-table-premium" id="serversTable">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll"></th>
                                    <th>Server ID</th>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>CPU (Used/Total)</th>
                                    <th>RAM (Used/Total)</th>
                                    <th>Storage (Used/Total)</th>
                                    <th>Network</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->query("SELECT * FROM servers ORDER BY created_at DESC");
                                while ($server = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    $cpu_util = round(($server['cpu_used'] / $server['cpu_total']) * 100, 1);
                                    $ram_util = round(($server['ram_used'] / $server['ram_total']) * 100, 1);
                                    $storage_util = round(($server['storage_used'] / $server['storage_total']) * 100, 1);
                                    
                                    $cpu_class = $cpu_util > 85 ? 'danger' : ($cpu_util > 70 ? 'warning' : 'success');
                                    $ram_class = $ram_util > 85 ? 'danger' : ($ram_util > 70 ? 'warning' : 'success');
                                ?>
                                <tr>
                                    <td><input type="checkbox" class="server-checkbox" value="<?php echo $server['id']; ?>"></td>
                                    <td><strong><?php echo htmlspecialchars($server['server_id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($server['name'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $server['type'] == 'physical' ? 'primary' : 'info'; ?>">
                                            <?php echo ucfirst($server['type']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="utilization-badge bg-<?php echo $cpu_class; ?>">
                                            <?php echo $server['cpu_used']; ?>/<?php echo $server['cpu_total']; ?> cores
                                        </span>
                                        <small class="text-muted">(<?php echo $cpu_util; ?>%)</small>
                                    </td>
                                    <td>
                                        <span class="utilization-badge bg-<?php echo $ram_class; ?>">
                                            <?php echo $server['ram_used']; ?>/<?php echo $server['ram_total']; ?> GB
                                        </span>
                                        <small class="text-muted">(<?php echo $ram_util; ?>%)</small>
                                    </td>
                                    <td>
                                        <span class="utilization-badge">
                                            <?php echo $server['storage_used']; ?>/<?php echo $server['storage_total']; ?> GB
                                        </span>
                                        <small class="text-muted">(<?php echo $storage_util; ?>%)</small>
                                    </td>
                                    <td><?php echo $server['network_bandwidth'] ?? 'N/A'; ?> Gbps</td>
                                    <td>
                                        <span class="badge bg-<?php echo $server['status'] == 'online' ? 'success' : ($server['status'] == 'offline' ? 'danger' : 'warning'); ?>">
                                            <?php echo ucfirst($server['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-outline-primary inspect-server" 
                                                    data-server-id="<?php echo $server['id']; ?>"
                                                    title="Inspect Server">
                                                <i class="fas fa-search"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning edit-server" 
                                                    data-server-id="<?php echo $server['id']; ?>"
                                                    title="Edit Server">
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

    <!-- Inspect Server Section -->
    <div class="row mb-4" id="inspectSection" style="display: none;">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Server Inspection</h5>
                    <div class="server-export-buttons">
                        <button class="btn btn-sm server-export-btn btn-outline-primary me-2" id="exportInspectCSV">
                            <i class="fas fa-file-csv"></i> Export CSV
                        </button>
                        <button class="btn btn-sm server-export-btn btn-outline-danger" id="exportInspectPDF">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </button>
                    </div>
                </div>
                <div class="card-body" id="inspectContent">
                    <!-- Content will be loaded via AJAX -->
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Add Server Modal -->
<div class="modal fade premium-modal" id="addServerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Server</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addServerForm">
                <div class="modal-body">
                    <!-- Server Basic Information -->
                    <div class="modal-form-section">
                        <h6>Basic Information</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Server ID *</label>
                                    <input type="text" class="form-control" name="server_id" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Server Name</label>
                                    <input type="text" class="form-control" name="name">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Type *</label>
                                    <select class="form-select" name="type" required>
                                        <option value="physical">Physical</option>
                                        <option value="virtual">Virtual</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="online">Online</option>
                                        <option value="offline">Offline</option>
                                        <option value="maintenance">Maintenance</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CPU Resources -->
                    <div class="modal-form-section">
                        <h6>CPU Resources</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">CPU Total (cores) *</label>
                                    <input type="number" step="0.01" class="form-control" name="cpu_total" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">CPU Used (cores)</label>
                                    <input type="number" step="0.01" class="form-control" name="cpu_used" value="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">CPU Utilization</label>
                                    <div class="form-control-plaintext" id="cpuUtilDisplay">0%</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RAM Resources -->
                    <div class="modal-form-section">
                        <h6>RAM Resources</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">RAM Total (GB) *</label>
                                    <input type="number" step="0.01" class="form-control" name="ram_total" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">RAM Used (GB)</label>
                                    <input type="number" step="0.01" class="form-control" name="ram_used" value="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">RAM Utilization</label>
                                    <div class="form-control-plaintext" id="ramUtilDisplay">0%</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Storage Resources -->
                    <div class="modal-form-section">
                        <h6>Storage Resources</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Storage Total (GB) *</label>
                                    <input type="number" step="0.01" class="form-control" name="storage_total" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Storage Used (GB)</label>
                                    <input type="number" step="0.01" class="form-control" name="storage_used" value="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Storage Utilization</label>
                                    <div class="form-control-plaintext" id="storageUtilDisplay">0%</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Network -->
                    <div class="modal-form-section">
                        <h6>Network Configuration</h6>
                        <div class="mb-3">
                            <label class="form-label">Network Bandwidth (Gbps)</label>
                            <input type="number" step="0.01" class="form-control" name="network_bandwidth">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn modal-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn modal-btn-primary">Add Server</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Update Server Modal -->
<div class="modal fade premium-modal" id="updateServerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Server</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="updateServerForm">
                <input type="hidden" name="id" value="">
                <div class="modal-body">
                    <!-- Server Basic Information -->
                    <div class="modal-form-section">
                        <h6>Basic Information</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Server ID *</label>
                                    <input type="text" class="form-control" name="server_id" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Server Name</label>
                                    <input type="text" class="form-control" name="name">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Type *</label>
                                    <select class="form-select" name="type" required>
                                        <option value="physical">Physical</option>
                                        <option value="virtual">Virtual</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="online">Online</option>
                                        <option value="offline">Offline</option>
                                        <option value="maintenance">Maintenance</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CPU Resources -->
                    <div class="modal-form-section">
                        <h6>CPU Resources</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">CPU Total (cores) *</label>
                                    <input type="number" step="0.01" class="form-control" name="cpu_total" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">CPU Used (cores)</label>
                                    <input type="number" step="0.01" class="form-control" name="cpu_used" value="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">CPU Utilization</label>
                                    <div class="utilization-display-container">
                                        <div class="form-control-plaintext" id="updateCpuUtilDisplay">0%</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RAM Resources -->
                    <div class="modal-form-section">
                        <h6>RAM Resources</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">RAM Total (GB) *</label>
                                    <input type="number" step="0.01" class="form-control" name="ram_total" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">RAM Used (GB)</label>
                                    <input type="number" step="0.01" class="form-control" name="ram_used" value="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">RAM Utilization</label>
                                    <div class="utilization-display-container">
                                        <div class="form-control-plaintext" id="updateRamUtilDisplay">0%</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Storage Resources -->
                    <div class="modal-form-section">
                        <h6>Storage Resources</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Storage Total (GB) *</label>
                                    <input type="number" step="0.01" class="form-control" name="storage_total" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Storage Used (GB)</label>
                                    <input type="number" step="0.01" class="form-control" name="storage_used" value="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Storage Utilization</label>
                                    <div class="utilization-display-container">
                                        <div class="form-control-plaintext" id="updateStorageUtilDisplay">0%</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Network -->
                    <div class="modal-form-section">
                        <h6>Network Configuration</h6>
                        <div class="mb-3">
                            <label class="form-label">Network Bandwidth (Gbps)</label>
                            <input type="number" step="0.01" class="form-control" name="network_bandwidth">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn modal-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn modal-btn-primary">Update Server</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade premium-modal" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Are you sure you want to delete the selected server(s)? This action cannot be undone.</p>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="confirmDelete">
                    <label class="form-check-label" for="confirmDelete">
                        I confirm that I want to delete these servers
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn modal-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn modal-btn-danger" id="confirmDeleteBtn" disabled>Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Import Modal -->
<div class="modal fade premium-modal" id="bulkImportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bulk Import Servers</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="bulkImportForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="modal-form-section">
                        <h6>Import Configuration</h6>
                        <div class="mb-3">
                            <label class="form-label">Upload CSV File</label>
                            <input type="file" class="form-control" name="csv_file" accept=".csv" required>
                            <small class="form-text text-muted">
                                Download the <a href="templates/server_template.csv" download>CSV template</a> for proper formatting.
                            </small>
                        </div>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="overwrite" id="overwriteExisting">
                            <label class="form-check-label" for="overwriteExisting">
                                Overwrite existing servers with same Server ID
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