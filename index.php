<?php

require_once 'modelo/alumno.php';
require_once 'modelo/carrera.php';
require_once 'modelo/facultad.php';

$a=new Alumno();
$a->Nombre = 'MAIRA ';
$a->Apellido = 'Lopez';
$a->Legajo = '555';

$a1=new Alumno();
$a1->Nombre = 'Tatiana ';
$a1->Apellido = 'Martinez';
$a1->Legajo = '556';


$a2=new Alumno();
$a2->Nombre = 'Tito ';
$a2->Apellido = 'Boll';
$a2->Legajo = '557';

$a3=new Alumno();
$a3->Nombre = 'Carlos';
$a3->Apellido = 'Noll';
$a3->Legajo = '558';

$a4=new Alumno();
$a4->Nombre = 'Maria';
$a4->Apellido = 'Vutta';
$a4->Legajo = '559';

$c=new Carrera();
$c->Nombre = 'Abogacia';
$c->Duracion = '3';
$c->Alumnos[]= $a;
$c->Alumnos[]= $a1;
$c->Alumnos[]= $a2;

$c1=new Carrera();
$c1->Nombre = 'Veterinario';
$c1->Duracion = '3';
$c1->Alumnos[]= $a3;
$c1->Alumnos[]= $a4;



$f=new Facultad();
$f->Nombre = 'Mapeo';
$f->Carreras[] = $c;
$f->Carreras[] = $c1;




$f->MostrarFacultad();