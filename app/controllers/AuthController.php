<?php
class AuthController extends Controller {
    
    public function login() {
        // Auto-login si existe cookie de "Recordar sesión"
        $this->autoLogin();
        
        if ($this->isLoggedIn()) {
            $this->redirectBasedOnRole();
            return;
        }
        
        $data = [
            'title' => 'Iniciar Sesión - ' . SITE_NAME
        ];
        $this->view('auth/login', $data);
    }
    
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $remember_me = isset($_POST['remember_me']) && $_POST['remember_me'] == '1';
            
            $userModel = $this->model('UserModel');
            $user = $userModel->authenticate($email, $password);
            
            if ($user && $user['status'] === 'active') {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['role'] = $user['role'];
                
                // Configurar cookie de "Recordar sesión" si está marcado
                if ($remember_me) {
                    $this->setRememberMeCookie($user['id']);
                }
                
                $this->redirectBasedOnRole();
            } else {
                $_SESSION['error'] = 'Credenciales incorrectas o cuenta inactiva';
                $this->redirect('login');
            }
        }
    }
    
    public function register() {
        $data = [
            'title' => 'Registrarse - ' . SITE_NAME
        ];
        $this->view('auth/register', $data);
    }
    
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Validaciones básicas (SIN 'role')
                $requiredFields = ['first_name', 'last_name', 'email', 'password', 'confirm_password', 'ci', 'terms'];
                foreach ($requiredFields as $field) {
                    if (empty($_POST[$field])) {
                        throw new Exception("El campo " . str_replace('_', ' ', $field) . " es requerido");
                    }
                }

                if ($_POST['password'] !== $_POST['confirm_password']) {
                    throw new Exception("Las contraseñas no coinciden");
                }

                if (strlen($_POST['password']) < 6) {
                    throw new Exception("La contraseña debe tener al menos 6 caracteres");
                }

                // Asignar 'student' automáticamente a todos los registros
                $role = 'student';

                // Preparar datos del usuario
                $userData = [
                    'first_name' => trim($_POST['first_name']),
                    'last_name' => trim($_POST['last_name']),
                    'email' => trim($_POST['email']),
                    'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                    'phone' => trim($_POST['phone'] ?? ''),
                    'ci' => trim($_POST['ci']),
                    'role' => $role, // Siempre será 'student'
                    'status' => 'pending'
                ];

                $userModel = $this->model('UserModel');
                
                // Verificar si el email ya existe
                if ($userModel->emailExists($userData['email'])) {
                    throw new Exception("El email ya está registrado");
                }

                // Verificar si la cédula ya existe
                if ($userModel->findUserByCi($userData['ci'])) {
                    throw new Exception("La cédula ya está registrada");
                }

                // Crear usuario
                $userId = $userModel->createAndGetId($userData);
                
                if ($userId) {
                    // Crear perfil de estudiante automáticamente
                    try {
                        if (class_exists('StudentModel')) {
                            $studentModel = $this->model('StudentModel');
                            $studentData = [
                                'user_id' => $userId,
                                'experience' => trim($_POST['experience'] ?? ''),
                                'enrollment_date' => date('Y-m-d'), // Fecha actual
                                'emergency_contact' => trim($_POST['emergency_contact'] ?? ''),
                                'medical_conditions' => trim($_POST['medical_conditions'] ?? ''),
                                'status' => 'active'
                            ];
                            
                            if (method_exists($studentModel, 'create')) {
                                $studentModel->create($studentData);
                            }
                        }
                    } catch (Exception $e) {
                        // Si falla la creación del perfil, continuar igual
                        error_log("Error creando perfil de estudiante: " . $e->getMessage());
                    }

                    $_SESSION['success'] = 'Solicitud enviada exitosamente. Espera la aprobación del administrador.';
                    $this->redirect('login');
                    
                } else {
                    throw new Exception('Error al crear la cuenta');
                }
                
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                $_SESSION['form_data'] = $_POST;
                $this->redirect('register');
            }
        }
    }
    
    public function accessRequest() {
        $data = [
            'title' => 'Solicitar Acceso - ' . SITE_NAME
        ];
        $this->view('auth/access-request', $data);
    }
    
    public function storeRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $requestData = [
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'requested_role' => $_POST['requested_role'] ?? '',
                'message' => $_POST['message'] ?? ''
            ];
            
            $_SESSION['success'] = 'Solicitud enviada. Te contactaremos pronto.';
            $this->redirect('access-request');
        }
    }
    
    public function logout() {
        // Eliminar cookie de "Recordar sesión" si existe
        $this->clearRememberMeCookie();
        session_destroy();
        $this->redirect('home');
    }
    
    private function redirectBasedOnRole() {
        $role = $_SESSION['role'] ?? '';
        
        switch ($role) {
            case 'admin':
                $this->redirect('admin/dashboard');
                break;
            case 'teacher':
                $this->redirect('teacher/dashboard');
                break;
            case 'student':
                $this->redirect('student/dashboard');
                break;
            default:
                $this->redirect('home');
        }
    }
    
    /**
     * MÉTODOS PARA "RECORDAR SESIÓN"
     */
    
    private function setRememberMeCookie($user_id) {
        $token = bin2hex(random_bytes(32)); // Token seguro
        $expiry = time() + (30 * 24 * 60 * 60); // 30 días
        
        // Guardar token en la base de datos
        $userModel = $this->model('UserModel');
        $userModel->saveRememberToken($user_id, $token, date('Y-m-d H:i:s', $expiry));
        
        // Crear cookie (30 días de duración)
        setcookie('remember_me', $token, $expiry, '/', '', false, true);
    }
    
    private function clearRememberMeCookie() {
        if (isset($_COOKIE['remember_me'])) {
            // Eliminar token de la base de datos
            $userModel = $this->model('UserModel');
            $userModel->deleteRememberToken($_COOKIE['remember_me']);
            
            // Eliminar cookie
            setcookie('remember_me', '', time() - 3600, '/');
        }
    }
    
    private function autoLogin() {
        // Solo si no está logueado y existe la cookie
        if (!$this->isLoggedIn() && isset($_COOKIE['remember_me'])) {
            $token = $_COOKIE['remember_me'];
            $userModel = $this->model('UserModel');
            $user = $userModel->findByRememberToken($token);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['role'] = $user['role'];
                
                // Renovar cookie por 30 días más
                $this->setRememberMeCookie($user['id']);
                
                $this->redirectBasedOnRole();
            } else {
                // Token inválido o expirado
                $this->clearRememberMeCookie();
            }
        }
    }
}
?>