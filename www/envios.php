<?php
$host = getenv('DB_HOST') ?: 'mysql';
$db   = getenv('DB_NAME') ?: 'logistica_db';
$user = getenv('DB_USER') ?: 'developer';
$pass = getenv('DB_PASSWORD') ?: '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión a MySQL: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$result = $conn->query("SELECT * FROM envios ORDER BY id ASC");
$envios = [];
$entregados = 0; $transito = 0; $pendientes = 0;

while ($row = $result->fetch_assoc()) {
    $envios[] = $row;
    if ($row['estado'] === 'Entregado') $entregados++;
    elseif ($row['estado'] === 'En tránsito') $transito++;
    elseif ($row['estado'] === 'Pendiente') $pendientes++;
}
$total = count($envios);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Consulta de Envíos - Logística Integral Perú</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; color: #1e293b; }
    .container { max-width: 1000px; margin: auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    h1 { color: #1b365d; margin-bottom: 4px; }
    .stats { display: flex; gap: 16px; margin: 20px 0; }
    .stat { flex: 1; background: #f1f5f9; padding: 14px; border-radius: 8px; text-align: center; }
    .stat strong { display: block; font-size: 24px; color: #1b365d; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th, td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
    th { background: #1b365d; color: #fff; }
    tr:nth-child(even) { background: #f8fafc; }
    a.back { display: inline-block; margin-bottom: 14px; color: #2b6cb0; text-decoration: none; font-weight: bold; }
  </style>
</head>
<body>
  <div class="container">
    <a class="back" href="index.html">← Volver al inicio</a>
    <h1>Logística Integral Perú</h1>
    <p>Sistema de gestión de envíos</p>

    <div class="stats">
      <div class="stat"><span>Total</span><strong><?= $total ?></strong></div>
      <div class="stat"><span>Entregados</span><strong><?= $entregados ?></strong></div>
      <div class="stat"><span>En tránsito</span><strong><?= $transito ?></strong></div>
      <div class="stat"><span>Pendientes</span><strong><?= $pendientes ?></strong></div>
    </div>

    <table>
      <thead>
        <tr>
          <th>Código</th><th>Cliente</th><th>Origen</th><th>Destino</th>
          <th>Peso (kg)</th><th>Costo (S/)</th><th>Estado</th><th>Fecha</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($envios as $e): ?>
        <tr>
          <td><?= htmlspecialchars($e['codigo']) ?></td>
          <td><?= htmlspecialchars($e['cliente']) ?></td>
          <td><?= htmlspecialchars($e['origen']) ?></td>
          <td><?= htmlspecialchars($e['destino']) ?></td>
          <td><?= number_format($e['peso'], 2) ?></td>
          <td><?= number_format($e['costo'], 2) ?></td>
          <td><?= htmlspecialchars($e['estado']) ?></td>
          <td><?= htmlspecialchars($e['fecha_envio']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
<?php $conn->close(); ?>
