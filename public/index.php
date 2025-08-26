<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/autoload.php';

use App\Core\DB;
use App\Models\Customer;
use App\Models\Room;
use App\Models\Reservation;

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Handle install (creates tables)
if (isset($_GET['install'])) {
    $sql = file_get_contents(__DIR__ . '/../db/migrations.sql');
    try {
        DB::pdo()->exec($sql);
        $msg = 'Database installed/verified successfully.';
    } catch (Exception $ex) { $msg = 'Install error: ' . $ex->getMessage(); }
}

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entity = $_POST['entity'] ?? '';
    try {
        if ($entity === 'customer') {
            Customer::create([
                'name' => $_POST['name'] ?? '',
                'email'=> $_POST['email'] ?? '',
                'phone'=> $_POST['phone'] ?? '',
            ]);
            $msg = 'Customer saved!';
        } elseif ($entity === 'room') {
            Room::create([
                'name' => $_POST['name'] ?? '',
                'type' => $_POST['type'] ?? '',
                'price_per_night' => $_POST['price_per_night'] ?? '0',
            ]);
            $msg = 'Room saved!';
        } elseif ($entity === 'reservation') {
            // naive total calculator
            $check_in = new DateTime($_POST['check_in']);
            $check_out = new DateTime($_POST['check_out']);
            $days = max(1, $check_in->diff($check_out)->days);
            $room = Room::find((int)$_POST['room_id']);
            $total = $room ? ($room->price_per_night * $days) : 0;
            Reservation::create([
                'customer_id' => (int)$_POST['customer_id'],
                'room_id' => (int)$_POST['room_id'],
                'check_in' => $_POST['check_in'],
                'check_out'=> $_POST['check_out'],
                'total' => $total,
            ]);
            $msg = 'Reservation saved!';
        }
    } catch (Exception $ex) {
        $msg = 'Error: ' . $ex->getMessage();
    }
}

$customers = Customer::all();
$rooms = Room::all();
$reservations = Reservation::all();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>MDWE + ORM Demo</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <h1>MDWE + ORM Demo (PHP)</h1>
  <?php if(!empty($msg)): ?><div class="alert"><?php echo e($msg); ?></div><?php endif; ?>

  <div class="card">
    <h2>Instalación de Base de Datos</h2>
    <p>Si es la primera vez, haga clic aquí para crear/actualizar las tablas.</p>
    <p><a class="btn" href="?install=1">▶ Instalar / Verificar DB</a></p>
  </div>

  <div class="grid">
    <div class="card">
      <h2>➕ Nuevo Cliente</h2>
      <form method="post">
        <input type="hidden" name="entity" value="customer">
        <label>Nombre</label><input name="name" required>
        <label>Email</label><input type="email" name="email">
        <label>Teléfono</label><input name="phone">
        <button class="btn">Guardar</button>
      </form>
      <h3>Clientes</h3>
      <table>
        <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Teléfono</th></tr>
        <?php foreach($customers as $c): ?>
          <tr>
            <td><?php echo e($c->id); ?></td>
            <td><?php echo e($c->name); ?></td>
            <td><?php echo e($c->email); ?></td>
            <td><?php echo e($c->phone); ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>

    <div class="card">
      <h2>➕ Nueva Habitación</h2>
      <form method="post">
        <input type="hidden" name="entity" value="room">
        <label>Nombre</label><input name="name" required>
        <label>Tipo</label><input name="type">
        <label>Precio por noche (USD)</label><input type="number" step="0.01" name="price_per_night" value="20">
        <button class="btn">Guardar</button>
      </form>
      <h3>Habitaciones</h3>
      <table>
        <tr><th>ID</th><th>Nombre</th><th>Tipo</th><th>Precio/Noche</th></tr>
        <?php foreach($rooms as $r): ?>
          <tr>
            <td><?php echo e($r->id); ?></td>
            <td><?php echo e($r->name); ?></td>
            <td><?php echo e($r->type); ?></td>
            <td><?php echo e(number_format((float)$r->price_per_night, 2)); ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>

    <div class="card">
      <h2>➕ Nueva Reserva</h2>
      <form method="post">
        <input type="hidden" name="entity" value="reservation">
        <label>Cliente</label>
        <select name="customer_id" required>
          <option value="">--Seleccione--</option>
          <?php foreach($customers as $c): ?>
            <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
          <?php endforeach; ?>
        </select>
        <label>Habitación</label>
        <select name="room_id" required>
          <option value="">--Seleccione--</option>
          <?php foreach($rooms as $r): ?>
            <option value="<?php echo e($r->id); ?>"><?php echo e($r->name); ?> (<?php echo e(number_format((float)$r->price_per_night, 2)); ?>)</option>
          <?php endforeach; ?>
        </select>
        <label>Check-in</label><input type="date" name="check_in" required>
        <label>Check-out</label><input type="date" name="check_out" required>
        <button class="btn">Guardar</button>
      </form>

      <h3>Reservas</h3>
      <table>
        <tr><th>ID</th><th>Cliente</th><th>Habitación</th><th>Ingreso</th><th>Salida</th><th>Total</th></tr>
        <?php foreach($reservations as $res): ?>
          <tr>
            <td><?php echo e($res->id); ?></td>
            <td><?php echo e($res->customer()->name ?? ''); ?></td>
            <td><?php echo e($res->room()->name ?? ''); ?></td>
            <td><?php echo e($res->check_in); ?></td>
            <td><?php echo e($res->check_out); ?></td>
            <td><?php echo e(number_format((float)$res->total, 2)); ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="card">
    <h2>¿Qué es el ORM aquí?</h2>
    <p>Las clases <code>Customer</code>, <code>Room</code> y <code>Reservation</code> (en <code>src/Models</code>) mapean objetos PHP a tablas MySQL (`customers`, `rooms`, `reservations`) usando la clase base <code>Model</code> (en <code>src/Core/Model.php</code>).
    Se demuestra <em>CRUD</em> completo y relaciones simples (reservation → customer / room).</p>
  </div>

  <footer>© 2025 MDWE Demo</footer>
</div>
</body>
</html>
