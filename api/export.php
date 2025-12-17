<?php
include '../includes/config.php';
header('Content-Type: text/html; charset=utf-8');

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get export parameters
$type = $_GET['type'] ?? '';
$format = $_GET['format'] ?? 'csv';
$count = $_GET['count'] ?? 'all';
$sort = $_GET['sort'] ?? 'cpu';
$view = $_GET['view'] ?? 'busiest';
$status = $_GET['status'] ?? 'all';

try {
    switch($type) {
        case 'server_insights':
            exportServerInsights($pdo, $format, $count, $sort, $view);
            break;
        case 'workload_insights':
            exportWorkloadInsights($pdo, $format, $count, $sort, $view, $status);
            break;
        case 'criticality_data':
            exportCriticalityData($pdo, $format, $view, $status);
            break;
        case 'aggregate_data':
            exportAggregateData($pdo, $format);
            break;
        case 'servers':
            exportServers($pdo, $format);
            break;
        case 'applications':
            exportApplications($pdo, $format);
            break;
        case 'history':
            exportHistory($pdo, $format, $_GET);
            break;
        case 'server_inspect':
            exportServerInspect($pdo, $format, $_GET['server_id'] ?? '');
            break;
        case 'application_inspect':
            exportApplicationInspect($pdo, $format, $_GET['app_id'] ?? '');
            break;
        default:
            throw new Exception('Invalid export type');
    }
} catch (Exception $e) {
    http_response_code(400);
    echo "Export Error: " . $e->getMessage();
    exit;
}

function exportServerInsights($pdo, $format, $count, $sort, $view) {
    // Fetch server data
    $servers = getServerInsightsData($pdo, $count, $sort, $view);
    
    $filename = "server_insights_" . date('Y-m-d_H-i-s');
    $headers = ['Server ID', 'Name', 'Type', 'Status', 'CPU Utilization (%)', 'RAM Utilization (%)', 'Storage Utilization (%)', 'CPU Cores Used', 'CPU Cores Total', 'RAM Used (GB)', 'RAM Total (GB)', 'Storage Used (GB)', 'Storage Total (GB)'];
    
    $data = [];
    foreach ($servers as $server) {
        $data[] = [
            $server['server_id'],
            $server['name'] ?? 'N/A',
            $server['type'],
            $server['status'],
            $server['cpu_utilization'],
            $server['ram_utilization'],
            $server['storage_utilization'],
            $server['cpu_used'],
            $server['cpu_total'],
            $server['ram_used'],
            $server['ram_total'],
            $server['storage_used'],
            $server['storage_total']
        ];
    }
    
    if ($format === 'csv') {
        exportCSV($filename, $headers, $data);
    } else {
        exportPDF($filename, 'Server Insights Report', $headers, $data);
    }
}

function exportWorkloadInsights($pdo, $format, $count, $sort, $view, $status) {
    // Fetch workload data
    $workloads = getWorkloadInsightsData($pdo, $count, $sort, $view, $status);
    
    $filename = "workload_insights_" . date('Y-m-d_H-i-s');
    $headers = ['Application ID', 'Name', 'Type', 'Criticality', 'Status', 'CPU Demand (cores)', 'RAM Demand (GB)', 'Storage Demand (GB)', 'Server ID', 'Combined Intensity'];
    
    $data = [];
    foreach ($workloads as $workload) {
        $combinedIntensity = ($workload['cpu_demand'] * 0.4 + $workload['ram_demand'] * 0.3 + $workload['storage_demand'] * 0.3);
        $data[] = [
            $workload['app_id'],
            $workload['name'] ?? 'N/A',
            $workload['type'],
            $workload['criticality'],
            $workload['status'],
            $workload['cpu_demand'],
            $workload['ram_demand'],
            $workload['storage_demand'],
            $workload['server_id'] ?? 'Unassigned',
            round($combinedIntensity, 2)
        ];
    }
    
    if ($format === 'csv') {
        exportCSV($filename, $headers, $data);
    } else {
        exportPDF($filename, 'Workload Insights Report', $headers, $data);
    }
}

function exportCriticalityData($pdo, $format, $view, $status) {
    // Fetch criticality data
    $criticalityData = getCriticalityData($pdo, $status);
    
    $filename = "criticality_analysis_" . date('Y-m-d_H-i-s');
    
    if ($view === 'count') {
        $headers = ['Criticality', 'Number of Applications', 'Percentage'];
        $data = [];
        $total = array_sum(array_column($criticalityData['details'], 'count'));
        
        foreach ($criticalityData['details'] as $detail) {
            $percentage = $total > 0 ? round(($detail['count'] / $total) * 100, 1) : 0;
            $data[] = [
                ucfirst($detail['criticality']),
                $detail['count'],
                $percentage . '%'
            ];
        }
    } else {
        $headers = ['Criticality', 'Total CPU Demand', 'Total RAM Demand', 'Total Storage Demand', 'Average CPU per App', 'Average RAM per App'];
        $data = [];
        
        foreach ($criticalityData['details'] as $detail) {
            $avgCpu = $detail['count'] > 0 ? round($detail['total_cpu'] / $detail['count'], 1) : 0;
            $avgRam = $detail['count'] > 0 ? round($detail['total_ram'] / $detail['count'], 1) : 0;
            
            $data[] = [
                ucfirst($detail['criticality']),
                round($detail['total_cpu'], 1) . ' cores',
                round($detail['total_ram'], 1) . ' GB',
                round($detail['total_storage'], 1) . ' GB',
                $avgCpu . ' cores',
                $avgRam . ' GB'
            ];
        }
    }
    
    if ($format === 'csv') {
        exportCSV($filename, $headers, $data);
    } else {
        exportPDF($filename, 'Criticality Analysis Report', $headers, $data);
    }
}

function exportAggregateData($pdo, $format) {
    // Fetch aggregate data
    $aggData = getAggregateResourceData($pdo);
    
    $filename = "aggregate_resources_" . date('Y-m-d_H-i-s');
    $headers = ['Resource Type', 'Used', 'Free', 'Total', 'Utilization (%)'];
    
    $cpuFree = $aggData['total_cpu'] - $aggData['used_cpu'];
    $ramFree = $aggData['total_ram'] - $aggData['used_ram'];
    $storageFree = $aggData['total_storage'] - $aggData['used_storage'];
    
    $cpuUtil = $aggData['total_cpu'] > 0 ? round(($aggData['used_cpu'] / $aggData['total_cpu']) * 100, 1) : 0;
    $ramUtil = $aggData['total_ram'] > 0 ? round(($aggData['used_ram'] / $aggData['total_ram']) * 100, 1) : 0;
    $storageUtil = $aggData['total_storage'] > 0 ? round(($aggData['used_storage'] / $aggData['total_storage']) * 100, 1) : 0;
    
    $data = [
        ['CPU', round($aggData['used_cpu'], 1) . ' cores', round($cpuFree, 1) . ' cores', round($aggData['total_cpu'], 1) . ' cores', $cpuUtil . '%'],
        ['RAM', round($aggData['used_ram'], 1) . ' GB', round($ramFree, 1) . ' GB', round($aggData['total_ram'], 1) . ' GB', $ramUtil . '%'],
        ['Storage', round($aggData['used_storage'], 1) . ' GB', round($storageFree, 1) . ' GB', round($aggData['total_storage'], 1) . ' GB', $storageUtil . '%']
    ];
    
    if ($format === 'csv') {
        exportCSV($filename, $headers, $data);
    } else {
        exportPDF($filename, 'Aggregate Resource Utilization Report', $headers, $data);
    }
}

function exportCSV($filename, $headers, $data) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, $headers);
    
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit;
}

function exportPDF($filename, $title, $headers, $data) {
    require_once('../vendor/autoload.php'); // You'll need to install TCPDF via Composer
    
    // Create new PDF document
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
    // Set document information
    $pdf->SetCreator('Virtualization Management System');
    $pdf->SetAuthor('VMS');
    $pdf->SetTitle($title);
    $pdf->SetSubject($title);
    
    // Add a page
    $pdf->AddPage();
    
    // Set font
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, $title, 0, 1, 'C');
    $pdf->SetFont('helvetica', '', 10);
    $pdf->Cell(0, 10, 'Generated on: ' . date('Y-m-d H:i:s'), 0, 1, 'C');
    $pdf->Ln(10);
    
    // Create table
    $html = '<table border="1" cellpadding="4">';
    
    // Table headers
    $html .= '<tr style="background-color:#f2f2f2;">';
    foreach ($headers as $header) {
        $html .= '<th><b>' . htmlspecialchars($header) . '</b></th>';
    }
    $html .= '</tr>';
    
    // Table data
    foreach ($data as $row) {
        $html .= '<tr>';
        foreach ($row as $cell) {
            $html .= '<td>' . htmlspecialchars($cell) . '</td>';
        }
        $html .= '</tr>';
    }
    
    $html .= '</table>';
    
    // Output HTML content
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Close and output PDF
    $pdf->Output($filename . '.pdf', 'D');
    exit;
}

// Helper functions to get data (you might need to implement these based on your existing functions)
function getServerInsightsData($pdo, $count, $sort, $view) {
    $sql = "SELECT * FROM servers WHERE 1=1";
    
    // Add sorting
    switch($sort) {
        case 'cpu':
            $sql .= " ORDER BY (cpu_used/cpu_total)*100 " . ($view === 'busiest' ? 'DESC' : 'ASC');
            break;
        case 'ram':
            $sql .= " ORDER BY (ram_used/ram_total)*100 " . ($view === 'busiest' ? 'DESC' : 'ASC');
            break;
        case 'storage':
            $sql .= " ORDER BY (storage_used/storage_total)*100 " . ($view === 'busiest' ? 'DESC' : 'ASC');
            break;
    }
    
    // Add limit
    if ($count !== 'all' && is_numeric($count)) {
        $sql .= " LIMIT " . intval($count);
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $servers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate utilizations
    foreach ($servers as &$server) {
        $server['cpu_utilization'] = $server['cpu_total'] > 0 ? round(($server['cpu_used'] / $server['cpu_total']) * 100, 1) : 0;
        $server['ram_utilization'] = $server['ram_total'] > 0 ? round(($server['ram_used'] / $server['ram_total']) * 100, 1) : 0;
        $server['storage_utilization'] = $server['storage_total'] > 0 ? round(($server['storage_used'] / $server['storage_total']) * 100, 1) : 0;
    }
    
    return $servers;
}

function getWorkloadInsightsData($pdo, $count, $sort, $view, $status) {
    $sql = "SELECT * FROM applications WHERE 1=1";
    
    // Add status filter
    if ($status !== 'all') {
        $sql .= " AND status = :status";
    }
    
    // Add sorting
    switch($sort) {
        case 'cpu':
            $sql .= " ORDER BY cpu_demand " . ($view === 'most_intensive' ? 'DESC' : 'ASC');
            break;
        case 'ram':
            $sql .= " ORDER BY ram_demand " . ($view === 'most_intensive' ? 'DESC' : 'ASC');
            break;
        case 'storage':
            $sql .= " ORDER BY storage_demand " . ($view === 'most_intensive' ? 'DESC' : 'ASC');
            break;
        case 'combined':
            $sql .= " ORDER BY (cpu_demand * 0.4 + ram_demand * 0.3 + storage_demand * 0.3) " . ($view === 'most_intensive' ? 'DESC' : 'ASC');
            break;
    }
    
    // Add limit
    if ($count !== 'all' && is_numeric($count)) {
        $sql .= " LIMIT " . intval($count);
    }
    
    $stmt = $pdo->prepare($sql);
    if ($status !== 'all') {
        $stmt->bindValue(':status', $status);
    }
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCriticalityData($pdo, $status) {
    $sql = "SELECT criticality, 
                   COUNT(*) as count,
                   SUM(cpu_demand) as total_cpu,
                   SUM(ram_demand) as total_ram,
                   SUM(storage_demand) as total_storage
            FROM applications 
            WHERE 1=1";
    
    if ($status !== 'all') {
        $sql .= " AND status = :status";
    }
    
    $sql .= " GROUP BY criticality";
    
    $stmt = $pdo->prepare($sql);
    if ($status !== 'all') {
        $stmt->bindValue(':status', $status);
    }
    $stmt->execute();
    $details = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $total = array_sum(array_column($details, 'count'));
    $percentages = [];
    
    foreach ($details as $detail) {
        $percentages[] = $total > 0 ? round(($detail['count'] / $total) * 100, 1) : 0;
    }
    
    return [
        'details' => $details,
        'percentages' => $percentages
    ];
}

function exportServers($pdo, $format) {
    $servers = getAllServers($pdo);
    
    $filename = "servers_export_" . date('Y-m-d_H-i-s');
    $headers = ['Server ID', 'Name', 'Type', 'Status', 'CPU Used', 'CPU Total', 'RAM Used', 'RAM Total', 'Storage Used', 'Storage Total', 'Network Bandwidth', 'Created At'];
    
    $data = [];
    foreach ($servers as $server) {
        $data[] = [
            $server['server_id'],
            $server['name'] ?? 'N/A',
            $server['type'],
            $server['status'],
            $server['cpu_used'],
            $server['cpu_total'],
            $server['ram_used'],
            $server['ram_total'],
            $server['storage_used'],
            $server['storage_total'],
            $server['network_bandwidth'] ?? 'N/A',
            $server['created_at']
        ];
    }
    
    if ($format === 'csv') {
        exportCSV($filename, $headers, $data);
    } else {
        exportPDF($filename, 'Servers Export', $headers, $data);
    }
}

function exportApplications($pdo, $format) {
    $applications = getAllApplications($pdo);
    
    $filename = "applications_export_" . date('Y-m-d_H-i-s');
    $headers = ['Application ID', 'Name', 'Type', 'Criticality', 'Status', 'CPU Demand', 'RAM Demand', 'Storage Demand', 'Server ID', 'Created At'];
    
    $data = [];
    foreach ($applications as $app) {
        $data[] = [
            $app['app_id'],
            $app['name'] ?? 'N/A',
            $app['type'],
            $app['criticality'],
            $app['status'],
            $app['cpu_demand'],
            $app['ram_demand'],
            $app['storage_demand'],
            $app['server_id'] ?? 'Unassigned',
            $app['created_at']
        ];
    }
    
    if ($format === 'csv') {
        exportCSV($filename, $headers, $data);
    } else {
        exportPDF($filename, 'Applications Export', $headers, $data);
    }
}

function exportHistory($pdo, $format, $filters) {
    $history = getHistoryData($pdo, $filters);
    
    $filename = "history_export_" . date('Y-m-d_H-i-s');
    $headers = ['Timestamp', 'Action Type', 'Description', 'Target Type', 'Target ID', 'User ID', 'Created At'];
    
    $data = [];
    foreach ($history as $record) {
        $data[] = [
            $record['created_at'],
            $record['action_type'],
            $record['description'],
            $record['target_type'],
            $record['target_id'] ?? 'N/A',
            $record['user_id'] ?? 'System',
            $record['created_at']
        ];
    }
    
    if ($format === 'csv') {
        exportCSV($filename, $headers, $data);
    } else {
        exportPDF($filename, 'Activity History Export', $headers, $data);
    }
}

function exportServerInspect($pdo, $format, $serverId) {
    $serverData = getServerInspectData($pdo, $serverId);
    
    $filename = "server_inspect_{$serverId}_" . date('Y-m-d_H-i-s');
    $headers = ['Server ID', 'Name', 'Type', 'Status', 'CPU Utilization', 'RAM Utilization', 'Storage Utilization', 'Network Bandwidth'];
    
    $data = [[
        $serverData['server_id'],
        $serverData['name'] ?? 'N/A',
        $serverData['type'],
        $serverData['status'],
        $serverData['cpu_utilization'] . '%',
        $serverData['ram_utilization'] . '%',
        $serverData['storage_utilization'] . '%',
        $serverData['network_bandwidth'] ?? 'N/A'
    ]];
    
    if ($format === 'csv') {
        exportCSV($filename, $headers, $data);
    } else {
        exportPDF($filename, "Server Inspection - {$serverId}", $headers, $data);
    }
}

function exportApplicationInspect($pdo, $format, $appId) {
    $appData = getApplicationInspectData($pdo, $appId);
    
    $filename = "application_inspect_{$appId}_" . date('Y-m-d_H-i-s');
    $headers = ['Application ID', 'Name', 'Type', 'Criticality', 'Status', 'CPU Demand', 'RAM Demand', 'Storage Demand', 'Server ID'];
    
    $data = [[
        $appData['app_id'],
        $appData['name'] ?? 'N/A',
        $appData['type'],
        $appData['criticality'],
        $appData['status'],
        $appData['cpu_demand'],
        $appData['ram_demand'],
        $appData['storage_demand'],
        $appData['server_id'] ?? 'Unassigned'
    ]];
    
    if ($format === 'csv') {
        exportCSV($filename, $headers, $data);
    } else {
        exportPDF($filename, "Application Inspection - {$appId}", $headers, $data);
    }
}

// Add these helper functions
function getAllServers($pdo) {
    $stmt = $pdo->query("SELECT * FROM servers ORDER BY server_id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllApplications($pdo) {
    $stmt = $pdo->query("SELECT * FROM applications ORDER BY app_id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getHistoryData($pdo, $filters) {
    $sql = "SELECT * FROM history_logs WHERE 1=1";
    $params = [];
    
    if (!empty($filters['action_type'])) {
        $sql .= " AND action_type = ?";
        $params[] = $filters['action_type'];
    }
    
    if (!empty($filters['target_type'])) {
        $sql .= " AND target_type = ?";
        $params[] = $filters['target_type'];
    }
    
    if (!empty($filters['date_from'])) {
        $sql .= " AND DATE(created_at) >= ?";
        $params[] = $filters['date_from'];
    }
    
    if (!empty($filters['date_to'])) {
        $sql .= " AND DATE(created_at) <= ?";
        $params[] = $filters['date_to'];
    }
    
    if (!empty($filters['search'])) {
        $sql .= " AND description LIKE ?";
        $params[] = '%' . $filters['search'] . '%';
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getServerInspectData($pdo, $serverId) {
    $stmt = $pdo->prepare("SELECT * FROM servers WHERE server_id = ?");
    $stmt->execute([$serverId]);
    $server = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($server) {
        $server['cpu_utilization'] = $server['cpu_total'] > 0 ? round(($server['cpu_used'] / $server['cpu_total']) * 100, 1) : 0;
        $server['ram_utilization'] = $server['ram_total'] > 0 ? round(($server['ram_used'] / $server['ram_total']) * 100, 1) : 0;
        $server['storage_utilization'] = $server['storage_total'] > 0 ? round(($server['storage_used'] / $server['storage_total']) * 100, 1) : 0;
    }
    
    return $server;
}

function getApplicationInspectData($pdo, $appId) {
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE app_id = ?");
    $stmt->execute([$appId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>