<?php
//Empezar a programar en php = <?php
//Programa para imprimir mensaje de bienvenida
//Creado por Alan Acosta Madru
//09/09/25
//AppWeb1.php
class texto//Clase principal
{
    public $texto1="Bienvenidos a programacion de App Web";//Variable para crear texto
    public function imprimirtexto()//Metodos o una parte de la clase
    {
        echo $this->texto1;//Mostrar en pantalla
        print $this->texto1;//Imprimir
    }
}
$obj1= new texto;
$obj1->imprimirtexto();
//Para terminar el codigo en php = >?
?>