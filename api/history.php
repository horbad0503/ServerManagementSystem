<?php
header('Content-Type: application/json');
include '../includes/config.php';

$action = $_GET['action'] ?? '';

try {
    switch($action) {
        case 'get_history':
            getHistory($pdo);
            break;
        case 'get_statistics':
            getHistoryStatistics($pdo);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch(Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

function getHistory($pdo) {
    $page = $_GET['page'] ?? 1;
    $limit = $_GET['limit'] ?? 50;
    $action_type = $_GET['action_type'] ?? '';
    $target_type = $_GET['target_type'] ?? '';
    $date_from = $_GET['date_from'] ?? '';
    $date_to = $_GET['date_to'] ?? '';
    $search = $_GET['search'] ?? '';
    
    // Validate inputs
    $page = max(1, intval($page));
    $limit = min(max(1, intval($limit)), 100);
    $offset = ($page - 1) * $limit;
    
    // Build WHERE clause
    $whereConditions = [];
    $params = [];
    
    if (!empty($action_type)) {
        $whereConditions[] = "action_type = ?";
        $params[] = $action_type;
    }
    
    if (!empty($target_type)) {
        $whereConditions[] = "target_type = ?";
        $params[] = $target_type;
    }
    
    if (!empty($date_from)) {
        $whereConditions[] = "DATE(created_at) >= ?";
        $params[] = $date_from;
    }
    
    if (!empty($date_to)) {
        $whereConditions[] = "DATE(created_at) <= ?";
        $params[] = $date_to;
    }
    
    if (!empty($search)) {
        $whereConditions[] = "description LIKE ?";
        $params[] = "%$search%";
    }
    
    $whereClause = '';
    if (!empty($whereConditions)) {
        $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
    }
    
    // Get total count
    $countSql = "SELECT COUNT(*) as total FROM history_logs $whereClause";
    $stmt = $pdo->prepare($countSql);
    $stmt->execute($params);
    $totalCount = $stmt->fetch()['total'];
    $totalPages = ceil($totalCount / $limit);
    
    // Get history data - use validated integers directly in SQL
    $sql = "SELECT * FROM history_logs 
            $whereClause 
            ORDER BY created_at DESC 
            LIMIT $limit OFFSET $offset";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format the response
    $response = [
        'success' => true,
        'data' => $history,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_items' => $totalCount,
            'items_per_page' => $limit
        ]
    ];
    
    echo json_encode($response);
}

function getHistoryStatistics($pdo) {
    // Total activities
    $totalStmt = $pdo->query("SELECT COUNT(*) as total FROM history_logs");
    $total = $totalStmt->fetch()['total'];
    
    // Today's activities
    $todayStmt = $pdo->query("SELECT COUNT(*) as today FROM history_logs WHERE DATE(created_at) = CURDATE()");
    $today = $todayStmt->fetch()['today'];
    
    // Server actions
    $serverStmt = $pdo->query("SELECT COUNT(*) as server_actions FROM history_logs WHERE target_type = 'server'");
    $serverActions = $serverStmt->fetch()['server_actions'];
    
    // Application actions
    $appStmt = $pdo->query("SELECT COUNT(*) as app_actions FROM history_logs WHERE target_type = 'application'");
    $appActions = $appStmt->fetch()['app_actions'];
    
    // Action type breakdown
    $breakdownStmt = $pdo->query("
        SELECT action_type, COUNT(*) as count 
        FROM history_logs 
        GROUP BY action_type 
        ORDER BY count DESC
    ");
    $breakdown = $breakdownStmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'statistics' => [
            'total_activities' => $total,
            'today_activities' => $today,
            'server_actions' => $serverActions,
            'app_actions' => $appActions,
            'breakdown' => $breakdown
        ]
    ]);
}
?>