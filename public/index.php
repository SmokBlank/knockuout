<?php
// Configuración de CORS para desarrollo
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../app/config/config.php';

// Autoload para modelos y controladores
spl_autoload_register(function ($class) {
    // Buscar en modelos
    $modelFile = APP . '/models/' . $class . '.php';
    if (file_exists($modelFile)) {
        require_once $modelFile;
        return;
    }
    
    // Buscar en controladores
    $controllerFile = APP . '/controllers/' . $class . '.php';
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        return;
    }
    
    // Buscar en core
    $coreFile = APP . '/core/' . $class . '.php';
    if (file_exists($coreFile)) {
        require_once $coreFile;
        return;
    }
});

// Verificar que el Router existe
if (!class_exists('Router')) {
    die('Error: Router class not found. Check core/Router.php');
}

$router = new Router();

// ================= RUTAS PÚBLICAS =================
$router->get('', 'PublicController@home');
$router->get('home', 'PublicController@home');
$router->get('about', 'PublicController@about');
$router->get('disciplines', 'PublicController@disciplines');
$router->get('teachers', 'PublicController@teachers');
$router->get('contact', 'PublicController@contact');

// ================= RUTAS DE AUTENTICACIÓN =================
$router->get('login', 'AuthController@login', 'guestMiddleware');
$router->post('login', 'AuthController@authenticate', 'guestMiddleware');
$router->get('register', 'AuthController@register', 'guestMiddleware');
$router->post('register', 'AuthController@store', 'guestMiddleware');
$router->get('access-request', 'AuthController@accessRequest', 'guestMiddleware');
$router->post('access-request', 'AuthController@storeRequest', 'guestMiddleware');
$router->get('logout', 'AuthController@logout');

// ================= RUTAS DE ADMIN (con middleware) =================
$router->get('admin/dashboard', 'AdminController@dashboard', 'adminMiddleware');

// ================= RUTAS DE ADMIN - USUARIOS UNIFICADOS =================
$router->get('admin/users/create', 'AdminController@usersCreate', 'adminMiddleware');
$router->post('admin/users/store', 'AdminController@usersStore', 'adminMiddleware');

// ================= RUTAS DE ADMIN - ESTUDIANTES =================
$router->get('admin/students', 'AdminController@students', 'adminMiddleware');
$router->get('admin/students/create', 'AdminController@studentsCreate', 'adminMiddleware');
$router->post('admin/students/store', 'AdminController@studentsStore', 'adminMiddleware');
$router->get('admin/students/edit/{id}', 'AdminController@studentsEdit', 'adminMiddleware');
$router->post('admin/students/update/{id}', 'AdminController@studentsUpdate', 'adminMiddleware');
$router->get('admin/students/delete/{id}', 'AdminController@studentsDelete', 'adminMiddleware');
$router->get('admin/students/profile/{id}', 'AdminController@studentsProfile', 'adminMiddleware');

// ================= RUTAS DE ADMIN - MAESTROS =================
$router->get('admin/teachers', 'AdminController@teachers', 'adminMiddleware');
$router->get('admin/teachers/create', 'AdminController@teachersCreate', 'adminMiddleware');
$router->post('admin/teachers/store', 'AdminController@teachersStore', 'adminMiddleware');
$router->get('admin/teachers/profile/{id}', 'AdminController@teachersProfile', 'adminMiddleware');
$router->get('admin/teachers/edit/{id}', 'AdminController@teachersEdit', 'adminMiddleware');
$router->post('admin/teachers/update/{id}', 'AdminController@teachersUpdate', 'adminMiddleware');
$router->get('admin/teachers/delete/{id}', 'AdminController@teachersDelete', 'adminMiddleware');
$router->get('admin/teachers/schedule', 'AdminController@teachersSchedule', 'adminMiddleware');

// ================= RUTAS DE ADMIN - DISCIPLINAS =================
$router->get('admin/disciplines', 'AdminController@disciplines', 'adminMiddleware');
$router->get('admin/disciplines/create', 'AdminController@disciplinesCreate', 'adminMiddleware');
$router->post('admin/disciplines/store', 'AdminController@disciplinesStore', 'adminMiddleware');
$router->get('admin/disciplines/edit/{id}', 'AdminController@disciplinesEdit', 'adminMiddleware');
$router->post('admin/disciplines/update/{id}', 'AdminController@disciplinesUpdate', 'adminMiddleware');
$router->get('admin/disciplines/delete/{id}', 'AdminController@disciplinesDelete', 'adminMiddleware');

// ================= RUTAS DE ADMIN - PAGOS =================
$router->get('admin/payments', 'AdminController@payments', 'adminMiddleware');
$router->get('admin/payments/create', 'AdminController@paymentsCreate', 'adminMiddleware');
$router->post('admin/payments/store', 'AdminController@paymentsStore', 'adminMiddleware');
$router->get('admin/payments/mark-paid/{id}', 'AdminController@paymentsMarkPaid', 'adminMiddleware');
$router->get('admin/payments/delete/{id}', 'AdminController@paymentsDelete', 'adminMiddleware');

// ================= RUTAS DE ADMIN - SOLICITUDES =================
$router->get('admin/access-requests', 'AdminController@accessRequests', 'adminMiddleware');
$router->get('admin/access-requests/approve/{id}', 'AdminController@approveRequest', 'adminMiddleware');
$router->get('admin/access-requests/reject/{id}', 'AdminController@rejectRequest', 'adminMiddleware');

// ================= RUTAS DE ADMIN - REPORTES =================
$router->get('admin/reports', 'AdminController@reports', 'adminMiddleware');
$router->get('admin/reports/financial', 'AdminController@financialReports', 'adminMiddleware');

// ================= RUTAS DE STUDENT (con middleware) =================
$router->get('student/dashboard', 'StudentController@dashboard', 'studentMiddleware');
$router->get('student/disciplines', 'StudentController@disciplines', 'studentMiddleware');
$router->get('student/schedule', 'StudentController@schedule', 'studentMiddleware');
$router->get('student/teachers', 'StudentController@teachers', 'studentMiddleware');
$router->get('student/profile', 'StudentController@profile', 'studentMiddleware');
$router->post('student/profile/update', 'StudentController@profileUpdate', 'studentMiddleware');
$router->get('student/payments', 'StudentController@payments', 'studentMiddleware');

// ================= RUTAS DE TEACHER (con middleware) =================
$router->get('teacher/dashboard', 'TeacherController@dashboard', 'teacherMiddleware');
$router->get('teacher/students', 'TeacherController@students', 'teacherMiddleware');
$router->get('teacher/schedule', 'TeacherController@schedule', 'teacherMiddleware');
$router->get('teacher/profile', 'TeacherController@profile', 'teacherMiddleware');
$router->post('teacher/profile/update', 'TeacherController@profileUpdate', 'teacherMiddleware');

// Dispatch el router - DEBE IR AL FINAL
try {
    $router->dispatch();
} catch (Exception $e) {
    // Manejar errores del router
    error_log("Router error: " . $e->getMessage());
    
    if (strpos($_SERVER['REQUEST_URI'], '/api/') === 0) {
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
    } else {
        http_response_code(500);
        // Mostrar página de error 500 si existe
        if (file_exists(APP . '/views/errors/500.php')) {
            include APP . '/views/errors/500.php';
        } else {
            echo "Error interno del servidor. Por favor, intenta más tarde.";
        }
    }
}
?>