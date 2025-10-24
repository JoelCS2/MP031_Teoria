<!-- Formulario para añadir o editar php -->

<?php
session_start();
include_once "functions.php";

//primer paso: comprobar si venimos para editar o para añadir
$editMode = false; //nos dice si estamos editando o añadiendo
$id = null;
$nombre = $img = $poder = $desc = "";

//SI HAY UN ID EN LA URL, ESTAMOS EDITANDO
if (isset($_GET['id'])){
    $id = $_GET['id'];

    if (isset($_SESSION['personajes'][$id])){
        $editMode = true;
        $personaje = $_SESSION['personajes'][$id];
        $nombre = $personaje['nombre'];
        $img = $personaje['imagen'];
        $poder = $personaje['poder'];
        $desc = $personaje['descripcion'];
    }
}

//segundo paso: PROCESAR EL FORM(POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    //recogemos los datos del formulario
    $nombre = $_POST['nombre'];
    $img = $_POST['imagen'];
    $poder = $_POST['poder'];
    $desc = $_POST['descripcion'];

    if ($editMode) {
        //EDITANDO
        editarPersonaje($nombre, $img, $poder, $desc, $id);
        
    } else {
        //AÑADIENDO
        agregarPersonaje($nombre, $img, $poder, $desc);
    }

    //redireccionamos al index.php
    header("Location: index.php");
    exit();
}