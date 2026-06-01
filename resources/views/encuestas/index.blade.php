<!DOCTYPE html>
<html>
<head>
    <title>Plataforma de Encuestas</title>
</head>
<body>

<h1>Plataforma de Encuestas</h1>

<h2>Crear Encuesta</h2>

<input type="text" id="pregunta" placeholder="Escribe una pregunta">

<button onclick="crearEncuesta()">
    Crear Encuesta
</button>

<hr>

<h2>Encuestas Activas</h2>

<div id="encuesta"></div>

<script>

let votosSi = 0;
let votosNo = 0;

function crearEncuesta() {

    let pregunta =
        document.getElementById("pregunta").value;

    if(pregunta === "") {
        alert("Ingrese una pregunta");
        return;
    }

    document.getElementById("encuesta").innerHTML =

    "<h3>" + pregunta + "</h3>" +

    "<button onclick='votarSi()'>Sí</button> " +

    "<button onclick='votarNo()'>No</button>" +

    "<h3>Resultados</h3>" +

    "<p>Sí: <span id='si'>0</span></p>" +

    "<p>No: <span id='no'>0</span></p>" +

    "<h3>Informe Visual</h3>" +

    "<div style='background:green;height:20px;width:0px' id='barraSi'></div><br>" +

    "<div style='background:red;height:20px;width:0px' id='barraNo'></div>";
}

function votarSi() {

    votosSi++;

    document.getElementById("si").innerHTML =
        votosSi;

    document.getElementById("barraSi").style.width =
        (votosSi * 30) + "px";
}

function votarNo() {

    votosNo++;

    document.getElementById("no").innerHTML =
        votosNo;

    document.getElementById("barraNo").style.width =
        (votosNo * 30) + "px";
}

</script>

</body>
</html>