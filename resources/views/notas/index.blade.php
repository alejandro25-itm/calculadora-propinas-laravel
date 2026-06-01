<!DOCTYPE html>
<html>
<head>
    <title>Gestor de Notas</title>
</head>
<body>

    <h1>Gestor de Notas</h1>

    <form action="/notas" method="POST">
        @csrf

        <label>Título:</label><br>
        <input type="text" name="titulo"><br><br>

        <label>Categoría:</label><br>
        <select name="categoria">
            <option>Estudio</option>
            <option>Trabajo</option>
            <option>Personal</option>
        </select><br><br>

        <label>Nota:</label><br>
        <textarea name="nota" rows="4" cols="40"></textarea><br><br>

        <button type="submit">Guardar Nota</button>
    </form>

    <hr>

    <h2>Buscar Nota</h2>

    <input type="text" placeholder="Buscar...">

    <hr>

    <h2>Notas Guardadas</h2>

    @if(isset($notas))
        <ul>
            @foreach($notas as $nota)
                <li>
                    {{ $nota['categoria'] }} -
                    {{ $nota['titulo'] }} :
                    {{ $nota['contenido'] }}
                </li>
            @endforeach
        </ul>
    @endif

</body