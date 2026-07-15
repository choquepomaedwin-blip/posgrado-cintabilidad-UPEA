<?php
// Definir datos de contacto (puedes cambiarlos o traerlos desde la BD)
$contacto = [
    'direccion' => 'Av. Sucre N°123, El Alto',
    'telefono'  => '+591 76543210',
    'email'     => 'posgrado@upea.bo'
];
?>

<footer class="pt-5 pb-3 mt-5" style="background: linear-gradient(135deg, #003399, #cc0000); color: white;">
    <div class="container text-center text-md-start">
        <div class="row">
            <!-- Información UPEA -->
            <div class="col-md-6 mb-4">
                <h4 class="fw-bold text-white">UPEA</h4>
                <p class="small opacity-75">Universidad Pública de El Alto<br>Carrera de Contaduría Pública</p>
            </div>

            <!-- Contacto -->
            <div class="col-md-6 text-md-end mb-4">
                <p class="mb-1"><i class="bi bi-geo-alt-fill me-2"></i> <?php echo htmlspecialchars($contacto['direccion']); ?></p>
                <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i> <?php echo htmlspecialchars($contacto['telefono']); ?></p>
                <p class="mb-1"><i class="bi bi-envelope-fill me-2"></i> <?php echo htmlspecialchars($contacto['email']); ?></p>
                <p class="small mb-0 opacity-75">El Alto - La Paz - Bolivia</p>
            </div>
        </div>

        <hr class="border-light opacity-50">

        <!-- Derechos reservados -->
        <p class="text-center small opacity-75 mb-0">
            &copy; <?php echo date('Y'); ?> Área de Posgrado - Contaduría Pública UPEA vj gabriel.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Botones flotantes redes sociales -->
<style>
    .social-float {
        position: fixed;
        top: 30%;
        left: 10px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .social-float a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        color: white;
        font-size: 1.5rem;
        text-decoration: none;
        transition: transform 0.3s ease;
    }
    .social-float a:hover {
        transform: scale(1.1);
    }
    .facebook { background-color: #1877f2; }
    .instagram { background: radial-gradient(circle at 30% 30%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%); }
    .youtube { background-color: #ff0000; }
    .tiktok { background-color: #000000; }
</style>

<div class="social-float">
    <a href="https://www.facebook.com/share/g/184MmHYkiw/" target="_blank" class="facebook">
        <i class="bi bi-facebook"></i>
    </a>
    <a href="https://www.instagram.com/posgrado_upea?igsh=MW52YjRvMjVpbGF6" target="_blank" class="instagram">
        <i class="bi bi-instagram"></i>
    </a>
    <a href="https://youtube.com/@posgradoupeaoficial?si=ZShPi8HXeXQ0odr-" target="_blank" class="youtube">
        <i class="bi bi-youtube"></i>
    </a>
    <a href="https://vt.tiktok.com/ZSCQJeN2h/" target="_blank" class="tiktok">
        <i class="bi bi-tiktok"></i>
    </a>
</div>

</body>
</html>
