<?php
$appName = "Prueba Colaboracion Docker + GitHub";
$collaborator = "Pendiente de asignar";
$serverTime = date("Y-m-d H:i:s");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($appName) ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($appName) ?></h1>
    <p>Colaborador activo: <strong><?= htmlspecialchars($collaborator) ?></strong></p>
    <p>Hora del servidor: <?= htmlspecialchars($serverTime) ?></p>
    <p><a href="status.php">Ver estado del servicio</a></p>
</body>
</html>
