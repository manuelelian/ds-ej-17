<?php
namespace App\Controllers;
use App\Models\LibroModel;

class LibrosController {
    private $model;

    public function __construct() {
        $this->model = new LibroModel();
    }

    public function index() {
        $libros = $this->model->obtenerTodos();
        $title = 'Libros';
        $css_specific = 'libro';
        $content = '../app/Views/Libros/index.php';
        require '../app/Views/layout.php';
    }
}