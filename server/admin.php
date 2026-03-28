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
    case 'getCategories':
        getCategories($conn);
        break;
    case 'addCategory':
        addCategory($conn);
        break;
    case 'updateCategory':
        updateCategory($conn);
        break;
    case 'deleteCategory':
        deleteCategory($conn);
        break;
    case 'getDishes':
        getDishesAdmin($conn);
        break;
    case 'addDish':
        addDish($conn);
        break;
    case 'updateDish':
        updateDish($conn);
        break;
    case 'deleteDish':
        deleteDish($conn);
        break;
    case 'getOrders':
        getOrdersAdmin($conn);
        break;
    case 'getOrderDetail':
        getOrderDetailAdmin($conn);
        break;
    case 'updateOrderStatus':
        updateOrderStatusAdmin($conn);
        break;
    case 'getStatistics':
        getStatistics($conn);
        break;
    case 'getUsers':
        getUsers($conn);
        break;
    case 'addUser':
        addUser($conn);
        break;
    case 'updateUser':
        updateUser($conn);
        break;
    case 'deleteUser':
        deleteUser($conn);
        break;
    default:
        sendResponse(false, null, '无效的操作');
}

function normalizePhone($phone) {
    $phone = trim((string)$phone);
    $phone = preg_replace('/\s+/', '', $phone);
    return $phone;
}

function validatePhone($phone) {
    return preg_match('/^\d{11}$/', $phone) === 1;
}

function getUsers($conn) {
    $keyword = isset($_GET['keyword']) ? trim((string)$_GET['keyword']) : '';
    $where = '';
    if ($keyword !== '') {
        $kw = $conn->real_escape_string($keyword);
        $where = "WHERE username LIKE '%$kw%' OR phone LIKE '%$kw%'";
    }
    $sql = "SELECT id, username, phone, address, points, last_signin_date, status, created_at, updated_at FROM users $where ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $users = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['id'] = (int)$row['id'];
            $row['status'] = (int)$row['status'];
            $row['points'] = (int)$row['points'];
            
            $userId = $row['id'];
            $couponSql = "SELECT COUNT(*) as total, 
                        SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as unused,
                        SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as used,
                        SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as expired
                        FROM user_coupons WHERE user_id = $userId";
            $couponResult = $conn->query($couponSql);
            if ($couponResult) {
                $couponRow = $couponResult->fetch_assoc();
                $row['coupons'] = [
                    'total' => (int)$couponRow['total'],
                    'unused' => (int)$couponRow['unused'],
                    'used' => (int)$couponRow['used'],
                    'expired' => (int)$couponRow['expired']
                ];
            } else {
                $row['coupons'] = [
                    'total' => 0,
                    'unused' => 0,
                    'used' => 0,
                    'expired' => 0
                ];
            }
            
            $users[] = $row;
        }
    }
    sendResponse(true, $users);
}

function addUser($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        sendResponse(false, null, '请求数据无效');
    }

    $username = isset($input['username']) ? trim((string)$input['username']) : '';
    $phone = isset($input['phone']) ? normalizePhone($input['phone']) : '';
    $password = isset($input['password']) ? (string)$input['password'] : '';
    $address = isset($input['address']) ? trim((string)$input['address']) : '';
    $status = isset($input['status']) ? (int)$input['status'] : 1;

    if ($username === '' || $phone === '' || $password === '') {
        sendResponse(false, null, '请填写用户名、手机号、密码');
    }
    if (!validatePhone($phone)) {
        sendResponse(false, null, '手机号格式不正确（需11位数字）');
    }
    if (mb_strlen($password, 'UTF-8') < 6) {
        sendResponse(false, null, '密码至少6位');
    }
    if ($status !== 0 && $status !== 1) {
        $status = 1;
    }

    $usernameEsc = $conn->real_escape_string($username);
    $phoneEsc = $conn->real_escape_string($phone);
    $addressEsc = $conn->real_escape_string($address);

    $checkSql = "SELECT id FROM users WHERE phone = '$phoneEsc' LIMIT 1";
    $checkResult = $conn->query($checkSql);
    if ($checkResult && $checkResult->num_rows > 0) {
        sendResponse(false, null, '该手机号已存在');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $hashEsc = $conn->real_escape_string($hash);

    $sql = "INSERT INTO users (username, phone, password_hash, address, status)
            VALUES ('$usernameEsc', '$phoneEsc', '$hashEsc', '$addressEsc', $status)";
    if ($conn->query($sql)) {
        sendResponse(true, ['id' => $conn->insert_id], '用户添加成功');
    } else {
        sendResponse(false, null, '用户添加失败: ' . $conn->error);
    }
}

function updateUser($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        sendResponse(false, null, '请求数据无效');
    }

    $id = isset($input['id']) ? (int)$input['id'] : 0;
    $username = isset($input['username']) ? trim((string)$input['username']) : '';
    $phone = isset($input['phone']) ? normalizePhone($input['phone']) : '';
    $password = isset($input['password']) ? (string)$input['password'] : '';
    $address = isset($input['address']) ? trim((string)$input['address']) : '';
    $status = isset($input['status']) ? (int)$input['status'] : 1;

    if ($id <= 0) {
        sendResponse(false, null, '用户ID无效');
    }
    if ($username === '' || $phone === '') {
        sendResponse(false, null, '请填写用户名、手机号');
    }
    if (!validatePhone($phone)) {
        sendResponse(false, null, '手机号格式不正确（需11位数字）');
    }
    if ($status !== 0 && $status !== 1) {
        $status = 1;
    }

    $usernameEsc = $conn->real_escape_string($username);
    $phoneEsc = $conn->real_escape_string($phone);
    $addressEsc = $conn->real_escape_string($address);

    $checkSql = "SELECT id FROM users WHERE phone = '$phoneEsc' AND id <> $id LIMIT 1";
    $checkResult = $conn->query($checkSql);
    if ($checkResult && $checkResult->num_rows > 0) {
        sendResponse(false, null, '该手机号已被其他用户占用');
    }

    $setParts = [];
    $setParts[] = "username='$usernameEsc'";
    $setParts[] = "phone='$phoneEsc'";
    $setParts[] = "address='$addressEsc'";
    $setParts[] = "status=$status";

    if ($password !== '') {
        if (mb_strlen($password, 'UTF-8') < 6) {
            sendResponse(false, null, '密码至少6位（不修改可留空）');
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $hashEsc = $conn->real_escape_string($hash);
        $setParts[] = "password_hash='$hashEsc'";
    }

    $sql = "UPDATE users SET " . implode(', ', $setParts) . " WHERE id=$id";
    if ($conn->query($sql)) {
        sendResponse(true, null, '用户更新成功');
    } else {
        sendResponse(false, null, '用户更新失败: ' . $conn->error);
    }
}

function deleteUser($conn) {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id <= 0) {
        sendResponse(false, null, 'ID无效');
    }
    $sql = "DELETE FROM users WHERE id=$id";
    if ($conn->query($sql)) {
        sendResponse(true, null, '用户删除成功');
    } else {
        sendResponse(false, null, '用户删除失败: ' . $conn->error);
    }
}

function getCategories($conn) {
    $sql = "SELECT * FROM categories ORDER BY sort_order";
    $result = $conn->query($sql);
    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
    sendResponse(true, $categories);
}

function addCategory($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    $name = $conn->real_escape_string($input['name']);
    $image = isset($input['image']) ? $conn->real_escape_string($input['image']) : '';
    $sortOrder = isset($input['sort_order']) ? (int)$input['sort_order'] : 0;
    
    $sql = "INSERT INTO categories (name, image, sort_order) VALUES ('$name', '$image', $sortOrder)";
    if ($conn->query($sql)) {
        sendResponse(true, ['id' => $conn->insert_id], '分类添加成功');
    } else {
        sendResponse(false, null, '分类添加失败');
    }
}

function updateCategory($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = (int)$input['id'];
    $name = $conn->real_escape_string($input['name']);
    $image = isset($input['image']) ? $conn->real_escape_string($input['image']) : '';
    $sortOrder = isset($input['sort_order']) ? (int)$input['sort_order'] : 0;
    
    $sql = "UPDATE categories SET name='$name', image='$image', sort_order=$sortOrder WHERE id=$id";
    if ($conn->query($sql)) {
        sendResponse(true, null, '分类更新成功');
    } else {
        sendResponse(false, null, '分类更新失败');
    }
}

function deleteCategory($conn) {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id <= 0) {
        sendResponse(false, null, 'ID无效');
    }
    
    $checkSql = "SELECT COUNT(*) as cnt FROM dishes WHERE category_id = $id";
    $checkResult = $conn->query($checkSql);
    $checkRow = $checkResult->fetch_assoc();
    if ($checkRow['cnt'] > 0) {
        sendResponse(false, null, '该分类下还有菜品，请先删除菜品');
    }
    
    $sql = "DELETE FROM categories WHERE id=$id";
    if ($conn->query($sql)) {
        sendResponse(true, null, '分类删除成功');
    } else {
        sendResponse(false, null, '分类删除失败');
    }
}

function getDishesAdmin($conn) {
    $categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
    $whereClause = $categoryId > 0 ? "WHERE d.category_id = $categoryId" : '';
    
    $sql = "SELECT d.*, c.name as category_name FROM dishes d 
            LEFT JOIN categories c ON d.category_id = c.id 
            $whereClause ORDER BY d.category_id, d.sort_order";
    $result = $conn->query($sql);
    $dishes = [];
    while ($row = $result->fetch_assoc()) {
        $dishes[] = $row;
    }
    sendResponse(true, $dishes);
}

function addDish($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    $categoryId = (int)$input['category_id'];
    $name = $conn->real_escape_string($input['name']);
    $description = isset($input['description']) ? $conn->real_escape_string($input['description']) : '';
    $price = (float)$input['price'];
    $image = isset($input['image']) ? $conn->real_escape_string($input['image']) : '';
    $sortOrder = isset($input['sort_order']) ? (int)$input['sort_order'] : 0;
    
    $sql = "INSERT INTO dishes (category_id, name, description, price, image, sort_order) 
            VALUES ($categoryId, '$name', '$description', $price, '$image', $sortOrder)";
    if ($conn->query($sql)) {
        sendResponse(true, ['id' => $conn->insert_id], '菜品添加成功');
    } else {
        sendResponse(false, null, '菜品添加失败');
    }
}

function updateDish($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    $id = (int)$input['id'];
    $categoryId = (int)$input['category_id'];
    $name = $conn->real_escape_string($input['name']);
    $description = isset($input['description']) ? $conn->real_escape_string($input['description']) : '';
    $price = (float)$input['price'];
    $image = isset($input['image']) ? $conn->real_escape_string($input['image']) : '';
    $status = isset($input['status']) ? (int)$input['status'] : 1;
    $sortOrder = isset($input['sort_order']) ? (int)$input['sort_order'] : 0;
    
    $sql = "UPDATE dishes SET category_id=$categoryId, name='$name', description='$description', 
            price=$price, image='$image', status=$status, sort_order=$sortOrder WHERE id=$id";
    if ($conn->query($sql)) {
        sendResponse(true, null, '菜品更新成功');
    } else {
        sendResponse(false, null, '菜品更新失败');
    }
}

function deleteDish($conn) {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id <= 0) {
        sendResponse(false, null, 'ID无效');
    }
    
    $sql = "DELETE FROM dishes WHERE id=$id";
    if ($conn->query($sql)) {
        sendResponse(true, null, '菜品删除成功');
    } else {
        sendResponse(false, null, '菜品删除失败');
    }
}

function getOrdersAdmin($conn) {
    $status = isset($_GET['status']) ? (int)$_GET['status'] : -1;
    $date = isset($_GET['date']) ? $conn->real_escape_string($_GET['date']) : '';
    
    $whereClauses = [];
    if ($status >= 0) {
        $whereClauses[] = "status = $status";
    }
    if ($date) {
        $whereClauses[] = "DATE(created_at) = '$date'";
    }
    $whereClause = !empty($whereClauses) ? 'WHERE ' . implode(' AND ', $whereClauses) : '';
    
    $sql = "SELECT * FROM orders $whereClause ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    sendResponse(true, $orders);
}

function getOrderDetailAdmin($conn) {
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
        $items[] = $item;
    }
    
    sendResponse(true, ['order' => $order, 'items' => $items]);
}

function updateOrderStatusAdmin($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    $orderId = (int)$input['order_id'];
    $status = (int)$input['status'];
    
    $sql = "UPDATE orders SET status = $status WHERE id = $orderId";
    if ($conn->query($sql)) {
        sendResponse(true, null, '订单状态更新成功');
    } else {
        sendResponse(false, null, '订单状态更新失败');
    }
}

function getStatistics($conn) {
    $today = date('Y-m-d');
    
    $todayOrdersSql = "SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as amount FROM orders WHERE DATE(created_at) = '$today'";
    $todayOrders = $conn->query($todayOrdersSql)->fetch_assoc();
    
    $totalOrdersSql = "SELECT COUNT(*) as count FROM orders";
    $totalOrders = $conn->query($totalOrdersSql)->fetch_assoc();
    
    $totalDishesSql = "SELECT COUNT(*) as count FROM dishes WHERE status = 1";
    $totalDishes = $conn->query($totalDishesSql)->fetch_assoc();
    
    $pendingOrdersSql = "SELECT COUNT(*) as count FROM orders WHERE status = 0";
    $pendingOrders = $conn->query($pendingOrdersSql)->fetch_assoc();
    
    sendResponse(true, [
        'today_orders' => (int)$todayOrders['count'],
        'today_amount' => (float)$todayOrders['amount'],
        'total_orders' => (int)$totalOrders['count'],
        'total_dishes' => (int)$totalDishes['count'],
        'pending_orders' => (int)$pendingOrders['count']
    ]);
}

$conn->close();
