<?php
include("db.php");
if ((isset($_POST["save_task"]))){
    //echo "guardando";
    $title = $_POST["title"];
    $description= $_POST["description"];
    echo $title."-".$description.".";
    $query="INSERT INTO tasks(titulo,descripcion) VALUES ('$title','$description')";
    $resultado= mysqli_query($conn, $query);}
    if (!$resultado){
    die("Consulta fallida");
}
    $_SESSION["message"] = "Tarea guardada satisfactoriamente";
    $_SESSION["message_type"] = "success";
    header("location: index.php");
?>