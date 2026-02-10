<?php
/**
 * Root Redirect
 * Redirects visitors to the Front Office or Back Office
 */

// On determine le chemin de base pour eviter les erreurs de redirection relatives
$base_path = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
header("Location: " . $base_path . "/FrontOffice/Affichage_Transport.php");
exit();
?>
