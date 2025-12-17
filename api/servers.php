<?php
header('Content-Type: application/json');
include '../includes/config.php';

$action = $_GET['action'] ?? '';

try {
    switch($action) {
        case 'add':
            addServer($pdo);
            break;
        case 'update':
            updateServer($pdo);
            break;
        case 'delete':
            deleteServer($pdo);
            break;
        case 'inspect':
            inspectServer($pdo);
            break;
        case 'bulk_import':
            bulkImportServers($pdo);
            break;
        case 'utilization_data':
            getUtilizationData($pdo);
            break;
        case 'get_server':
            getServer($pdo);
            break;
        case 'insights':
            getServerInsights($pdo);
            break;
        case 'update_utilization':
            updateServerUtilization($pdo);
            break;
        case 'aggregate_data':
            getAggregateData($pdo);
            break;
        case 'metrics':
            getServersMetrics($pdo);
            break;
        case 'utilization_metrics':
            getUtilizationMetrics($pdo);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

function addServer($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['server_id', 'type', 'cpu_total', 'ram_total', 'storage_total'];
    foreach($required as $field) {
        if(empty($data[$field])) {
            throw new Exception("$field is required");
        }
    }
    
    // Check if server ID already exists
    $stmt = $pdo->prepare("SELECT id FROM servers WHERE server_id = ?");
    $stmt->execute([$data['server_id']]);
    if($stmt->fetch()) {
        throw new Exception("Server ID already exists");
    }
    
    $sql = "INSERT INTO servers (server_id, name, type, cpu_total, cpu_used, ram_total, ram_used, 
                                storage_total, storage_used, network_bandwidth, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([
        $data['server_id'],
        $data['name'] ?? null,
        $data['type'],
        $data['cpu_total'],
        $data['cpu_used'] ?? 0,
        $data['ram_total'],
        $data['ram_used'] ?? 0,
        $data['storage_total'],
        $data['storage_used'] ?? 0,
        $data['network_bandwidth'] ?? null,
        $data['status'] ?? 'online'
    ]);
    
    if($success) {
        // Log the action
        logHistory($pdo, 'server_add', "Added server: {$data['server_id']}", $pdo->lastInsertId());
        
        echo json_encode(['success' => true, 'message' => 'Server added successfully']);
    } else {
        throw new Exception('Failed to add server');
    }
}

function updateServer($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if(empty($data['id'])) {
        throw new Exception("Server ID is required");
    }
    
    $sql = "UPDATE servers SET name = ?, type = ?, cpu_total = ?, cpu_used = ?, ram_total = ?, 
                ram_used = ?, storage_total = ?, storage_used = ?, network_bandwidth = ?, status = ? 
            WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([
        $data['name'] ?? null,
        $data['type'],
        $data['cpu_total'],
        $data['cpu_used'] ?? 0,
        $data['ram_total'],
        $data['ram_used'] ?? 0,
        $data['storage_total'],
        $data['storage_used'] ?? 0,
        $data['network_bandwidth'] ?? null,
        $data['status'] ?? 'online',
        $data['id']
    ]);
    
    if($success) {
        logHistory($pdo, 'server_update', "Updated server ID: {$data['id']}", $data['id']);
        echo json_encode(['success' => true, 'message' => 'Server updated successfully']);
    } else {
        throw new Exception('Failed to update server');
    }
}

function deleteServer($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if(empty($data['ids'])) {
        throw new Exception("No servers selected for deletion");
    }
    
    $placeholders = str_repeat('?,', count($data['ids']) - 1) . '?';
    $sql = "DELETE FROM servers WHERE id IN ($placeholders)";
    
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute($data['ids']);
    
    if($success) {
        $ids_str = implode(',', $data['ids']);
        logHistory($pdo, 'server_delete', "Deleted servers: $ids_str");
        echo json_encode(['success' => true, 'message' => 'Servers deleted successfully']);
    } else {
        throw new Exception('Failed to delete servers');
    }
}

function inspectServer($pdo) {
    $server_id = $_GET['server_id'] ?? '';
    
    if(empty($server_id)) {
        throw new Exception("Server ID is required");
    }
    
    // Get server details
    $stmt = $pdo->prepare("SELECT * FROM servers WHERE id = ?");
    $stmt->execute([$server_id]);
    $server = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$server) {
        throw new Exception("Server not found");
    }
    
    // Get applications on this server
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE server_id = ?");
    $stmt->execute([$server_id]);
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'server' => $server,
        'applications' => $applications
    ]);
}

function getUtilizationData($pdo) {
    $stmt = $pdo->query("SELECT server_id, cpu_used, cpu_total, ram_used, ram_total, 
                         storage_used, storage_total FROM servers ORDER BY server_id");
    $servers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $data = [
        'labels' => [],
        'cpu' => [],
        'ram' => [],
        'storage' => []
    ];
    
    foreach($servers as $server) {
        $data['labels'][] = $server['server_id'];
        $data['cpu'][] = round(($server['cpu_used'] / $server['cpu_total']) * 100, 1);
        $data['ram'][] = round(($server['ram_used'] / $server['ram_total']) * 100, 1);
        $data['storage'][] = round(($server['storage_used'] / $server['storage_total']) * 100, 1);
    }
    
    echo json_encode($data);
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

function getServer($pdo) {
    $server_id = $_GET['server_id'] ?? '';
    
    if(empty($server_id)) {
        throw new Exception("Server ID is required");
    }
    
    $stmt = $pdo->prepare("SELECT * FROM servers WHERE id = ?");
    $stmt->execute([$server_id]);
    $server = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$server) {
        throw new Exception("Server not found");
    }
    
    echo json_encode([
        'success' => true,
        'server' => $server
    ]);
}

function getServerInsights($pdo) {
    $count = $_GET['count'] ?? 10;
    $sort = $_GET['sort'] ?? 'cpu';
    $view = $_GET['view'] ?? 'busiest';
    
    // Validate and sanitize inputs
    $count = min(max(1, intval($count)), 50);
    $validSorts = ['cpu', 'ram', 'storage'];
    $sort = in_array($sort, $validSorts) ? $sort : 'cpu';
    
    // Build the query based on sort and view
    $orderBy = '';
    switch($sort) {
        case 'cpu':
            $orderBy = '(cpu_used/cpu_total)';
            break;
        case 'ram':
            $orderBy = '(ram_used/ram_total)';
            break;
        case 'storage':
            $orderBy = '(storage_used/storage_total)';
            break;
    }
    
    // Determine order direction based on view
    $orderDirection = $view === 'busiest' ? 'DESC' : 'ASC';
    
    $sql = "SELECT 
                server_id,
                cpu_used, cpu_total, 
                ram_used, ram_total, 
                storage_used, storage_total,
                status,
                ROUND((cpu_used/cpu_total) * 100, 1) as cpu_utilization,
                ROUND((ram_used/ram_total) * 100, 1) as ram_utilization,
                ROUND((storage_used/storage_total) * 100, 1) as storage_utilization
            FROM servers 
            WHERE cpu_total > 0 AND ram_total > 0 AND storage_total > 0
            ORDER BY $orderBy $orderDirection 
            LIMIT " . intval($count);
    
    $stmt = $pdo->query($sql);
    $servers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $data = [
        'labels' => [],
        'cpuData' => [],
        'ramData' => [],
        'storageData' => [],
        'servers' => $servers  // Add the full server data for the table
    ];
    
    foreach($servers as $server) {
        $data['labels'][] = $server['server_id'];
        $data['cpuData'][] = floatval($server['cpu_utilization']);
        $data['ramData'][] = floatval($server['ram_utilization']);
        $data['storageData'][] = floatval($server['storage_utilization']);
    }
    
    // If no servers found with utilization data, get all servers
    if (empty($servers)) {
        $sql = "SELECT 
                    server_id,
                    cpu_used, cpu_total, 
                    ram_used, ram_total, 
                    storage_used, storage_total,
                    status
                FROM servers 
                ORDER BY server_id 
                LIMIT " . intval($count);
        
        $stmt = $pdo->query($sql);
        $servers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($servers as $server) {
            $data['labels'][] = $server['server_id'];
            
            // Calculate utilizations manually
            $cpu_util = $server['cpu_total'] > 0 ? ($server['cpu_used'] / $server['cpu_total']) * 100 : 0;
            $ram_util = $server['ram_total'] > 0 ? ($server['ram_used'] / $server['ram_total']) * 100 : 0;
            $storage_util = $server['storage_total'] > 0 ? ($server['storage_used'] / $server['storage_total']) * 100 : 0;
            
            $data['cpuData'][] = round($cpu_util, 1);
            $data['ramData'][] = round($ram_util, 1);
            $data['storageData'][] = round($storage_util, 1);
            
            // Add server data with calculated utilizations
            $server['cpu_utilization'] = round($cpu_util, 1);
            $server['ram_utilization'] = round($ram_util, 1);
            $server['storage_utilization'] = round($storage_util, 1);
            $data['servers'][] = $server;
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function updateServerUtilization($pdo) {
    $server_id = $_GET['server_id'] ?? '';
    
    if(empty($server_id)) {
        throw new Exception("Server ID is required");
    }
    
    // Calculate total resource demands from running applications on this server
    $sql = "SELECT 
                COALESCE(SUM(cpu_demand), 0) as total_cpu_demand,
                COALESCE(SUM(ram_demand), 0) as total_ram_demand,
                COALESCE(SUM(storage_demand), 0) as total_storage_demand
            FROM applications 
            WHERE server_id = ? AND status = 'running'";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$server_id]);
    $demands = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Update server with the calculated utilization
    $updateSql = "UPDATE servers SET 
                    cpu_used = ?, 
                    ram_used = ?, 
                    storage_used = ? 
                  WHERE id = ?";
    
    $stmt = $pdo->prepare($updateSql);
    $success = $stmt->execute([
        floatval($demands['total_cpu_demand']),
        floatval($demands['total_ram_demand']),
        floatval($demands['total_storage_demand']),
        $server_id
    ]);
    
    if($success) {
        echo json_encode([
            'success' => true, 
            'message' => 'Server utilization updated successfully',
            'utilization' => [
                'cpu_used' => floatval($demands['total_cpu_demand']),
                'ram_used' => floatval($demands['total_ram_demand']),
                'storage_used' => floatval($demands['total_storage_demand'])
            ]
        ]);
    } else {
        throw new Exception('Failed to update server utilization');
    }
}

function getAggregateData($pdo) {
    $stmt = $pdo->query("SELECT 
        COALESCE(SUM(cpu_total), 0) as total_cpu,
        COALESCE(SUM(cpu_used), 0) as used_cpu,
        COALESCE(SUM(ram_total), 0) as total_ram,
        COALESCE(SUM(ram_used), 0) as used_ram,
        COALESCE(SUM(storage_total), 0) as total_storage,
        COALESCE(SUM(storage_used), 0) as used_storage
    FROM servers");
    
    $aggData = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Convert all values to floats to ensure they're numbers
    $aggData['total_cpu'] = floatval($aggData['total_cpu']);
    $aggData['used_cpu'] = floatval($aggData['used_cpu']);
    $aggData['total_ram'] = floatval($aggData['total_ram']);
    $aggData['used_ram'] = floatval($aggData['used_ram']);
    $aggData['total_storage'] = floatval($aggData['total_storage']);
    $aggData['used_storage'] = floatval($aggData['used_storage']);
    
    // Calculate free resources
    $aggData['free_cpu'] = $aggData['total_cpu'] - $aggData['used_cpu'];
    $aggData['free_ram'] = $aggData['total_ram'] - $aggData['used_ram'];
    $aggData['free_storage'] = $aggData['total_storage'] - $aggData['used_storage'];
    
    header('Content-Type: application/json');
    echo json_encode($aggData);
    exit;
}

function getServersMetrics($pdo) {
    // Current total servers
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM servers");
    $current = $stmt->fetch()['total'];
    
    // Previous period (e.g., last hour or yesterday)
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM servers WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR)");
    $previous = $stmt->fetch()['total'];
    
    echo json_encode([
        'total' => $current,
        'previous' => $previous
    ]);
    exit;
}

function getUtilizationMetrics($pdo) {
    // Get current CPU utilization
    $stmt = $pdo->query("SELECT AVG((cpu_used/cpu_total) * 100) as cpu_util FROM servers WHERE cpu_total > 0");
    $cpu_current = round($stmt->fetch()['cpu_util'], 1);
    
    // Get current RAM utilization
    $stmt = $pdo->query("SELECT AVG((ram_used/ram_total) * 100) as ram_util FROM servers WHERE ram_total > 0");
    $ram_current = round($stmt->fetch()['ram_util'], 1);
    
    // Get previous values (you might want to store historical data)
    // For now, we'll calculate based on recent changes
    $stmt = $pdo->query("
        SELECT 
            AVG((cpu_used/cpu_total) * 100) as prev_cpu,
            AVG((ram_used/ram_total) * 100) as prev_ram 
        FROM servers 
        WHERE cpu_total > 0 AND ram_total > 0
        AND updated_at < DATE_SUB(NOW(), INTERVAL 5 MINUTE)
    ");
    $prev_data = $stmt->fetch();
    
    $cpu_previous = $prev_data['prev_cpu'] ? round($prev_data['prev_cpu'], 1) : max(0, $cpu_current - rand(1, 3));
    $ram_previous = $prev_data['prev_ram'] ? round($prev_data['prev_ram'], 1) : max(0, $ram_current - rand(1, 2));
    
    echo json_encode([
        'cpu' => $cpu_current,
        'cpu_previous' => $cpu_previous,
        'ram' => $ram_current,
        'ram_previous' => $ram_previous
    ]);
    exit;
}

function bulkImportServers($pdo) {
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
    $expectedHeaders = ['server_id', 'name', 'type', 'cpu_total', 'cpu_used', 'ram_total', 'ram_used', 'storage_total', 'storage_used', 'network_bandwidth', 'status'];
    
    // Validate headers
    if (count(array_intersect($expectedHeaders, $headers)) !== count($expectedHeaders)) {
        fclose($handle);
        throw new Exception('Invalid CSV format. Please use the provided template.');
    }
    
    $results = [
        'success' => 0,
        'updated' => 0,
        'errors' => [],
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
            $required = ['server_id', 'type', 'cpu_total', 'ram_total', 'storage_total'];
            foreach ($required as $field) {
                if (empty($rowData[$field])) {
                    $results['errors'][] = "Row $rowNumber: Missing required field '$field'";
                    continue 2; // Skip to next row
                }
            }
            
            // Convert numeric fields
            $rowData['cpu_total'] = floatval($rowData['cpu_total']);
            $rowData['cpu_used'] = floatval($rowData['cpu_used'] ?? 0);
            $rowData['ram_total'] = floatval($rowData['ram_total']);
            $rowData['ram_used'] = floatval($rowData['ram_used'] ?? 0);
            $rowData['storage_total'] = floatval($rowData['storage_total']);
            $rowData['storage_used'] = floatval($rowData['storage_used'] ?? 0);
            $rowData['network_bandwidth'] = !empty($rowData['network_bandwidth']) ? floatval($rowData['network_bandwidth']) : null;
            
            // Validate numeric values
            if ($rowData['cpu_total'] <= 0 || $rowData['ram_total'] <= 0 || $rowData['storage_total'] <= 0) {
                $results['errors'][] = "Row $rowNumber: CPU, RAM, and Storage totals must be greater than 0";
                continue;
            }
            
            // Check if server already exists
            $stmt = $pdo->prepare("SELECT id FROM servers WHERE server_id = ?");
            $stmt->execute([$rowData['server_id']]);
            $existingServer = $stmt->fetch();
            
            if ($existingServer) {
                if ($overwrite) {
                    // Update existing server
                    $sql = "UPDATE servers SET 
                            name = ?, type = ?, cpu_total = ?, cpu_used = ?, ram_total = ?, ram_used = ?,
                            storage_total = ?, storage_used = ?, network_bandwidth = ?, status = ?
                            WHERE server_id = ?";
                    
                    $stmt = $pdo->prepare($sql);
                    $success = $stmt->execute([
                        $rowData['name'] ?? null,
                        $rowData['type'],
                        $rowData['cpu_total'],
                        $rowData['cpu_used'],
                        $rowData['ram_total'],
                        $rowData['ram_used'],
                        $rowData['storage_total'],
                        $rowData['storage_used'],
                        $rowData['network_bandwidth'],
                        $rowData['status'] ?? 'online',
                        $rowData['server_id']
                    ]);
                    
                    if ($success) {
                        $results['updated']++;
                        logHistory($pdo, 'server_update', "Updated server via bulk import: {$rowData['server_id']}", $existingServer['id']);
                    } else {
                        $results['errors'][] = "Row $rowNumber: Failed to update server {$rowData['server_id']}";
                    }
                } else {
                    $results['errors'][] = "Row $rowNumber: Server ID {$rowData['server_id']} already exists";
                }
            } else {
                // Insert new server
                $sql = "INSERT INTO servers (server_id, name, type, cpu_total, cpu_used, ram_total, ram_used,
                            storage_total, storage_used, network_bandwidth, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
                $stmt = $pdo->prepare($sql);
                $success = $stmt->execute([
                    $rowData['server_id'],
                    $rowData['name'] ?? null,
                    $rowData['type'],
                    $rowData['cpu_total'],
                    $rowData['cpu_used'],
                    $rowData['ram_total'],
                    $rowData['ram_used'],
                    $rowData['storage_total'],
                    $rowData['storage_used'],
                    $rowData['network_bandwidth'],
                    $rowData['status'] ?? 'online'
                ]);
                
                if ($success) {
                    $results['success']++;
                    $serverId = $pdo->lastInsertId();
                    logHistory($pdo, 'server_add', "Added server via bulk import: {$rowData['server_id']}", $serverId);
                } else {
                    $results['errors'][] = "Row $rowNumber: Failed to add server {$rowData['server_id']}";
                }
            }
            
            $results['total']++;
        }
        
        fclose($handle);
        
        // Commit transaction
        $pdo->commit();
        
        // Prepare response message
        $message = "Bulk import completed: {$results['success']} servers added";
        if ($results['updated'] > 0) {
            $message .= ", {$results['updated']} servers updated";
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