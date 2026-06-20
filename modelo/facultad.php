<?php

class Facultad
{
    public $Nombre;
    public $Direccion;
    public $Carreras=[];

    public function MostrarFacultad(){
        echo 'Nombre: '.$this->Nombre .  '<br>';
        echo 'Direccion: '.$this->Direccion .  '<br>';
    
        foreach ($this->Carreras as $carr) {
            
            echo $carr->Nombre. '<br>';
            echo $carr->Duracion. '<br>';
            foreach($carr->Alumnos as $alum) {
            echo $alum->Nombre. '<br>';
            echo $alum->Apellido. '<br>';
            echo $alum->Legajo. '<br>';
            }
        
            }
        }
}