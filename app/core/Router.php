<?php
class Router {
    private $routes = [];
    
    public function add($method, $path, $controllerAction, $middleware = null) {
        $this->routes[$method][$path] = [
            'controller' => $controllerAction,
            'middleware' => $middleware
        ];
    }
    
    public function get($path, $controllerAction, $middleware = null) {
        $this->add('GET', $path, $controllerAction, $middleware);
    }
    
    public function post($path, $controllerAction, $middleware = null) {
        $this->add('POST', $path, $controllerAction, $middleware);
    }
    
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = $this->getCurrentPath();
        
        // Debug: ver qué ruta se está solicitando
        error_log("Método: $method, Ruta: $path");
        
        // Primero buscar coincidencia exacta
        if (isset($this->routes[$method][$path])) {
            $this->callController($this->routes[$method][$path], []);
            return;
        }
        
        // Buscar coincidencia con parámetros
        foreach ($this->routes[$method] as $route => $config) {
            $pattern = $this->convertRouteToPattern($route);
            if (preg_match($pattern, $path, $matches)) {
                $params = $this->extractParams($route, $matches);
                $this->callController($config, $params);
                return;
            }
        }
        
        // Si no encuentra ruta
        $this->handleNotFound();
    }
    
    private function getCurrentPath() {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remover BASE_URL si está definida
        if (defined('BASE_URL')) {
            $path = str_replace(BASE_URL, '', $path);
        }
        
        // Remover public si está en la ruta
        $path = str_replace('/public', '', $path);
        
        $path = trim($path, '/');
        
        return $path === '' ? 'home' : $path;
    }
    
    private function convertRouteToPattern($route) {
        // Convertir {id} a ([^/]+)
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $route);
        return '#^' . $pattern . '$#';
    }
    
    private function extractParams($route, $matches) {
        preg_match_all('/\{([a-zA-Z_]+)\}/', $route, $paramNames);
        $params = [];
        
        foreach ($paramNames[1] as $index => $name) {
            if (isset($matches[$index + 1])) {
                $params[$name] = $matches[$index + 1];
            }
        }
        
        return $params;
    }
    
    private function callController($config, $params) {
        // Ejecutar middleware si existe
        if (isset($config['middleware']) && is_callable($config['middleware'])) {
            call_user_func($config['middleware']);
        }
        
        list($controller, $action) = explode('@', $config['controller']);
        
        $controllerFile = APP . '/controllers/' . $controller . '.php';
        
        if (!file_exists($controllerFile)) {
            error_log("Controlador no encontrado: " . $controllerFile);
            $this->handleNotFound();
            return;
        }
        
        require_once $controllerFile;
        
        if (!class_exists($controller)) {
            error_log("Clase no encontrada: " . $controller);
            $this->handleNotFound();
            return;
        }
        
        $controllerInstance = new $controller();
        
        if (!method_exists($controllerInstance, $action)) {
            error_log("Método no encontrado: " . $action . " en " . $controller);
            $this->handleNotFound();
            return;
        }
        
        try {
            // Pasar parámetros al método
            call_user_func_array([$controllerInstance, $action], $params);
        } catch (Exception $e) {
            error_log("Error en controlador: " . $e->getMessage());
            $this->handleServerError();
        }
    }
    
    private function handleNotFound() {
        http_response_code(404);
        
        // Verificar si es una petición API
        if (strpos($_SERVER['REQUEST_URI'], '/api/') === 0) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Endpoint no encontrado']);
            return;
        }
        
        // Mostrar página 404
        if (file_exists(APP . '/views/errors/404.php')) {
            include APP . '/views/errors/404.php';
        } else {
            echo "Página no encontrada - 404";
        }
    }
    
    private function handleServerError() {
        http_response_code(500);
        
        // Verificar si es una petición API
        if (strpos($_SERVER['REQUEST_URI'], '/api/') === 0) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Error interno del servidor']);
            return;
        }
        
        // Mostrar página 500
        if (file_exists(APP . '/views/errors/500.php')) {
            include APP . '/views/errors/500.php';
        } else {
            echo "Error interno del servidor - 500";
        }
    }
    
    // Método para debug: mostrar todas las rutas registradas
    public function debugRoutes() {
        echo "<h3>Rutas Registradas:</h3>";
        foreach ($this->routes as $method => $routes) {
            echo "<strong>$method:</strong><br>";
            foreach ($routes as $path => $config) {
                echo "&nbsp;&nbsp;$path => {$config['controller']}<br>";
            }
            echo "<br>";
        }
    }
}
?>