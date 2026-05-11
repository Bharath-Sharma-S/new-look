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
        $current = $_SERVER['REQUEST_URI'] ?? '';
        if ($current && !str_contains($current, 'login.php')) {
            $path = parse_url($current, PHP_URL_PATH) ?: '';
            $query = parse_url($current, PHP_URL_QUERY);
            $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
            $relativePath = ltrim(str_starts_with($path, $scriptDir) ? substr($path, strlen($scriptDir)) : basename($path), '/');
            $_SESSION['redirect_after_login'] = $relativePath . ($query ? '?' . $query : '');
        }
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
    $url = $prefix . ltrim($path, '/');
    $file = __DIR__ . '/../' . ltrim($path, '/');

    if (!str_contains($path, '?') && is_file($file)) {
        $url .= '?v=' . filemtime($file);
    }

    return $url;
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

function currency_options(): array
{
    return [
        'INR' => ['label' => 'Indian Rupee', 'rate' => 1],
        'USD' => ['label' => 'US Dollar', 'rate' => 0.012],
        'EUR' => ['label' => 'Euro', 'rate' => 0.011],
        'GBP' => ['label' => 'British Pound', 'rate' => 0.0095],
    ];
}

function normalize_currency(?string $currency): string
{
    $currency = strtoupper(trim((string)$currency));
    return array_key_exists($currency, currency_options()) ? $currency : 'INR';
}

function convert_currency(float $amount, string $currency = 'INR'): float
{
    $currency = normalize_currency($currency);
    return $amount * currency_options()[$currency]['rate'];
}

function money(float $amount, string $currency = 'INR'): string
{
    $currency = normalize_currency($currency);
    return $currency . ' ' . number_format($amount, 2);
}

function ensure_payment_currency_column(): void
{
    global $pdo;
    $stmt = $pdo->prepare("SHOW COLUMNS FROM payments LIKE 'currency'");
    $stmt->execute();

    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE payments ADD currency VARCHAR(3) NOT NULL DEFAULT 'INR' AFTER amount");
    }
}

function refresh_expired_showtimes_for_movie(int $movieId): void
{
    global $pdo;
    if ($movieId <= 0) {
        return;
    }

    $activeStmt = $pdo->prepare('SELECT COUNT(*) FROM showtimes WHERE movie_id = ? AND show_date >= CURDATE()');
    $activeStmt->execute([$movieId]);
    if ((int)$activeStmt->fetchColumn() > 0) {
        return;
    }

    $movieStmt = $pdo->prepare("SELECT status FROM movies WHERE id = ?");
    $movieStmt->execute([$movieId]);
    $movie = $movieStmt->fetch();
    if (!$movie || ($movie['status'] ?? '') !== 'Now Showing') {
        return;
    }

    $expiredStmt = $pdo->prepare('SELECT COUNT(*) FROM showtimes WHERE movie_id = ?');
    $expiredStmt->execute([$movieId]);
    if ((int)$expiredStmt->fetchColumn() === 0) {
        return;
    }

    $updateStmt = $pdo->prepare(
        'UPDATE showtimes
         SET show_date = DATE_ADD(CURDATE(), INTERVAL MOD(id, 2) DAY)
         WHERE movie_id = ? AND show_date < CURDATE()'
    );
    $updateStmt->execute([$movieId]);
}

function log_activity(string $action, ?int $adminId = null, ?int $userId = null): void
{
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO activity_logs (admin_id, user_id, action, ip_address) VALUES (?, ?, ?, ?)');
    $stmt->execute([$adminId, $userId, $action, $_SERVER['REMOTE_ADDR'] ?? 'local']);
}
