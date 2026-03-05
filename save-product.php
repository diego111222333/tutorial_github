<?php
include("db.php");
if ((isset($_POST["save_product"]))){
    //echo "guardando";
    $nombre_producto = $_POST["nombre_producto"];
    $cantidad= $_POST["cantidad"];
    $precio_unitario = $_POST["precio_unitario"];
    $descripcion= $_POST["descripcion"];
    $proveedor= $_POST["proveedor"];
    $fecha_vencimiento= $_POST["fecha_vencimiento"];
    echo $title."-".$description.".";
    $query="INSERT INTO productos(nombre_producto,cantidad,precio_unitario,descripcion,proveedor,fecha_vencimiento)
     VALUES ('$nombre_producto',$cantidad,$precio_unitario,'$descripcion','$proveedor','$fecha_vencimiento')";
    $resultado= mysqli_query($conn, $query);}
    if (!$resultado){
        die("Consulta fallida");
}
    $_SESSION["message"] = "Producto registrado satisfactoriamente";
    $_SESSION["message_type"] = "success";
    header("location: index-products.php");
?>