<!DOCTYPE html>
<html>
<head>
    <title>Lista de Tareas</title>
</head>
<body>

<h1>Lista de Tareas</h1>

<input type="text" id="tarea" placeholder="Escriba una tarea">

<button onclick="agregarTarea()">Agregar</button>

<h2>Tareas Pendientes</h2>

<ul id="listaTareas">
    <li>
        Estudiar Laravel
        <button onclick="completar(this)">✓</button>
        <button onclick="eliminar(this)">X</button>
    </li>

    <li>
        Realizar ejercicio MVC
        <button onclick="completar(this)">✓</button>
        <button onclick="eliminar(this)">X</button>
    </li>

    <li>
        Preparar exposición
        <button onclick="completar(this)">✓</button>
        <button onclick="eliminar(this)">X</button>
    </li>
</ul>

<script>

function agregarTarea() {

    let tarea = document.getElementById("tarea").value;

    if(tarea == ""){
        alert("Ingrese una tarea");
        return;
    }

    let lista = document.getElementById("listaTareas");

    let nueva = document.createElement("li");

    nueva.innerHTML =
        tarea +
        ' <button onclick="completar(this)">✓</button>' +
        ' <button onclick="eliminar(this)">X</button>';

    lista.appendChild(nueva);

    document.getElementById("tarea").value = "";
}

function completar(boton) {

    boton.parentElement.style.textDecoration = "line-through";
}

function eliminar(boton) {

    boton.parentElement.remove();
}

</script>

</body>
</html>