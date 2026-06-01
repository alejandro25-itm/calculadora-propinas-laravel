<!DOCTYPE html>
<html>
<head>
    <title>Juego de Memoria</title>
</head>
<body>

<h1>Juego de Memoria</h1>

<label>Nivel:</label>

<select id="nivel">
    <option value="4">Fácil</option>
    <option value="8">Medio</option>
    <option value="12">Difícil</option>
</select>

<br><br>

<h3>Puntaje: <span id="puntaje">0</span></h3>

<button onclick="iniciarJuego()">Iniciar Juego</button>

<br><br>

<div id="tablero"></div>

<script>

let primeraCarta = null;
let segundaCarta = null;
let bloqueado = false;
let puntaje = 0;

function iniciarJuego() {

    puntaje = 0;
    document.getElementById("puntaje").innerHTML = puntaje;

    let cantidad = parseInt(
        document.getElementById("nivel").value
    );

    let simbolos = [
        "🍎","🍎",
        "🍌","🍌",
        "🍇","🍇",
        "🍉","🍉",
        "🍓","🍓",
        "🍍","🍍"
    ];

    simbolos = simbolos.slice(0, cantidad);

    simbolos.sort(() => Math.random() - 0.5);

    let tablero = document.getElementById("tablero");

    tablero.innerHTML = "";

    primeraCarta = null;
    segundaCarta = null;

    simbolos.forEach(simbolo => {

        let boton = document.createElement("button");

        boton.innerHTML = "?";

        boton.dataset.valor = simbolo;

        boton.style.width = "60px";
        boton.style.height = "60px";
        boton.style.margin = "5px";

        boton.onclick = function() {
            voltearCarta(this);
        };

        tablero.appendChild(boton);
    });
}

function voltearCarta(carta) {

    if (bloqueado) return;

    if (carta.innerHTML !== "?") return;

    carta.innerHTML = carta.dataset.valor;

    if (!primeraCarta) {

        primeraCarta = carta;

        return;
    }

    segundaCarta = carta;

    bloqueado = true;

    if (
        primeraCarta.dataset.valor ===
        segundaCarta.dataset.valor
    ) {

        puntaje++;

        document.getElementById("puntaje").innerHTML =
            puntaje;

        primeraCarta = null;
        segundaCarta = null;

        bloqueado = false;

    } else {

        setTimeout(() => {

            primeraCarta.innerHTML = "?";
            segundaCarta.innerHTML = "?";

            primeraCarta = null;
            segundaCarta = null;

            bloqueado = false;

        }, 1000);
    }
}

</script>

</body>
</html>