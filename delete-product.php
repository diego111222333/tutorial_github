<?php 
    include("db.php");
    if(isset($_GET["id"])){
        $id = $_GET["id"];
        $query="DELETE FROM productos WHERE id= $id";
        $resultado=mysqli_query($conn, $query);
        if(!$resultado){
            die("Consulta fallada");
    }
    $_SESSION["message"] = "Producto Eliminado satisfactoriamente";
    $_SESSION["message_type"] = "danger";
    header("location: index-products.php");
    }
?>