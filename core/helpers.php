<?php
/**
 * Helper Functions
 * Fungsi-fungsi utilitas yang digunakan di seluruh aplikasi
 */

// Redirect ke URL tertentu
function redirect($path) {
    header("Location: " . BASE_URL . $path);
    exit;
}

// Escape output HTML untuk mencegah XSS
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Cek apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Cek apakah user adalah admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Ambil data user dari session
function currentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'nama' => $_SESSION['user_nama'],
        'email' => $_SESSION['user_email'],
        'role' => $_SESSION['role']
    ];
}

// Require login — redirect jika belum login
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['flash_error'] = 'Silakan login terlebih dahulu.';
        redirect('/auth/login');
    }
}

// Require admin — redirect jika bukan admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        $_SESSION['flash_error'] = 'Anda tidak memiliki akses ke halaman ini.';
        redirect('/');
    }
}

// Set flash message
function setFlash($type, $message) {
    $_SESSION['flash_' . $type] = $message;
}

// Get & clear flash message
function getFlash($type) {
    $key = 'flash_' . $type;
    if (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}

// Format angka desimal
function formatDecimal($number, $decimals = 4) {
    return number_format((float)$number, $decimals, '.', '');
}

// Active nav class
function isActive($path) {
    $current = $_SERVER['REQUEST_URI'] ?? '';
    $basePath = BASE_URL . $path;
    return strpos($current, $basePath) === 0 ? 'active' : '';
}
