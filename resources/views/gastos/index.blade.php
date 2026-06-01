<!DOCTYPE html>
<html>
<head>
    <title>Gestor de Gastos</title>
</head>
<body>

    <h1>Gestor de Gastos</h1>

    <label>Descripción:</label>
    <input type="text" id="descripcion" placeholder="Ingrese descripción">

    <br><br>

    <label>Categoría:</label>
    <select id="categoria">
        <option>Alimentación</option>
        <option>Transporte</option>
        <option>Educación</option>
        <option>Salud</option>
        <option>Entretenimiento</option>
    </select>

    <br><br>

    <label>Valor:</label>
    <input type="number" id="valor" placeholder="Ingrese valor">

    <br><br>

    <button onclick="guardarGasto()">Guardar</button>

    <h2>Lista de Gastos</h2>

    <table border="1">
        <thead>
            <tr>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Valor</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody id="tablaGastos">

        </tbody>
    </table>

    <h2>Resumen Mensual</h2>

    <p>Total Gastos: $<span id="total">0</span></p>

    <script>

        let total = 0;

        function guardarGasto() {

            let descripcion = document.getElementById("descripcion").value;
            let categoria = document.getElementById("categoria").value;
            let valor = parseFloat(document.getElementById("valor").value);

            if (descripcion === "" || isNaN(valor)) {
                alert("Complete todos los campos");
                return;
            }

            let tabla = document.getElementById("tablaGastos");

            let fila = document.createElement("tr");

            fila.innerHTML =
                "<td>" + descripcion + "</td>" +
                "<td>" + categoria + "</td>" +
                "<td>$" + valor + "</td>" +
                "<td><button onclick='eliminarGasto(this," + valor + ")'>Eliminar</button></td>";

            tabla.appendChild(fila);

            total += valor;
            document.getElementById("total").innerText = total;

            document.getElementById("descripcion").value = "";
            document.getElementById("valor").value = "";
        }

        function eliminarGasto(boton, valor) {

            boton.parentElement.parentElement.remove();

            total -= valor;

            document.getElementById("total").innerText = total;
        }

    </script>

</body>
</html>
