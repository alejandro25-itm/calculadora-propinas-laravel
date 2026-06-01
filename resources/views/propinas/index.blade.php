<h1>Calculadora de Propinas</h1>

<form method="POST" action="/propinas">
    @csrf

    <label>Total Cuenta:</label>
    <input type="number" name="total">

    <br><br>

    <label>Porcentaje:</label>
    <input type="number" name="porcentaje">

    <br><br>

    <button type="submit">Calcular</button>
</form>

@if(isset($propina))
    <h3>Propina Calculada: ${{ $propina }}</h3>
@endif