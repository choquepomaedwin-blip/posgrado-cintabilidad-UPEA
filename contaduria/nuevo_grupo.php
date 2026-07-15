<?php
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $link = $_POST['link'];

    // Subir imagen
    $imagen = null;
    if (!empty($_FILES['imagen']['name'])) {
        $ruta = "uploads/" . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
        $imagen = $ruta;
    }

    $stmt = $conn->prepare("INSERT INTO grupos_whatsapp (nombre, link, imagen) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $link, $imagen);
    $stmt->execute();
    header("Location: admin_grupos.php");
    exit();
}
?>

<form method="post" enctype="multipart/form-data">
    <label>Nombre del Grupo:</label>
    <input type="text" name="nombre" required><br>
    <label>Link de WhatsApp:</label>
    <input type="text" name="link" required><br>
    <label>Imagen:</label>
    <input type="file" name="imagen"><br>
    <button type="submit">Guardar</button>
</form>
