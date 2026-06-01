<h1>Sistema de Reservas</h1>

<form action="/reservas" method="POST">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre" placeholder="Ingrese nombre">

    <br><br>

    <label>Fecha:</label>
    <input type="date" name="fecha">

    <br><br>

    <label>Hora:</label>
    <input type="time" name="hora">

    <br><br>

    <button type="submit">Reservar</button>
</form>

<h3>Reservas Registradas</h3>

<ul id="listaReservas">
    @if(isset($nombre))
        <li>
            {{ $nombre }} - {{ $fecha }} - {{ $hora }}
            <button onclick="cancelarReserva(this)">
                Cancelar Reserva
            </button>
        </li>
    @endif
</ul>

<script>
function cancelarReserva(boton) {
    boton.parentElement.remove();
    alert("Reserva cancelada correctamente");
}
</script>