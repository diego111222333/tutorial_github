<?php 
    include("db.php");
    if(isset($_GET["id"])){
        $id = $_GET["id"];
        $query="DELETE FROM tasks WHERE id= $id";
        $resultado=mysqli_query($conn, $query);
        if(!$resultado){
            die("Consulta fallada");
    }
    $_SESSION["message"] = "Tarea Eliminada satisfactoriamente";
    $_SESSION["message_type"] = "danger";
    header("location: index.php");
    }
?>