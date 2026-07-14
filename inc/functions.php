<?php
function base_url($path = '')
{
    $protocol = 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $base = "$protocol://$host/the_graduates";
    return $base . '/' . ltrim($path, '/');
}

function assets_url($path = '')
{
    return base_url('public/assets/' . ltrim($path, '/'));
}

function redirect($url)
{
    if (!str_starts_with($url, 'http')) {
        $url = base_url($url);
    }
    header("Location: $url");
    exit;
}

function back()
{
    $referer = $_SERVER['HTTP_REFERER'] ?? base_url();
    redirect($referer);
}

function profile_image_url($path, $seed = '')
{
    if (!$path || $path === 'default.jpg' || $path === 'profile_img.jpg') {
        $seed = $seed ?: 'default';
        return 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($seed);
    }
    return base_url('uploads/' . $path);
}

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function redirect_if_not_logged_in()
{
    if (!is_logged_in()) {
        $_SESSION['_flash']['error'] = 'Please log in first';
        redirect('/login.php');
    }
}

function current_user_id()
{
    return $_SESSION['user_id'] ?? null;
}

function current_user_role()
{
    return $_SESSION['user_role'] ?? null;
}

function set_flash($key, $value)
{
    $_SESSION['_flash'][$key] = $value;
}

function get_flash($key)
{
    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

function has_flash($key)
{
    return isset($_SESSION['_flash'][$key]);
}

function escape($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function db_query($sql, $params = [])
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function db_fetch($sql, $params = [])
{
    return db_query($sql, $params)->fetch();
}

function db_fetch_all($sql, $params = [])
{
    return db_query($sql, $params)->fetchAll();
}

function db_insert($table, $data)
{
    global $pdo;
    $columns = implode(', ', array_keys($data));
    $placeholders = ':' . implode(', :', array_keys($data));
    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
    db_query($sql, $data);
    return (int) $pdo->lastInsertId();
}

function db_update($table, $data, $where, $where_params = [])
{
    $sets = implode(', ', array_map(function ($col) {
        return "$col = :$col";
    }, array_keys($data)));
    $sql = "UPDATE $table SET $sets WHERE $where";
    $stmt = db_query($sql, array_merge($data, $where_params));
    return $stmt->rowCount();
}

function db_delete($table, $where, $params = [])
{
    $sql = "DELETE FROM $table WHERE $where";
    $stmt = db_query($sql, $params);
    return $stmt->rowCount();
}

function upload_file($file, $directory = 'posts')
{
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'avi'];
    if (!in_array($ext, $allowed)) return null;

    $filename = uniqid() . '_' . time() . '.' . $ext;
    $upload_dir = __DIR__ . '/../uploads/' . $directory;
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    if (move_uploaded_file($file['tmp_name'], $upload_dir . '/' . $filename)) {
        return $directory . '/' . $filename;
    }
    return null;
}

function json_response($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function call_paystack($endpoint, $data = [])
{
    $url = 'https://api.paystack.co' . $endpoint;
    $secret_key = 'sk_test_8c2c49fae8e5b3c3e22bb8c4557f95e304522bd9';
    $headers = [
        "Authorization: Bearer $secret_key",
        'Content-Type: application/json',
        'Cache-Control: no-cache',
    ];
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => $data ? 'POST' : 'GET',
        CURLOPT_POSTFIELDS => $data ? json_encode($data) : null,
        CURLOPT_HTTPHEADER => $headers,
    ]);
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    if ($error) return null;
    return json_decode($response, true);
}

define('ROLES', [
    'super_admin' => 'Super Admin',
    'admin' => 'Admin',
    'executive' => 'Executive',
    'graduate' => 'Graduate',
    'general' => 'General',
]);
