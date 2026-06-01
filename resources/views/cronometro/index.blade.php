<!DOCTYPE html>
<html>
<head>
    <title>Cronómetro Online</title>
</head>
<body>

    <h1>Cronómetro Online</h1>

    <h2 id="cronometro">00:00:00</h2>

    <button onclick="iniciar()">Iniciar</button>
    <button onclick="pausar()">Pausar</button>
    <button onclick="reiniciar()">Reiniciar</button>
    <button onclick="registrarVuelta()">Registrar Vuelta</button>

    <hr>

    <h2>Registro de vueltas</h2>

    <ul id="vueltas"></ul>

    <script>

        let segundos = 0;
        let intervalo = null;

        function actualizarTiempo() {

            let horas = Math.floor(segundos / 3600);
            let minutos = Math.floor((segundos % 3600) / 60);
            let seg = segundos % 60;

            horas = String(horas).padStart(2, '0');
            minutos = String(minutos).padStart(2, '0');
            seg = String(seg).padStart(2, '0');

            document.getElementById("cronometro").textContent =
                horas + ":" + minutos + ":" + seg;
        }

        function iniciar() {

            if (intervalo === null) {

                intervalo = setInterval(function () {
                    segundos++;
                    actualizarTiempo();
                }, 1000);

            }
        }

        function pausar() {

            clearInterval(intervalo);
            intervalo = null;

        }

        function reiniciar() {

            clearInterval(intervalo);
            intervalo = null;
            segundos = 0;

            actualizarTiempo();

            document.getElementById("vueltas").innerHTML = "";

        }

        function registrarVuelta() {

            let lista = document.getElementById("vueltas");

            let item = document.createElement("li");

            item.textContent =
                document.getElementById("cronometro").textContent;

            lista.appendChild(item);

        }

    </script>

</body>
</html>