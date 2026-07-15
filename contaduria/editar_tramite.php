<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'] ?? 0;

// Obtener trámite actual
$sql = "SELECT * FROM tramites WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$tramite = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $requisitos = $_POST['requisitos'];
    $contacto = $_POST['contacto'];

    $sql = "UPDATE tramites SET titulo=?, requisitos=?, contacto=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $titulo, $requisitos, $contacto, $id);
    $stmt->execute();

    header("Location: admin_tramites.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Trámite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="fw-bold mb-4">Editar Trámite</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" value="<?php echo $tramite['titulo']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Requisitos</label>
            <textarea name="requisitos" class="form-control" required><?php echo $tramite['requisitos']; ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Contacto</label>
            <input type="text" name="contacto" class="form-control" value="<?php echo $tramite['contacto']; ?>">
        </div>
        <button type="submit" class="btn btn-success">Guardar Cambios</button>
        <a href="admin_tramites.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
