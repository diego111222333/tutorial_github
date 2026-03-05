<?php 
include("db.php");
if(isset($_GET["id"])){
    $id = $_GET["id"];
    $query="SELECT * FROM productos WHERE id=$id";
    $resultado = mysqli_query($conn,$query);
    if(mysqli_num_rows($resultado) == 1){
        $row=mysqli_fetch_array($resultado);
        $nombre_producto=$row["nombre_producto"];
        $cantidad=$row["cantidad"];
        $precio_unitario=$row["precio_unitario"];
        $descripcion=$row["descripcion"];
        $proveedor=$row["proveedor"];
        $fecha_vencimiento=$row["fecha_vencimiento"];
    }
}

if(isset($_POST["update"])){
    $id = $_GET["id"];
    $nombre_producto=$_POST["nombre_producto"];
        $cantidad=$_POST["cantidad"];
        $precio_unitario=$_POST["precio_unitario"];
        $descripcion=$_POST["descripcion"];
        $proveedor=$_POST["proveedor"];
        $fecha_vencimiento=$_POST["fecha_vencimiento"];
    $query= "UPDATE productos SET nombre_producto='$nombre_producto',cantidad=$cantidad,
    precio_unitario=$precio_unitario,descripcion='$descripcion',proveedor='$proveedor',
    fecha_vencimiento='$fecha_vencimiento' WHERE id=$id";
    $resultado = mysqli_query($conn,$query);
    $_SESSION["message"] = "Producto actualizado satisfactoriamente";
    $_SESSION["message_type"] = "primary";

    header("location: index-products.php");
}

?>

<?php include("includes/header.php") ?>
<div class="container p-4" >
    <div class="col-md-4 mx-auto">
        <div class="card card-body">
            <form action="edit-product.php?id=<?php echo $_GET["id"];?>" method="POST">
                <div class="form-group">
                            <label for="nombre_producto" class="fw-bold">Nombre del producto:</label>
                            <input type="text" name="nombre_producto" class="form-control"
                            placeholder="Nombre del producto" required value="<?php echo $nombre_producto?>">
                        </div>
                        <div class="form-group">
                            <label for="cantidad" class="fw-bold">Cantidad:</label>
                            <input type="number" name="cantidad" class="form-control"
                            placeholder="Cantidad del producto" required step="1" min="0"
                            value="<?php echo $cantidad?>">
                        </div>
                        <div class="form-group">
                            <label for="precio_unitario" class="fw-bold">precio_unitario:</label>
                            <input type="number" name="precio_unitario" class="form-control"
                            placeholder="Precio unitario" required min="0" max="10000" step="0.001"
                            value="<?php echo $precio_unitario?>">
                        </div>
                        <div class="form-group">
                            <label for="descripcion" class="fw-bold">Descripcion:</label>
                            <textarea name="descripcion" rows="2" class="form-control"
                            placeholder="Descripcion de la tarea"><?php echo $nombre_producto?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="proveedor" class="fw-bold">proveedor:</label>
                            <input type="text" name="proveedor" class="form-control"
                            placeholder="Nombre del proveedor" required
                            value="<?php echo $proveedor?>">
                        </div>
                        <div class="form-group">
                            <label for="fecha_vencimiento" class="fw-bold">fecha_vencimiento:</label>
                            <input type="date" name="fecha_vencimiento" class="form-control"
                            placeholder="Fecha de vencimiento del producto" required
                            value="<?php echo $fecha_vencimiento?>">
                        </div>
                <button type="submit" class="btn btn-success" name="update">
                    Actualizar
                </button>
                <a href="index-products.php" class="btn btn-secondary" rol="button">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php include("includes/footer.php") ?>