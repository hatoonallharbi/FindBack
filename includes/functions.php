<?php
function sanitize_input($data)
{
    return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
}

function app_root()
{
    static $base;
    if ($base !== null) {
        return $base;
    }

    $doc = isset($_SERVER['DOCUMENT_ROOT'])
        ? rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/')
        : '';
    $project = str_replace('\\', '/', realpath(__DIR__ . '/..'));

    if ($doc && strpos($project, $doc) === 0) {
        $relative = trim(substr($project, strlen($doc)), '/');
        $base = '/' . ($relative ? $relative . '/' : '');
    } else {
        $base = '/';
    }

    return $base;
}

function asset($path = '')
{
    return app_root() . ltrim($path, '/');
}

function redirect($path)
{
    $target = preg_match('/^https?:/i', $path) ? $path : asset($path);
    header("Location: {$target}");
    exit;
}

function is_logged_in()
{
    return !empty($_SESSION['user_id']);
}

function is_admin()
{
    return !empty($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_login()
{
    if (!is_logged_in()) {
        redirect('auth/login.php');
    }
}

function require_admin()
{
    require_login();
    if (!is_admin()) {
        redirect('user/dashboard.php');
    }
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

function log_activity($conn, $action, $details = '')
{
    if (!isset($_SESSION['user_id'])) {
        return;
    }

    $stmt = $conn->prepare("INSERT INTO activity_log (user_id, action_type, action_details, ip_address) VALUES (?, ?, ?, ?)");
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';
    $details = $details ?: null;
    $stmt->bind_param('isss', $_SESSION['user_id'], $action, $details, $ip);
    $stmt->execute();
    $stmt->close();
}

function store_report_image($file)
{
    if (!$file || !isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png'
    ];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset($allowed[$mime]) || $file['size'] > 5_000_000) {
        return null;
    }

    $folder = realpath(__DIR__ . '/..') . '/uploads/items';
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $name = uniqid('item_', true) . '.' . $allowed[$mime];
    $target = $folder . '/' . $name;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return null;
    }

    return 'uploads/items/' . $name;
}

function delete_report_image($relativePath)
{
    if (!$relativePath) {
        return;
    }

    $fullPath = realpath(__DIR__ . '/..') . '/' . ltrim($relativePath, '/');
    if (is_file($fullPath)) {
        unlink($fullPath);
    }
}

function icon_svg($name, $class = '')
{
    static $cache = [];
    if (!isset($cache[$name])) {
        $path = realpath(__DIR__ . '/../assets/icons/' . $name . '.svg');
        $cache[$name] = ($path && is_file($path)) ? trim(file_get_contents($path)) : '';
    }

    if (!$cache[$name]) {
        return '';
    }

    $classes = trim('icon ' . $class);
    $classAttr = htmlspecialchars($classes, ENT_QUOTES, 'UTF-8');

    return '<span class="' . $classAttr . '" aria-hidden="true">' . $cache[$name] . '</span>';
}
?>

