<?php
include 'header.php';
include 'config.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM formularios WHERE id=$id");
$form = $result->fetch_assoc();
$campos = json_decode($form['campos'], true);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $datos = [];
    $archivos = [];

    foreach ($campos as $c) {
        $label = $c['label'];
        if ($c['type'] == 'file') {
            if (!empty($_FILES[$label]['name'])) {
                $targetDir = "uploads/";
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                $filePath = $targetDir . basename($_FILES[$label]['name']);
                move_uploaded_file($_FILES[$label]['tmp_name'], $filePath);
                $archivos[$label] = $filePath;
            }
        } else {
            $datos[$label] = $_POST[$label];
        }
    }

    $sql = "INSERT INTO inscripciones (formulario_id, datos, archivos) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $datos_json = json_encode($datos, JSON_UNESCAPED_UNICODE);
    $archivos_json = json_encode($archivos, JSON_UNESCAPED_UNICODE);
    $stmt->bind_param("iss", $id, $datos_json, $archivos_json);
    $stmt->execute();

    echo "<div class='alert alert-success text-center'>¡Inscripción enviada correctamente!</div>";
}
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4"><?php echo htmlspecialchars($form['titulo']); ?></h2>
    <form method="POST" enctype="multipart/form-data">
        <?php foreach($campos as $c): ?>
            <div class="mb-3">
                <label class="form-label"><?php echo htmlspecialchars($c['label']); ?></label>
                <?php if($c['type'] == 'text'): ?>
                    <input type="text" name="<?php echo $c['label']; ?>" class="form-control" required>
                <?php elseif($c['type'] == 'email'): ?>
                    <input type="email" name="<?php echo $c['label']; ?>" class="form-control" required>
                <?php elseif($c['type'] == 'file'): ?>
                    <input type="file" name="<?php echo $c['label']; ?>" class="form-control" required>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-success">Enviar Inscripción</button>
    </form>
</div>

<?php include 'footer.php'; ?>
