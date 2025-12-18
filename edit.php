<?php
session_start();
include 'db.php';


if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = ("select * from auto Where idAuto = $id");

    $resultado = $conn->query($sql);

    $auto = $resultado->fetch_assoc();
    
}
//eliminar
if(isset($_POST['actualizar'])){

    $id = $_POST['id'];
    $modelo = $_POST['modelo'];
    $tipo = $_POST['tipo'];
    
    $ruta_final = $_POST['foto_antigua'];

    if(!empty($_FILES['foto']['name'])){
        $nombre_foto = time()."_".$_FILES['foto']['name'];
        $ruta_final = './fotos/'.$nombre_foto;

        move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_final);
    }

    $sql = ("UPDATE auto SET modelo = '$modelo' , tipo = '$tipo', foto ='$ruta_final' WHERE idAuto = '$id'");

    $conn->query($sql);

    header("Location: index.php");
}

?>

<html>
<head>
    <title>Concesionaria</title>
</head>
<body>
    <h1>Edita tu carro</h1>

    <form action="" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?php echo $auto['idAuto'];?>">
        <input type="hidden" name="foto_antigua" value="<?php echo $auto['foto'];?>">
        <label for="">Modelo</label>
        <input type="text" name="modelo" value ="<?php echo $auto['modelo'];?>"><br>
        <label for="">tipo</label>
        <input type="text" name="tipo" value ="<?php echo $auto['tipo'];?>"><br>
        <label for="">FOTO</label><br>
        <img src="<?php echo $auto['foto'];?>" alt="" width="150">
        <input type="file" name="foto"><br>

        <button type="submit" name="actualizar">Actualizar</button>

    </form>
</body>
</html>