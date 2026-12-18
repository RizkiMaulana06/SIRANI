<?php
session_start();

// Menghapus seluruh data session
$_SESSION = [];
session_destroy();

// Kembali ke landing page SIRANI
header("Location: ../index.php");
exit;
?>