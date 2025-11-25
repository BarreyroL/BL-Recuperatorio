<?php
// Especifica que la respuesta será JSON
header("Content-Type: application/json");

// Incluye la clase que maneja la lógica del juego
require_once "../lb_classes/lb_Game.php";

// Crea una nueva instancia de la clase lb_Game
$game = new lb_Game();
// Obtiene el puntaje de la base de datos
$puntaje = $game->lb_getPuntaje();

// Envía el puntaje como JSON al navegador
echo json_encode($puntaje);
?>
