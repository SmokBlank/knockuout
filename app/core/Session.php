<?php
class Session {
    
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            // Configuración de sesión segura
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            
            if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
                ini_set('session.cookie_secure', 1);
            }
            
            session_start();
        }
    }
    
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }
    
    public static function get($key, $default = null) {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
    }
    
    public static function has($key) {
        return isset($_SESSION[$key]);
    }
    
    public static function remove($key) {
        if (self::has($key)) {
            unset($_SESSION[$key]);
        }
    }
    
    public static function destroy() {
        session_destroy();
        $_SESSION = [];
    }
    
    public static function setFlash($key, $message) {
        self::set('flash_' . $key, $message);
    }
    
    public static function getFlash($key) {
        $message = self::get('flash_' . $key);
        self::remove('flash_' . $key);
        return $message;
    }
    
    public static function hasFlash($key) {
        return self::has('flash_' . $key);
    }
    
    public static function regenerate() {
        session_regenerate_id(true);
    }
    
    public static function isLoggedIn() {
        return self::has('user_id');
    }
    
    public static function getUserRole() {
        return self::get('user_role');
    }
    
    public static function getUserId() {
        return self::get('user_id');
    }
}
?>