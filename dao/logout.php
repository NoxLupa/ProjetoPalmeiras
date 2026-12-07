<?php
    session_start();
    unset($_SESSION['usuario']);
    unset($_SESSION['CPF']);
    session_destroy();
    header("Location: ../telas/index.php");
    
    exit;
?>