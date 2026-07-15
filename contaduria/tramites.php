<?php include 'header.php'; ?>
<?php include 'config.php'; ?>

<style>
    /* Marca de agua */
    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: url('fotosiica/UPEA LOGO.png') no-repeat center center;
        background-size: 600px;
        opacity: 0.08;
        z-index: -1;
    }
    .tramite-card {
        border-radius: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: linear-gradient(135deg, #ffffff, #f9f9f9);
    }
    .tramite-card:hover {
        transform: scale(1.02);
        box-shadow: 0 10px 25px rgba(0,51,153,0.3);
    }
    .tramite-header {
        background: linear-gradient(45deg, #003399, #cc0000);
        color: white;
        padding: 15px;
        border-radius: 15px 15px 0 0;
    }
    .tramite-header h3 {
        font-weight: bold;
        margin: 0;
    }
</style>

<div class="container my-5">
    <h2 class="fw-bold text-center mb-4">Inscripciones</h2>
    <div class="row g-4">
        <?php
        $result = $conn->query("SELECT * FROM formularios ORDER BY fecha DESC");
        while ($f = $result->fetch_assoc()):
        ?>
        <div class="col-md-4">
            <div class="card shadow-lg p-4 h-100">
                <h5 class="fw-bold text-uppercase"><?php echo htmlspecialchars($f['titulo']); ?></h5>
                <p><?php echo nl2br(htmlspecialchars($f['requisitos'])); ?></p>
                <a href="tramite.php?id=<?php echo $f['id']; ?>" class="btn btn-primary mt-2">Inscribirse</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Formulario de inscripción -->
<div class="container my-5">
    <h2 class="fw-bold text-center mb-4">Formulario de Inscripción</h2>
    <div class="tramite-card shadow-lg p-4">
        <form method="POST" action="guardar_inscripcion.php">
            <div class="mb-3">
                <label class="form-label">Tipo de Programa</label>
                <select name="programa_tipo" class="form-select" required>
                    <option value="">Seleccione...</option>
                    <option value="Diplomado">Diplomado</option>
                    <option value="Especialidad">Especialidad</option>
                    <option value="Maestría">Maestría</option>
                    <option value="Doctorado">Doctorado</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Programa</label>
                <select name="programa_nombre" class="form-select" required>
                    <option value="">Seleccione un programa...</option>
                    <?php
                    $programas = $conn->query("SELECT nombre, tipo FROM programas ORDER BY tipo, nombre");
                    while($p = $programas->fetch_assoc()):
                    ?>
                        <option value="<?php echo htmlspecialchars($p['nombre']); ?>">
                            <?php echo htmlspecialchars($p['tipo']." - ".$p['nombre']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3"><label class="form-label">Apellido Paterno</label><input type="text" name="ap_paterno" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Apellido Materno</label><input type="text" name="ap_materno" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Nombres</label><input type="text" name="nombres" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Cédula de Identidad</label><input type="text" name="ci" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Exp.</label><input type="text" name="exp" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Correo Electrónico</label><input type="email" name="correo" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Celular</label><input type="text" name="celular" class="form-control" required></div>
            <button type="submit" class="btn btn-success">Registrar Inscripción</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
