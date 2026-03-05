<?php include("db.php");?>
<?php include("includes/header.php");?>

    <!--<h1>Hola Mundo</h1>-->
    <div class="container p-4">
        <div class="row">
            <div class="col-md-4">
                <?php if(isset($_SESSION["message"])){?>
                    <div class="alert alert-<?= $_SESSION["message_type"]; ?> alert-dismissible fade show" role="alert">
                    <?= $_SESSION["message"] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php session_unset(); } ?>
                <div class="card card-body">
                    <form action="save-task.php" method="POST">
                        <div class="text-center">
                            <h1 class="text-light bg-dark fw-bold">Crear Nueva Tarea</h1>
                        </div>
                        <div class="form-group">
                            <label for="title" class="fw-bold">Nombre de la tarea:</label>
                            <input type="text" name="title" class="form-control"
                            placeholder="Título de la tarea" required>
                        </div>
                        <div class="form-group">
                            <label for="description" class="fw-bold">Descripcion:</label>
                            <textarea name="description" rows="2" class="form-control"
                            placeholder="Descripcion de la tarea"></textarea>
                        </div>
                        <button type="submit" name="save_task" class="btn btn-success btn-block">Guardar Tarea</button>
                    </form>

                </div>

            </div>
            <div class="col-md-8">
                <div class="text-center">
                    <h1 class="text-light bg-dark fw-bold">Lista de tareas creadas:</h1>
                </div><br>
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <th>Titulo</th>
                        <th>Descripcion</th>
                        <th>Fecha de creación</th>
                        <th>Fecha de actualización</th>
                        <th>Acciones</th>
                    </thead>
                    <tbody class="table-warning">
                        <?php 
                        $query="SELECT * FROM tasks";
                        $resultado_tareas =mysqli_query($conn, $query);
                        while($row= mysqli_fetch_array($resultado_tareas)){ ?>
                        <tr>
                            <td><?php echo $row["titulo"] ?></td>
                            <td><?php echo $row["descripcion"] ?></td>
                            <td><?php echo $row["created_at"] ?></td>
                            <td><?php echo $row["fecha_actualizacion"] ?></td>
                            <td>
                                <a href="edit-task.php?id=<?php echo $row["id"]?>" class="btn btn-outline-success"><i class="bi bi-pencil-square"></i></a>
                                <a href="delete-task.php?id=<?php echo $row["id"]?>" class="btn btn-outline-danger"><i class="bi bi-trash3"></i></a>
                            </td>
                        </tr>

                        <?php }?>
                        
                    </tbody>
                    
                </table>
            </div>
        </div>

    </div>


<?php include("includes/footer.php");?>


