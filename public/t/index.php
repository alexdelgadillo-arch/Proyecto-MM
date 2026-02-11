<?php
declare(strict_types=1);
require_once __DIR__ . '/../../app/db.php';
require_once __DIR__ . '/../../app/helpers.php';

$token = clean_token($_GET['token'] ?? '');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Termo</title>
  <style>
    body{font-family:system-ui,Segoe UI,Arial;margin:24px;max-width:520px}
    .card{border:1px solid #ddd;border-radius:12px;padding:16px}
    .err{color:#b00020}
  </style>
</head>
<body>
  <h2>Termo</h2>

  <?php if ($token === ''): ?>
    <p class="err">Token inválido. Revisa el QR.</p>
  <?php else: ?>
    <?php
      $pdo = db();
      $stmt = $pdo->prepare("
        SELECT t.lives_remaining, u.name
        FROM thermos t
        LEFT JOIN thermo_owner o ON o.thermo_id = t.id
        LEFT JOIN users u ON u.id = o.user_id
        WHERE t.token = ?
      ");
      $stmt->execute([$token]);
      $row = $stmt->fetch();
    ?>

    <?php if (!$row): ?>
      <p class="err">Este QR no existe.</p>
    <?php elseif ($row['name'] === null): ?>
      <div class="card">
        <p>Este termo aún no está registrado (en el siguiente paso haremos el formulario).</p>
        <p><strong>Vidas:</strong> <?= (int)$row['lives_remaining'] ?></p>
      </div>
    <?php else: ?>
      <div class="card">
        <h3>Hola, <?= htmlspecialchars((string)$row['name']) ?></h3>
        <p><strong>Vidas restantes:</strong> <?= (int)$row['lives_remaining'] ?></p>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</body>
</html>
