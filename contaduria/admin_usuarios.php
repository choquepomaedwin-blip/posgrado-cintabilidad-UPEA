<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Crear nuevo administrador
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nuevo_usuario'])) {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (usuario, password) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $usuario, $hash);
    $stmt->execute();
    $stmt->close();
}

// Eliminar administrador
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM usuarios WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_usuarios.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Administradores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .admin-content {
            margin-left: 200px; /* ancho del menú */
            padding: 20px;      /* espacio interno */
        }
    </style>
</head>
<body class="bg-light">
<div class="d-flex">
    <!-- Menú lateral -->
    <?php include 'admin_header.php'; ?>

    <!-- Contenido principal -->
    <div class="flex-grow-1 admin-content">
        <h2 class="fw-bold mb-4">Gestión de Administradores</h2>

        <!-- Formulario nuevo administrador -->
        <div class="card mb-4 shadow">
            <div class="card-header bg-primary text-white">Añadir Administrador</div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="nuevo_usuario" value="1">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success">Guardar Administrador</button>
                </form>
            </div>
        </div>

        <!-- Lista de administradores -->
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">Administradores Existentes</div>
            <div class="card-body">
                <table class="table table-striped table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Usuario</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM usuarios ORDER BY id DESC");
                        while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['usuario']); ?></td>
                            <td>
                                <a href="admin_usuarios.php?eliminar=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Seguro que deseas eliminar este administrador?');">
                                   Eliminar
                                </a>
                            </td>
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
