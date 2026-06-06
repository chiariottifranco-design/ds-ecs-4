<?php

require_once 'modelo/alumno.php';
require_once 'modelo/carrera.php';
require_once 'modelo/facultad.php';
require_once 'modelo/universidad.php';

$a = new Alumno();
$a->Nombre = 'Juan';
$a->Apellido = 'Perez';
$a->Documento = '283746463';

$a1 = new Alumno();
$a1->Nombre = 'Jose';
$a1->Apellido = 'Garcia';
$a1->Documento = '827737371';

$a2 = new Alumno();
$a2->Nombre = 'Ana';
$a2->Apellido = 'Gomez';
$a2->Documento = '1237474';

$a3 = new Alumno();
$a3->Nombre = 'Josefina';
$a3->Apellido = 'Juarez';
$a3->Documento = '123938724';

$a4 = new Alumno();
$a4->Nombre = 'Juan';
$a4->Apellido = 'Perez';
$a4->Documento = '283746463';

$a5 = new Alumno();
$a5->Nombre = 'Jose';
$a5->Apellido = 'Garcia';
$a5->Documento = '827737371';

$a6 = new Alumno();
$a6->Nombre = 'Ana';
$a6->Apellido = 'Gomez';
$a6->Documento = '1237474';

$a7 = new Alumno();
$a7->Nombre = 'Josefina';
$a7->Apellido = 'Juarez';
$a7->Documento = '123938724';

$c = new Carrera();
$c->NombreCarrera = 'Analista';
$c->Duracion = '2 años';
$c->Alumnos[] = $a;
$c->Alumnos[] = $a1;

$c1 = new Carrera();
$c1->NombreCarrera = 'Abogado';
$c1->Duracion = '5 años';
$c1->Alumnos[] = $a2;
$c1->Alumnos[] = $a3;

$c2 = new Carrera();
$c2->NombreCarrera = 'Analista';
$c2->Duracion = '2 años';
$c2->Alumnos[] = $a4;
$c2->Alumnos[] = $a5;

$c3 = new Carrera();
$c3->NombreCarrera = 'Abogado';
$c3->Duracion = '5 años';
$c3->Alumnos[] = $a6;
$c3->Alumnos[] = $a7;

$f = new Facultad();
$f->NombreFacultad = 'ISEI';
$f->Decano = 'Pepe Machado';
$f->Carreras[] = $c;
$f->Carreras[] = $c1;

$f1 = new Facultad();
$f1->NombreFacultad = 'N°137';
$f1->Decano = 'Alberto Gimenez';
$f1->Carreras[] = $c2;
$f1->Carreras[] = $c3;


$u= new Universidad();
$u->NombreUniversidad = 'San Martin';
$u->Facultades[] = $f;
$u->Facultades[] = $f1;

$u->MostrarUniversidad();