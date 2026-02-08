<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../BackOffice/config/database.php';

$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];

// Récupérer les réservations du client (sans filtrer par user_id car ReservationTransport n'a pas ce champ encore)
// Pour l'instant, on suppose qu'on ajoute id_user à ReservationTransport ou on affiche toutes les réservations
// Meilleure approche: ajouter id_user à ReservationTransport
$query = "SELECT r.*, t.type_transport, t.depart, t.destination, t.date_heure_depart, t.tarif
          FROM ReservationTransport r
          INNER JOIN Transport t ON r.id_transport = t.id_transport
          ORDER BY r.date_reservation DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Mes Réservations | EcoTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .reservations-section {
            background: #f8f9fa;
            padding: 60px 0;
            min-height: 100vh;
        }
        
        .reservation-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .reservation-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .status-badge {
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow border-top border-5 border-primary sticky-top p-0">
        <a href="index.html" class="navbar-brand bg-primary d-flex align-items-center px-4 px-lg-5">
            <h2 class="mb-2 text-white">EcoTrack</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="Affichage_Transport.php" class="nav-item nav-link">Accueil</a>
                <a href="mes_reservations.php" class="nav-item nav-link active">Mes Réservations</a>
            </div>
            
            <div class="d-flex align-items-center">
                <span class="text-primary me-3">
                    <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                </span>
                <a href="logout.php" class="btn btn-primary rounded-pill px-3 d-none d-lg-block">
                    <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="reservations-section">
        <div class="container">
            <h2 class="mb-4"><i class="fas fa-ticket-alt me-2"></i>Historique de mes Réservations</h2>
            
            <?php if (empty($reservations)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>Vous n'avez pas encore effectué de réservation.
                    <a href="Recherche_Transport.php" class="alert-link">Rechercher un trajet</a>
                </div>
            <?php else: ?>
                <?php foreach ($reservations as $reservation): ?>
                    <div class="reservation-card">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="mb-2">
                                    <span class="badge bg-primary me-2"><?php echo htmlspecialchars($reservation['type_transport']); ?></span>
                                    <span class="status-badge bg-<?php echo $reservation['statut_reservation'] == 'confirmée' ? 'success' : 'warning'; ?> text-white">
                                        <?php echo ucfirst($reservation['statut_reservation']); ?>
                                    </span>
                                </div>
                                
                                <h5 class="mb-3">
                                    <i class="fas fa-map-marker-alt text-primary"></i>
                                    <?php echo htmlspecialchars($reservation['depart']); ?>
                                    <i class="fas fa-arrow-right mx-2"></i>
                                    <i class="fas fa-map-marker-alt text-danger"></i>
                                    <?php echo htmlspecialchars($reservation['destination']); ?>
                                </h5>
                                
                                <p class="mb-2">
                                    <i class="far fa-calendar"></i> Départ: <?php echo date('d/m/Y à H:i', strtotime($reservation['date_heure_depart'])); ?>
                                </p>
                                
                                <p class="mb-2">
                                    <i class="fas fa-users"></i> <?php echo $reservation['nbr_places_reservees']; ?> place(s) réservée(s)
                                    <span class="mx-2">|</span>
                                    <i class="fas fa-money-bill-wave"></i> <?php echo number_format($reservation['tarif'] * $reservation['nbr_places_reservees'], 2); ?> DT
                                </p>
                                
                                <?php if ($reservation['type_transport'] == 'Velo'): ?>
                                    <div class="mt-3 p-3 border rounded bg-light">
                                        <h6><i class="fas fa-bicycle me-2"></i>Détails Location</h6>
                                        <p class="mb-1"><strong>Statut Location:</strong> 
                                            <span class="badge bg-<?php 
                                                echo $reservation['statut_location'] == 'actif' ? 'success' : ($reservation['statut_location'] == 'termine' ? 'secondary' : 'warning'); 
                                            ?>">
                                                <?php echo ucfirst($reservation['statut_location'] ?? 'En attente'); ?>
                                            </span>
                                        </p>
                                        <?php if ($reservation['statut_location'] == 'en_attente'): ?>
                                            <a href="confirmation_reservation_velo.php?id=<?php echo $reservation['id_reservation']; ?>" class="btn btn-sm btn-outline-primary mt-2">
                                                <i class="fas fa-qrcode me-1"></i>Voir mon QR Code
                                            </a>
                                        <?php elseif ($reservation['statut_location'] == 'actif'): ?>
                                            <p class="mb-0 text-success"><i class="fas fa-stopwatch me-1"></i> Location en cours...</p>
                                            <small>Fin prévue: <?php echo date('d/m/Y H:i', strtotime($reservation['datetime_fin_prevue'])); ?></small>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($reservation['type_transport'] == 'Taxi' && $reservation['region']): ?>
                                    <p class="mb-0 text-muted">
                                        <i class="fas fa-info-circle"></i> Destination demandée: <?php echo htmlspecialchars($reservation['region']); ?>
                                        <?php if ($reservation['ville']): ?>
                                            à <?php echo htmlspecialchars($reservation['ville']); ?>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($reservation['type_transport'] == 'Bus' && $reservation['region']): ?>
                                    <p class="mb-0 text-muted">
                                        <i class="fas fa-map-pin"></i> Région: <?php echo htmlspecialchars($reservation['region']); ?>, 
                                        Ville: <?php echo htmlspecialchars($reservation['ville']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-4 text-center">
                                <p class="text-muted mb-2">Réservé le:</p>
                                <p class="fw-bold"><?php echo date('d/m/Y H:i', strtotime($reservation['date_reservation'])); ?></p>
                                <small class="text-muted">Réservation #<?php echo $reservation['id_reservation']; ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
