<?php
// Incluye el archivo de configuración con las credenciales de la BD
require_once __DIR__ . "/../lb_config/lb_db_config.php";

class lb_Db {
    // Propiedad privada que almacena la conexión
    private $conn;

    // Constructor: se ejecuta cuando se crea una instancia de la clase
    public function __construct() {
        // Crea una conexión a MySQL usando los datos de configuración
        $this->conn = new mysqli(LB_DB_HOST, LB_DB_USER, LB_DB_PASS, LB_DB_NAME);

        // Verifica si hubo error en la conexión
        if ($this->conn->connect_error) {
            // Si hay error, muestra el mensaje y detiene la ejecución
            die("Error de conexión: " . $this->conn->connect_error);
        }
    }

    // Método que retorna la conexión para ser usada por otras clases
    public function getConnection() {
        return $this->conn;
    }
}
?>
