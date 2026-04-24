<?php
session_start();

// Inicializar lista si no existe
if (!isset($_SESSION['estudiantes'])) {
    $_SESSION['estudiantes'] = [];
}

// 🔴 ELIMINAR estudiante
if (isset($_GET['eliminar'])) {
    $index = $_GET['eliminar'];

    if (isset($_SESSION['estudiantes'][$index])) {
        array_splice($_SESSION['estudiantes'], $index, 1);
    }

    // ✅ Limpiar la URL
    header("Location: index.php");
    exit();
}

// 🟢 AGREGAR estudiante
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre']) && isset($_POST['carrera'])) {
    $nombre = $_POST['nombre'];
    $carrera = $_POST['carrera'];

    $_SESSION['estudiantes'][] = [
        'nombre' => $nombre,
        'carrera' => $carrera
    ];

    // ✅ Evitar reenvío del formulario
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Estudiantes</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <h2>Registro de Estudiantes</h2>

    <form method="POST">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="carrera" placeholder="Carrera" required>
        <button type="submit">Agregar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Carrera</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['estudiantes'] as $i => $est): ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo htmlspecialchars($est['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($est['carrera']); ?></td>
                    <td>
                        <a href="?eliminar=<?php echo $i; ?>" class="btn-delete">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- JS -->
<script src="script.js"></script>

</body>
</html>