<?php
require_once '../BackOffice/config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "<h2>Test de récupération des vélos</h2>";

$query = "SELECT t.*, u.nom, u.prenom, u.telephone 
          FROM Transport t 
          LEFT JOIN User u ON t.id_user = u.id_user
          WHERE t.type_transport = 'Vélo'
          ORDER BY t.id_transport DESC";
          
$stmt = $db->prepare($query);
$stmt->execute();
$velos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<p>Nombre de vélos trouvés: <strong>" . count($velos) . "</strong></p>";

echo "<pre>";
print_r($velos);
echo "</pre>";
?>
