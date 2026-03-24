<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda De Eventos da ETEC</title>
</head>
<body>
    <h1>Agenda de Eventos da ETEC</h1>
    <h2>Luis Gabriel</h2>
<hr>
    <h2>Consultar Eventos</h2>
    <p><a href="api_eventosGet.php">Clique aqui </a>para ver o resultado em GET</p>
    <form action="api_eventosPost.php" method="POST">
        <label>Título:</label><br>
        <input type="text" name="titulo" required><br><br>

        <label>Data:</label><br>
        <input type="date" name="data" required><br><br>

        <label>Local:</label><br>
        <input type="text" name="local" ><br><br>

        <button type="submit">Cadastrar</button>
    </form>
    
</body>
</html>