<?php
// Incluye la clase para conectar a la base de datos
require_once "lb_Db.php";

class lb_Game {
    // Propiedad privada que almacena la conexión a la BD
    private $db;

    // Constructor: se ejecuta cuando se crea una instancia de la clase
    public function __construct() {
        // Crea una conexión a la base de datos
        $this->db = (new lb_Db())->getConnection();
    }

    // Método que guarda una partida en la tabla lb_games
    public function lb_guardarPartida($userMove, $cpuMove, $resultado) {
        // Consulta SQL para insertar una nueva fila en la tabla
        $sql = "INSERT INTO lb_games (user_id, user_move, opponent_move, result)
                VALUES (1, ?, ?, ?)";

        // Prepara la consulta (evita inyección SQL)
        $stmt = $this->db->prepare($sql);
        // Vincula los parámetros a la consulta ("sss" = string, string, string)
        $stmt->bind_param("sss", $userMove, $cpuMove, $resultado);
        // Ejecuta la consulta
        $stmt->execute();

        // Actualiza el puntaje después de guardar la partida
        $this->lb_actualizarPuntaje($resultado);
    }

    // Método privado que actualiza el puntaje en la tabla lb_scores
    private function lb_actualizarPuntaje($resultado) {
        // Determina qué campo actualizar según el resultado
        $campo = $resultado === "win" ? "wins" :
                 ($resultado === "lose" ? "losses" : "draws");

        // Consulta SQL que incrementa el campo correspondiente
        $sql = "UPDATE lb_scores SET $campo = $campo + 1 WHERE user_id = 1";
        // Ejecuta la consulta
        $this->db->query($sql);
    }

    // Método que obtiene el puntaje actual desde la base de datos
    public function lb_getPuntaje() {
        // Consulta SQL que obtiene los contadores de victorias, derrotas y empates
        $sql = "SELECT wins, losses, draws FROM lb_scores WHERE user_id = 1";
        // Ejecuta la consulta
        $res = $this->db->query($sql);
        // Retorna un array asociativo con los datos
        return $res->fetch_assoc();
    }
}
