<?php
class AdminController extends Controller {
    
    public function __construct() {
        if (!$this->isAdmin()) {
            $this->redirect('login');
        }
    }

    public function dashboard() {
        $userModel = $this->model('UserModel');
        $studentModel = $this->model('StudentModel');
        $teacherModel = $this->model('TeacherModel');
        $paymentModel = $this->model('PaymentModel');
        $disciplineModel = $this->model('DisciplineModel');
        
        $stats = [
            'total_students' => $studentModel->getTotalCount(),
            'total_teachers' => $teacherModel->getTotalCount(),
            'total_disciplines' => $disciplineModel->getTotalActiveCount(),
            'pending_requests' => $userModel->getPendingRequestsCount(),
            'revenue_month' => $paymentModel->getMonthlyRevenue(),
            'revenue_year' => $paymentModel->getYearlyRevenue()
        ];
        
        $data = [
            'title' => 'Dashboard Admin - ' . SITE_NAME,
            'page_title' => 'Panel de Administración',
            'stats' => $stats
        ];
        $this->view('admin/dashboard', $data);
    }
    
    // ================= GESTIÓN DE ESTUDIANTES =================
    public function students() {
        $studentModel = $this->model('StudentModel');
        $students = $studentModel->getAllWithUserInfo();
        
        $data = [
            'title' => 'Gestión de Estudiantes - ' . SITE_NAME,
            'page_title' => 'Gestión de Estudiantes',
            'students' => $students
        ];
        $this->view('admin/students/index', $data);
    }
    
    public function studentsCreate() {
        $disciplineModel = $this->model('DisciplineModel');
        
        $data = [
            'title' => 'Registrar Estudiante - ' . SITE_NAME,
            'page_title' => 'Registrar Nuevo Estudiante',
            'disciplines' => $disciplineModel->getAllActive()
        ];
        $this->view('admin/students/create', $data);
    }
    
    public function studentsStore() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userData = [
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT),
                'ci' => $_POST['ci'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'birth_date' => $_POST['birth_date'] ?? '',
                'gender' => $_POST['gender'] ?? '',
                'address' => $_POST['address'] ?? '',
                'role' => 'student',
                'status' => 'active'
            ];
            
            $studentData = [
                'emergency_contact' => $_POST['emergency_contact'] ?? '',
                'medical_conditions' => $_POST['medical_conditions'] ?? '',
                'notes' => $_POST['notes'] ?? '',
                'join_date' => $_POST['join_date'] ?? date('Y-m-d')
            ];
            
            $userModel = $this->model('UserModel');
            $studentModel = $this->model('StudentModel');
            
            // Crear usuario primero
            $userId = $userModel->createAndGetId($userData);
            
            if ($userId) {
                $studentData['user_id'] = $userId;
                $result = $studentModel->create($studentData);
                
                // Manejar disciplinas si se enviaron
                if ($result && !empty($_POST['disciplines']) && is_array($_POST['disciplines'])) {
                    $studentModel->updateStudentDisciplines($userId, $_POST['disciplines']);
                }
                
                if ($result) {
                    $_SESSION['success'] = 'Estudiante registrado exitosamente';
                    $this->redirect('admin/students');
                } else {
                    $_SESSION['error'] = 'Error al crear el estudiante';
                    $this->redirect('admin/students/create');
                }
            } else {
                $_SESSION['error'] = 'Error al crear el usuario';
                $this->redirect('admin/students/create');
            }
        }
    }
    
    public function studentsEdit($id) {
        $studentModel = $this->model('StudentModel');
        $disciplineModel = $this->model('DisciplineModel');
        
        // Obtener datos del estudiante
        $student = $studentModel->getById($id);
        
        if (!$student) {
            $_SESSION['error'] = 'Estudiante no encontrado';
            $this->redirect('admin/students');
        }
        
        // Obtener todas las disciplinas activas
        $disciplines = $disciplineModel->getAllActive();
        
        // Obtener disciplinas del estudiante
        $studentDisciplines = $studentModel->getStudentDisciplines($id);
        
        $data = [
            'title' => 'Editar Estudiante - ' . SITE_NAME,
            'page_title' => 'Editar Estudiante',
            'student' => $student,
            'disciplines' => $disciplines,
            'studentDisciplines' => $studentDisciplines
        ];
        $this->view('admin/students/edit', $data);
    }
    
    public function studentsUpdate($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentData = [
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'ci' => $_POST['ci'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'birth_date' => $_POST['birth_date'] ?? '',
                'gender' => $_POST['gender'] ?? '',
                'address' => $_POST['address'] ?? '',
                'emergency_contact' => $_POST['emergency_contact'] ?? '',
                'medical_conditions' => $_POST['medical_conditions'] ?? '',
                'notes' => $_POST['notes'] ?? '',
                'status' => $_POST['status'] ?? 'active',
                'join_date' => $_POST['join_date'] ?? ''
            ];
            
            $studentModel = $this->model('StudentModel');
            $result = $studentModel->update($id, $studentData);
            
            // Manejar disciplinas si se enviaron
            if (!empty($_POST['disciplines']) && is_array($_POST['disciplines'])) {
                $studentModel->updateStudentDisciplines($id, $_POST['disciplines']);
            }
            
            if ($result) {
                $_SESSION['success'] = 'Estudiante actualizado exitosamente';
            } else {
                $_SESSION['error'] = 'Error al actualizar el estudiante';
            }
            $this->redirect('admin/students');
        }
    }
    
    public function studentsDelete($id) {
        $studentModel = $this->model('StudentModel');
        $result = $studentModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Estudiante eliminado exitosamente';
        } else {
            $_SESSION['error'] = 'Error al eliminar el estudiante';
        }
        $this->redirect('admin/students');
    }
    
    public function studentsProfile($id) {
        $studentModel = $this->model('StudentModel');
        $disciplineModel = $this->model('DisciplineModel');
        
        // Obtener datos del estudiante
        $student = $studentModel->getById($id);
        
        if (!$student) {
            $_SESSION['error'] = 'Estudiante no encontrado';
            $this->redirect('admin/students');
        }
        
        // Obtener disciplinas del estudiante
        $studentDisciplines = $studentModel->getStudentDisciplines($id);
        
        // Obtener información completa de las disciplinas
        $disciplines = [];
        foreach ($studentDisciplines as $disciplineId) {
            $discipline = $disciplineModel->getById($disciplineId);
            if ($discipline) {
                $disciplines[] = $discipline;
            }
        }
        
        $data = [
            'title' => 'Perfil de Estudiante - ' . SITE_NAME,
            'page_title' => 'Perfil de Estudiante',
            'student' => $student,
            'disciplines' => $disciplines
        ];
        $this->view('admin/students/profile', $data);
    }
    
    // ================= GESTIÓN DE MAESTROS =================
    public function teachers() {
        $teacherModel = $this->model('TeacherModel');
        $teachers = $teacherModel->getAllWithUserInfo();
        
        $data = [
            'title' => 'Gestión de Maestros - ' . SITE_NAME,
            'page_title' => 'Gestión de Maestros',
            'teachers' => $teachers
        ];
        $this->view('admin/teachers/index', $data);
    }
    
    public function teachersCreate() {
        $data = [
            'title' => 'Registrar Maestro - ' . SITE_NAME,
            'page_title' => 'Registrar Nuevo Maestro'
        ];
        $this->view('admin/teachers/create', $data);
    }
    
    public function teachersStore() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $userData = [
                    'first_name' => trim($_POST['first_name'] ?? ''),
                    'last_name' => trim($_POST['last_name'] ?? ''),
                    'email' => trim($_POST['email'] ?? ''),
                    'password' => password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT),
                    'phone' => trim($_POST['phone'] ?? ''),
                    'ci' => trim($_POST['ci'] ?? ''),
                    'birth_date' => $_POST['birth_date'] ?? '',
                    'gender' => $_POST['gender'] ?? '',
                    'address' => $_POST['address'] ?? '',
                    'role' => 'teacher',
                    'status' => 'active'
                ];
                
                $teacherData = [
                    'specialty' => trim($_POST['specialty'] ?? ''),
                    'degree' => trim($_POST['degree'] ?? ''),
                    'experience_years' => !empty($_POST['experience_years']) ? (int)$_POST['experience_years'] : 0,
                    'hourly_rate' => !empty($_POST['hourly_rate']) ? (float)$_POST['hourly_rate'] : 0.0,
                    'club_school' => trim($_POST['club_school'] ?? ''),
                    'achievements' => trim($_POST['achievements'] ?? ''),
                    'bio' => trim($_POST['bio'] ?? ''),
                    'join_date' => $_POST['join_date'] ?? date('Y-m-d')
                ];
                
                $userModel = $this->model('UserModel');
                $teacherModel = $this->model('TeacherModel');
                
                // Crear usuario primero
                $userId = $userModel->createAndGetId($userData);
                
                if ($userId) {
                    $teacherData['user_id'] = $userId;
                    $result = $teacherModel->create($teacherData);
                    
                    if ($result) {
                        $_SESSION['success'] = 'Maestro registrado exitosamente';
                        $this->redirect('admin/teachers');
                    } else {
                        // Si falla la creación del maestro, eliminar el usuario creado
                        $userModel->delete($userId);
                        $_SESSION['error'] = 'Error al crear el perfil del maestro';
                        $this->redirect('admin/teachers/create');
                    }
                } else {
                    $_SESSION['error'] = 'Error al crear el usuario';
                    $this->redirect('admin/teachers/create');
                }
                
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                $this->redirect('admin/teachers/create');
            }
        }
    }
    
    public function teachersEdit($id) {
        $teacherModel = $this->model('TeacherModel');
        $teacher = $teacherModel->getById($id);
        
        if (!$teacher) {
            $_SESSION['error'] = 'Maestro no encontrado';
            $this->redirect('admin/teachers');
        }
        
        $data = [
            'title' => 'Editar Maestro - ' . SITE_NAME,
            'page_title' => 'Editar Maestro',
            'teacher' => $teacher
        ];
        $this->view('admin/teachers/edit', $data);
    }
    
    public function teachersUpdate($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $teacherData = [
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'ci' => $_POST['ci'] ?? '',
                'birth_date' => $_POST['birth_date'] ?? '',
                'gender' => $_POST['gender'] ?? '',
                'address' => $_POST['address'] ?? '',
                'specialty' => $_POST['specialty'] ?? '',
                'degree' => $_POST['degree'] ?? '',
                'club_school' => $_POST['club_school'] ?? '',
                'achievements' => $_POST['achievements'] ?? '',
                'bio' => $_POST['bio'] ?? '',
                'experience_years' => !empty($_POST['experience_years']) ? (int)$_POST['experience_years'] : 0,
                'hourly_rate' => !empty($_POST['hourly_rate']) ? (float)$_POST['hourly_rate'] : 0.0,
                'status' => $_POST['status'] ?? 'active',
                'join_date' => $_POST['join_date'] ?? ''
            ];
            
            $teacherModel = $this->model('TeacherModel');
            $result = $teacherModel->update($id, $teacherData);
            
            if ($result) {
                $_SESSION['success'] = 'Maestro actualizado exitosamente';
            } else {
                $_SESSION['error'] = 'Error al actualizar el maestro';
            }
            $this->redirect('admin/teachers');
        }
    }
    
    public function teachersDelete($id) {
        $teacherModel = $this->model('TeacherModel');
        $result = $teacherModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Maestro eliminado exitosamente';
        } else {
            $_SESSION['error'] = 'Error al eliminar el maestro';
        }
        $this->redirect('admin/teachers');
    }
    
    public function teachersProfile($id) {
        $teacherModel = $this->model('TeacherModel');
        $disciplineModel = $this->model('DisciplineModel');
        
        // Obtener datos del maestro
        $teacher = $teacherModel->getById($id);
        
        if (!$teacher) {
            $_SESSION['error'] = 'Maestro no encontrado';
            $this->redirect('admin/teachers');
        }
        
        // Obtener disciplinas del maestro
        $disciplines = [];
        if (method_exists($teacherModel, 'getTeacherDisciplines')) {
            $teacherDisciplines = $teacherModel->getTeacherDisciplines($id);
            // Obtener información completa de las disciplinas
            foreach ($teacherDisciplines as $disciplineId) {
                $discipline = $disciplineModel->getById($disciplineId);
                if ($discipline) {
                    $disciplines[] = $discipline;
                }
            }
        }
        
        $data = [
            'title' => 'Perfil de Maestro - ' . SITE_NAME,
            'page_title' => 'Perfil de Maestro',
            'teacher' => $teacher,
            'disciplines' => $disciplines
        ];
        $this->view('admin/teachers/profile', $data);
    }
    
    // ================= GESTIÓN DE DISCIPLINAS =================
    public function disciplines() {
        $disciplineModel = $this->model('DisciplineModel');
        $disciplines = $disciplineModel->getAllActive();
        
        $data = [
            'title' => 'Gestión de Disciplinas - ' . SITE_NAME,
            'page_title' => 'Gestión de Disciplinas',
            'disciplines' => $disciplines
        ];
        $this->view('admin/disciplines/index', $data);
    }
    
    public function disciplinesCreate() {
        $data = [
            'title' => 'Nueva Disciplina - ' . SITE_NAME,
            'page_title' => 'Crear Nueva Disciplina'
        ];
        $this->view('admin/disciplines/create', $data);
    }
    
    public function disciplinesStore() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $disciplineData = [
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? '',
                'schedule' => $_POST['schedule'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'status' => $_POST['status'] ?? 'active'
            ];
            
            $disciplineModel = $this->model('DisciplineModel');
            $result = $disciplineModel->create($disciplineData);
            
            if ($result) {
                $_SESSION['success'] = 'Disciplina creada exitosamente';
            } else {
                $_SESSION['error'] = 'Error al crear la disciplina';
            }
            $this->redirect('admin/disciplines');
        }
    }
    
    public function disciplinesEdit($id) {
        $disciplineModel = $this->model('DisciplineModel');
        $discipline = $disciplineModel->getById($id);
        
        if (!$discipline) {
            $_SESSION['error'] = 'Disciplina no encontrada';
            $this->redirect('admin/disciplines');
        }
        
        $data = [
            'title' => 'Editar Disciplina - ' . SITE_NAME,
            'page_title' => 'Editar Disciplina',
            'discipline' => $discipline
        ];
        $this->view('admin/disciplines/edit', $data);
    }
    
    public function disciplinesUpdate($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $disciplineData = [
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? '',
                'schedule' => $_POST['schedule'] ?? '',
                'price' => $_POST['price'] ?? 0,
                'status' => $_POST['status'] ?? 'active'
            ];
            
            $disciplineModel = $this->model('DisciplineModel');
            $result = $disciplineModel->update($id, $disciplineData);
            
            if ($result) {
                $_SESSION['success'] = 'Disciplina actualizada exitosamente';
            } else {
                $_SESSION['error'] = 'Error al actualizar la disciplina';
            }
            $this->redirect('admin/disciplines');
        }
    }
    
    public function disciplinesDelete($id) {
        $disciplineModel = $this->model('DisciplineModel');
        $result = $disciplineModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Disciplina eliminada exitosamente';
        } else {
            $_SESSION['error'] = 'Error al eliminar la disciplina';
        }
        $this->redirect('admin/disciplines');
    }
    
    // ================= GESTIÓN DE PAGOS =================
    public function payments() {
        $paymentModel = $this->model('PaymentModel');
        $payments = $paymentModel->getAllWithDetails();
        
        $data = [
            'title' => 'Gestión de Pagos - ' . SITE_NAME,
            'page_title' => 'Gestión de Pagos',
            'payments' => $payments
        ];
        $this->view('admin/payments/index', $data);
    }
    
    public function paymentsCreate() {
        $studentModel = $this->model('StudentModel');
        $disciplineModel = $this->model('DisciplineModel');
        
        $data = [
            'title' => 'Registrar Pago - ' . SITE_NAME,
            'page_title' => 'Registrar Nuevo Pago',
            'students' => $studentModel->getAllWithUserInfo(),
            'disciplines' => $disciplineModel->getAllActive()
        ];
        $this->view('admin/payments/create', $data);
    }
    
    public function paymentsStore() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $paymentData = [
                'student_id' => $_POST['student_id'] ?? '',
                'discipline_id' => $_POST['discipline_id'] ?? '',
                'amount' => $_POST['amount'] ?? 0,
                'payment_date' => $_POST['payment_date'] ?? null,
                'due_date' => $_POST['due_date'] ?? '',
                'status' => $_POST['status'] ?? 'pending',
                'month' => $_POST['month'] ?? ''
            ];
            
            $paymentModel = $this->model('PaymentModel');
            $result = $paymentModel->create($paymentData);
            
            if ($result) {
                $_SESSION['success'] = 'Pago registrado exitosamente';
            } else {
                $_SESSION['error'] = 'Error al registrar el pago';
            }
            $this->redirect('admin/payments');
        }
    }
    
    public function paymentsMarkPaid($id) {
        $paymentModel = $this->model('PaymentModel');
        $result = $paymentModel->markAsPaid($id);
        
        if ($result) {
            $_SESSION['success'] = 'Pago marcado como pagado';
        } else {
            $_SESSION['error'] = 'Error al actualizar el pago';
        }
        $this->redirect('admin/payments');
    }
    
    public function paymentsDelete($id) {
        $paymentModel = $this->model('PaymentModel');
        $result = $paymentModel->delete($id);
        
        if ($result) {
            $_SESSION['success'] = 'Pago eliminado exitosamente';
        } else {
            $_SESSION['error'] = 'Error al eliminar el pago';
        }
        $this->redirect('admin/payments');
    }
    
    // ================= GESTIÓN UNIFICADA DE USUARIOS =================
    public function usersCreate() {
        $disciplineModel = $this->model('DisciplineModel');
        
        $data = [
            'title' => 'Registrar Usuario - ' . SITE_NAME,
            'page_title' => 'Registrar Nuevo Usuario',
            'disciplines' => $disciplineModel->getAllActive()
        ];
        $this->view('admin/users/create', $data);
    }

    public function usersStore() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $role = $_POST['role'] ?? '';
                
                if (!in_array($role, ['student', 'teacher'])) {
                    throw new Exception('Tipo de usuario no válido');
                }

                // Datos comunes para todos los usuarios
                $userData = [
                    'first_name' => trim($_POST['first_name'] ?? ''),
                    'last_name' => trim($_POST['last_name'] ?? ''),
                    'email' => trim($_POST['email'] ?? ''),
                    'password' => password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT),
                    'phone' => trim($_POST['phone'] ?? ''),
                    'ci' => trim($_POST['ci'] ?? ''),
                    'birth_date' => $_POST['birth_date'] ?? '',
                    'gender' => $_POST['gender'] ?? '',
                    'address' => $_POST['address'] ?? '',
                    'role' => $role,
                    'status' => 'active'
                ];

                $userModel = $this->model('UserModel');
                
                // Crear usuario
                $userId = $userModel->createAndGetId($userData);
                
                if ($userId) {
                    if ($role === 'student') {
                        // Crear perfil de estudiante
                        $studentModel = $this->model('StudentModel');
                        $studentData = [
                            'user_id' => $userId,
                            'emergency_contact' => trim($_POST['emergency_contact'] ?? ''),
                            'medical_conditions' => trim($_POST['medical_conditions'] ?? ''),
                            'notes' => trim($_POST['notes'] ?? ''),
                            'join_date' => $_POST['join_date'] ?? date('Y-m-d')
                        ];
                        $result = $studentModel->create($studentData);
                        
                        // Manejar disciplinas para estudiantes
                        if ($result && !empty($_POST['disciplines']) && is_array($_POST['disciplines'])) {
                            $studentModel->updateStudentDisciplines($userId, $_POST['disciplines']);
                        }
                        
                        $successMessage = 'Estudiante registrado exitosamente';
                        $redirectUrl = 'admin/students';
                        
                    } else if ($role === 'teacher') {
                        // Crear perfil de maestro
                        $teacherModel = $this->model('TeacherModel');
                        $teacherData = [
                            'user_id' => $userId,
                            'specialty' => trim($_POST['specialty'] ?? ''),
                            'degree' => trim($_POST['degree'] ?? ''),
                            'experience_years' => !empty($_POST['experience_years']) ? (int)$_POST['experience_years'] : 0,
                            'hourly_rate' => !empty($_POST['hourly_rate']) ? (float)$_POST['hourly_rate'] : 0.0,
                            'club_school' => trim($_POST['club_school'] ?? ''),
                            'achievements' => trim($_POST['achievements'] ?? ''),
                            'bio' => trim($_POST['bio'] ?? ''),
                            'join_date' => $_POST['join_date'] ?? date('Y-m-d')
                        ];
                        $result = $teacherModel->create($teacherData);
                        $successMessage = 'Maestro registrado exitosamente';
                        $redirectUrl = 'admin/teachers';
                    }

                    if ($result) {
                        $_SESSION['success'] = $successMessage;
                        $this->redirect($redirectUrl);
                    } else {
                        // Si falla la creación del perfil, eliminar el usuario
                        $userModel->delete($userId);
                        throw new Exception("Error al crear el perfil de $role");
                    }
                } else {
                    throw new Exception('Error al crear el usuario');
                }
                
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
                $_SESSION['form_data'] = $_POST;
                $this->redirect('admin/users/create');
            }
        }
    }
    
    // ================= SOLICITUDES DE ACCESO =================
    public function accessRequests() {
        $userModel = $this->model('UserModel');
        $requests = $userModel->getPendingRequests();
        
        $data = [
            'title' => 'Solicitudes de Acceso - ' . SITE_NAME,
            'page_title' => 'Solicitudes de Acceso Pendientes',
            'requests' => $requests
        ];
        $this->view('admin/access-requests/index', $data);
    }

    public function approveRequest($userId) {
        $userModel = $this->model('UserModel');
        $studentModel = $this->model('StudentModel');
        $teacherModel = $this->model('TeacherModel');
        
        // Obtener el rol desde la URL (si se especificó)
        $role = $_GET['role'] ?? 'student';
        
        // Validar que el rol sea válido
        if (!in_array($role, ['student', 'teacher'])) {
            $role = 'student'; // Valor por defecto
        }
        
        // Actualizar usuario: activar y asignar rol
        $userData = [
            'status' => 'active',
            'role' => $role
        ];
        
        $result = $userModel->updateStatusAndRole($userId, $userData);
        
        if ($result) {
            // Crear perfil específico según el rol
            $user = $userModel->getById($userId);
            
            if ($role === 'student') {
                $studentData = [
                    'user_id' => $userId,
                    'enrollment_date' => date('Y-m-d'),
                    'emergency_contact' => '',
                    'medical_conditions' => '',
                    'notes' => ''
                ];
                $studentModel->create($studentData);
                
            } else if ($role === 'teacher') {
                $teacherData = [
                    'user_id' => $userId,
                    'specialty' => '',
                    'degree' => '',
                    'experience_years' => 0,
                    'hourly_rate' => 0.0,
                    'club_school' => '',
                    'achievements' => '',
                    'bio' => '',
                    'join_date' => date('Y-m-d')
                ];
                $teacherModel->create($teacherData);
            }
            
            $_SESSION['success'] = "Solicitud aprobada exitosamente. Usuario asignado como " . ($role === 'teacher' ? 'Maestro' : 'Estudiante');
        } else {
            $_SESSION['error'] = 'Error al aprobar la solicitud';
        }
        $this->redirect('admin/access-requests');
    }

    public function rejectRequest($userId) {
        $userModel = $this->model('UserModel');
        $result = $userModel->updateStatus($userId, 'rejected');
        
        if ($result) {
            $_SESSION['success'] = 'Solicitud rechazada exitosamente';
        } else {
            $_SESSION['error'] = 'Error al rechazar la solicitud';
        }
        $this->redirect('admin/access-requests');
    }
    
    // ================= REPORTES =================
    public function reports() {
        $paymentModel = $this->model('PaymentModel');
        $studentModel = $this->model('StudentModel');
        $teacherModel = $this->model('TeacherModel');
        
        $data = [
            'title' => 'Reportes - ' . SITE_NAME,
            'page_title' => 'Reportes y Estadísticas',
            'monthly_revenue' => $paymentModel->getMonthlyRevenue(),
            'yearly_revenue' => $paymentModel->getYearlyRevenue(),
            'total_students' => $studentModel->getTotalCount(),
            'total_teachers' => $teacherModel->getTotalCount()
        ];
        $this->view('admin/reports/index', $data);
    }
    
    public function financialReports() {
        $paymentModel = $this->model('PaymentModel');
        
        $data = [
            'title' => 'Reportes Financieros - ' . SITE_NAME,
            'page_title' => 'Reportes Financieros',
            'revenue_data' => $paymentModel->getRevenueByMonth()
        ];
        $this->view('admin/reports/financial', $data);
    }

    public function teachersSchedule() {
    $teacherModel = $this->model('TeacherModel');
    $scheduleModel = $this->model('ScheduleModel');
    
    // Obtener todos los maestros
    $teachers = $teacherModel->getAllWithUserInfo();
    
    // Obtener horarios de todos los maestros
    $allSchedules = [];
    foreach ($teachers as $teacher) {
        $schedule = $scheduleModel->getTeacherSchedule($teacher['id']);
        if (!empty($schedule)) {
            $allSchedules[$teacher['id']] = [
                'teacher' => $teacher,
                'schedule' => $schedule
            ];
        }
    }
    
    $data = [
        'title' => 'Horarios de Maestros - ' . SITE_NAME,
        'page_title' => 'Horarios de Maestros',
        'teachers' => $teachers,
        'allSchedules' => $allSchedules
    ];
    
    $this->view('admin/teachers/schedule', $data);
}
}