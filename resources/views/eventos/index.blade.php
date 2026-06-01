<!DOCTYPE html>
<html>
<head>
    <title>Calendario de Eventos</title>
</head>
<body>

    <h1>Calendario de Eventos</h1>

    <input type="text" id="evento" placeholder="Nombre del evento">

    <input type="date" id="fecha">

    <button onclick="agregarEvento()">Agregar Evento</button>

    <h3>Próximos Eventos</h3>

    <ul id="listaEventos">
        <li>
            Exposición MVC - 05/06/2026
            <button onclick="editarEvento(this)">Editar</button>
            <button onclick="eliminarEvento(this)">Eliminar</button>
        </li>

        <li>
            Entrega Proyecto - 10/06/2026
            <button onclick="editarEvento(this)">Editar</button>
            <button onclick="eliminarEvento(this)">Eliminar</button>
        </li>
    </ul>

<script>

function agregarEvento() {

    let evento = document.getElementById("evento").value;
    let fecha = document.getElementById("fecha").value;

    if(evento === "" || fecha === "") {
        alert("Complete todos los campos");
        return;
    }

    let lista = document.getElementById("listaEventos");

    let nuevoEvento = document.createElement("li");

    nuevoEvento.innerHTML =
        evento + " - " + fecha +
        ' <button onclick="editarEvento(this)">Editar</button>' +
        ' <button onclick="eliminarEvento(this)">Eliminar</button>';

    lista.appendChild(nuevoEvento);

    alert("Evento registrado correctamente");

    alert("Recordatorio creado para el evento");

    document.getElementById("evento").value = "";
    document.getElementById("fecha").value = "";
}

function editarEvento(boton) {

    let li = boton.parentElement;

    let textoActual = li.childNodes[0].textContent;

    let nuevoTexto = prompt(
        "Editar evento:",
        textoActual
    );

    if(nuevoTexto != null && nuevoTexto != "") {

        li.childNodes[0].textContent = nuevoTexto;
    }
}

function eliminarEvento(boton) {

    if(confirm("¿Desea eliminar este evento?")) {

        boton.parentElement.remove();

        alert("Evento eliminado");
    }
}

</script>

</body>
</html>