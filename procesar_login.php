<?php
session_start();
require_once 'db.php'; // Incluimos tu archivo de conexión

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_input = $_POST['usuario'];
    $pass_input = $_POST['password'];

    // Usamos tu función para conectar a MariaDB
    $db = conectarMariaDB();

    // Buscamos al usuario por su nombre
    $stmt = $db->prepare("SELECT * FROM usuarios WHERE usuario = :u");
    $stmt->execute(['u' => $user_input]);
    $usuario = $stmt->fetch();

    // Verificamos si existe y si la contraseña coincide con el hash
    if ($usuario && password_verify($pass_input, $usuario['password_hash'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        
        // Si es correcto, mandamos al slider
        header("Location: dashboard_slider.php");
    } else {
        echo "Usuario o contraseña incorrectos.";
    }
}
?>