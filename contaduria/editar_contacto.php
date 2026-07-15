<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'] ?? 0;

// Obtener contacto actual
$sql = "SELECT * FROM contactos WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$contacto = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];

    // Manejo de QR
    $qr = $contacto['qr'];
    if (!empty($_FILES['qr']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $qr = $targetDir . basename($_FILES["qr"]["name"]);
        move_uploaded_file($_FILES["qr"]["tmp_name"], $qr);
    }

    $sql = "UPDATE contactos SET nombre=?, telefono=?, qr=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nombre, $telefono, $qr, $id);
    $stmt->execute();

    header("Location: admin_contactos.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Contacto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="fw-bold mb-4">Editar Contacto</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($contacto['nombre']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($contacto['telefono']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">QR Actual</label><br>
            <img src="<?php echo htmlspecialchars($contacto['qr']); ?>" width="120">
        </div>
        <div class="mb-3">
            <label class="form-label">Cambiar QR</label>
            <input type="file" name="qr" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-success">Guardar Cambios</button>
        <a href="admin_contactos.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
