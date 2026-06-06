<?php

class Universidad {

  public $Nombre;
  public $Facultades = [];
 

  public function MostrarUniversidad(){
      echo 'Nombre de la Universidad: ' . $this->Nombre . '<br>';
      echo '------------------------------------------<br>';
      foreach ($this->Facultades as $f){
          echo 'Nombre: ' . $f->NombreFacultad . '<br>';
          echo 'Decano: ' . $f->Decano . '<br>';
          echo 'Dirección: ' . $f->Direccion . '<br>';
          echo '------------------------------------------<br>';
                  foreach ($f->Carreras as $c){
          echo 'Nombre: ' . $c->Nombre . '<br>';
          echo 'Duración: ' . $c->Duracion . '<br>';
          echo '------------------------------------------<br>';
         foreach ($c->Alumnos as $a){
          echo 'Nombre: ' . $a->Nombre . '<br>';
          echo 'Apellido: ' . $a->Apellido. '<br>';
          echo 'Legajo: ' . $a->Legajo . '<br>';
          echo 'Email: ' . $a->Email . '<br>';
          
          echo '------------------------------------------<br>';
        }
    }
}
   
}

}