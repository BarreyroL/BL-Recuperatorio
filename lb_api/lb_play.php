<?php
// Especifica que la respuesta será JSON
header("Content-Type: application/json");

// Incluye la clase que maneja la lógica del juego
require_once "../lb_classes/lb_Game.php";

// Lee los datos JSON enviados desde JavaScript
// file_get_contents("php://input") obtiene el cuerpo de la solicitud
// json_decode(..., true) convierte el JSON a un array asociativo
$data = json_decode(file_get_contents("php://input"), true);

// Extrae la jugada del usuario
$userMove = $data["userMove"];
// Extrae la jugada de la CPU
$cpuMove  = $data["cpuMove"];
// Extrae el resultado (win, lose, draw)
$resultado = $data["resultado"];

// Crea una nueva instancia de la clase lb_Game
$game = new lb_Game();
// Llama al método que guarda la partida en la base de datos
$game->lb_guardarPartida($userMove, $cpuMove, $resultado);

// Devuelve una respuesta JSON indicando que todo fue exitoso
echo json_encode(["status" => "ok"]);
?>
