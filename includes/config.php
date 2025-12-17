<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'virtualization_management');

// Create connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Helper functions
function getTotalServers($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM servers");
    return $stmt->fetch()['total'];
}

function getTotalApplications($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM applications");
    return $stmt->fetch()['total'];
}

function getCPUUtilization($pdo) {
    $stmt = $pdo->query("SELECT SUM(cpu_used) as total_used, SUM(cpu_total) as total_total FROM servers WHERE cpu_total > 0");
    $result = $stmt->fetch();
    if ($result['total_total'] > 0) {
        return round($result['total_used'], 1) . '/' . round($result['total_total'], 1) . ' cores';
    }
    return '0/0 cores';
}

function getRAMUtilization($pdo) {
    $stmt = $pdo->query("SELECT SUM(ram_used) as total_used, SUM(ram_total) as total_total FROM servers WHERE ram_total > 0");
    $result = $stmt->fetch();
    if ($result['total_total'] > 0) {
        return round($result['total_used'], 1) . '/' . round($result['total_total'], 1) . ' GB';
    }
    return '0/0 GB';
}

function getStorageUtilization($pdo) {
    $stmt = $pdo->query("SELECT SUM(storage_used) as total_used, SUM(storage_total) as total_total FROM servers WHERE storage_total > 0");
    $result = $stmt->fetch();
    if ($result['total_total'] > 0) {
        return round($result['total_used'], 1) . '/' . round($result['total_total'], 1) . ' GB';
    }
    return '0/0 GB';
}

function getAggregateResourceData($pdo) {
    $stmt = $pdo->query("SELECT 
        SUM(cpu_total) as total_cpu,
        SUM(cpu_used) as used_cpu,
        SUM(ram_total) as total_ram,
        SUM(ram_used) as used_ram,
        SUM(storage_total) as total_storage,
        SUM(storage_used) as used_storage
    FROM servers");
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getActiveServersCount($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM servers WHERE cpu_total > 0 AND ram_total > 0 AND storage_total > 0");
    return $stmt->fetch()['count'];
}

function recalculateAllServerUtilizations($pdo) {
    // Get all servers
    $servers = $pdo->query("SELECT id FROM servers")->fetchAll(PDO::FETCH_COLUMN);
    
    $results = [];
    foreach ($servers as $serverId) {
        // Calculate utilization for each server
        $sql = "SELECT 
                    COALESCE(SUM(cpu_demand), 0) as total_cpu_demand,
                    COALESCE(SUM(ram_demand), 0) as total_ram_demand,
                    COALESCE(SUM(storage_demand), 0) as total_storage_demand
                FROM applications 
                WHERE server_id = ? AND status = 'running'";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$serverId]);
        $demands = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Update server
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
            $serverId
        ]);
        
        $results[$serverId] = $success ? 'Updated' : 'Failed';
    }
    
    return $results;
}
?>