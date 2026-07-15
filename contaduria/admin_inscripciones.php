<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Inscripciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-responsive { max-height: 600px; overflow-y: auto; }
    </style>
</head>
<body class="bg-light">
<div class="d-flex">
    <!-- Menú lateral -->
    <?php include 'admin_header.php'; ?>

    <!-- Contenido principal -->
    <div class="flex-grow-1 p-4" style="margin-left:200px;">
        <h2 class="fw-bold mb-4">Gestión de Inscripciones</h2>

        <!-- Filtro por programa -->
        <form method="GET" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <select name="programa_tipo" class="form-select">
                        <option value="">-- Seleccione Tipo --</option>
                        <option value="Diplomado">Diplomado</option>
                        <option value="Especialidad">Especialidad</option>
                        <option value="Maestría">Maestría</option>
                        <option value="Doctorado">Doctorado</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="programa_nombre" class="form-select">
                        <option value="">-- Seleccione Programa --</option>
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
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                </div>
            </div>
        </form>

        <!-- Botón generar PDF -->
        <?php if (!empty($_GET['programa_tipo']) && !empty($_GET['programa_nombre'])): ?>
            <a href="generar_pdf.php?tipo=<?php echo urlencode($_GET['programa_tipo']); ?>&programa=<?php echo urlencode($_GET['programa_nombre']); ?>" 
               class="btn btn-success mb-3" target="_blank">
               Generar PDF
            </a>
        <?php endif; ?>

        <!-- Lista de inscripciones -->
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">Inscripciones Existentes</div>
            <div class="card-body table-responsive">
                <table class="table table-striped table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>N°</th>
                            <th>Tipo</th>
                            <th>Programa</th>
                            <th>AP Paterno</th>
                            <th>AP Materno</th>
                            <th>Nombres</th>
                            <th>CI</th>
                            <th>Exp.</th>
                            <th>Correo</th>
                            <th>Celular</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $where = "";
                        if (!empty($_GET['programa_tipo'])) {
                            $tipo = $conn->real_escape_string($_GET['programa_tipo']);
                            $where .= " AND programa_tipo='$tipo'";
                        }
                        if (!empty($_GET['programa_nombre'])) {
                            $nombre = $conn->real_escape_string($_GET['programa_nombre']);
                            $where .= " AND programa_nombre='$nombre'";
                        }

                        $result = $conn->query("SELECT * FROM inscripciones WHERE 1=1 $where ORDER BY fecha_inscripcion DESC");
                        $n=1;
                        while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo $n++; ?></td>
                            <td><?php echo htmlspecialchars($row['programa_tipo']); ?></td>
                            <td><?php echo htmlspecialchars($row['programa_nombre']); ?></td>
                            <td><?php echo htmlspecialchars($row['ap_paterno']); ?></td>
                            <td><?php echo htmlspecialchars($row['ap_materno']); ?></td>
                            <td><?php echo htmlspecialchars($row['nombres']); ?></td>
                            <td><?php echo htmlspecialchars($row['ci']); ?></td>
                            <td><?php echo htmlspecialchars($row['exp']); ?></td>
                            <td><?php echo htmlspecialchars($row['correo']); ?></td>
                            <td><?php echo htmlspecialchars($row['celular']); ?></td>
                            <td><?php echo htmlspecialchars($row['fecha_inscripcion']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
