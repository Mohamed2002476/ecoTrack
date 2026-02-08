<?php
/**
 * EcoTrack - Suppression de Transport
 * Supprime un transport après confirmation
 */

require_once 'config/database.php';
require_once 'models/Transport.php';

$database = new Database();
$db = $database->getConnection();

$transport = new Transport($db);

$id = isset($_GET['id']) ? $_GET['id'] : die('ID non spécifié.');

// Récupérer le transport pour vérification (optionnel)
$transport_data = $transport->getById($id);

if ($transport_data) {
    // Suppression
    $query = "DELETE FROM Transport WHERE id_transport = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    
    if ($stmt->execute()) {
        header("Location: Table_Transport.php?msg=deleted");
    } else {
        echo "Erreur lors de la suppression.";
    }
} else {
    echo "Transport non trouvé.";
}
?>
