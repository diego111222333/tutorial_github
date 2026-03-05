<?php include("db.php");?>
<?php include("includes/header.php");?>

    <!--<h1>Hola Mundo</h1>-->
    <div class="container p-4">
        <div class="row">
            <center>
            <div class="col-md-6">
                <?php if(isset($_SESSION["message"])){?>
                    <div class="alert alert-<?= $_SESSION["message_type"]; ?> alert-dismissible fade show" role="alert">
                    <?= $_SESSION["message"] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php session_unset(); } ?>
                <div class="card card-body">
                    <form action="save-product.php" method="POST">
                        <div class="text-center">
                            <h1 class="text-light bg-dark fw-bold">Registrar Nuevo Producto</h1>
                        </div>
                        <div class="form-group">
                            <label for="nombre_producto" class="fw-bold">Nombre del producto:</label>
                            <input type="text" name="nombre_producto" class="form-control"
                            placeholder="Nombre del producto" required>
                        </div>
                        <div class="form-group">
                            <label for="cantidad" class="fw-bold">Cantidad:</label>
                            <input type="number" name="cantidad" class="form-control"
                            placeholder="Cantidad del producto" required step="1" min="0">
                        </div>
                        <div class="form-group">
                            <label for="precio_unitario" class="fw-bold">precio_unitario:</label>
                            <input type="number" name="precio_unitario" class="form-control"
                            placeholder="Precio unitario" required min="0" max="10000" step="0.001">
                        </div>
                        <div class="form-group">
                            <label for="descripcion" class="fw-bold">Descripcion:</label>
                            <textarea name="descripcion" rows="2" class="form-control"
                            placeholder="Descripcion de la tarea"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="proveedor" class="fw-bold">proveedor:</label>
                            <input type="text" name="proveedor" class="form-control"
                            placeholder="Nombre del proveedor" required>
                        </div>
                        <div class="form-group">
                            <label for="fecha_vencimiento" class="fw-bold">fecha_vencimiento:</label>
                            <input type="date" name="fecha_vencimiento" class="form-control"
                            placeholder="Fecha de vencimiento del producto" required>
                        </div>
                        <button type="submit" name="save_product" class="btn btn-success btn-block">Registrar</button>
                    </form>
                </div>

            </div>
            </center>
            <center>
                <div class="col-md-10 mt-4">
                <div class="text-center">
                    <h1 class="text-light bg-dark fw-bold">Lista de productos registrados:</h1>
                </div><br>
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Descripcion</th>
                        <th>proveedor</th>
                        <th>fecha de vencimiento</th>
                        <th>Fecha de creación</th>
                        <th>Fecha de actualización</th>
                        <th>Acciones</th>
                    </thead>
                    <tbody class="table-warning">
                        <?php 
                        $query="SELECT * FROM productos";
                        $resultado_productos =mysqli_query($conn, $query);
                        while($row= mysqli_fetch_array($resultado_productos)){ ?>
                        <tr>
                            <td><?php echo $row["nombre_producto"] ?></td>
                            <td><?php echo $row["cantidad"] ?></td>
                            <td><?php echo $row["precio_unitario"] ?></td>
                            <td><?php echo $row["descripcion"] ?></td>
                            <td><?php echo $row["proveedor"] ?></td>
                            <td><?php echo $row["fecha_vencimiento"] ?></td>
                            <td><?php echo $row["fecha_actualizacion"] ?></td>
                            <td><?php echo $row["created_at"] ?></td>
                            <td>
                                <a href="edit-product.php?id=<?php echo $row["id"]?>" class="btn btn-outline-success"><i class="bi bi-pencil-square"></i></a>
                                <a href="delete-product.php?id=<?php echo $row["id"]?>" class="btn btn-outline-danger"><i class="bi bi-trash3"></i></a>
                            </td>
                        </tr>

                        <?php }?>
                    </tbody>
                    
                </table>
            </div>
            </center>
            
        </div>

    </div>


<?php include("includes/footer.php");?>


