<?php
require_once __DIR__ . '/../config/database.php';

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function is_admin_logged_in(): bool
{
    return isset($_SESSION['admin_id']);
}

function require_user(): void
{
    if (!is_logged_in()) {
        $_SESSION['toast'] = ['type' => 'error', 'message' => 'Please login to continue.'];
        redirect('login.php');
    }
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        redirect('login.php');
    }
}

function current_user(): ?array
{
    global $pdo;
    if (!is_logged_in()) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}

function current_admin(): ?array
{
    global $pdo;
    if (!is_admin_logged_in()) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE id = ?');
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->fetch() ?: null;
}

function media_url(?string $path): string
{
    $path = trim((string)$path);
    if ($path === '') {
        $path = 'assets/img/poster-placeholder.svg';
    }
    if (preg_match('#^https?://#', $path)) {
        return $path;
    }
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $prefix = str_contains($script, '/admin/') ? '../' : '';
    return $prefix . ltrim($path, '/');
}

function ensure_profile_photo_columns(): void
{
    global $pdo;
    foreach (['users', 'admins'] as $table) {
        $stmt = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE 'profile_photo'");
        $stmt->execute();
        if (!$stmt->fetch()) {
            $pdo->exec("ALTER TABLE `$table` ADD profile_photo VARCHAR(255) NULL AFTER password");
        }
    }
}

function flash(?string $type = null, ?string $message = null): ?array
{
    if ($type && $message) {
        $_SESSION['toast'] = ['type' => $type, 'message' => $message];
        return null;
    }
    $toast = $_SESSION['toast'] ?? null;
    unset($_SESSION['toast']);
    return $toast;
}

function upload_image(string $field, string $folder): ?string
{
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        return null;
    }
    $name = uniqid($field . '_', true) . '.' . $ext;
    $target = __DIR__ . '/../uploads/' . $folder . '/' . $name;
    move_uploaded_file($_FILES[$field]['tmp_name'], $target);
    return 'uploads/' . $folder . '/' . $name;
}

function money(float $amount): string
{
    return '$' . number_format($amount, 2);
}

function log_activity(string $action, ?int $adminId = null, ?int $userId = null): void
{
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO activity_logs (admin_id, user_id, action, ip_address) VALUES (?, ?, ?, ?)');
    $stmt->execute([$adminId, $userId, $action, $_SERVER['REMOTE_ADDR'] ?? 'local']);
}
