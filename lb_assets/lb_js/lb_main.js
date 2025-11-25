// Función que determina quién gana comparando las jugadas
function lb_decidirGanador(userMove, cpuMove) {
    // Si ambos eligieron lo mismo, es un empate
    if (userMove === cpuMove) return "draw";

    // Objeto con las reglas: cada jugada vence a otra
    const reglas = {
        piedra: "tijera",    // piedra vence a tijera
        papel: "piedra",     // papel vence a piedra
        tijera: "papel"      // tijera vence a papel
    };

    // Si la jugada del usuario vence a la de la CPU, retorna "win", sino "lose"
    return reglas[userMove] === cpuMove ? "win" : "lose";
}

// Función asincrónica que envía la partida jugada a la base de datos
async function lb_registrarPartida(userMove, cpuMove, resultado) {
    // Realiza una solicitud POST al servidor
    await fetch("lb_api/lb_play.php", {
        method: "POST",  // Método POST para enviar datos
        headers: { "Content-Type": "application/json" },  // Especifica que enviamos JSON
        // Convierte los datos a JSON y los envía en el cuerpo de la solicitud
        body: JSON.stringify({ userMove, cpuMove, resultado })
    });
}

// Función que obtiene el puntaje actualizado desde la base de datos
async function lb_actualizarPuntajeDesdeBD() {
    // Realiza una solicitud GET al servidor para obtener el puntaje
    const res = await fetch("lb_api/lb_score.php");
    // Convierte la respuesta JSON a un objeto JavaScript
    const data = await res.json();

    // Actualiza los spans en el HTML con los valores de la base de datos
    document.getElementById("lb_wins").textContent = data.wins;
    document.getElementById("lb_losses").textContent = data.losses;
    document.getElementById("lb_draws").textContent = data.draws;
}

// Selecciona todas las imágenes con la clase "lb_opcion"
const opciones = document.querySelectorAll(".lb_opcion");
// Selecciona el div donde se mostrará el resultado
const resultadoDiv = document.getElementById("lb_resultado");

// Por cada opción de juego, agrega un evento de click
opciones.forEach(op => {
    op.addEventListener("click", async () => {
        // Obtiene la jugada del usuario del atributo data-move de la imagen
        const userMove = op.dataset.move;

        // Array con todas las jugadas posibles
        const jugadas = ["piedra", "papel", "tijera"];
        // La CPU elige aleatoriamente una jugada
        const cpuMove = jugadas[Math.floor(Math.random() * 3)];

        // Determina quién ganó comparando las jugadas
        const resultado = lb_decidirGanador(userMove, cpuMove);

        // Envía la partida a la base de datos
        await lb_registrarPartida(userMove, cpuMove, resultado);

        // Obtiene el puntaje actualizado desde la base de datos
        await lb_actualizarPuntajeDesdeBD();

        // Muestra el resultado en el HTML con formato
        resultadoDiv.innerHTML = `
            Elegiste <b>${userMove}</b> — La CPU eligió <b>${cpuMove}</b> <br><br>
            Resultado: <span class="lb_${resultado}">${resultado.toUpperCase()}</span>
        `;
    });
});

// Carga el puntaje cuando se abre la página
lb_actualizarPuntajeDesdeBD();
