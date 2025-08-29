<?php
namespace App\Models;

class LibroModel {

    public $Id;
    public $Titulo;
    public $Autor;
    public $AnioPublicacion;
    public $Editorial;
    public $Genero;

    public function obtenerTodos() {
      $l1 = new LibroModel();
      $l1->Id = 1;
      $l1->Titulo = 'Cien años de soledad';
      $l1->Autor = 'Gabriel García Márquez';
      $l1->AnioPublicacion = 1967;     
      $l1->Editorial = 'Sudamericana';
      $l1->Genero = 'Realismo mágico';
      
      $l2 = new LibroModel();
      $l2->Id = 2;
      $l2->Titulo = '1984';
      $l2->Autor = 'George Orwell';
      $l2->AnioPublicacion = 1949;
      $l2->Editorial = 'Secker & Warburg';
      $l2->Genero = 'Distopía';
      
      $l3 = new LibroModel();
      $l3->Id = 3;
      $l3->Titulo = 'El señor de los anillos: La comunidad del anillo';
      $l3->Autor = 'J. R. R. Tolkien';
      $l3->AnioPublicacion = 1954;
      $l3->Editorial = 'Allen & Unwin';
      $l3->Genero = 'Fantasía';
      
      $l4 = new LibroModel();
      $l4->Id = 4;
      $l4->Titulo = 'Don Quijote de la Mancha';
      $l4->Autor = 'Miguel de Cervantes';
      $l4->AnioPublicacion = 1605;
      $l4->Editorial = 'Juan de la Cuesta';
      $l4->Genero = 'Novela clásica';
      
      $l5 = new LibroModel();
      $l5->Id = 5;
      $l5->Titulo = 'Ficciones';
      $l5->Autor = 'Jorge Luis Borges';
      $l5->AnioPublicacion = 1944;
      $l5->Editorial = 'Sur';
      $l5->Genero = 'Cuentos/Ensayo';
      
      $libros = [$l1, $l2, $l3, $l4, $l5];
      return $libros;
    }
}