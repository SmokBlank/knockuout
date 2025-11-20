<?php
class PublicController extends Controller {
    
    public function home() {
        $data = [
            'title' => 'Inicio - ' . SITE_NAME,
            'page_title' => 'Bienvenido a Nuestra Academia de Artes Marciales'
        ];
        $this->view('public/home', $data);
    }
    
    public function about() {
        $data = [
            'title' => 'Nosotros - ' . SITE_NAME,
            'page_title' => 'Sobre Nuestra Academia'
        ];
        $this->view('public/about', $data);
    }
    
    public function disciplines() {
        $disciplineModel = $this->model('DisciplineModel');
        $disciplines = $disciplineModel->getAllActive();
        
        $data = [
            'title' => 'Disciplinas - ' . SITE_NAME,
            'page_title' => 'Nuestras Disciplinas Marciales',
            'disciplines' => $disciplines
        ];
        $this->view('public/disciplines', $data);
    }
    
    public function teachers() {
        $teacherModel = $this->model('TeacherModel');
        $teachers = $teacherModel->getAllActive();
        
        $data = [
            'title' => 'Maestros - ' . SITE_NAME,
            'page_title' => 'Nuestros Maestros',
            'teachers' => $teachers
        ];
        $this->view('public/teachers', $data);
    }
    
    public function contact() {
        $data = [
            'title' => 'Contacto - ' . SITE_NAME,
            'page_title' => 'Contáctanos'
        ];
        $this->view('public/contact', $data);
    }
}
?>