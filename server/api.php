<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '123456');
define('DB_NAME', 'ordering_system');

function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die(json_encode(['success' => false, 'message' => '数据库连接失败: ' . $conn->connect_error]));
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

function sendResponse($success, $data = null, $message = '') {
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$conn = getConnection();

switch ($action) {
    case 'getDishes':
        getDishes($conn);
        break;
    case 'createOrder':
        createOrder($conn);
        break;
    case 'getOrders':
        getOrders($conn);
        break;
    case 'getOrderDetail':
        getOrderDetail($conn);
        break;
    case 'updateOrderStatus':
        updateOrderStatus($conn);
        break;
    default:
        sendResponse(false, null, '无效的操作');
}

function getDishes($conn) {
    $sql = "SELECT c.id as category_id, c.name as category_name, c.image as category_image,
            d.id, d.name, d.description, d.price, d.image, d.status
            FROM categories c
            LEFT JOIN dishes d ON c.id = d.category_id AND d.status = 1
            ORDER BY c.sort_order, d.sort_order";
    
    $result = $conn->query($sql);
    $categories = [];
    
    while ($row = $result->fetch_assoc()) {
        $catId = $row['category_id'];
        if (!isset($categories[$catId])) {
            $categories[$catId] = [
                'id' => $catId,
                'name' => $row['category_name'],
                'image' => $row['category_image'],
                'foods' => []
            ];
        }
        if ($row['id']) {
            $categories[$catId]['foods'][] = [
                'id' => (int)$row['id'],
                'name' => $row['name'],
                'desc' => $row['description'],
                'price' => $row['price'],
                'icon' => $row['image'],
                'value' => 0
            ];
        }
    }
    
    sendResponse(true, array_values($categories));
}

function createOrder($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['items']) || empty($input['items'])) {
        sendResponse(false, null, '订单数据无效');
    }
    
    $orderNo = 'ORD' . date('YmdHis') . rand(1000, 9999);
    $totalAmount = 0;
    $totalQuantity = 0;
    
    foreach ($input['items'] as $item) {
        $totalAmount += $item['price'] * $item['quantity'];
        $totalQuantity += $item['quantity'];
    }
    
    $orderType = isset($input['order_type']) ? (int)$input['order_type'] : 0;
    $customerName = isset($input['customer_name']) ? $conn->real_escape_string($input['customer_name']) : '';
    $customerPhone = isset($input['customer_phone']) ? $conn->real_escape_string($input['customer_phone']) : '';
    $customerAddress = isset($input['customer_address']) ? $conn->real_escape_string($input['customer_address']) : '';
    $remark = isset($input['remark']) ? $conn->real_escape_string($input['remark']) : '';
    
    $sql = "INSERT INTO orders (order_no, total_amount, total_quantity, order_type, customer_name, customer_phone, customer_address, remark)
            VALUES ('$orderNo', $totalAmount, $totalQuantity, $orderType, '$customerName', '$customerPhone', '$customerAddress', '$remark')";
    
    if ($conn->query($sql)) {
        $orderId = $conn->insert_id;
        
        foreach ($input['items'] as $item) {
            $dishId = (int)$item['id'];
            $dishName = $conn->real_escape_string($item['name']);
            $dishPrice = (float)$item['price'];
            $quantity = (int)$item['quantity'];
            $subtotal = $dishPrice * $quantity;
            
            $itemSql = "INSERT INTO order_items (order_id, dish_id, dish_name, dish_price, quantity, subtotal)
                        VALUES ($orderId, $dishId, '$dishName', $dishPrice, $quantity, $subtotal)";
            $conn->query($itemSql);
        }
        
        sendResponse(true, ['order_id' => $orderId, 'order_no' => $orderNo], '订单创建成功');
    } else {
        sendResponse(false, null, '订单创建失败: ' . $conn->error);
    }
}

function getOrders($conn) {
    $status = isset($_GET['status']) ? (int)$_GET['status'] : -1;
    
    $whereClause = $status >= 0 ? "WHERE status = $status" : '';
    $sql = "SELECT * FROM orders $whereClause ORDER BY created_at DESC";
    
    $result = $conn->query($sql);
    $orders = [];
    
    while ($row = $result->fetch_assoc()) {
        $orders[] = [
            'id' => (int)$row['id'],
            'order_no' => $row['order_no'],
            'total_amount' => (float)$row['total_amount'],
            'total_quantity' => (int)$row['total_quantity'],
            'order_type' => (int)$row['order_type'],
            'status' => (int)$row['status'],
            'customer_name' => $row['customer_name'],
            'customer_phone' => $row['customer_phone'],
            'customer_address' => $row['customer_address'],
            'remark' => $row['remark'],
            'created_at' => $row['created_at']
        ];
    }
    
    sendResponse(true, $orders);
}

function getOrderDetail($conn) {
    $orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
    
    if ($orderId <= 0) {
        sendResponse(false, null, '订单ID无效');
    }
    
    $orderSql = "SELECT * FROM orders WHERE id = $orderId";
    $orderResult = $conn->query($orderSql);
    
    if ($orderResult->num_rows === 0) {
        sendResponse(false, null, '订单不存在');
    }
    
    $order = $orderResult->fetch_assoc();
    
    $itemsSql = "SELECT * FROM order_items WHERE order_id = $orderId";
    $itemsResult = $conn->query($itemsSql);
    $items = [];
    
    while ($item = $itemsResult->fetch_assoc()) {
        $items[] = [
            'id' => (int)$item['id'],
            'dish_id' => (int)$item['dish_id'],
            'dish_name' => $item['dish_name'],
            'dish_price' => (float)$item['dish_price'],
            'quantity' => (int)$item['quantity'],
            'subtotal' => (float)$item['subtotal']
        ];
    }
    
    sendResponse(true, [
        'order' => [
            'id' => (int)$order['id'],
            'order_no' => $order['order_no'],
            'total_amount' => (float)$order['total_amount'],
            'total_quantity' => (int)$order['total_quantity'],
            'order_type' => (int)$order['order_type'],
            'status' => (int)$order['status'],
            'customer_name' => $order['customer_name'],
            'customer_phone' => $order['customer_phone'],
            'customer_address' => $order['customer_address'],
            'remark' => $order['remark'],
            'created_at' => $order['created_at']
        ],
        'items' => $items
    ]);
}

function updateOrderStatus($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $orderId = isset($input['order_id']) ? (int)$input['order_id'] : 0;
    $status = isset($input['status']) ? (int)$input['status'] : 0;
    
    if ($orderId <= 0) {
        sendResponse(false, null, '订单ID无效');
    }
    
    $sql = "UPDATE orders SET status = $status WHERE id = $orderId";
    
    if ($conn->query($sql)) {
        sendResponse(true, null, '订单状态更新成功');
    } else {
        sendResponse(false, null, '订单状态更新失败');
    }
}

$conn->close();
