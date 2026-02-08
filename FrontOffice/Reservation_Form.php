<?php
session_start(); // Démarrer la session
// Inclure les fichiers nécessaires
require_once '../BackOffice/config/database.php';
require_once '../BackOffice/models/Transport.php';
require_once '../BackOffice/models/ReservationTransport.php';

// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();

// Initialiser les modèles
$transportModel = new Transport($db);
$reservationModel = new ReservationTransport($db);

$message = "";
$transport = null;

// Récupérer l'ID du transport
if (isset($_GET['id'])) {
    $transport = $transportModel->getById($_GET['id']);
}

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST" && $transport) {
    $nbr_places = $_POST['nbr_places_reservees'];
    
    // Vérifier la disponibilité
    if ($transportModel->checkAvailability($transport['id_transport'], $nbr_places)) {
        
        $reservationModel->id_transport = $transport['id_transport'];
        $reservationModel->id_user = $_SESSION['user_id'] ?? null; // ID de l'utilisateur connecté
        $reservationModel->nbr_places_reservees = $nbr_places;
        $reservationModel->date_reservation = date('Y-m-d H:i:s');
        $reservationModel->statut_reservation = 'non confirmée'; // Par défaut
        
        // Champs spécifiques Bus
        if ($transport['type_transport'] == 'Bus') {
            $reservationModel->region = $_POST['region'] ?? null;
            $reservationModel->ville = $_POST['ville'] ?? null;
        } elseif ($transport['type_transport'] == 'Taxi') {
            // Pour Taxi, on utilise les champs region/ville pour stocker la destination proposée
            $reservationModel->region = $_POST['destination_demandee'] ?? null;
            $reservationModel->ville = $_POST['heure_prise_charge'] ?? null;
        } else {
            $reservationModel->region = null;
            $reservationModel->ville = null;
        }

        if ($reservationModel->create()) {
            // Mettre à jour les places disponibles si c'est un covoiturage ou taxi
            if ($transport['place_dispo'] !== null) {
                $transportModel->updatePlaces($transport['id_transport'], $nbr_places);
            }
            $message = '<div class="alert alert-success">Réservation effectuée avec succès !</div>';
            // Recharger les infos transport pour l'affichage
            $transport = $transportModel->getById($_GET['id']);
        } else {
            $message = '<div class="alert alert-danger">Erreur lors de la réservation.</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Nombre de places insuffisant ou transport complet.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Réserver un Transport | EcoTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <style>
        .booking-section {
            background: #f8f9fa;
            padding: 60px 0;
            min-height: 80vh;
        }
        
        .booking-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .transport-details {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow border-top border-5 border-primary sticky-top p-0">
        <a href="index.html" class="navbar-brand bg-primary d-flex align-items-center px-4 px-lg-5">
            <h2 class="mb-2 text-white">EcoTrack</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.html" class="nav-item nav-link">Accueil</a>
                <a href="Affichage_Transport.php" class="nav-item nav-link active">Transport</a>
                <a href="Connexion.fxml" class="nav-item nav-link">Contact</a>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->

    <div class="booking-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="booking-card">
                        <h2 class="text-center mb-4" style="color: #033b09;">Réserver votre Place</h2>
                        
                        <?php echo $message; ?>
                        
                        <?php if ($transport): ?>
                            <div class="transport-details">
                                <h4><i class="fas fa-info-circle me-2"></i>Détails du Trajet</h4>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p><strong>Type:</strong> <?php echo htmlspecialchars($transport['type_transport']); ?></p>
                                        <p><strong>Départ:</strong> <?php echo htmlspecialchars($transport['depart']); ?></p>
                                        <p><strong>Destination:</strong> <?php echo htmlspecialchars($transport['destination']); ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Date:</strong> <?php echo htmlspecialchars($transport['date_heure_depart']); ?></p>
                                        <p><strong>Tarif:</strong> <?php echo htmlspecialchars($transport['tarif']); ?> DT</p>
                                        <?php if ($transport['place_dispo'] !== null): ?>
                                            <p><strong>Places Restantes:</strong> <span class="badge bg-success"><?php echo $transport['place_dispo']; ?></span></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <form method="POST" action="">
                                <div class="mb-4">
                                    <label class="form-label">Nombre de places à réserver</label>
                                    <input type="number" name="nbr_places_reservees" class="form-control" min="1" max="<?php echo $transport['place_dispo'] ?? 50; ?>" value="1" required>
                                </div>
                                
                                <?php if ($transport['type_transport'] == 'Bus'): ?>
                                    <div class="mb-3">
                                        <label class="form-label">Région</label>
                                        <input type="text" name="region" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Ville</label>
                                        <input type="text" name="ville" class="form-control" required>
                                    </div>
                                <?php elseif ($transport['type_transport'] == 'Taxi'): ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-taxi me-2"></i> Vous pouvez proposer une destination spécifique au chauffeur.
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Votre Destination Souhaitée</label>
                                        <input type="text" name="destination_demandee" class="form-control" placeholder="Ex: Aéroport, Centre Ville..." required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Heure de prise en charge souhaitée</label>
                                        <input type="time" name="heure_prise_charge" class="form-control">
                                    </div>
                                <?php endif; ?>
                                
                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-check-circle me-2"></i> Confirmer la Réservation
                                    </button>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-warning">Transport non trouvé.</div>
                            <div class="text-center">
                                <a href="Recherche_Transport.php" class="btn btn-primary">Retour à la recherche</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
