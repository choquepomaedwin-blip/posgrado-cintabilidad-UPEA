<?php
include 'config.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM grupos_whatsapp WHERE id=$id");
$grupo = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $link = $_POST['link'];

    $imagen = $grupo['imagen'];
    if (!empty($_FILES['imagen']['name'])) {
        $ruta = "uploads/" . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
        $imagen = $ruta;
    }

    $stmt = $conn->prepare("UPDATE grupos_whatsapp SET nombre=?, link=?, imagen=? WHERE id=?");
    $stmt->bind_param("sssi", $nombre, $link, $imagen, $id);
    $stmt->execute();
    header("Location: admin_grupos.php");
    exit();
}
?>

<form method="post" enctype="multipart/form-data">
    <label>Nombre del Grupo:</label>
    <input type="text" name="nombre" value="<?php echo $grupo['nombre']; ?>" required><br>
    <label>Link de WhatsApp:</label>
    <input type="text" name="link" value="<?php echo $grupo['link']; ?>" required><br>
    <label>Imagen:</label>
    <input type="file" name="imagen"><br>
    <?php if($grupo['imagen']): ?>
        <img src="<?php echo $grupo['imagen']; ?>" width="100"><br>
    <?php endif; ?>
    <button type="submit">Actualizar</button>
</form>
