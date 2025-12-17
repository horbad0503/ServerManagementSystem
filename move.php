<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Main Content -->
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Move VMs & Applications</h1>
    </div>

    <!-- Threshold Controls Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header">
                    <h5>Threshold Controls</h5>
                </div>
                <div class="card-body">
                    <form id="thresholdForm">
                        <div class="server-filters-premium">
                            <div class="server-filter-row">
                                <div class="server-filter-group">
                                    <h6>CPU Thresholds</h6>
                                    <div class="mb-3">
                                        <label class="form-label">Warning Threshold (%)</label>
                                        <input type="number" class="form-control" name="cpu_warn" min="1" max="100" step="0.01" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Block Threshold (%)</label>
                                        <input type="number" class="form-control" name="cpu_block" min="1" max="100" step="0.01" required>
                                    </div>
                                </div>
                                <div class="server-filter-group">
                                    <h6>RAM Thresholds</h6>
                                    <div class="mb-3">
                                        <label class="form-label">Warning Threshold (%)</label>
                                        <input type="number" class="form-control" name="ram_warn" min="1" max="100" step="0.01" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Block Threshold (%)</label>
                                        <input type="number" class="form-control" name="ram_block" min="1" max="100" step="0.01" required>
                                    </div>
                                </div>
                                <div class="server-filter-group">
                                    <h6>Storage Thresholds</h6>
                                    <div class="mb-3">
                                        <label class="form-label">Warning Threshold (%)</label>
                                        <input type="number" class="form-control" name="storage_warn" min="1" max="100" step="0.01" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Block Threshold (%)</label>
                                        <input type="number" class="form-control" name="storage_block" min="1" max="100" step="0.01" required>
                                    </div>
                                </div>
                            </div>
                            <div class="server-filter-row">
                                <div class="server-filter-group">
                                    <button type="submit" class="btn modal-btn-primary">Update Thresholds</button>
                                    <button type="button" class="btn modal-btn-secondary" id="resetThresholds">Reset to Defaults</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Move Application Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header">
                    <h5>Move Application</h5>
                </div>
                <div class="card-body">
                    <form id="moveAppForm">
                        <div class="server-filters-premium">
                            <div class="server-filter-row">
                                <div class="server-filter-group">
                                    <label class="form-label">Select Application *</label>
                                    <select class="form-select" name="application_id" id="applicationSelect" required>
                                        <option value="">Choose Application...</option>
                                        <?php
                                        $apps = $pdo->query("
                                            SELECT a.id, a.app_id, a.name, a.cpu_demand, a.ram_demand, a.storage_demand, 
                                                   s.server_id as current_server 
                                            FROM applications a 
                                            LEFT JOIN servers s ON a.server_id = s.id 
                                            ORDER BY a.app_id
                                        ");
                                        while ($app = $apps->fetch(PDO::FETCH_ASSOC)) {
                                            $displayName = $app['app_id'] . (!empty($app['name']) ? " ({$app['name']})" : '');
                                            $currentServer = $app['current_server'] ?: 'Unassigned';
                                            echo "<option value='{$app['id']}' data-cpu='{$app['cpu_demand']}' data-ram='{$app['ram_demand']}' data-storage='{$app['storage_demand']}' data-current-server='{$currentServer}'>
                                                    {$displayName} - Currently on: {$currentServer}
                                                  </option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="server-filter-group">
                                    <label class="form-label">Target Server *</label>
                                    <select class="form-select" name="target_server_id" id="targetServerSelect" required>
                                        <option value="">Choose Target Server...</option>
                                        <?php
                                        $servers = $pdo->query("SELECT id, server_id FROM servers WHERE status = 'online' ORDER BY server_id");
                                        while ($server = $servers->fetch(PDO::FETCH_ASSOC)) {
                                            echo "<option value='{$server['id']}'>{$server['server_id']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <!-- Action Buttons Moved Under Form -->
                            <div class="server-filter-row mt-3">
                                <div class="server-filter-group">
                                    <div class="move-action-buttons">
                                        <button type="button" class="btn btn-info me-2" id="previewMoveApp">
                                            <i class="fas fa-search"></i> Preview Move
                                        </button>
                                        <button type="submit" class="btn btn-success" id="moveAppBtn">
                                            <i class="fas fa-exchange-alt"></i> Move Application
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Preview Results -->
                    <div id="moveAppPreview" class="mt-4" style="display: none;">
                        <h6>Move Preview Results</h6>
                        <div class="alert server-filters-premium" id="previewAppResult">
                            <!-- Preview content will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Move VM Section - Enhanced Layout -->
    <div class="row">
        <div class="col-12">
            <div class="card server-insights-card">
                <div class="card-header">
                    <h5>Server Migration</h5>
                </div>
                <div class="card-body">
                    <form id="moveVmForm">
                        <!-- Source Server Selection -->
                        <div class="server-filters-premium mb-4">
                            <h6 class="mb-3">Source Server Selection</h6>
                            <div class="server-filter-row">
                                <div class="server-filter-group">
                                    <label class="form-label">Select Source Server *</label>
                                    <select class="form-select" name="source_server_id" id="sourceServerSelect" required>
                                        <option value="">Choose Source Server...</option>
                                        <?php
                                        // Show ALL servers (both physical and virtual) that have applications
                                        $sourceServers = $pdo->query("
                                            SELECT DISTINCT s.id, s.server_id, s.type 
                                            FROM servers s 
                                            INNER JOIN applications a ON s.id = a.server_id 
                                            WHERE s.status = 'online' 
                                            ORDER BY s.server_id
                                        ");
                                        while ($server = $sourceServers->fetch(PDO::FETCH_ASSOC)) {
                                            $typeDisplay = $server['type'] === 'virtual' ? 'VM' : 'Physical';
                                            echo "<option value='{$server['id']}'>{$server['server_id']} ({$typeDisplay})</option>";
                                        }
                                        ?>
                                    </select>
                                    <small class="form-text text-muted">Select the server you want to migrate from</small>
                                </div>
                            </div>
                        </div>

                        <!-- Migration Options -->
                        <div class="server-filters-premium mb-4">
                            <h6 class="mb-3">Migration Options</h6>
                            <div class="server-filter-row">
                                <div class="server-filter-group">
                                    <label class="form-label">Migration Type</label>
                                    <select class="form-select" name="move_option" id="moveOptionSelect">
                                        <option value="entire_vm">Move Entire Server (All Applications)</option>
                                        <option value="applications_only">Move Applications Only</option>
                                    </select>
                                    <small class="form-text text-muted">Choose whether to migrate the entire server or just its applications</small>
                                </div>
                            </div>
                        </div>

                        <!-- Target Server Selection -->
                        <div class="server-filters-premium mb-4">
                            <h6 class="mb-3">Target Server Selection</h6>
                            <div class="server-filter-row">
                                <div class="server-filter-group">
                                    <label class="form-label">Select Target Server *</label>
                                    <select class="form-select" name="target_vm_server_id" id="targetVmServerSelect" required>
                                        <option value="">Choose Target Server...</option>
                                        <?php
                                        // Show ALL online servers as potential targets
                                        $targetServers = $pdo->query("
                                            SELECT id, server_id, type 
                                            FROM servers 
                                            WHERE status = 'online' 
                                            ORDER BY server_id
                                        ");
                                        while ($server = $targetServers->fetch(PDO::FETCH_ASSOC)) {
                                            $typeDisplay = $server['type'] === 'virtual' ? 'VM' : 'Physical';
                                            echo "<option value='{$server['id']}'>{$server['server_id']} ({$typeDisplay})</option>";
                                        }
                                        ?>
                                    </select>
                                    <small class="form-text text-muted">Select the destination server for migration</small>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons Moved Under Form -->
                        <div class="server-filters-premium">
                            <div class="server-filter-row">
                                <div class="server-filter-group">
                                    <div class="move-action-buttons">
                                        <button type="button" class="btn btn-info me-2" id="previewMoveVm">
                                            <i class="fas fa-search"></i> Preview Migration
                                        </button>
                                        <button type="submit" class="btn btn-success" id="moveVmBtn">
                                            <i class="fas fa-exchange-alt"></i> Execute Migration
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Preview Results -->
                    <div id="moveVmPreview" class="mt-4" style="display: none;">
                        <h6>Migration Preview Results</h6>
                        <div class="alert server-filters-premium" id="previewVmResult">
                            <!-- Preview content will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Confirmation Modal for Move Operations -->
<div class="modal fade premium-modal" id="confirmMoveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Move Operation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="confirmMoveContent">
                <!-- Content will be populated by JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn modal-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn modal-btn-primary" id="confirmMoveBtn">Confirm Move</button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>