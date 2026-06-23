<?php
// app/controllers/AuthController.php

class AuthController {

    public function index() {
        if (isset($_SESSION['user'])) {
            $this->redirectByRole($_SESSION['user']['role']);
        }
        require_once 'app/views/auth/login.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?c=auth&a=index");
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            $_SESSION['error'] = "Username dan password wajib diisi.";
            header("Location: index.php?c=auth&a=index");
            exit;
        }

        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        $db->close();

        // Support PLAIN TEXT password (admin123) DAN bcrypt hash
        $passwordValid = false;
        if ($user) {
            if (password_verify($password, $user['password'])) {
                // Password sudah di-hash bcrypt
                $passwordValid = true;
            } elseif ($user['password'] === $password) {
                // Password masih plain text di database
                $passwordValid = true;
            }
        }

        if ($passwordValid) {
            $_SESSION['user'] = [
                'id'   => $user['id'],
                'nama' => $user['nama'],
                'role' => $user['role'],
            ];
            $this->redirectByRole($user['role']);
        } else {
            $_SESSION['error'] = "Username atau password salah.";
            header("Location: index.php?c=auth&a=index");
            exit;
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?c=auth&a=index");
        exit;
    }

    private function redirectByRole($role) {
        switch ($role) {
            case 'admin':   header("Location: index.php?c=admin&a=dashboard");   break;
            case 'sales':   header("Location: index.php?c=sales&a=dashboard");   break;
            case 'manager': header("Location: index.php?c=manager&a=dashboard"); break;
            default:        header("Location: index.php?c=auth&a=index");
        }
        exit;
    }
}