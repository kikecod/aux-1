<?php
session_start();
include 'db.php';
//eliminar
if(isset($_POST['crear'])){
    $modelo = $_POST['modelo'];
    $tipo = $_POST['tipo'];
    

    $nombre_foto = time()."_".$_FILES['foto']['name'];
    $ruta_final = './fotos/'.$nombre_foto;

    move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_final);

    $sql = ("INSERT INTO auto (modelo, tipo, foto) VALUES ('$modelo', '$tipo','$ruta_final')");

    $conn->query($sql);

    header("Location: index.php");
}
if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = ("delete from auto Where idAuto = $id");

    $conn->query($sql);

    header("Location: index.php");
}
?>

<html>
<head>
    <title>Concesionaria</title>
</head>
<body>
    <h1>Bienvenido al sistema de concesionario</h1>

    <h1>Bienvenido al sistema de concesionario</h1>
    <p>Hola, <?php echo $_SESSION['usuario_logueado']; ?> | <a href="logout.php">Cerrar Sesión</a></p>

    <form action="" method="POST" enctype="multipart/form-data">
        <label for="">Modelo</label>
        <input type="text" name="modelo"><br>
        <label for="">tipo</label>
        <input type="text" name="tipo"><br>
        <label for="">FOTO</label><br>
        <input type="file" name="foto"><br>

        <button type="submit" name="crear">Guardar</button>

    </form>

    <h2>Mis autos</h2>
    <table border = 1>
        <thead>
            <tr>
                <th>ID</th>
                <th>Modelo</th>
                <th>Tipo</th>
                <th>Foto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $resultado = $conn->query("SELECT * FROM auto");
            while($fila = $resultado->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo $fila['idAuto'];?></td>
                    <td><?php echo $fila['modelo'];?></td>
                    <td><?php echo $fila['tipo'];?></td>
                    <td>
                        <img src="<?php echo $fila['foto'];?>" alt="" width = "150">
                    </td>
                    <td>
                        <a href="edit.php?id=<?php echo $fila['idAuto'];?>">Editar</a>
                        <a href="index.php?id=<?php echo $fila['idAuto'];?>">Eliminar</a>
                    </td>
                </tr>
            <?php }?>
            
        </tbody>
    </table>
</body>
</html>