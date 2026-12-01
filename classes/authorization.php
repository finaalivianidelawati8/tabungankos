
<?php

class Authorization {

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function isAdmin() {
        return isset($_SESSION['role']) &&
               $_SESSION['role'] === 'admin';
    }

    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header("Location: login.php");
            exit;
        }
    }

    public function requireAdmin() {
        $this->requireLogin();

        if (!$this->isAdmin()) {
            header("Location: index.php");
            exit;
        }
    }

}
