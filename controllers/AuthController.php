<?php
/**
 * AuthController
 * Menangani login, register, dan logout
 */

class AuthController {

    /**
     * Proses Login
     */
    public static function login() {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            setFlash('error', 'Email dan password harus diisi.');
            redirect('/auth/login');
        }

        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            setFlash('error', 'Email atau password salah.');
            redirect('/auth/login');
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nama'] = $user['nama'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        setFlash('success', 'Selamat datang, ' . $user['nama'] . '!');

        if ($user['role'] === 'admin') {
            redirect('/admin/dashboard');
        } else {
            redirect('/');
        }
    }

    /**
     * Proses Register
     */
    public static function register() {
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';
        $jenis_kulit_id = $_POST['jenis_kulit_id'] ?? null;

        // Validasi
        if (empty($nama) || empty($email) || empty($password)) {
            setFlash('error', 'Semua field wajib diisi.');
            redirect('/auth/register');
        }

        if ($password !== $confirm) {
            setFlash('error', 'Konfirmasi password tidak cocok.');
            redirect('/auth/register');
        }

        if (strlen($password) < 6) {
            setFlash('error', 'Password minimal 6 karakter.');
            redirect('/auth/register');
        }

        $db = getDB();

        // Cek email sudah terdaftar
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            setFlash('error', 'Email sudah terdaftar.');
            redirect('/auth/register');
        }

        // Simpan user
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (nama, email, password, role, jenis_kulit_id) VALUES (?, ?, ?, 'user', ?)");
        $stmt->execute([$nama, $email, $hashed, $jenis_kulit_id ?: null]);

        setFlash('success', 'Registrasi berhasil! Silakan login.');
        redirect('/auth/login');
    }

    /**
     * Logout
     */
    public static function logout() {
        session_destroy();
        session_start();
        setFlash('success', 'Anda telah logout.');
        redirect('/auth/login');
    }
}
