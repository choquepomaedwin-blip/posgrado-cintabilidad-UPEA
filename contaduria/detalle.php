<?php
include 'header.php';
include 'config.php';

$id = $_GET['id'] ?? 0;

// Consulta del programa por ID
$sql = "SELECT * FROM programas WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$programa = $result->fetch_assoc();
?>

<div class="container my-5">
    <?php if ($programa): ?>
        <h2 class="fw-bold text-center mb-4"><?php echo htmlspecialchars($programa['nombre']); ?></h2>
        <div class="row g-4">
            <!-- Columna imagen -->
            <div class="col-md-6 text-center">
                <img src="<?php echo htmlspecialchars($programa['imagen']); ?>" 
                     class="img-fluid rounded shadow mb-4" 
                     alt="Imagen Programa" 
                     style="width:100%; height:auto;">
            </div>

            <!-- Columna información -->
            <div class="col-md-6" style="word-wrap: break-word; overflow-wrap: break-word;">
                <p><strong>Tipo:</strong> <?php echo htmlspecialchars($programa['tipo']); ?></p>
                <p><strong>Precio:</strong> <?php echo number_format($programa['precio'], 2); ?> Bs</p>
                <p><strong>Duración:</strong> <?php echo htmlspecialchars($programa['duracion']); ?></p>
                <p><strong>Carga Horaria:</strong> <?php echo htmlspecialchars($programa['carga_horaria']); ?></p>
                <p><strong>Modalidad:</strong> <?php echo htmlspecialchars($programa['modalidad']); ?></p>

                <!-- Mostrar docente -->
                <?php if (!empty($programa['docente'])): ?>
                    <p><strong>Docente:</strong> <?php echo htmlspecialchars($programa['docente']); ?></p>
                <?php endif; ?>

                <!-- Requisitos como lista -->
                <?php if (!empty($programa['requisitos'])): ?>
                    <p><strong>Requisitos:</strong></p>
                    <ul>
                        <?php 
                        $reqs = explode("\n", $programa['requisitos']);
                        foreach ($reqs as $r): 
                            if (trim($r) !== ""): ?>
                                <li><?php echo htmlspecialchars(trim($r)); ?></li>
                            <?php endif; 
                        endforeach; ?>
                    </ul>
                <?php endif; ?>

                <!-- Descripción ahora al lado de la imagen -->
                <?php if (!empty($programa['descripcion'])): ?>
                    <p><strong>Descripción:</strong><br>
                        <?php echo nl2br(htmlspecialchars($programa['descripcion'])); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger">Programa no encontrado.</div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
