<?php
declare(strict_types=1);

function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = ''): string { return rtrim((string)BASE_URL, '/') . '/' . ltrim($path, '/'); }
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('login'); }
function require_role(string ...$roles): void
{
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403);
        render('errors/403', ['title' => 'Akses ditolak']);
        exit;
    }
}
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        render('errors/message', ['title' => 'Sesi formulir kedaluwarsa', 'message' => 'Muat ulang halaman lalu coba kembali.']);
        exit;
    }
}
function flash(string $type, string $message): void { $_SESSION['_flash'] = compact('type', 'message'); }
function pull_flash(): ?array { $flash = $_SESSION['_flash'] ?? null; unset($_SESSION['_flash']); return $flash; }
function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $viewFile = dirname(__DIR__, 2) . '/resources/views/' . $view . '.php';
    if (!is_file($viewFile)) { http_response_code(500); echo 'Halaman tidak ditemukan.'; return; }
    require dirname(__DIR__, 2) . '/resources/views/layouts/main.php';
}
function status_class(string $status): string
{
    return match ($status) { 'Baru' => 'status-new', 'Diproses' => 'status-progress', 'Selesai' => 'status-done', default => 'status-new' };
}
function role_label(string $role): string { return ucfirst($role); }
function dashboard_path(string $role): string { return match ($role) { 'admin' => 'admin', 'petugas' => 'petugas', default => 'pelapor' }; }
