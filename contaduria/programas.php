<?php include 'header.php'; ?>
<?php include 'config.php'; ?>

<style>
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
    .programa-card {
        border-radius: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        background: rgba(255,255,255,0.95);
        position: relative;
        padding: 20px;
    }
    .programa-card:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(0, 123, 255, 0.3);
    }
    .programa-card img {
        border-radius: 15px;
        width: 100%;
        height: 180px;
        object-fit: cover;
        margin-bottom: 15px;
        transition: transform 0.4s ease;
    }
    .programa-card:hover img {
        transform: scale(1.05);
    }
    .click-info {
        font-size: 0.9rem;
        font-weight: bold;
        color: #0d6efd;
        margin-top: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .click-info:hover {
        color: #dc3545;
    }
</style>

<div class="container my-5">
    <h2 class="text-center fw-bold mb-5">Programas Vigentes</h2>
    <div class="row g-4">
        <?php
        $tipo = isset($_GET['tipo']) ? $_GET['tipo'] : null;
        $sql = "SELECT * FROM programas";
        if ($tipo) {
            $sql .= " WHERE LOWER(tipo) = LOWER(?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $tipo);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $conn->query($sql);
        }
        while ($p = $result->fetch_assoc()):
        ?>
        <!-- Tarjeta de programa -->
        <div class="col-md-4">
            <div class="programa-card text-center shadow-sm h-100 position-relative">
                <!-- Imagen -->
                <img src="<?php echo htmlspecialchars($p['imagen']); ?>" 
                     alt="Imagen Programa" 
                     class="img-fluid rounded">

                <!-- Nombre y tipo -->
                <h5 class="fw-bold mt-3"><?php echo htmlspecialchars($p['nombre']); ?></h5>
                <span class="badge bg-danger mb-2"><?php echo htmlspecialchars($p['tipo']); ?></span>

                <!-- Precio -->
                <p class="small text-muted">Costo: <?php echo number_format($p['precio'], 2); ?> Bs</p>

                <!-- Nombre del docente -->
                <?php if (!empty($p['docente'])): ?>
                    <p class="small"><strong>Docente:</strong> <?php echo htmlspecialchars($p['docente']); ?></p>
                <?php endif; ?>

               <!-- Resumen corto de la descripción -->
<?php 
$texto = strip_tags($p['descripcion']); 
$palabras = explode(" ", $texto);
$resumen = implode(" ", array_slice($palabras, 0, 10)); // máximo 30 palabras
?>
<p class="small">
    <?php echo htmlspecialchars($resumen); ?>...
</p>

<!-- Texto de click -->
<h6 class="click-info">Click para más información</h6>


                <!-- Toda la tarjeta es enlace -->
                <a href="detalle.php?id=<?php echo $p['id']; ?>" class="stretched-link"></a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
