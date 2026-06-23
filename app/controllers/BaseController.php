<?php
// app/controllers/BaseController.php

class BaseController {

    protected function requireLogin() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?c=auth&a=index");
            exit;
        }
    }

    protected function requireRole(...$roles) {
        $this->requireLogin();
        if (!in_array($_SESSION['user']['role'], $roles)) {
            die('<div style="text-align:center;margin-top:50px;font-family:sans-serif;">
                <h2>403 - Akses Ditolak</h2>
                <p>Anda tidak memiliki izin untuk mengakses halaman ini.</p>
                <a href="index.php">Kembali</a></div>');
        }
    }

    protected function view($file, $data = []) {
        extract($data);
        require_once "app/views/$file.php";
    }
}
