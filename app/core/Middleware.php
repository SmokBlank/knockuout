<?php
// Middleware para verificar autenticación
function authMiddleware() {
    if (!Session::has('user_id')) {
        Session::setFlash('error', 'Debes iniciar sesión para acceder a esta página');
        header('Location: ' . BASE_URL . '/login');
        exit();
    }
}

// Middleware para verificar rol de admin
function adminMiddleware() {
    authMiddleware();
    if (Session::get('user_role') !== 'admin') {
        Session::setFlash('error', 'No tienes permisos de administrador');
        header('Location: ' . BASE_URL . '/login');
        exit();
    }
}

// Middleware para verificar rol de teacher
function teacherMiddleware() {
    authMiddleware();
    if (Session::get('user_role') !== 'teacher') {
        Session::setFlash('error', 'No tienes permisos de maestro');
        header('Location: ' . BASE_URL . '/login');
        exit();
    }
}

// Middleware para verificar rol de student
function studentMiddleware() {
    authMiddleware();
    if (Session::get('user_role') !== 'student') {
        Session::setFlash('error', 'No tienes permisos de estudiante');
        header('Location: ' . BASE_URL . '/login');
        exit();
    }
}

// Middleware para usuarios no autenticados (para login/register)
function guestMiddleware() {
    if (Session::has('user_id')) {
        $role = Session::get('user_role');
        header('Location: ' . BASE_URL . '/' . $role . '/dashboard');
        exit();
    }
}
?>