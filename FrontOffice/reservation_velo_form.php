<?php
session_start();
require_once '../BackOffice/config/database.php';
require_once '../BackOffice/models/Transport.php';
require_once '../BackOffice/models/ReservationTransport.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Récupérer l'ID du vélo
$id_velo = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id_velo) {
    header("Location: carte_velos.php");
    exit();
}

// Récupérer les infos du vélo
$query = "SELECT t.*, u.nom, u.prenom, u.telephone 
          FROM Transport t 
          LEFT JOIN User u ON t.id_user = u.id_user
          WHERE t.id_transport = :id AND t.type_transport = 'Velo'";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id_velo);
$stmt->execute();
$velo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$velo) {
    header("Location: carte_velos.php");
    exit();
}

$message = "";

// Traiter le formulaire de réservation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reserver_velo'])) {
    $duree_type = isset($_POST['duree_type']) ? $_POST['duree_type'] : "";
    $duree_quantite = isset($_POST['duree_quantite']) ? intval($_POST['duree_quantite']) : 0;

    // Validation côté serveur (Exigence Prof: pas de contrôle HTML/JS uniquement)
    $errors = [];
    if (empty($duree_type) || !in_array($duree_type, ['heure', 'jour', 'semaine'])) {
        $errors[] = "Type de durée invalide.";
    }
    if ($duree_quantite <= 0) {
        $errors[] = "La quantité doit être supérieure à 0.";
    }

    if (empty($errors)) {
        $tarif_base = floatval($velo['tarif']);
        
        // Calcul du prix total
        $prix_total = 0;
    switch ($duree_type) {
        case 'heure':
            $prix_total = $tarif_base * $duree_quantite;
            break;
        case 'jour':
            // 1 jour = 8 heures, tarif réduit
            $prix_total = ($tarif_base * 8) * 0.85 * $duree_quantite;
            break;
        case 'semaine':
            // 1 semaine = 7 jours, tarif très réduit
            $prix_total = ($tarif_base * 8 * 7) * 0.70 * $duree_quantite;
            break;
    }
    
    // Générer un QR code unique
    $qr_code = 'VELO-' . $id_velo . '-' . time() . '-' . bin2hex(random_bytes(8));
    
    // Calculer la date de fin prévue
    $datetime_debut = new DateTime();
    $datetime_fin_prevue = clone $datetime_debut;
    
    switch ($duree_type) {
        case 'heure':
            $datetime_fin_prevue->add(new DateInterval('PT' . $duree_quantite . 'H'));
            break;
        case 'jour':
            $datetime_fin_prevue->add(new DateInterval('P' . $duree_quantite . 'D'));
            break;
        case 'semaine':
            $datetime_fin_prevue->add(new DateInterval('P' . ($duree_quantite * 7) . 'D'));
            break;
    }
    
    // Créer la réservation
    $reservation = new ReservationTransport($db);
    $reservation->id_transport = $id_velo;
    $reservation->id_user = $_SESSION['user_id'];
    $reservation->nbr_places_reservees = 1; // Vélo = 1 place
    $reservation->date_reservation = date('Y-m-d H:i:s');
    $reservation->statut_reservation = 'confirmée';
    
    // Champs spécifiques vélo
    $query = "INSERT INTO ReservationTransport 
              (id_transport, id_user, nbr_places_reservees, date_reservation, statut_reservation, 
               duree_type, duree_quantite, prix_total, qr_code, datetime_fin_prevue, statut_location)
              VALUES 
              (:id_transport, :id_user, :nbr_places, :date_reservation, :statut_reservation,
               :duree_type, :duree_quantite, :prix_total, :qr_code, :datetime_fin_prevue, :statut_location)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id_transport', $reservation->id_transport);
    $stmt->bindParam(':id_user', $reservation->id_user);
    $stmt->bindParam(':nbr_places', $reservation->nbr_places_reservees);
    $stmt->bindParam(':date_reservation', $reservation->date_reservation);
    $stmt->bindParam(':statut_reservation', $reservation->statut_reservation);
    $stmt->bindParam(':duree_type', $duree_type);
    $stmt->bindParam(':duree_quantite', $duree_quantite);
    $stmt->bindParam(':prix_total', $prix_total);
    $stmt->bindParam(':qr_code', $qr_code);
    $datetime_fin_str = $datetime_fin_prevue->format('Y-m-d H:i:s');
    $stmt->bindParam(':datetime_fin_prevue', $datetime_fin_str);
    $statut_location = 'en_attente';
    $stmt->bindParam(':statut_location', $statut_location);
    
    if ($stmt->execute()) {
        $reservation_id = $db->lastInsertId();
        header("Location: confirmation_reservation_velo.php?id=" . $reservation_id);
        exit();
    } else {
        $message = '<div class="alert alert-danger">Erreur lors de la réservation en base de données.</div>';
    }
} else {
    // Afficher les erreurs de validation
    $message = '<div class="alert alert-danger"><ul>';
    foreach ($errors as $error) {
        $message .= "<li>" . htmlspecialchars($error) . "</li>";
    }
    $message .= '</ul></div>';
}
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Réserver un Vélo | EcoTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .reservation-header {
            background: linear-gradient(135deg, #033b09, #2ecc71);
            padding: 60px 0;
            color: white;
        }
        
        .bike-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .duration-option {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
            margin: 10px 0;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .duration-option:hover {
            border-color: #2ecc71;
            background: #f0f9f4;
        }
        
        .duration-option input[type="radio"]:checked ~ .duration-content {
            color: #033b09;
            font-weight: 600;
        }
        
        .duration-option input[type="radio"]:checked {
            accent-color: #2ecc71;
        }
        
        .price-display {
            background: #033b09;
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin: 20px 0;
        }
        
        .price-display h3 {
            margin: 0;
            font-size: 36px;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="reservation-header text-center">
        <div class="container">
            <h1><i class="fas fa-bicycle me-3"></i>Réserver un Vélo</h1>
            <p class="lead">Choisissez la durée de votre location</p>
        </div>
    </div>

    <!-- Reservation Form -->
    <div class="container py-5">
        <?php echo $message; ?>
        
        <div class="row">
            <!-- Bike Info -->
            <div class="col-md-5">
                <div class="bike-card">
                    <h4><i class="fas fa-bicycle me-2 text-primary"></i>Détails du Vélo</h4>
                    <hr>
                    <p><strong>Marque:</strong> <?php echo htmlspecialchars($velo['marque'] ?? 'Vélo standard'); ?></p>
                    <p><strong>Couleur:</strong> <?php echo htmlspecialchars($velo['couleur'] ?? 'N/A'); ?></p>
                    <p><strong>Localisation:</strong> <?php echo htmlspecialchars($velo['depart']); ?></p>
                    <p><strong>Tarif de base:</strong> <span class="text-primary"><?php echo number_format($velo['tarif'], 2); ?> DT/heure</span></p>
                    <?php if ($velo['commentaire']): ?>
                        <p><strong>Info:</strong> <?php echo htmlspecialchars($velo['commentaire']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Reservation Form -->
            <div class="col-md-7">
                <div class="bike-card">
                    <h4><i class="fas fa-calendar-check me-2 text-primary"></i>Formulaire de Réservation</h4>
                    <hr>
                    
                    <form method="POST" id="reservationForm">
                        <input type="hidden" name="reserver_velo" value="1">
                        
                        <h6 class="mb-3">Durée de location:</h6>
                        
                        <label class="duration-option">
                            <input type="radio" name="duree_type" value="heure" required onchange="calculatePrice()">
                            <div class="duration-content mt-2">
                                <i class="far fa-clock me-2"></i>
                                <strong>Par Heure</strong>
                                <p class="text-muted mb-0"><small><?php echo number_format($velo['tarif'], 2); ?> DT/heure</small></p>
                            </div>
                        </label>
                        
                        <label class="duration-option">
                            <input type="radio" name="duree_type" value="jour" onchange="calculatePrice()">
                            <div class="duration-content mt-2">
                                <i class="fas fa-sun me-2"></i>
                                <strong>Par Jour</strong>
                                <p class="text-muted mb-0"><small><?php echo number_format($velo['tarif'] * 8 * 0.85, 2); ?> DT/jour (Économie 15%)</small></p>
                            </div>
                        </label>
                        
                        <label class="duration-option">
                            <input type="radio" name="duree_type" value="semaine" onchange="calculatePrice()">
                            <div class="duration-content mt-2">
                                <i class="fas fa-calendar-week me-2"></i>
                                <strong>Par Semaine</strong>
                                <p class="text-muted mb-0"><small><?php echo number_format($velo['tarif'] * 8 * 7 * 0.70, 2); ?> DT/semaine (Économie 30%)</small></p>
                            </div>
                        </label>
                        
                        <div class="mt-4">
                            <label class="form-label"><strong>Quantité:</strong></label>
                            <input type="number" name="duree_quantite" id="duree_quantite" class="form-control" min="1" value="1" required onchange="calculatePrice()">
                        </div>
                        
                        <div class="price-display">
                            <p class="mb-2">Prix Total</p>
                            <h3 id="prix_total">0.00 DT</h3>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-check-circle me-2"></i>Confirmer la Réservation
                            </button>
                            <a href="carte_velos.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Retour à la carte
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const tarifBase = <?php echo $velo['tarif']; ?>;
        
        function calculatePrice() {
            const dureeType = document.querySelector('input[name="duree_type"]:checked');
            const dureeQuantite = parseInt(document.getElementById('duree_quantite').value) || 1;
            
            if (!dureeType) {
                document.getElementById('prix_total').textContent = '0.00 DT';
                return;
            }
            
            let prixTotal = 0;
            
            switch(dureeType.value) {
                case 'heure':
                    prixTotal = tarifBase * dureeQuantite;
                    break;
                case 'jour':
                    prixTotal = (tarifBase * 8 * 0.85) * dureeQuantite;
                    break;
                case 'semaine':
                    prixTotal = (tarifBase * 8 * 7 * 0.70) * dureeQuantite;
                    break;
            }
            
            document.getElementById('prix_total').textContent = prixTotal.toFixed(2) + ' DT';
        }
        
        // Calcul initial
        calculatePrice();
    </script>
</body>
</html>
