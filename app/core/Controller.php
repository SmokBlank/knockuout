<?php
class Controller {
    protected function view($view, $data = []) {
        extract($data);
        require_once APP . '/views/' . $view . '.php';
    }
    
    protected function model($model) {
        require_once APP . '/models/' . $model . '.php';
        return new $model();
    }
    
    protected function redirect($url) {
        header('Location: ' . BASE_URL . $url);
        exit();
    }
    
    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    protected function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
    
    protected function isTeacher() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'teacher';
    }
    
    protected function isStudent() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'student';
    }
}
?>