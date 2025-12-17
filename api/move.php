<?php
header('Content-Type: application/json');
include '../includes/config.php';

$action = $_GET['action'] ?? '';

try {
    switch($action) {
        case 'get_thresholds':
            getThresholdSettings($pdo);
            break;
        case 'update_thresholds':
            updateThresholdSettings($pdo);
            break;
        case 'preview_move_app':
            previewMoveApplication($pdo);
            break;
        case 'move_application':
            moveApplication($pdo);
            break;
        case 'preview_move_vm':
            previewMoveVM($pdo);
            break;
        case 'move_vm':
            moveVM($pdo);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

function getThresholdSettings($pdo) {
    $stmt = $pdo->query("SELECT * FROM threshold_settings LIMIT 1");
    $thresholds = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$thresholds) {
        // Create default thresholds if they don't exist
        $pdo->query("INSERT INTO threshold_settings (cpu_warn, cpu_block, ram_warn, ram_block, storage_warn, storage_block) 
                     VALUES (85.00, 95.00, 85.00, 95.00, 85.00, 95.00)");
        $stmt = $pdo->query("SELECT * FROM threshold_settings LIMIT 1");
        $thresholds = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    echo json_encode(['success' => true, 'thresholds' => $thresholds]);
}

function updateThresholdSettings($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $required = ['cpu_warn', 'cpu_block', 'ram_warn', 'ram_block', 'storage_warn', 'storage_block'];
    foreach($required as $field) {
        if(!isset($data[$field])) {
            throw new Exception("$field is required");
        }
    }
    
    // Validate thresholds
    if($data['cpu_warn'] >= $data['cpu_block']) {
        throw new Exception("CPU warning threshold must be less than block threshold");
    }
    if($data['ram_warn'] >= $data['ram_block']) {
        throw new Exception("RAM warning threshold must be less than block threshold");
    }
    if($data['storage_warn'] >= $data['storage_block']) {
        throw new Exception("Storage warning threshold must be less than block threshold");
    }
    
    $sql = "UPDATE threshold_settings SET 
                cpu_warn = ?, cpu_block = ?, 
                ram_warn = ?, ram_block = ?, 
                storage_warn = ?, storage_block = ? 
            WHERE id = 1";
    
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([
        floatval($data['cpu_warn']),
        floatval($data['cpu_block']),
        floatval($data['ram_warn']),
        floatval($data['ram_block']),
        floatval($data['storage_warn']),
        floatval($data['storage_block'])
    ]);
    
    if($success) {
        echo json_encode(['success' => true, 'message' => 'Threshold settings updated successfully']);
    } else {
        throw new Exception('Failed to update threshold settings');
    }
}

function previewMoveApplication($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if(empty($data['application_id']) || empty($data['target_server_id'])) {
        throw new Exception("Application ID and target server ID are required");
    }
    
    $appId = intval($data['application_id']);
    $targetServerId = intval($data['target_server_id']);
    
    // Get application details
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
    $stmt->execute([$appId]);
    $application = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$application) {
        throw new Exception("Application not found");
    }
    
    // Get target server details
    $stmt = $pdo->prepare("SELECT * FROM servers WHERE id = ?");
    $stmt->execute([$targetServerId]);
    $targetServer = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$targetServer) {
        throw new Exception("Target server not found");
    }
    
    // Get current server if application is assigned
    $currentServer = null;
    if($application['server_id']) {
        $stmt = $pdo->prepare("SELECT * FROM servers WHERE id = ?");
        $stmt->execute([$application['server_id']]);
        $currentServer = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Validate the move
    $validationResult = validateApplicationMove($pdo, $application, $targetServer);
    
    echo json_encode([
        'success' => true,
        'application' => $application,
        'targetServer' => $targetServer,
        'currentServer' => $currentServer,
        'validation' => $validationResult
    ]);
}

function validateApplicationMove($pdo, $application, $targetServer) {
    // Get threshold settings
    $thresholds = getThresholdSettingsData($pdo);
    
    // Calculate resource utilization after move
    $sql = "SELECT 
                COALESCE(SUM(cpu_demand), 0) as total_cpu_demand,
                COALESCE(SUM(ram_demand), 0) as total_ram_demand,
                COALESCE(SUM(storage_demand), 0) as total_storage_demand
            FROM applications 
            WHERE server_id = ? AND status = 'running' AND id != ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$targetServer['id'], $application['id']]);
    $otherDemands = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Calculate new utilizations
    $newCpuUsed = $otherDemands['total_cpu_demand'] + $application['cpu_demand'];
    $newRamUsed = $otherDemands['total_ram_demand'] + $application['ram_demand'];
    $newStorageUsed = $otherDemands['total_storage_demand'] + $application['storage_demand'];
    
    $cpuUtil = ($newCpuUsed / $targetServer['cpu_total']) * 100;
    $ramUtil = ($newRamUsed / $targetServer['ram_total']) * 100;
    $storageUtil = ($newStorageUsed / $targetServer['storage_total']) * 100;
    
    // Check if move is possible
    $isPossible = true;
    $warnings = [];
    $errors = [];
    
    // Check if resources are sufficient
    if($newCpuUsed > $targetServer['cpu_total']) {
        $isPossible = false;
        $errors[] = "Insufficient CPU capacity";
    }
    if($newRamUsed > $targetServer['ram_total']) {
        $isPossible = false;
        $errors[] = "Insufficient RAM capacity";
    }
    if($newStorageUsed > $targetServer['storage_total']) {
        $isPossible = false;
        $errors[] = "Insufficient storage capacity";
    }
    
    // Check threshold violations
    if($cpuUtil > $thresholds['cpu_block']) {
        $isPossible = false;
        $errors[] = "CPU utilization would exceed block threshold (" . round($cpuUtil, 1) . "%)";
    } elseif($cpuUtil > $thresholds['cpu_warn']) {
        $warnings[] = "CPU utilization would exceed warning threshold (" . round($cpuUtil, 1) . "%)";
    }
    
    if($ramUtil > $thresholds['ram_block']) {
        $isPossible = false;
        $errors[] = "RAM utilization would exceed block threshold (" . round($ramUtil, 1) . "%)";
    } elseif($ramUtil > $thresholds['ram_warn']) {
        $warnings[] = "RAM utilization would exceed warning threshold (" . round($ramUtil, 1) . "%)";
    }
    
    if($storageUtil > $thresholds['storage_block']) {
        $isPossible = false;
        $errors[] = "Storage utilization would exceed block threshold (" . round($storageUtil, 1) . "%)";
    } elseif($storageUtil > $thresholds['storage_warn']) {
        $warnings[] = "Storage utilization would exceed warning threshold (" . round($storageUtil, 1) . "%)";
    }
    
    return [
        'isPossible' => $isPossible,
        'warnings' => $warnings,
        'errors' => $errors,
        'utilization' => [
            'cpu' => round($cpuUtil, 1),
            'ram' => round($ramUtil, 1),
            'storage' => round($storageUtil, 1)
        ],
        'resourceUsage' => [
            'cpu' => $newCpuUsed,
            'ram' => $newRamUsed,
            'storage' => $newStorageUsed
        ]
    ];
}

function moveApplication($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if(empty($data['application_id']) || empty($data['target_server_id'])) {
        throw new Exception("Application ID and target server ID are required");
    }
    
    $appId = intval($data['application_id']);
    $targetServerId = intval($data['target_server_id']);
    
    // Get application and target server details for validation
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
    $stmt->execute([$appId]);
    $application = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $stmt = $pdo->prepare("SELECT * FROM servers WHERE id = ?");
    $stmt->execute([$targetServerId]);
    $targetServer = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$application || !$targetServer) {
        throw new Exception("Application or target server not found");
    }
    
    // Server-side validation (safety net)
    $validationResult = validateApplicationMove($pdo, $application, $targetServer);
    if(!$validationResult['isPossible']) {
        throw new Exception("Move not possible: " . implode(", ", $validationResult['errors']));
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Get current server ID before update for logging
        $stmt = $pdo->prepare("SELECT server_id, app_id FROM applications WHERE id = ?");
        $stmt->execute([$appId]);
        $currentApp = $stmt->fetch(PDO::FETCH_ASSOC);
        $oldServerId = $currentApp['server_id'];
        
        // Update application server assignment
        $sql = "UPDATE applications SET server_id = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$targetServerId, $appId]);
        
        // Update server utilizations for both old and new servers
        if($oldServerId) {
            updateServerUtilization($pdo, $oldServerId);
        }
        updateServerUtilization($pdo, $targetServerId);
        
        // Commit transaction
        $pdo->commit();
        
        // Log the action
        logHistory($pdo, 'move_app', "Moved application {$currentApp['app_id']} to server ID: $targetServerId", $appId, 'application');
        
        echo json_encode(['success' => true, 'message' => 'Application moved successfully']);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Failed to move application: ' . $e->getMessage());
    }
}

// Helper functions
function getThresholdSettingsData($pdo) {
    $stmt = $pdo->query("SELECT * FROM threshold_settings LIMIT 1");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateServerUtilization($pdo, $serverId) {
    $sql = "SELECT 
                COALESCE(SUM(cpu_demand), 0) as total_cpu_demand,
                COALESCE(SUM(ram_demand), 0) as total_ram_demand,
                COALESCE(SUM(storage_demand), 0) as total_storage_demand
            FROM applications 
            WHERE server_id = ? AND status = 'running'";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$serverId]);
    $demands = $stmt->fetch(PDO::FETCH_ASSOC);
    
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
}

function previewMoveVM($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if(empty($data['source_server_id']) || empty($data['target_server_id'])) {
        throw new Exception("Source server ID and target server ID are required");
    }
    
    $sourceServerId = intval($data['source_server_id']);
    $targetServerId = intval($data['target_server_id']);
    $moveOption = $data['move_option'] ?? 'entire_vm';
    
    // Get source server details
    $stmt = $pdo->prepare("SELECT * FROM servers WHERE id = ?");
    $stmt->execute([$sourceServerId]);
    $sourceServer = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$sourceServer) {
        throw new Exception("Source server not found");
    }
    
    // Get target server details
    $stmt = $pdo->prepare("SELECT * FROM servers WHERE id = ?");
    $stmt->execute([$targetServerId]);
    $targetServer = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$targetServer) {
        throw new Exception("Target server not found");
    }
    
    // Get applications on source server
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE server_id = ?");
    $stmt->execute([$sourceServerId]);
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Validate the move based on option
    if($moveOption === 'entire_vm') {
        $validationResult = validateEntireVMMove($pdo, $sourceServer, $targetServer, $applications);
    } else {
        $validationResult = validateApplicationsMove($pdo, $applications, $targetServer);
    }
    
    echo json_encode([
        'success' => true,
        'sourceServer' => $sourceServer,
        'targetServer' => $targetServer,
        'applications' => $applications,
        'moveOption' => $moveOption,
        'validation' => $validationResult
    ]);
}

function validateEntireVMMove($pdo, $sourceServer, $targetServer, $applications) {
    $thresholds = getThresholdSettingsData($pdo);
    
    // Calculate total resource demands from applications
    $totalCpuDemand = array_sum(array_column($applications, 'cpu_demand'));
    $totalRamDemand = array_sum(array_column($applications, 'ram_demand'));
    $totalStorageDemand = array_sum(array_column($applications, 'storage_demand'));
    
    // Get current target server utilization (excluding source server apps)
    $sql = "SELECT 
                COALESCE(SUM(cpu_demand), 0) as current_cpu,
                COALESCE(SUM(ram_demand), 0) as current_ram,
                COALESCE(SUM(storage_demand), 0) as current_storage
            FROM applications 
            WHERE server_id = ? AND status = 'running'";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$targetServer['id']]);
    $currentUsage = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Calculate new utilizations
    $newCpuUsed = $currentUsage['current_cpu'] + $totalCpuDemand;
    $newRamUsed = $currentUsage['current_ram'] + $totalRamDemand;
    $newStorageUsed = $currentUsage['current_storage'] + $totalStorageDemand;
    
    $cpuUtil = ($newCpuUsed / $targetServer['cpu_total']) * 100;
    $ramUtil = ($newRamUsed / $targetServer['ram_total']) * 100;
    $storageUtil = ($newStorageUsed / $targetServer['storage_total']) * 100;
    
    return validateResourceUsage($thresholds, $newCpuUsed, $newRamUsed, $newStorageUsed, $targetServer, $cpuUtil, $ramUtil, $storageUtil);
}

function validateApplicationsMove($pdo, $applications, $targetServer) {
    $thresholds = getThresholdSettingsData($pdo);
    
    // Calculate total resource demands
    $totalCpuDemand = array_sum(array_column($applications, 'cpu_demand'));
    $totalRamDemand = array_sum(array_column($applications, 'ram_demand'));
    $totalStorageDemand = array_sum(array_column($applications, 'storage_demand'));
    
    // Get current target server utilization
    $sql = "SELECT 
                COALESCE(SUM(cpu_demand), 0) as current_cpu,
                COALESCE(SUM(ram_demand), 0) as current_ram,
                COALESCE(SUM(storage_demand), 0) as current_storage
            FROM applications 
            WHERE server_id = ? AND status = 'running'";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$targetServer['id']]);
    $currentUsage = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Calculate new utilizations
    $newCpuUsed = $currentUsage['current_cpu'] + $totalCpuDemand;
    $newRamUsed = $currentUsage['current_ram'] + $totalRamDemand;
    $newStorageUsed = $currentUsage['current_storage'] + $totalStorageDemand;
    
    $cpuUtil = ($newCpuUsed / $targetServer['cpu_total']) * 100;
    $ramUtil = ($newRamUsed / $targetServer['ram_total']) * 100;
    $storageUtil = ($newStorageUsed / $targetServer['storage_total']) * 100;
    
    return validateResourceUsage($thresholds, $newCpuUsed, $newRamUsed, $newStorageUsed, $targetServer, $cpuUtil, $ramUtil, $storageUtil);
}

function validateResourceUsage($thresholds, $newCpuUsed, $newRamUsed, $newStorageUsed, $targetServer, $cpuUtil, $ramUtil, $storageUtil) {
    $isPossible = true;
    $warnings = [];
    $errors = [];
    
    // Check if resources are sufficient
    if($newCpuUsed > $targetServer['cpu_total']) {
        $isPossible = false;
        $errors[] = "Insufficient CPU capacity (needed: " . round($newCpuUsed, 1) . " cores, available: " . round($targetServer['cpu_total'], 1) . " cores)";
    }
    if($newRamUsed > $targetServer['ram_total']) {
        $isPossible = false;
        $errors[] = "Insufficient RAM capacity (needed: " . round($newRamUsed, 1) . " GB, available: " . round($targetServer['ram_total'], 1) . " GB)";
    }
    if($newStorageUsed > $targetServer['storage_total']) {
        $isPossible = false;
        $errors[] = "Insufficient storage capacity (needed: " . round($newStorageUsed, 1) . " GB, available: " . round($targetServer['storage_total'], 1) . " GB)";
    }
    
    // Check threshold violations
    if($cpuUtil > $thresholds['cpu_block']) {
        $isPossible = false;
        $errors[] = "CPU utilization would exceed block threshold (" . round($cpuUtil, 1) . "%)";
    } elseif($cpuUtil > $thresholds['cpu_warn']) {
        $warnings[] = "CPU utilization would exceed warning threshold (" . round($cpuUtil, 1) . "%)";
    }
    
    if($ramUtil > $thresholds['ram_block']) {
        $isPossible = false;
        $errors[] = "RAM utilization would exceed block threshold (" . round($ramUtil, 1) . "%)";
    } elseif($ramUtil > $thresholds['ram_warn']) {
        $warnings[] = "RAM utilization would exceed warning threshold (" . round($ramUtil, 1) . "%)";
    }
    
    if($storageUtil > $thresholds['storage_block']) {
        $isPossible = false;
        $errors[] = "Storage utilization would exceed block threshold (" . round($storageUtil, 1) . "%)";
    } elseif($storageUtil > $thresholds['storage_warn']) {
        $warnings[] = "Storage utilization would exceed warning threshold (" . round($storageUtil, 1) . "%)";
    }
    
    return [
        'isPossible' => $isPossible,
        'warnings' => $warnings,
        'errors' => $errors,
        'utilization' => [
            'cpu' => round($cpuUtil, 1),
            'ram' => round($ramUtil, 1),
            'storage' => round($storageUtil, 1)
        ],
        'resourceUsage' => [
            'cpu' => $newCpuUsed,
            'ram' => $newRamUsed,
            'storage' => $newStorageUsed
        ]
    ];
}

function moveVM($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if(empty($data['source_server_id']) || empty($data['target_server_id'])) {
        throw new Exception("Source server ID and target server ID are required");
    }
    
    $sourceServerId = intval($data['source_server_id']);
    $targetServerId = intval($data['target_server_id']);
    $moveOption = $data['move_option'] ?? 'entire_vm';
    
    // Get source server applications for validation
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE server_id = ?");
    $stmt->execute([$sourceServerId]);
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get target server details
    $stmt = $pdo->prepare("SELECT * FROM servers WHERE id = ?");
    $stmt->execute([$targetServerId]);
    $targetServer = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$targetServer) {
        throw new Exception("Target server not found");
    }
    
    // Server-side validation (safety net)
    if($moveOption === 'entire_vm') {
        $validationResult = validateEntireVMMove($pdo, ['id' => $sourceServerId], $targetServer, $applications);
    } else {
        $validationResult = validateApplicationsMove($pdo, $applications, $targetServer);
    }
    
    if(!$validationResult['isPossible']) {
        throw new Exception("Move not possible: " . implode(", ", $validationResult['errors']));
    }
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        if($moveOption === 'entire_vm') {
            // Move all applications from source to target server
            $sql = "UPDATE applications SET server_id = ? WHERE server_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$targetServerId, $sourceServerId]);
            
            // Log the action
            logHistory($pdo, 'move_vm', "Moved entire server (ID: $sourceServerId) to server ID: $targetServerId", $sourceServerId, 'server');
        } else {
            // Move applications only (keep VM on source server)
            $sql = "UPDATE applications SET server_id = ? WHERE server_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$targetServerId, $sourceServerId]);
            
            // Log the action
            logHistory($pdo, 'move_apps_only', "Moved applications from server (ID: $sourceServerId) to server ID: $targetServerId", $sourceServerId, 'server');
        }
        
        // Update server utilizations for both source and target servers
        updateServerUtilization($pdo, $sourceServerId);
        updateServerUtilization($pdo, $targetServerId);
        
        // Commit transaction
        $pdo->commit();
        
        echo json_encode(['success' => true, 'message' => 'Server move completed successfully']);
        
    } catch (Exception $e) {
        $pdo->rollBack();
        throw new Exception('Failed to move server: ' . $e->getMessage());
    }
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
?>