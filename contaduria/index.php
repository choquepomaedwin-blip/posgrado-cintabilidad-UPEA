<?php include 'header.php'; ?>

<style>
    /* Marca de agua global */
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
    .carousel-caption {
        right: 15px;
        left: auto;
        text-align: right;
    }
    .carousel-caption .caption-box {
        background: linear-gradient(to left, rgba(3,51,154,0.7), rgba(173,6,6,0.7), rgba(0,0,0,0));
        padding: 60px;
        border-radius: 25px;
        display: inline-block;
    }
    .carousel-caption h1,
    .carousel-caption h4,
    .carousel-caption p {
        color: #fff;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.8);
    }
    .btn-programas {
        background-color: #ffc107;
        color: #000;
        border-radius: 30px;
        font-weight: bold;
        padding: 15px 40px;
        font-size: 1.2rem;
        transition: transform 0.3s ease, background-color 0.3s ease;
    }
    .btn-programas:hover {
        background-color: #e0a800;
        transform: scale(1.05);
    }
    .noticia-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        transition: transform 0.3s ease;
    }
    .noticia-card:hover {
        transform: scale(1.02);
    }
    .noticia-card h5 {
        color: var(--upea-red);
    }
</style>

<!-- Carrusel con texto encima -->
<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="fotosiica/F4.jpg" class="d-block w-100" style="object-fit: cover; height:600px;" alt="Fachada UPEA">
            <div class="carousel-caption">
                <div class="caption-box">
                    <h1 class="fw-bold">POSGRADO<br> CONTADURÍA PÚBLICA - UPEA</h1>
                    <h4 class="mb-3">DEMOCRATIZANDO LA EDUCACIÓN SUPERIOR</h4>
                    <p>Contamos con distintos <strong>programas</strong> a nivel nacional,<br>
                       entre Diplomados, Especialidades, Maestrías y Doctorados.</p>
                    <p class="small">Programas virtuales, semi-presenciales y presenciales</p>
                    <a href="programas.php" class="btn btn-programas mt-3">¡Nuestros Programas!</a>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <img src="fotosiica/F5.jpg" class="d-block w-100" style="object-fit: cover; height:600px;" alt="Fachada UPEA">
            <div class="carousel-caption">
                <div class="caption-box">
                    <!-- mismo bloque de texto -->
                    <h1 class="fw-bold">POSGRADO<br> CONTADURÍA PÚBLICA - UPEA</h1>
                    <h4 class="mb-3">DEMOCRATIZANDO LA EDUCACIÓN SUPERIOR</h4>
                    <p>Contamos con distintos <strong>programas</strong> a nivel nacional,<br>
                       entre Diplomados, Especialidades, Maestrías y Doctorados.</p>
                    <p class="small">Programas virtuales, semi-presenciales y presenciales</p>
                    <a href="programas.php" class="btn btn-programas mt-3">¡Nuestros Programas!</a>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <img src="fotosiica/fondo2.png" class="d-block w-100" style="object-fit: cover; height:600px;" alt="Campus UPEA">
            <div class="carousel-caption">
                <div class="caption-box">
                    <!-- mismo bloque de texto -->
                    <h1 class="fw-bold">POSGRADO<br> CONTADURÍA PÚBLICA - UPEA</h1>
                    <h4 class="mb-3">DEMOCRATIZANDO LA EDUCACIÓN SUPERIOR</h4>
                    <p>Contamos con distintos <strong>programas</strong> a nivel nacional,<br>
                       entre Diplomados, Especialidades, Maestrías y Doctorados.</p>
                    <p class="small">Programas virtuales, semi-presenciales y presenciales</p>
                    <a href="programas.php" class="btn btn-programas mt-3">¡Nuestros Programas!</a>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <img src="fotosiica/f3.png" class="d-block w-100" style="object-fit: cover; height:600px;" alt="Campus UPEA">
            <div class="carousel-caption">
                <div class="caption-box">
                    <!-- mismo bloque de texto -->
                    <h1 class="fw-bold">POSGRADO<br> CONTADURÍA PÚBLICA - UPEA</h1>
                    <h4 class="mb-3">DEMOCRATIZANDO LA EDUCACIÓN SUPERIOR</h4>
                    <p>Contamos con distintos <strong>programas</strong> a nivel nacional,<br>
                       entre Diplomados, Especialidades, Maestrías y Doctorados.</p>
                    <p class="small">Programas virtuales, semi-presenciales y presenciales</p>
                    <a href="programas.php" class="btn btn-programas mt-3">¡Nuestros Programas!</a>
                </div>
            </div>
        </div>
        <div class="carousel-item">
            <img src="fotosiica/f1.jpg" class="d-block w-100" style="object-fit: cover; height:600px;" alt="Campus UPEA">
            <div class="carousel-caption">
                <div class="caption-box">
                    <!-- mismo bloque de texto -->
                    <h1 class="fw-bold">POSGRADO<br> CONTADURÍA PÚBLICA - UPEA</h1>
                    <h4 class="mb-3">DEMOCRATIZANDO LA EDUCACIÓN SUPERIOR</h4>
                    <p>Contamos con distintos <strong>programas</strong> a nivel nacional,<br>
                       entre Diplomados, Especialidades, Maestrías y Doctorados.</p>
                    <p class="small">Programas virtuales, semi-presenciales y presenciales</p>
                    <a href="programas.php" class="btn btn-programas mt-3">¡Nuestros Programas!</a>
                </div>
            </div>
        </div>
        <!-- puedes repetir para f1.jpg y f3.png si quieres que aparezca en todas -->
    </div>
</div>

<!-- Noticias estilo feed -->
<div class="container my-5">
    <h2 class="fw-bold text-center mb-4">Noticias y Comunicados</h2>
    <div class="row g-4">
        <?php
        $result = $conn->query("SELECT * FROM noticias ORDER BY fecha DESC LIMIT 6");
        while ($row = $result->fetch_assoc()):
        ?>
        <div class="col-md-6">
            <div class="noticia-card h-100">
                <!-- Imagen -->
                <?php if (!empty($row['imagen'])): ?>
                    <img src="<?php echo htmlspecialchars($row['imagen']); ?>" 
                         class="img-fluid rounded mb-3" 
                         alt="Imagen de noticia" 
                         style="max-height:200px; object-fit:cover; width:100%;">
                <?php endif; ?>

                <!-- Título -->
                <h5 class="fw-bold text-danger">
                    <?php echo htmlspecialchars($row['titulo']); ?>
                </h5>

                <!-- Fecha -->
                <p class="small text-muted">
                    Publicado el <?php echo date("d/m/Y", strtotime($row['fecha'])); ?>
                </p>

                <!-- Contenido -->
                <p class="card-text" style="word-wrap: break-word; overflow-wrap: break-word;">
                    <?php echo nl2br(htmlspecialchars($row['contenido'])); ?>
                </p>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>



<!-- Botones de acceso rápido a programas -->
<div class="container my-5">
    
    <h2 class="fw-bold text-center mb-4">Todos nuestros Programas de Posgrado</h2>
    <div class="row g-4 justify-content-center text-center">
        <!-- DIPLOMADOS -->
        <div class="col-6 col-md-2">
            <a href="programas.php?tipo=diplomado" class="text-decoration-none">
                <div class="rounded-circle d-flex align-items-center justify-content-center shadow-lg"
                     style="width:150px; height:150px; background-color:orange; margin:auto;">
                    <i class="bi bi-mortarboard-fill text-white" style="font-size:2.5rem;"></i>
                </div>
                <h6 class="mt-2 fw-bold text-dark">Diplomados</h6>
            </a>
        </div>
        <!-- ESPECIALIDADES -->
        <div class="col-6 col-md-2">
            <a href="programas.php?tipo=especialidad" class="text-decoration-none">
                <div class="rounded-circle d-flex align-items-center justify-content-center shadow-lg"
                     style="width:150px; height:150px; background-color:teal; margin:auto;">
                    <i class="bi bi-mortarboard-fill text-white" style="font-size:2.5rem;"></i>
                </div>
                <h6 class="mt-2 fw-bold text-dark">Especialidades</h6>
            </a>
        </div>
               <!-- MAESTRÍAS -->
        <div class="col-6 col-md-2">
            <a href="programas.php?tipo=maestria" class="text-decoration-none">
                <div class="rounded-circle d-flex align-items-center justify-content-center shadow-lg"
                     style="width:150px; height:150px; background-color:#003399; margin:auto;">
                    <i class="bi bi-mortarboard-fill text-white" style="font-size:2.5rem;"></i>
                </div>
                <h6 class="mt-2 fw-bold text-dark">Maestrías</h6>
            </a>
        </div>
        <!-- DOCTORADOS -->
        <div class="col-6 col-md-2">
            <a href="programas.php?tipo=doctorado" class="text-decoration-none">
                <div class="rounded-circle d-flex align-items-center justify-content-center shadow-lg"
                     style="width:150px; height:150px; background-color:red; margin:auto;">
                    <i class="bi bi-mortarboard-fill text-white" style="font-size:2.5rem;"></i>
                </div>
                <h6 class="mt-2 fw-bold text-dark">Doctorados</h6>
            </a>
        </div>
     
    </div>
</div>

<?php include 'footer.php'; ?>
