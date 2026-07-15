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

    /* Tarjetas con efecto 3D */
    .contacto-card, .grupo-card {
        width: 280px;
        height: auto;
        border-radius: 40px; /* borde redondeado */
        background: linear-gradient(145deg, #6a0101, #030b55);
        box-shadow: 12px 12px 24px #6a0101, -12px -12px 24px #030b55; /* efecto 3D */
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: auto;
        transition: transform 0.3s ease;
        padding: 20px;
    }
    .contacto-card:hover, .grupo-card:hover {
        transform: scale(1.05);
    }

    /* Imagen/QR */
    .contacto-card img, .grupo-card img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 15px;
        margin-bottom: 15px;
    }

    /* Nombre */
    .contacto-card h5, .grupo-card h5 {
        font-weight: bold;
        font-family: 'Gabriola'; /* estilo firma */
        font-size: 1.2rem;
        margin-bottom: 10px;
        color: #e8e8e8;
    }

    /* Número de contacto */
    .contacto-card p {
        font-weight: bold;
        font-size: 1.1rem;
        color: #ffffff;
        margin: 0;
    }

    /* Botón de grupo */
    .grupo-card a {
        font-weight: bold;
        font-size: 1rem;
        border-radius: 20px;
    }
</style>

<div class="container my-5">
    <h2 class="fw-bold text-center mb-4">Contactos de los docentes</h2>
    <div class="row g-4 justify-content-center">
        <?php
        $result = $conn->query("SELECT * FROM contactos ORDER BY id DESC");
        while ($c = $result->fetch_assoc()):
        ?>
        <div class="col-md-3 text-center">
            <div class="contacto-card">
                <img src="<?php echo htmlspecialchars($c['qr']); ?>" alt="QR">
                <h5><?php echo htmlspecialchars($c['nombre']); ?></h5>
                <p><?php echo htmlspecialchars($c['telefono']); ?></p>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="container my-5">
    <h2 class="fw-bold text-center mb-4">Grupos de WhatsApp de Programas</h2>
    <div class="row g-4 justify-content-center">
        <?php
        $result = $conn->query("SELECT * FROM grupos_whatsapp ORDER BY id DESC");
        while($g = $result->fetch_assoc()):
        ?>
        <div class="col-md-3 text-center">
            <div class="grupo-card">
                <?php if($g['imagen']): ?>
                    <img src="<?php echo htmlspecialchars($g['imagen']); ?>" alt="Imagen Grupo">
                <?php endif; ?>
                <h5><?php echo htmlspecialchars($g['nombre']); ?></h5>
                <a href="<?php echo htmlspecialchars($g['link']); ?>" target="_blank" class="btn btn-success mt-2">
                    Unirse al Grupo
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
