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
    case 'getUserInfo':
        getUserInfo($conn);
        break;
    case 'getCoupons':
        getCoupons($conn);
        break;
    case 'exchangeCoupon':
        exchangeCoupon($conn);
        break;
    case 'getUserCoupons':
        getUserCoupons($conn);
        break;
    case 'loginUser':
        loginUser($conn);
        break;
    case 'registerUser':
        registerUser($conn);
        break;
    case 'signIn':
        signIn($conn);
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
    
    $discount = isset($input['coupon_discount']) ? (float)$input['coupon_discount'] : 0;
    $couponId = isset($input['coupon_id']) ? (int)$input['coupon_id'] : 0;
    $totalAmount = $totalAmount - $discount;
    if ($totalAmount < 0) $totalAmount = 0;
    
    $orderType = isset($input['order_type']) ? (int)$input['order_type'] : 0;
    $remark = isset($input['remark']) ? $conn->real_escape_string($input['remark']) : '';
    
    $sql = "INSERT INTO orders (order_no, total_amount, total_quantity, order_type, remark)
            VALUES ('$orderNo', $totalAmount, $totalQuantity, $orderType, '$remark')";
    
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
        
        if ($couponId > 0) {
            $conn->query("UPDATE user_coupons SET status = 1, order_id = $orderId WHERE id = $couponId");
        }
        
        $pointsEarned = (int)$totalAmount;
        $conn->query("UPDATE users SET points = points + $pointsEarned WHERE id = 1");
        
        sendResponse(true, ['order_id' => $orderId, 'order_no' => $orderNo, 'points_earned' => $pointsEarned], '订单创建成功');
    } else {
        sendResponse(false, null, '订单创建失败: ' . $conn->error);
    }
}

function getOrders($conn) {
    $sql = "SELECT * FROM orders ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $orders = [];
    
    while ($row = $result->fetch_assoc()) {
        $orders[] = [
            'id' => (int)$row['id'],
            'order_no' => $row['order_no'],
            'total_amount' => $row['total_amount'],
            'total_quantity' => (int)$row['total_quantity'],
            'order_type' => (int)$row['order_type'],
            'status' => (int)$row['status'],
            'created_at' => $row['created_at']
        ];
    }
    
    sendResponse(true, $orders);
}

function getUserInfo($conn) {
    $userId = 1;
    $sql = "SELECT id, username, phone, points FROM users WHERE id = $userId";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
    
    if ($user) {
        $couponCount = $conn->query("SELECT COUNT(*) as cnt FROM user_coupons WHERE user_id = $userId AND status = 0")->fetch_assoc();
        $user['coupon_count'] = (int)$couponCount['cnt'];
    }
    
    sendResponse(true, $user);
}

function getCoupons($conn) {
    $sql = "SELECT * FROM coupons WHERE status = 1 ORDER BY points_required";
    $result = $conn->query($sql);
    $coupons = [];
    
    while ($row = $result->fetch_assoc()) {
        $coupons[] = $row;
    }
    
    sendResponse(true, $coupons);
}

function exchangeCoupon($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    $couponId = isset($input['coupon_id']) ? (int)$input['coupon_id'] : 0;
    $userId = 1;
    
    if ($couponId <= 0) {
        sendResponse(false, null, '优惠券ID无效');
    }
    
    $couponSql = "SELECT * FROM coupons WHERE id = $couponId AND status = 1";
    $couponResult = $conn->query($couponSql);
    if ($couponResult->num_rows === 0) {
        sendResponse(false, null, '优惠券不存在');
    }
    $coupon = $couponResult->fetch_assoc();
    
    $userSql = "SELECT points FROM users WHERE id = $userId";
    $userResult = $conn->query($userSql);
    $user = $userResult->fetch_assoc();
    
    if ($user['points'] < $coupon['points_required']) {
        sendResponse(false, null, '积分不足');
    }
    
    $conn->query("UPDATE users SET points = points - {$coupon['points_required']} WHERE id = $userId");
    
    $expiredAt = date('Y-m-d H:i:s', strtotime('+30 days'));
    $insertSql = "INSERT INTO user_coupons (user_id, coupon_id, expired_at) VALUES ($userId, $couponId, '$expiredAt')";
    
    if ($conn->query($insertSql)) {
        $newPoints = $user['points'] - $coupon['points_required'];
        sendResponse(true, ['remaining_points' => $newPoints], '兑换成功');
    } else {
        sendResponse(false, null, '兑换失败');
    }
}

function getUserCoupons($conn) {
    $userId = 1;
    $status = isset($_GET['status']) ? (int)$_GET['status'] : -1;
    
    $whereClause = "uc.user_id = $userId";
    if ($status >= 0) {
        $whereClause .= " AND uc.status = $status";
    }
    
    $sql = "SELECT uc.id, uc.status, uc.expired_at, uc.created_at, 
            c.name, c.amount, c.points_required
            FROM user_coupons uc
            LEFT JOIN coupons c ON uc.coupon_id = c.id
            WHERE $whereClause
            ORDER BY uc.created_at DESC";
    
    $result = $conn->query($sql);
    $coupons = [];
    
    while ($row = $result->fetch_assoc()) {
        $coupons[] = $row;
    }
    
    sendResponse(true, $coupons);
}

function loginUser($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    $phone = isset($input['phone']) ? $conn->real_escape_string($input['phone']) : '';
    $password = isset($input['password']) ? $input['password'] : '';
    
    if (!$phone || !$password) {
        sendResponse(false, null, '请输入手机号和密码');
    }
    
    $sql = "SELECT * FROM users WHERE phone = '$phone'";
    $result = $conn->query($sql);
    
    if ($result->num_rows === 0) {
        sendResponse(false, null, '用户不存在');
    }
    
    $user = $result->fetch_assoc();
    
    if (md5($password) !== $user['password_hash']) {
        sendResponse(false, null, '密码错误');
    }
    
    if ($user['status'] == 0) {
        sendResponse(false, null, '账号已被禁用');
    }
    
    unset($user['password_hash']);
    sendResponse(true, $user, '登录成功');
}

function registerUser($conn) {
    $input = json_decode(file_get_contents('php://input'), true);
    $username = isset($input['username']) ? $conn->real_escape_string($input['username']) : '';
    $phone = isset($input['phone']) ? $conn->real_escape_string($input['phone']) : '';
    $password = isset($input['password']) ? $input['password'] : '';
    
    if (!$phone || !$password) {
        sendResponse(false, null, '请输入手机号和密码');
    }
    
    $checkSql = "SELECT id FROM users WHERE phone = '$phone'";
    $checkResult = $conn->query($checkSql);
    if ($checkResult->num_rows > 0) {
        sendResponse(false, null, '手机号已被注册');
    }
    
    $passwordHash = md5($password);
    $username = $username ?: '用户' . substr($phone, -4);
    
    $insertSql = "INSERT INTO users (username, phone, password_hash, points) VALUES ('$username', '$phone', '$passwordHash', 0)";
    
    if ($conn->query($insertSql)) {
        $userId = $conn->insert_id;
        sendResponse(true, ['id' => $userId, 'username' => $username, 'phone' => $phone, 'points' => 0], '注册成功');
    } else {
        sendResponse(false, null, '注册失败');
    }
}

function signIn($conn) {
    $userId = 1;
    $today = date('Y-m-d');
    
    $sql = "SELECT last_signin_date, points FROM users WHERE id = $userId";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
    
    if ($user['last_signin_date'] === $today) {
        sendResponse(false, null, '今日已签到');
    }
    
    $newPoints = $user['points'] + 5;
    $updateSql = "UPDATE users SET points = $newPoints, last_signin_date = '$today' WHERE id = $userId";
    
    if ($conn->query($updateSql)) {
        sendResponse(true, ['points' => $newPoints, 'points_added' => 5], '签到成功，获得5积分');
    } else {
        sendResponse(false, null, '签到失败');
    }
}

$conn->close();
