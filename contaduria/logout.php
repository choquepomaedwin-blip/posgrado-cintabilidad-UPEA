<?php
session_start();
session_unset();
session_destroy();

// Redirigir directamente al inicio público
header("Location: index.php");
exit();
?>
