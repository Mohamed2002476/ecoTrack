<?php
session_start();
session_destroy();
header("Location: Affichage_Transport.php");
exit();
?>
