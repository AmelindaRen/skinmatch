<?php
/**
 * SkinMatch - Entry Point
 * SPK Pemilihan Produk Skincare
 * Hybrid AHP, SAW & TOPSIS
 */

session_start();

// Load konfigurasi & helper
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/Router.php';

$router = new Router();

// ============================================================
// PUBLIC ROUTES
// ============================================================
$router->get('/', function() {
    if (isLoggedIn()) {
        if (isAdmin()) {
            redirect('/admin/dashboard');
        }
        include __DIR__ . '/views/user/home.php';
    } else {
        include __DIR__ . '/views/home/landing.php';
    }
});

// AUTH
$router->get('/auth/login', function() {
    include __DIR__ . '/views/auth/login.php';
});

$router->post('/auth/login', function() {
    require_once __DIR__ . '/controllers/AuthController.php';
    AuthController::login();
});

$router->get('/auth/register', function() {
    include __DIR__ . '/views/auth/register.php';
});

$router->post('/auth/register', function() {
    require_once __DIR__ . '/controllers/AuthController.php';
    AuthController::register();
});

$router->get('/auth/logout', function() {
    require_once __DIR__ . '/controllers/AuthController.php';
    AuthController::logout();
});

// ============================================================
// USER ROUTES
// ============================================================
$router->get('/recommend', function() {
    requireLogin();
    include __DIR__ . '/views/user/home.php';
});

$router->post('/recommend/process', function() {
    requireLogin();
    require_once __DIR__ . '/controllers/RecommendController.php';
    RecommendController::process();
});

$router->get('/recommend/result/{id}', function($id) {
    requireLogin();
    require_once __DIR__ . '/controllers/RecommendController.php';
    RecommendController::result($id);
});

$router->get('/recommend/result-group/{groupId}', function($groupId) {
    requireLogin();
    require_once __DIR__ . '/controllers/RecommendController.php';
    RecommendController::resultGroup($groupId);
});

$router->get('/history', function() {
    requireLogin();
    require_once __DIR__ . '/controllers/HistoryController.php';
    HistoryController::index();
});

// ============================================================
// ADMIN ROUTES
// ============================================================

// Dashboard
$router->get('/admin/dashboard', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/AdminController.php';
    AdminController::dashboard();
});

// --- Brands ---
$router->get('/admin/brands', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/BrandController.php';
    BrandController::index();
});

$router->get('/admin/brands/create', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/BrandController.php';
    BrandController::create();
});

$router->post('/admin/brands/store', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/BrandController.php';
    BrandController::store();
});

$router->get('/admin/brands/edit/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/BrandController.php';
    BrandController::edit($id);
});

$router->post('/admin/brands/update/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/BrandController.php';
    BrandController::update($id);
});

$router->post('/admin/brands/delete/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/BrandController.php';
    BrandController::delete($id);
});

// --- Produk ---
$router->get('/admin/products', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/ProductController.php';
    ProductController::index();
});

$router->get('/admin/products/create', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/ProductController.php';
    ProductController::create();
});

$router->post('/admin/products/store', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/ProductController.php';
    ProductController::store();
});

$router->get('/admin/products/edit/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/ProductController.php';
    ProductController::edit($id);
});

$router->post('/admin/products/update/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/ProductController.php';
    ProductController::update($id);
});

$router->post('/admin/products/delete/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/ProductController.php';
    ProductController::delete($id);
});

// --- Bahan Aktif ---
$router->get('/admin/ingredients', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/IngredientController.php';
    IngredientController::index();
});

$router->get('/admin/ingredients/create', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/IngredientController.php';
    IngredientController::create();
});

$router->post('/admin/ingredients/store', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/IngredientController.php';
    IngredientController::store();
});

$router->get('/admin/ingredients/edit/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/IngredientController.php';
    IngredientController::edit($id);
});

$router->post('/admin/ingredients/update/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/IngredientController.php';
    IngredientController::update($id);
});

$router->post('/admin/ingredients/delete/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/IngredientController.php';
    IngredientController::delete($id);
});

// --- AHP ---
$router->get('/admin/ahp', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/AhpController.php';
    AhpController::index();
});

$router->get('/admin/ahp/matrix/{goalId}', function($goalId) {
    requireAdmin();
    require_once __DIR__ . '/controllers/AhpController.php';
    AhpController::matrix($goalId);
});

$router->post('/admin/ahp/calculate/{goalId}', function($goalId) {
    requireAdmin();
    require_once __DIR__ . '/controllers/AhpController.php';
    AhpController::calculate($goalId);
});

// --- API: Ambil produk berdasarkan kategori (untuk dropdown dinamis) ---
$router->get('/api/products', function() {
    requireLogin();
    require_once __DIR__ . '/controllers/ApiController.php';
    ApiController::getProducts();
});

// --- Kontraindikasi ---
$router->get('/admin/warnings', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/WarningController.php';
    WarningController::index();
});

$router->get('/admin/warnings/create', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/WarningController.php';
    WarningController::create();
});

$router->post('/admin/warnings/store', function() {
    requireAdmin();
    require_once __DIR__ . '/controllers/WarningController.php';
    WarningController::store();
});

$router->get('/admin/warnings/edit/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/WarningController.php';
    WarningController::edit($id);
});

$router->post('/admin/warnings/update/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/WarningController.php';
    WarningController::update($id);
});

$router->post('/admin/warnings/delete/{id}', function($id) {
    requireAdmin();
    require_once __DIR__ . '/controllers/WarningController.php';
    WarningController::delete($id);
});

// Jalankan router
$router->dispatch();
