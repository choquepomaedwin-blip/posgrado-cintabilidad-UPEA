<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<div class="bg-dark text-white p-3 position-fixed" style="width:200px; height:100vh; top:0; left:0;">
    <h5>MENU</h5>
    <ul class="nav flex-column">
        <li class="nav-item"><a href="admin.php" class="nav-link text-white">Programas</a></li>
        <li class="nav-item"><a href="admin_noticias.php" class="nav-link text-white">Noticias</a></li>
        <li class="nav-item"><a href="admin_contactos.php" class="nav-link text-white">Contactos</a></li>
        <li class="nav-item"><a href="admin_grupos.php" class="nav-link text-white">Grupos WhatsApp</a></li>
        <li class="nav-item"><a href="admin_tramites.php" class="nav-link text-white">Trámites</a></li>
        <li class="nav-item"><a href="admin_usuarios.php" class="nav-link text-white">Administradores</a></li>
        <li class="nav-item"><a href="logout.php" class="nav-link text-danger">Cerrar Sesión</a></li>
    </ul>
</div>

