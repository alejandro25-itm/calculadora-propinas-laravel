<!DOCTYPE html>
<html>
<head>
    <title>Generador de Contraseñas</title>
</head>
<body>

    <h1>Generador de Contraseñas</h1>

    <label>Longitud:</label>
    <input type="number" id="longitud" min="4" max="50" value="12">

    <button onclick="generarPassword()">Generar</button>

    <br><br>

    <label>
        <input type="checkbox" id="mayusculas" checked>
        Mayúsculas
    </label>

    <br>

    <label>
        <input type="checkbox" id="minusculas" checked>
        Minúsculas
    </label>

    <br>

    <label>
        <input type="checkbox" id="numeros" checked>
        Números
    </label>

    <br>

    <label>
        <input type="checkbox" id="simbolos">
        Símbolos
    </label>

    <br><br>

    <h3 id="resultado"></h3>

    <script>

        function generarPassword() {

            let longitud = document.getElementById("longitud").value;

            let caracteres = "";

            if (document.getElementById("mayusculas").checked) {
                caracteres += "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
            }

            if (document.getElementById("minusculas").checked) {
                caracteres += "abcdefghijklmnopqrstuvwxyz";
            }

            if (document.getElementById("numeros").checked) {
                caracteres += "0123456789";
            }

            if (document.getElementById("simbolos").checked) {
                caracteres += "@#$%&*!?";
            }

            if (caracteres === "") {
                alert("Seleccione al menos un tipo de carácter");
                return;
            }

            let password = "";

            for (let i = 0; i < longitud; i++) {
                let indice = Math.floor(Math.random() * caracteres.length);
                password += caracteres[indice];
            }

            document.getElementById("resultado").innerHTML =
                "Contraseña Generada: <b>" + password + "</b>";
        }

    </script>

</body>
</html>