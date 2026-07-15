<?php include 'header.php'; ?>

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

    .protocol-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap; /* Hace que se acomode en móviles */
        background: linear-gradient(90deg, #003399, #cc0000);
        color: white;
        padding: 15px 30px;
        border-radius: 40px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        text-align: center;
    }
    .protocol-header img {
        height: 120px;
        margin: 10px auto;
    }
    .protocol-header h2 {
        font-weight: bold;
        flex-grow: 1;
        margin: 10px 0;
    }

    .protocol-step {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap; /* Responsivo */
        background: rgba(255,255,255,0.0); /* Fondo transparente */
        border-radius: 15px;
        margin-bottom: 40px;
        padding: 20px;
        transition: transform 0.3s ease;
    }
    .protocol-step:hover {
        transform: scale(1.02);
        
    }
    .protocol-step div {
    flex: 1;
    padding: 0 25px; /* <-- Espaciado entre texto e imagen */
}
    .protocol-step img {
        width: 100%;
        max-width: 350px;
        height: auto;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        margin-bottom: 20px;
    }
    .protocol-step h4 {
        color: #003399;
        font-weight: bold;
        margin-bottom: 15px;
    }
    .protocol-step p {
        margin: 0 0 8px;
        color: #111;
        font-size: 1rem;
    }

    /* Zig-zag solo en pantallas grandes */
    @media (min-width: 768px) {
        .protocol-step:nth-child(even) {
            flex-direction: row-reverse;
            text-align: right;
        }
    }

    .protocol-footer {
        margin-top: 20px;
        text-align: center;
        font-weight: bold;
        color: #780503;
    }
</style>

<div class="container my-5">
    <div class="protocol-header">
        <img src="fotosiica/UPEA LOGO.png" alt="Logo UPEA">
        <h2>PROTOCOLO DE <br> INICIO Y REGISTRO DE <br> PROGRAMAS DE POSGRADO</h2>
        <img src="fotosiica/LOGO CONTADURIA PUBLICA UPEA.png" alt="Logo Contaduría">
    </div>

    <div class="mt-5">
        <!-- PASO 1 -->
        <div class="protocol-step">
            <img src="fotosiica/F4.jpg" alt="Ejemplo Paso 1">
            <div class="flex-grow-1">
                <h4>PASO 1: PRESENTACIÓN DEL PROYECTO DE PROGRAMA</h4>
                <p><strong>Responsable:</strong> M.Sc. Paola Loza Rivera, Técnico de Programas de Posgrado.</p>
                <p>Enviar al WhatsApp <strong>71949491</strong>.</p>
                <p>La revisión, observaciones y sugerencias se realizan en un plazo de 24 a 48 horas.</p>
            </div>
        </div>

        <!-- PASO 2 -->
        <div class="protocol-step">
            <img src="fotosiica/F5.jpg" alt="Ejemplo Paso 2">
            <div class="flex-grow-1">
                <h4>PASO 2: APROBACIÓN DEL PROGRAMA DE POSGRADO</h4>
                <p>El proyecto debe contar con Resolución HCC o HCA, Resolución CEFORPI y Número de Versión.</p>
                <p>Verificar que el nombre del programa sea el mismo en todas las resoluciones.</p>
            </div>
        </div>

        <!-- PASO 3 -->
        <div class="protocol-step">
            <img src="fotosiica/fondo2.png" alt="Ejemplo Paso 3">
            <div class="flex-grow-1">
                <h4>PASO 3: SOLICITUD DE INICIO Y REGISTRO EN EL CEUB</h4>
                <p>Diplomados: presentar <strong>3 ejemplares</strong> con la documentación requerida.</p>
                <p>Especialidad, Maestría, Doctorado y Posdoctorado: presentar <strong>7 ejemplares</strong>.</p>
                <p>Se devolverá un ejemplar sellado y aprobado para la carpeta del programa.</p>
            </div>
        </div>

        <!-- PASO 4 -->
        <div class="protocol-step">
            <img src="fotosiica/f3.png" alt="Ejemplo Paso 4">
            <div class="flex-grow-1">
                <h4>PASO 4: DOCUMENTACIÓN REQUERIDA</h4>
                <p>1. Nota de solicitud dirigida al Director de Posgrado.</p>
                <p>2. Proyecto original visado por el Técnico de Programas.</p>
                <p>3. Fotocopia legalizada de Resolución CEFORPI (con pestaña, no resaltador).</p>
                <p>4. Fotocopia legalizada de Resolución HCC o HCA.</p>
                <p>5. Fotocopia del título del coordinador según área de formación.</p>
                <p>6. CD con copia digital del programa en Word.</p>
                <p>7. Cronograma de ejecución (gestión, meses y fechas).</p>
                <p>8. Afiche visado por el Director de Posgrado.</p>
                <p><strong>Todo programa debe presentarse con los requisitos solicitados para visto bueno del Técnico de Programas.</strong></p>
            </div>
        </div>

        <!-- PASO 5 -->
        <div class="protocol-step">
            <img src="fotosiica/f1.jpg" alt="Ejemplo Paso 5">
            <div class="flex-grow-1">
                <h4>PASO 5: PLAZOS DE ENTREGA</h4>
                <p>Los coordinadores deben entregar el trámite de inicio y registro <strong>un mes antes del inicio académico</strong>.</p>
                <p>Tiempo mínimo requerido para garantizar su registro y certificación por el CEUB.</p>
            </div>
        </div>
    </div>

    <div class="protocol-footer">
        <p><strong>DIRECCIÓN DE POSGRADO</strong></p>
        <h5>TODO PROGRAMA DEBE PRESENTARSE CON LOS 8 REQUISITOS <br>
            SOLICITADOS PARA VISTO BUENO DEL TÉCNICO DE PROGRAMAS, <br>
            PREVIA APROBACIÓN DE LA ESTRUCTURA PRESUPUESTARIA
        </h5>
    </div>
</div>

<?php include 'footer.php'; ?>
