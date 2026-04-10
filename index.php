<?php
session_start();

if(!isset($_SESSION['agendamentos'])) {
    $_SESSION['agendamentos'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $agendamento = [
        "cliente" => $_POST["cliente"],
        "barbeiro" => $_POST["barbeiro"],
        "servico" => $_POST["servico"],
        "data" => $_POST["data"]
    ];

    $_SESSION['agendamentos'][] = $agendamento;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Sistema barbearia</h2>

    <form method="POST">
    Cliente: <input type="text" name="cliente" required><br><br>

    Barbeiro: <input type="text" name="barbeiro" required><br><br>

    Serviço: <input type="text" name="servico" required><br><br>

    Data: <input type="datetime-local" name="data" required><br><br>

    <button type="submit">Agendar</button>
</form>

<hr>

<h3>📋 Agendamentos</h3>

<table border="1">
<tr>
    <th>Cliente</th>
    <th>Barbeiro</th>
    <th>Serviço</th>
    <th>Data</th>
</tr>

<?php
foreach ($_SESSION['agendamentos'] as $a) {
    echo "<tr>";
    echo "<td>{$a['cliente']}</td>";
    echo "<td>{$a['barbeiro']}</td>";
    echo "<td>{$a['servico']}</td>";
    echo "<td>{$a['data']}</td>";
    echo "</tr>";
}
?>

</table>
</body>
</html>