<?php
class StudentController extends Controller {
    
    public function __construct() {
        if (!$this->isStudent()) {
            $this->redirect('login');
        }
    }
    
    public function dashboard() {
        $enrollmentModel = $this->model('EnrollmentModel');
        $studentModel = $this->model('StudentModel');
        
        // Obtener el ID del estudiante desde la sesión
        $user_id = $_SESSION['user_id'];
        $student = $studentModel->getByUserId($user_id);
        
        if ($student) {
            $enrollments = $enrollmentModel->getByStudentId($student['id']);
        } else {
            $enrollments = [];
        }
        
        $data = [
            'title' => 'Dashboard Estudiante - ' . SITE_NAME,
            'page_title' => 'Mi Panel de Estudiante',
            'enrollments' => $enrollments,
            'student' => $student
        ];
        $this->view('student/dashboard', $data);
    }
    
    public function disciplines() {
        $enrollmentModel = $this->model('EnrollmentModel');
        $studentModel = $this->model('StudentModel');
        
        $user_id = $_SESSION['user_id'];
        $student = $studentModel->getByUserId($user_id);
        
        if ($student) {
            $enrollments = $enrollmentModel->getByStudentId($student['id']);
        } else {
            $enrollments = [];
        }
        
        $data = [
            'title' => 'Mis Disciplinas - ' . SITE_NAME,
            'page_title' => 'Mis Disciplinas Inscritas',
            'enrollments' => $enrollments
        ];
        $this->view('student/disciplines/index', $data);
    }
}
?>