<?php
require_once 'auth.php';
require_once 'conexion.php';
require_once 'funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}

$idProducto = filter_var($_POST['id_producto'] ?? '', FILTER_VALIDATE_INT);
$tipo = $_POST['tipo'] ?? '';
$cantidad = filter_var($_POST['cantidad'] ?? '', FILTER_VALIDATE_INT);
$observacion = trim($_POST['observacion'] ?? '');

$errores = [];
if ($idProducto === false || $idProducto < 1) {
    $errores[] = 'Seleccione un producto.';
}
if ($tipo !== 'entrada' && $tipo !== 'salida') {
    $errores[] = 'Seleccione el tipo de movimiento.';
}
if ($cantidad === false || $cantidad < 1 || $cantidad > 1000000) {
    $errores[] = 'La cantidad debe ser un entero mayor que 0.';
}
if (mb_strlen($observacion) > 255) {
    $errores[] = 'La observación no puede superar los 255 caracteres.';
}
if ($errores) {
    mensaje(implode(' ', $errores), 'danger');
    ir_a('nuevo_movimiento.php');
}

try {
    $pdo->beginTransaction();

    // FOR UPDATE bloquea la fila mientras dura la transacción
    $stmt = $pdo->prepare(
        'SELECT stock_actual FROM productos WHERE id_producto = :id AND estado = 1 FOR UPDATE'
    );
    $stmt->execute([':id' => $idProducto]);
    $producto = $stmt->fetch();

    if (!$producto) {
        throw new RuntimeException('El producto no existe o está inactivo.');
    }

    $stockActual = (int) $producto['stock_actual'];
    $nuevoStock = $tipo === 'entrada' ? $stockActual + $cantidad : $stockActual - $cantidad;

    // Regla de negocio: una salida no puede dejar el stock bajo cero
    if ($nuevoStock < 0) {
        throw new RuntimeException(
            'La salida (' . $cantidad . ') supera el stock disponible (' . $stockActual . ').'
        );
    }

    $pdo->prepare(
        'INSERT INTO movimientos (tipo, cantidad, observacion, id_producto, id_usuario)
         VALUES (:tipo, :cantidad, :observacion, :producto, :usuario)'
    )->execute([
        ':tipo' => $tipo,
        ':cantidad' => $cantidad,
        ':observacion' => $observacion !== '' ? $observacion : null,
        ':producto' => $idProducto,
        ':usuario' => $_SESSION['id_usuario'],
    ]);

    $pdo->prepare('UPDATE productos SET stock_actual = :stock WHERE id_producto = :id')
        ->execute([':stock' => $nuevoStock, ':id' => $idProducto]);

    $pdo->commit();
    mensaje('Movimiento registrado. Nuevo stock: ' . $nuevoStock . '.');
    ir_a('listar_movimientos.php');
} catch (RuntimeException $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    mensaje($error->getMessage(), 'danger');
    ir_a('nuevo_movimiento.php');
} catch (PDOException $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    mensaje('No fue posible registrar el movimiento.', 'danger');
    ir_a('nuevo_movimiento.php');
}