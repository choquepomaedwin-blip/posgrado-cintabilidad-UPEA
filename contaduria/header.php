<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postgrado Contaduría Pública | UPEA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { 
            --upea-red: #cc0000; 
            --upea-blue: #003399;
            --bg-body: #f1f3f5;
        }
        body { background-color: var(--bg-body); font-family: 'Segoe UI', Roboto, sans-serif; }
        .navbar {
            border-bottom: 3px solid var(--upea-red);
            background: linear-gradient(90deg, var(--upea-blue), var(--upea-blue), var(--upea-red), var(--upea-blue), var(--upea-blue));
            box-shadow: inset 0 -6px 8px rgba(0,0,0,0.5); /* efecto 3D */
        }
        .nav-link {
            font-weight: bold;
            color: white !important;
            transition: color 0.3s ease, transform 0.3s ease;
        }
        .nav-link:hover {
            color: #ffe066 !important;
            transform: scale(1.1);
        }
        .logo-small {
            height: 55px;
            margin-right: 15px;
        }
        .dropdown-menu {
            background-color: var(--upea-blue);
            border-radius: 10px;
        }
        .dropdown-menu a {
            color: white;
            font-weight: bold;
        }
        .dropdown-menu a:hover {
            background-color: var(--upea-red);
            color: #fff;
        }

        /* Título responsivo */
        .navbar-brand {
            font-size: clamp(0.9rem, 2.5vw, 1.3rem);
            white-space: normal;
            text-align: center;
        }

        /* Botón hamburguesa transparente y sin borde */
        .navbar-toggler {
            border: none !important;
            background: transparent !important;
            padding: 5px;
            box-shadow: none !important;
            outline: none !important;
        }
        .navbar-toggler-icon {
            width: 25px;
            height: 2px;
            background-color: white;
            display: block;
            position: relative;
            transition: background-color 0.3s ease;
        }
        .navbar-toggler-icon::before,
        .navbar-toggler-icon::after {
            content: "";
            width: 25px;
            height: 2px;
            background-color: white;
            position: absolute;
            left: 0;
            transition: transform 0.3s ease, top 0.3s ease;
        }
        .navbar-toggler-icon::before { top: -8px; }
        .navbar-toggler-icon::after { top: 8px; }

        /* Animación hamburguesa → X */
        .navbar-toggler.collapsed .navbar-toggler-icon {
            background-color: white;
        }
        .navbar-toggler:not(.collapsed) .navbar-toggler-icon {
            background-color: transparent;
        }
        .navbar-toggler:not(.collapsed) .navbar-toggler-icon::before {
            transform: rotate(45deg);
            top: 0;
        }
        .navbar-toggler:not(.collapsed) .navbar-toggler-icon::after {
            transform: rotate(-45deg);
            top: 0;
        }

        /* Animación suave del menú */
        .collapse {
            transition: all 0.4s ease-in-out;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <img src="fotosiica/UPEA LOGO.png" class="logo-small" alt="Logo UPEA">
            <img src="fotosiica/LOGO CONTADURIA PUBLICA UPEA.png" class="logo-small" alt="Logo Contaduría">
            <a class="navbar-brand d-flex align-items-center text-white fw-bold" href="index.php">
                UPEA - POSGRADO CONTADURÍA PÚBLICA
            </a>
        </div>
        <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Programas</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="programas.php">Todos los Programas</a></li>
                        <li><a class="dropdown-item" href="programas.php?tipo=especialidad">Especialidad</a></li>
                        <li><a class="dropdown-item" href="programas.php?tipo=maestria">Maestría</a></li>
                        <li><a class="dropdown-item" href="programas.php?tipo=diplomado">Diplomado</a></li>
                        <li><a class="dropdown-item" href="programas.php?tipo=doctorado">Doctorado</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Trámites</a>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="tramites.php?tipo=inscripcion">Inscripción</a></li>
        <li><a class="dropdown-item" href="protocolo.php">Protocolos</a></li>
    </ul>
</li>
<li class="nav-item">
                    <a class="nav-link" href="contacto.php">Contactanos</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="https://repositorio.posgradoupea.edu.bo/landing" target="_blank">Repositorio</a>
                </li>
                <!-- Botón Panel Administrativo -->
                <li class="nav-item">
                    <a class="nav-link" href="login.php">Panel Administrativo</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
