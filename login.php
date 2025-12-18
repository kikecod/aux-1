<?php
session_start(); // INICIAR SESION SIEMPRE ARRIBA
include 'db.php';

if (isset($_POST['ingresar'])) {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    // Consulta simple (estilo examen)
    // OJO: En la vida real se usa password_hash, para examen usaremos texto plano
    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND password = '$password'";
    
    $resultado = $conn->query($sql);

    // Si encuentra 1 fila, es que el usuario existe
    if ($resultado->num_rows > 0) {
        $_SESSION['usuario_logueado'] = $usuario; // Guardamos el nombre en la "mochila" (sesion)
        header("Location: index.php"); // Lo dejamos pasar
    } else {
        echo "Contraseña incorrecta";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h1>Iniciar Sesión</h1>
    <form action="" method="POST">
        <label>Usuario:</label><br>
        <input type="text" name="usuario" required><br>
        
        <label>Contraseña:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit" name="ingresar">ENTRAR</button>
    </form>
</body>
</html>