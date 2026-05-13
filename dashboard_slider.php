<?php
session_start();
require_once 'db.php'; // Aquí están tus funciones de conexión

// 1. SEGURIDAD: Si alguien intenta entrar a esta URL sin loguearse, lo sacamos
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// 2. OBTENER DATOS: Conectamos a Postgres para traer el slider
$conn_pg = conectarPostgres();
$query = "SELECT * FROM imagenes_slider ORDER BY orden ASC";
$result = pg_query($conn_pg, $query);

if (!$result) {
    die("Error al recuperar imágenes de Postgres");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Slider - Ingeniería</title>
    <style>
        body { font-family: sans-serif; text-align: center; background: #f4f4f4; }
        .slider-container { max-width: 600px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .slide { display: none; }
        .active { display: block; }
        img { width: 100%; height: 300px; object-fit: cover; border-radius: 4px; }
        .btn { padding: 10px 20px; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>

    <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?></h1>
    <p>Has iniciado sesión correctamente con MariaDB.</p>
    <a href="logout.php">Cerrar Sesión</a>

    <div class="slider-container">
        <?php 
        $es_primero = true;
        while ($row = pg_fetch_assoc($result)): 
        ?>
            <div class="slide <?php echo $es_primero ? 'active' : ''; ?>">
                <h3><?php echo htmlspecialchars($row['titulo']); ?></h3>
                <img src="<?php echo htmlspecialchars($row['url_imagen']); ?>" alt="Slider">
            </div>
        <?php 
            $es_primero = false;
        endwhile; 
        ?>

        <div class="controles">
            <button class="btn" onclick="cambiarSlide(-1)">Anterior</button>
            <button class="btn" onclick="cambiarSlide(1)">Siguiente</button>
        </div>
    </div>

    <script>
        let slideIndex = 0;
        const slides = document.querySelectorAll('.slide');

        function cambiarSlide(n) {
            slides[slideIndex].classList.remove('active');
            slideIndex = (slideIndex + n + slides.length) % slides.length;
            slides[slideIndex].classList.add('active');
        }
    </script>

</body>
</html>