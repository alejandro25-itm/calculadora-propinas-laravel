<!DOCTYPE html>
<html>
<head>
    <title>Plataforma de Recetas</title>
</head>
<body>

<h1>Plataforma de Recetas</h1>

<label>Nombre de la receta:</label>
<input type="text" id="nombre">

<br><br>

<label>Tipo de comida:</label>
<select id="tipo">
    <option>Desayuno</option>
    <option>Almuerzo</option>
    <option>Cena</option>
    <option>Postre</option>
</select>

<br><br>

<label>Ingredientes:</label>
<input type="text" id="ingredientes">

<br><br>

<button onclick="guardarReceta()">Guardar Receta</button>

<h2>Recetas Guardadas</h2>

<ul id="listaRecetas"></ul>

<script>
function guardarReceta() {

    let nombre = document.getElementById("nombre").value;
    let tipo = document.getElementById("tipo").value;
    let ingredientes = document.getElementById("ingredientes").value;

    let lista = document.getElementById("listaRecetas");

    let receta = document.createElement("li");

    receta.innerHTML =
        nombre + " | " +
        tipo + " | " +
        ingredientes +
        ' <button onclick="this.parentElement.remove()">Eliminar</button>';

    lista.appendChild(receta);

    document.getElementById("nombre").value = "";
    document.getElementById("ingredientes").value = "";
}
</script>

</body>
</html>