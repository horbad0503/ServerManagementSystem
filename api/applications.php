<?php
header('Content-Type: application/json');
include '../includes/config.php';

$action = $_GET['action'] ?? '';

try {
    switch($action) {
        case 'add':
            addApplication($pdo);
            break;
        case 'update':
            updateApplication($pdo);
            break;
        case 'delete':
            deleteApplications($pdo);
            break;
        case 'inspect':
            inspectApplication($pdo);
            break;
        case 'get_app':
            getApplication($pdo);
            break;
        case 'workload_insights':
            getWorkloadInsights($pdo);
            break;
        case 'criticality_data':
            getCriticalityData($pdo);
            break;
        case 'metrics':
            getApplicationsMetrics($pdo);
            break;
        case 'bulk_import':
            bulkImportApplications($pdo);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

function addApplication($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['app_id', 'type', 'cpu_demand', 'ram_demand', 'storage_demand', 'criticality'];
    foreach($required as $field) {
        if(empty($data[$field])) {
            throw new Exception("$field is required");
        }
    }
    
    // Check if app ID already exists
    $stmt = $pdo->prepare("SELECT id FROM applications WHERE app_id = ?");
    $stmt->execute([$data['app_id']]);
    if($stmt->fetch()) {
        throw new Exception("Application ID already exists");
    }
    
    // Validate server resources if assigned to a server and running
    if (!empty($data['server_id']) && ($data['status'] ?? 'running') === 'running') {
        $validationResult = validateServerResources($pdo, intval($data['server_id']), [
            'cpu_demand' => floatval($data['cpu_demand']),
            'ram_demand' => floatval($data['ram_demand']),
            'storage_demand' => floatval($data['storage_demand'])
        ], null); // null for new application (no existing app to exclude)
        
        if (!$validationResult['success']) {
            throw new Exception($validationResult['message']);
        }
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Insert the application
        $sql = "INSERT INTO applications (app_id, name, type, cpu_demand, ram_demand, storage_demand, 
                                        criticality, server_id, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $data['app_id'],
            $data['name'] ?? null,
            $data['type'],
            floatval($data['cpu_demand']),
            floatval($data['ram_demand']),
            floatval($data['storage_demand']),
            $data['criticality'],
            !empty($data['server_id']) ? intval($data['server_id']) : null,
            $data['status'] ?? 'running'
        ]);
        
        $appId = $pdo->lastInsertId();
        
        // If application is assigned to a server and running, update server resource utilization
        if (!empty($data['server_id']) && ($data['status'] ?? 'running') === 'running') {
            updateServerUtilization($pdo, intval($data['server_id']));
        }
        
        // Commit transaction
        $pdo->commit();
        
        // Log the action
        logHistory($pdo, 'app_add', "Added application: {$data['app_id']}", $appId, 'application');
        
        echo json_encode(['success' => true, 'message' => 'Application added successfully']);
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        throw new Exception('Failed to add application: ' . $e->getMessage());
    }
}

function updateApplication($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if(empty($data['id'])) {
        throw new Exception("Application ID is required");
    }
    
    // Get current application data to check for server changes
    $stmt = $pdo->prepare("SELECT server_id, status, cpu_demand, ram_demand, storage_demand FROM applications WHERE id = ?");
    $stmt->execute([$data['id']]);
    $currentApp = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$currentApp) {
        throw new Exception("Application not found");
    }
    
    $oldServerId = $currentApp['server_id'];
    $oldStatus = $currentApp['status'];
    $newServerId = !empty($data['server_id']) ? intval($data['server_id']) : null;
    $newStatus = $data['status'] ?? 'running';
    
    // Validate server resources if changing to a running state on a server
    if ($newServerId && $newStatus === 'running') {
        $validationResult = validateServerResources($pdo, $newServerId, [
            'cpu_demand' => floatval($data['cpu_demand']),
            'ram_demand' => floatval($data['ram_demand']),
            'storage_demand' => floatval($data['storage_demand'])
        ], $data['id']); // Include app ID to exclude current app from calculations
        
        if (!$validationResult['success']) {
            throw new Exception($validationResult['message']);
        }
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Update the application
        $sql = "UPDATE applications SET name = ?, type = ?, cpu_demand = ?, ram_demand = ?, 
                    storage_demand = ?, criticality = ?, server_id = ?, status = ? 
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $data['name'] ?? null,
            $data['type'],
            floatval($data['cpu_demand']),
            floatval($data['ram_demand']),
            floatval($data['storage_demand']),
            $data['criticality'],
            $newServerId,
            $newStatus,
            $data['id']
        ]);
        
        // Handle server resource updates based on changes
        $serverUpdateRequired = false;
        $serversToUpdate = [];
        
        // If server changed, update both old and new servers
        if ($oldServerId != $newServerId) {
            if ($oldServerId && $oldStatus === 'running') {
                $serversToUpdate[] = $oldServerId; // Update old server (remove app resources)
            }
            if ($newServerId && $newStatus === 'running') {
                $serversToUpdate[] = $newServerId; // Update new server (add app resources)
            }
            $serverUpdateRequired = true;
        }
        // If status changed on same server
        elseif ($oldServerId && $oldStatus != $newStatus) {
            $serversToUpdate[] = $oldServerId;
            $serverUpdateRequired = true;
        }
        // If server remains the same and running, but resource demands changed
        elseif ($oldServerId && $newStatus === 'running') {
            $serversToUpdate[] = $oldServerId;
            $serverUpdateRequired = true;
        }
        
        // Update server utilization for affected servers
        if ($serverUpdateRequired) {
            foreach ($serversToUpdate as $serverId) {
                updateServerUtilization($pdo, $serverId);
            }
        }
        
        // Commit transaction
        $pdo->commit();
        
        logHistory($pdo, 'app_update', "Updated application ID: {$data['id']}", $data['id'], 'application');
        echo json_encode(['success' => true, 'message' => 'Application updated successfully']);
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        throw new Exception('Failed to update application: ' . $e->getMessage());
    }
}

function validateServerResources($pdo, $serverId, $appDemands, $excludeAppId = null) {
    // Get server capacity and current utilization
    $sql = "SELECT 
                cpu_total, cpu_used, 
                ram_total, ram_used, 
                storage_total, storage_used
            FROM servers 
            WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$serverId]);
    $server = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$server) {
        return ['success' => false, 'message' => 'Server not found'];
    }
    
    // Calculate available resources (excluding the current app if updating)
    $excludeCondition = $excludeAppId ? "AND id != " . intval($excludeAppId) : "";
    
    $sql = "SELECT 
                COALESCE(SUM(cpu_demand), 0) as other_cpu_demand,
                COALESCE(SUM(ram_demand), 0) as other_ram_demand,
                COALESCE(SUM(storage_demand), 0) as other_storage_demand
            FROM applications 
            WHERE server_id = ? AND status = 'running' $excludeCondition";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$serverId]);
    $otherDemands = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Calculate available resources after considering other running applications
    $availableCpu = $server['cpu_total'] - $otherDemands['other_cpu_demand'];
    $availableRam = $server['ram_total'] - $otherDemands['other_ram_demand'];
    $availableStorage = $server['storage_total'] - $otherDemands['other_storage_demand'];
    
    // Check if server has enough resources for this application
    $errors = [];
    
    if ($appDemands['cpu_demand'] > $availableCpu) {
        $needed = $appDemands['cpu_demand'] - $availableCpu;
        $errors[] = "CPU: Needs {$needed} more cores (Demand: {$appDemands['cpu_demand']} cores, Available: {$availableCpu} cores)";
    }
    
    if ($appDemands['ram_demand'] > $availableRam) {
        $needed = $appDemands['ram_demand'] - $availableRam;
        $errors[] = "RAM: Needs {$needed} more GB (Demand: {$appDemands['ram_demand']} GB, Available: {$availableRam} GB)";
    }
    
    if ($appDemands['storage_demand'] > $availableStorage) {
        $needed = $appDemands['storage_demand'] - $availableStorage;
        $errors[] = "Storage: Needs {$needed} more GB (Demand: {$appDemands['storage_demand']} GB, Available: {$availableStorage} GB)";
    }
    
    if (!empty($errors)) {
        $message = "Server does not have sufficient resources:\n" . implode("\n", $errors);
        return ['success' => false, 'message' => $message];
    }
    
    // Check utilization thresholds (warn if above 85%, block if above 95%)
    $thresholds = getThresholdSettings($pdo);
    
    $cpuUtilAfter = (($otherDemands['other_cpu_demand'] + $appDemands['cpu_demand']) / $server['cpu_total']) * 100;
    $ramUtilAfter = (($otherDemands['other_ram_demand'] + $appDemands['ram_demand']) / $server['ram_total']) * 100;
    $storageUtilAfter = (($otherDemands['other_storage_demand'] + $appDemands['storage_demand']) / $server['storage_total']) * 100;
    
    $warnings = [];
    $blocks = [];
    
    if ($cpuUtilAfter > $thresholds['cpu_block']) {
        $blocks[] = "CPU utilization would be " . round($cpuUtilAfter, 1) . "% (exceeds block threshold of {$thresholds['cpu_block']}%)";
    } elseif ($cpuUtilAfter > $thresholds['cpu_warn']) {
        $warnings[] = "CPU utilization would be " . round($cpuUtilAfter, 1) . "% (above warning threshold of {$thresholds['cpu_warn']}%)";
    }
    
    if ($ramUtilAfter > $thresholds['ram_block']) {
        $blocks[] = "RAM utilization would be " . round($ramUtilAfter, 1) . "% (exceeds block threshold of {$thresholds['ram_block']}%)";
    } elseif ($ramUtilAfter > $thresholds['ram_warn']) {
        $warnings[] = "RAM utilization would be " . round($ramUtilAfter, 1) . "% (above warning threshold of {$thresholds['ram_warn']}%)";
    }
    
    if ($storageUtilAfter > $thresholds['storage_block']) {
        $blocks[] = "Storage utilization would be " . round($storageUtilAfter, 1) . "% (exceeds block threshold of {$thresholds['storage_block']}%)";
    } elseif ($storageUtilAfter > $thresholds['storage_warn']) {
        $warnings[] = "Storage utilization would be " . round($storageUtilAfter, 1) . "% (above warning threshold of {$thresholds['storage_warn']}%)";
    }
    
    if (!empty($blocks)) {
        $message = "Assignment blocked due to high utilization:\n" . implode("\n", $blocks);
        return ['success' => false, 'message' => $message];
    }
    
    if (!empty($warnings)) {
        return ['success' => true, 'message' => "Warning: " . implode("; ", $warnings), 'warning' => true];
    }
    
    return ['success' => true, 'message' => 'Server has sufficient resources'];
}

// Helper function to get threshold settings
function getThresholdSettings($pdo) {
    $stmt = $pdo->query("SELECT cpu_warn, cpu_block, ram_warn, ram_block, storage_warn, storage_block FROM threshold_settings LIMIT 1");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function deleteApplications($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if(empty($data['ids'])) {
        throw new Exception("No applications selected for deletion");
    }
    
    // Get server IDs of applications being deleted
    $placeholders = str_repeat('?,', count($data['ids']) - 1) . '?';
    $sql = "SELECT DISTINCT server_id FROM applications WHERE id IN ($placeholders) AND server_id IS NOT NULL";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data['ids']);
    $affectedServers = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Delete the applications
        $sql = "DELETE FROM applications WHERE id IN ($placeholders)";
        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute($data['ids']);
        
        if($success) {
            // Update utilization for affected servers
            foreach ($affectedServers as $serverId) {
                if ($serverId) {
                    updateServerUtilization($pdo, $serverId);
                }
            }
            
            // Commit transaction
            $pdo->commit();
            
            $ids_str = implode(',', $data['ids']);
            logHistory($pdo, 'app_delete', "Deleted applications: $ids_str");
            echo json_encode(['success' => true, 'message' => 'Applications deleted successfully']);
        } else {
            throw new Exception('Failed to delete applications');
        }
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        throw new Exception('Failed to delete applications: ' . $e->getMessage());
    }
}

function updateServerUtilization($pdo, $serverId) {
    // Calculate total resource demands from running applications on this server
    $sql = "SELECT 
                COALESCE(SUM(cpu_demand), 0) as total_cpu_demand,
                COALESCE(SUM(ram_demand), 0) as total_ram_demand,
                COALESCE(SUM(storage_demand), 0) as total_storage_demand
            FROM applications 
            WHERE server_id = ? AND status = 'running'";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$serverId]);
    $demands = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Update server with the calculated utilization
    $updateSql = "UPDATE servers SET 
                    cpu_used = ?, 
                    ram_used = ?, 
                    storage_used = ? 
                  WHERE id = ?";
    
    $stmt = $pdo->prepare($updateSql);
    $stmt->execute([
        floatval($demands['total_cpu_demand']),
        floatval($demands['total_ram_demand']),
        floatval($demands['total_storage_demand']),
        $serverId
    ]);
    
    return true;
}

function inspectApplication($pdo) {
    $app_id = $_GET['app_id'] ?? '';
    
    if(empty($app_id)) {
        throw new Exception("Application ID is required");
    }
    
    // Get application details with server info
    $stmt = $pdo->prepare("
        SELECT a.*, s.server_id, s.cpu_total, s.ram_total, s.storage_total,
               s.cpu_used, s.ram_used, s.storage_used
        FROM applications a 
        LEFT JOIN servers s ON a.server_id = s.id 
        WHERE a.id = ?
    ");
    $stmt->execute([$app_id]);
    $app = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$app) {
        throw new Exception("Application not found");
    }
    
    echo json_encode([
        'success' => true,
        'application' => $app
    ]);
}

function getApplication($pdo) {
    $app_id = $_GET['app_id'] ?? '';
    
    if(empty($app_id)) {
        throw new Exception("Application ID is required");
    }
    
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
    $stmt->execute([$app_id]);
    $app = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$app) {
        throw new Exception("Application not found");
    }
    
    echo json_encode([
        'success' => true,
        'application' => $app
    ]);
}

function logHistory($pdo, $action_type, $description, $target_id = null, $target_type = null, $old_values = null, $new_values = null) {
    $sql = "INSERT INTO history_logs (action_type, description, target_id, target_type, old_values, new_values, user_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    // Convert arrays to JSON if provided
    $old_values_json = $old_values ? json_encode($old_values) : null;
    $new_values_json = $new_values ? json_encode($new_values) : null;
    
    // For now, user_id is null. When you add authentication, you can set this to the actual user ID.
    $user_id = null;
    
    $stmt->execute([$action_type, $description, $target_id, $target_type, $old_values_json, $new_values_json, $user_id]);
}

function getWorkloadInsights($pdo) {
    $count = $_GET['count'] ?? 10;
    $sort = $_GET['sort'] ?? 'cpu';
    $view = $_GET['view'] ?? 'most_intensive';
    $status = $_GET['status'] ?? 'all';
    
    // Validate and sanitize inputs
    $count = min(max(1, intval($count)), 50);
    $validSorts = ['cpu', 'ram', 'storage', 'combined'];
    $sort = in_array($sort, $validSorts) ? $sort : 'cpu';
    
    // Build WHERE clause for status filtering
    $whereClause = '';
    if ($status === 'running') {
        $whereClause = 'WHERE status = "running"';
    } elseif ($status === 'stopped') {
        $whereClause = 'WHERE status = "stopped"';
    }
    
    // Build the ORDER BY clause based on sort criteria
    $orderBy = '';
    switch($sort) {
        case 'cpu':
            $orderBy = 'cpu_demand';
            break;
        case 'ram':
            $orderBy = 'ram_demand';
            break;
        case 'storage':
            $orderBy = 'storage_demand';
            break;
        case 'combined':
            // Combined intensity: weighted sum of all resources
            $orderBy = '(cpu_demand * 0.4 + ram_demand * 0.3 + storage_demand * 0.3)';
            break;
    }
    
    // Determine order direction based on view
    $orderDirection = $view === 'most_intensive' ? 'DESC' : 'ASC';
    
    $sql = "SELECT 
                app_id,
                name,
                type,
                criticality,
                cpu_demand,
                ram_demand,
                storage_demand,
                status,
                server_id,
                (cpu_demand * 0.4 + ram_demand * 0.3 + storage_demand * 0.3) as combined_intensity
            FROM applications 
            $whereClause
            ORDER BY $orderBy $orderDirection 
            LIMIT " . intval($count);
    
    $stmt = $pdo->query($sql);
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $data = [
        'labels' => [],
        'cpuData' => [],
        'ramData' => [],
        'storageData' => [],
        'combinedData' => [],
        'applications' => $applications
    ];
    
    foreach($applications as $app) {
        $label = $app['app_id'] . (!empty($app['name']) ? " ({$app['name']})" : '');
        $data['labels'][] = $label;
        $data['cpuData'][] = floatval($app['cpu_demand']);
        $data['ramData'][] = floatval($app['ram_demand']);
        $data['storageData'][] = floatval($app['storage_demand']);
        $data['combinedData'][] = floatval($app['combined_intensity']);
    }
    
    header('Content-Type: ' . 'application/json');
    echo json_encode($data);
    exit;
}

function getCriticalityData($pdo) {
    $status = $_GET['status'] ?? 'all';
    
    // Build WHERE clause for status filtering
    $whereClause = '';
    if ($status === 'running') {
        $whereClause = 'WHERE status = "running"';
    } elseif ($status === 'stopped') {
        $whereClause = 'WHERE status = "stopped"';
    }
    
    // Get counts by criticality
    $sql = "SELECT 
                criticality,
                COUNT(*) as count,
                SUM(cpu_demand) as total_cpu,
                SUM(ram_demand) as total_ram,
                SUM(storage_demand) as total_storage
            FROM applications 
            $whereClause
            GROUP BY criticality
            ORDER BY 
                CASE criticality 
                    WHEN 'critical' THEN 1
                    WHEN 'business' THEN 2
                    WHEN 'non-critical' THEN 3
                END";
    
    $stmt = $pdo->query($sql);
    $criticalityData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get total applications for percentage calculations
    $totalSql = "SELECT COUNT(*) as total FROM applications $whereClause";
    $totalStmt = $pdo->query($totalSql);
    $totalApps = $totalStmt->fetch()['total'];
    
    // Format the data for the chart
    $data = [
        'labels' => [],
        'counts' => [],
        'percentages' => [],
        'cpu_demands' => [],
        'ram_demands' => [],
        'storage_demands' => [],
        'details' => $criticalityData
    ];
    
    foreach($criticalityData as $row) {
        $data['labels'][] = ucfirst($row['criticality']);
        $data['counts'][] = intval($row['count']);
        $data['percentages'][] = $totalApps > 0 ? round(($row['count'] / $totalApps) * 100, 1) : 0;
        $data['cpu_demands'][] = floatval($row['total_cpu']);
        $data['ram_demands'][] = floatval($row['total_ram']);
        $data['storage_demands'][] = floatval($row['total_storage']);
    }
    
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function getApplicationsMetrics($pdo) {
    // Current total applications
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM applications");
    $current = $stmt->fetch()['total'];
    
    // Previous period
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM applications WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR)");
    $previous = $stmt->fetch()['total'];
    
    echo json_encode([
        'total' => $current,
        'previous' => $previous
    ]);
    exit;
}

function bulkImportApplications($pdo) {
    // Check if file was uploaded
    if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Please upload a valid CSV file');
    }
    
    $file = $_FILES['csv_file']['tmp_name'];
    $overwrite = isset($_POST['overwrite']) && $_POST['overwrite'] === 'on';
    
    // Validate file type
    $fileType = mime_content_type($file);
    if (!in_array($fileType, ['text/csv', 'text/plain', 'application/vnd.ms-excel'])) {
        throw new Exception('Invalid file type. Please upload a CSV file.');
    }
    
    // Read CSV file
    $handle = fopen($file, 'r');
    if (!$handle) {
        throw new Exception('Unable to read CSV file');
    }
    
    // Get header row
    $headers = fgetcsv($handle);
    if (!$headers) {
        fclose($handle);
        throw new Exception('Empty CSV file or invalid format');
    }
    
    // Expected headers
    $expectedHeaders = ['app_id', 'name', 'type', 'cpu_demand', 'ram_demand', 'storage_demand', 'criticality', 'server_id', 'status'];
    
    // Validate headers
    if (count(array_intersect($expectedHeaders, $headers)) !== count($expectedHeaders)) {
        fclose($handle);
        throw new Exception('Invalid CSV format. Please use the provided template.');
    }
    
    $results = [
        'success' => 0,
        'updated' => 0,
        'errors' => [],
        'warnings' => [],
        'total' => 0
    ];
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        $rowNumber = 1;
        while (($data = fgetcsv($handle)) !== FALSE) {
            $rowNumber++;
            
            // Skip empty rows
            if (empty(array_filter($data))) {
                continue;
            }
            
            // Combine headers with data
            $rowData = array_combine($headers, $data);
            
            // Validate required fields
            $required = ['app_id', 'type', 'cpu_demand', 'ram_demand', 'storage_demand', 'criticality'];
            foreach ($required as $field) {
                if (empty($rowData[$field])) {
                    $results['errors'][] = "Row $rowNumber: Missing required field '$field'";
                    continue 2; // Skip to next row
                }
            }
            
            // Convert numeric fields
            $rowData['cpu_demand'] = floatval($rowData['cpu_demand']);
            $rowData['ram_demand'] = floatval($rowData['ram_demand']);
            $rowData['storage_demand'] = floatval($rowData['storage_demand']);
            
            // Validate numeric values
            if ($rowData['cpu_demand'] < 0 || $rowData['ram_demand'] < 0 || $rowData['storage_demand'] < 0) {
                $results['errors'][] = "Row $rowNumber: CPU, RAM, and Storage demands must be non-negative";
                continue;
            }
            
            // Get server ID if server_id is provided
            $serverId = null;
            if (!empty($rowData['server_id'])) {
                $stmt = $pdo->prepare("SELECT id FROM servers WHERE server_id = ?");
                $stmt->execute([$rowData['server_id']]);
                $server = $stmt->fetch();
                
                if (!$server) {
                    $results['errors'][] = "Row $rowNumber: Server ID '{$rowData['server_id']}' not found";
                    continue;
                }
                $serverId = $server['id'];
            }
            
            // Check if application already exists
            $stmt = $pdo->prepare("SELECT id FROM applications WHERE app_id = ?");
            $stmt->execute([$rowData['app_id']]);
            $existingApp = $stmt->fetch();
            
            // Validate server resources if assigned and running
            $validationResult = ['success' => true];
            if ($serverId && ($rowData['status'] ?? 'running') === 'running') {
                $validationResult = validateServerResources($pdo, $serverId, [
                    'cpu_demand' => $rowData['cpu_demand'],
                    'ram_demand' => $rowData['ram_demand'],
                    'storage_demand' => $rowData['storage_demand']
                ], $existingApp ? $existingApp['id'] : null);
                
                if (!$validationResult['success']) {
                    $results['errors'][] = "Row $rowNumber: " . $validationResult['message'];
                    continue;
                } elseif (isset($validationResult['warning'])) {
                    $results['warnings'][] = "Row $rowNumber: " . $validationResult['message'];
                }
            }
            
            if ($existingApp) {
                if ($overwrite) {
                    // Get current application data for server update
                    $stmt = $pdo->prepare("SELECT server_id, status FROM applications WHERE id = ?");
                    $stmt->execute([$existingApp['id']]);
                    $currentApp = $stmt->fetch();
                    
                    // Update existing application
                    $sql = "UPDATE applications SET 
                            name = ?, type = ?, cpu_demand = ?, ram_demand = ?, storage_demand = ?,
                            criticality = ?, server_id = ?, status = ?
                            WHERE app_id = ?";
                    
                    $stmt = $pdo->prepare($sql);
                    $success = $stmt->execute([
                        $rowData['name'] ?? null,
                        $rowData['type'],
                        $rowData['cpu_demand'],
                        $rowData['ram_demand'],
                        $rowData['storage_demand'],
                        $rowData['criticality'],
                        $serverId,
                        $rowData['status'] ?? 'running',
                        $rowData['app_id']
                    ]);
                    
                    if ($success) {
                        $results['updated']++;
                        
                        // Update server utilization if server changed or status changed
                        $serversToUpdate = [];
                        if ($currentApp['server_id'] != $serverId) {
                            if ($currentApp['server_id']) {
                                $serversToUpdate[] = $currentApp['server_id'];
                            }
                            if ($serverId) {
                                $serversToUpdate[] = $serverId;
                            }
                        } elseif ($serverId && ($currentApp['status'] != ($rowData['status'] ?? 'running'))) {
                            $serversToUpdate[] = $serverId;
                        }
                        
                        foreach ($serversToUpdate as $serverIdToUpdate) {
                            updateServerUtilization($pdo, $serverIdToUpdate);
                        }
                        
                        logHistory($pdo, 'app_update', "Updated application via bulk import: {$rowData['app_id']}", $existingApp['id'], 'application');
                    } else {
                        $results['errors'][] = "Row $rowNumber: Failed to update application {$rowData['app_id']}";
                    }
                } else {
                    $results['errors'][] = "Row $rowNumber: Application ID {$rowData['app_id']} already exists";
                }
            } else {
                // Insert new application
                $sql = "INSERT INTO applications (app_id, name, type, cpu_demand, ram_demand, storage_demand,
                            criticality, server_id, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
                $stmt = $pdo->prepare($sql);
                $success = $stmt->execute([
                    $rowData['app_id'],
                    $rowData['name'] ?? null,
                    $rowData['type'],
                    $rowData['cpu_demand'],
                    $rowData['ram_demand'],
                    $rowData['storage_demand'],
                    $rowData['criticality'],
                    $serverId,
                    $rowData['status'] ?? 'running'
                ]);
                
                if ($success) {
                    $results['success']++;
                    $appId = $pdo->lastInsertId();
                    
                    // Update server utilization if assigned and running
                    if ($serverId && ($rowData['status'] ?? 'running') === 'running') {
                        updateServerUtilization($pdo, $serverId);
                    }
                    
                    logHistory($pdo, 'app_add', "Added application via bulk import: {$rowData['app_id']}", $appId, 'application');
                } else {
                    $results['errors'][] = "Row $rowNumber: Failed to add application {$rowData['app_id']}";
                }
            }
            
            $results['total']++;
        }
        
        fclose($handle);
        
        // Commit transaction
        $pdo->commit();
        
        // Prepare response message
        $message = "Bulk import completed: {$results['success']} applications added";
        if ($results['updated'] > 0) {
            $message .= ", {$results['updated']} applications updated";
        }
        if (!empty($results['warnings'])) {
            $message .= ", " . count($results['warnings']) . " warnings";
        }
        if (!empty($results['errors'])) {
            $message .= ", " . count($results['errors']) . " errors";
        }
        
        echo json_encode([
            'success' => true,
            'message' => $message,
            'results' => $results
        ]);
        
    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        fclose($handle);
        throw new Exception('Bulk import failed: ' . $e->getMessage());
    }
}
?>