<?php
// Cargar la configuración de base de datos (constantes de conexión)
require_once "lb_config/lb_db_config.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Especifica que el documento está en español -->
    <meta charset="UTF-8">
    <!-- Título que aparece en la pestaña del navegador -->
    <title>Piedra, Papel o Tijera - LB</title>
    <!-- Vincula el archivo CSS para los estilos -->
    <link rel="stylesheet" href="lb_assets/lb_css/lb_estilos.css">
</head>

<body>

    <!-- Encabezado del sitio -->
    <header class="lb_header">
        <h1 class="lb_titulo">Piedra, Papel o Tijera</h1>
    </header>

    <!-- Contenedor principal -->
    <main class="lb_contenedor">

        <!-- Sección del juego: muestra las opciones para jugar -->
        <section class="lb_tablero">
            <h2 class="lb_subtitulo">Elegí tu jugada</h2>

            <!-- Contenedor de las tres opciones del juego -->
            <div class="lb_opciones">
                <!-- Cada imagen tiene un atributo data-move que indica qué jugada representa -->
                <img src="lb_assets/lb_imagenes/lb_piedra.png" alt="Piedra" class="lb_opcion" data-move="piedra">
                <img src="lb_assets/lb_imagenes/lb_papel.png" alt="Papel" class="lb_opcion" data-move="papel">
                <img src="lb_assets/lb_imagenes/lb_tijera.png" alt="Tijera" class="lb_opcion" data-move="tijera">
            </div>

            <!-- Div donde se mostrará el resultado de cada partida -->
            <div class="lb_resultado" id="lb_resultado">
                Seleccioná una jugada para comenzar.
            </div>
        </section>

        <!-- Sección que muestra el puntaje acumulado -->
        <section class="lb_puntaje">
            <h2 class="lb_subtitulo">Puntaje</h2>
            <!-- Estos spans se actualizan dinámicamente desde JavaScript -->
            <p>Victorias: <span id="lb_wins">0</span></p>
            <p>Derrotas: <span id="lb_losses">0</span></p>
            <p>Empates: <span id="lb_draws">0</span></p>
        </section>

    </main>

    <!-- Vincula el archivo JavaScript que maneja toda la lógica del juego -->
    <script src="lb_assets/lb_js/lb_main.js"></script>
</body>
</html>
