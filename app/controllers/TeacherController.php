<?php
class TeacherController extends Controller {
    
    public function __construct() {
        if (!$this->isTeacher()) {
            $this->redirect('login');
        }
    }
    
    public function dashboard() {
        $enrollmentModel = $this->model('EnrollmentModel');
        $teacherModel = $this->model('TeacherModel');
        
        $user_id = $_SESSION['user_id'];
        $teacher = $teacherModel->getByUserId($user_id);
        
        if ($teacher) {
            $students = $enrollmentModel->getByTeacherId($teacher['id']);
        } else {
            $students = [];
        }
        
        $data = [
            'title' => 'Dashboard Maestro - ' . SITE_NAME,
            'page_title' => 'Mi Panel de Maestro',
            'students' => $students,
            'teacher' => $teacher
        ];
        $this->view('teacher/dashboard', $data);
    }
    
    public function students() {
        $enrollmentModel = $this->model('EnrollmentModel');
        $teacherModel = $this->model('TeacherModel');
        
        $user_id = $_SESSION['user_id'];
        $teacher = $teacherModel->getByUserId($user_id);
        
        if ($teacher) {
            $students = $enrollmentModel->getByTeacherId($teacher['id']);
        } else {
            $students = [];
        }
        
        $data = [
            'title' => 'Mis Estudiantes - ' . SITE_NAME,
            'page_title' => 'Mis Estudiantes',
            'students' => $students
        ];
        $this->view('teacher/students/index', $data);
    }
    
    public function schedule() {
        // Datos de ejemplo para el horario
        $schedule = [
            [
                'day_of_week' => 'monday',
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
                'discipline_name' => 'Karate',
                'level' => 'Principiante',
                'student_count' => 15
            ],
            [
                'day_of_week' => 'monday',
                'start_time' => '16:00:00',
                'end_time' => '18:00:00',
                'discipline_name' => 'Taekwondo',
                'level' => 'Avanzado',
                'student_count' => 12
            ],
            [
                'day_of_week' => 'wednesday',
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
                'discipline_name' => 'Karate',
                'level' => 'Principiante',
                'student_count' => 15
            ],
            [
                'day_of_week' => 'friday',
                'start_time' => '14:00:00',
                'end_time' => '16:00:00',
                'discipline_name' => 'Judo',
                'level' => 'Intermedio',
                'student_count' => 10
            ]
        ];
        
        $data = [
            'title' => 'Mi Horario - ' . SITE_NAME,
            'page_title' => 'Mi Horario',
            'schedule' => $schedule
        ];
        $this->view('teacher/schedule', $data);
    }
    
    public function profile() {
        $teacherModel = $this->model('TeacherModel');
        
        $user_id = $_SESSION['user_id'];
        $teacher = $teacherModel->getByUserId($user_id);
        
        $data = [
            'title' => 'Mi Perfil - ' . SITE_NAME,
            'page_title' => 'Mi Perfil',
            'teacher' => $teacher
        ];
        $this->view('teacher/profile', $data);
    }
    
    public function profileUpdate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $teacherModel = $this->model('TeacherModel');
            $user_id = $_SESSION['user_id'];
            
            $teacherData = [
                'phone' => $_POST['phone'] ?? '',
                'address' => $_POST['address'] ?? '',
                'specialty' => $_POST['specialty'] ?? '',
                'bio' => $_POST['bio'] ?? ''
            ];
            
            $result = $teacherModel->updateByUserId($user_id, $teacherData);
            
            if ($result) {
                $_SESSION['success'] = 'Perfil actualizado exitosamente';
            } else {
                $_SESSION['error'] = 'Error al actualizar el perfil';
            }
            $this->redirect('teacher/profile');
        }
    }
}
?>