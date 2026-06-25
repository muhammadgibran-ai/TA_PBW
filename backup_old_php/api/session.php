<?php
require_once __DIR__ . '/../auth.php';

header('Content-Type: application/json; charset=utf-8');

$user = current_user();

if (!$user) {
    echo json_encode([
        'ok' => true,
        'authenticated' => false,
        'user' => null,
    ]);
    exit;
}

echo json_encode([
    'ok' => true,
    'authenticated' => true,
    'user' => [
        'nama_lengkap' => $user['nama_lengkap'] ?? '',
        'username' => $user['username'] ?? '',
        'email' => $user['email'] ?? '',
        'role' => $user['role'] ?? '',
        'dashboard_url' => ($user['role'] ?? '') === 'admin' ? 'dashboard.php' : 'customer-dashboard.php',
    ],
], JSON_UNESCAPED_UNICODE);
