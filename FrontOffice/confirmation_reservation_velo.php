<?php
session_start();
require_once '../BackOffice/config/database.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Récupérer l'ID de la réservation
$reservation_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$reservation_id) {
    header("Location: carte_velos.php");
    exit();
}

// Récupérer les détails de la réservation
$query = "SELECT r.*, t.marque, t.couleur, t.depart, t.tarif, t.commentaire,
                 u.nom as owner_nom, u.prenom as owner_prenom, u.telephone as owner_telephone
          FROM ReservationTransport r
          LEFT JOIN Transport t ON r.id_transport = t.id_transport
          LEFT JOIN User u ON t.id_user = u.id_user
          WHERE r.id_reservation = :id AND r.id_user = :user_id";

$stmt = $db->prepare($query);
$stmt->bindParam(':id', $reservation_id);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$reservation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reservation) {
    header("Location: mes_reservations.php");
    exit();
}

// URL du QR Code (utilisation de l'API QR Server - plus fiable)
$qr_data = $reservation['qr_code'];
$qr_size = '400'; // Taille en pixels
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size={$qr_size}x{$qr_size}&data=" . urlencode($qr_data);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Réservation Confirmée | EcoTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .confirmation-header {
            background: linear-gradient(135deg, #033b09, #2ecc71);
            padding: 80px 0;
            color: white;
        }
        
        .success-icon {
            font-size: 80px;
            color: white;
            margin-bottom: 20px;
        }
        
        .qr-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            margin: 30px 0;
        }
        
        .qr-code-image {
            border: 5px solid #2ecc71;
            border-radius: 10px;
            padding: 15px;
            background: white;
            display: inline-block;
            margin: 20px 0;
        }
        
        .info-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .status-badge {
            background: #ffc107;
            color: #000;
            padding: 8px 20px;
            border-radius: 20px;
            display: inline-block;
            font-weight: 600;
        }
        
        .instructions {
            background: #e7f5ff;
            border-left: 4px solid #0077cc;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="confirmation-header text-center no-print">
        <div class="container">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Réservation Confirmée !</h1>
            <p class="lead">Votre vélo est réservé avec succès</p>
            <p>Réservation #<?php echo $reservation['id_reservation']; ?></p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="row">
            <!-- QR Code -->
            <div class="col-md-6">
                <div class="qr-card">
                    <h4><i class="fas fa-qrcode me-2 text-primary"></i>Votre QR Code</h4>
                    <p class="text-muted">Présentez ce code au propriétaire du vélo</p>
                    
                    <div class="qr-code-image">
                        <img src="<?php echo $qr_url; ?>" alt="QR Code" id="qrCodeImage">
                    </div>
                    
                    <p class="text-muted small mb-3">Code: <?php echo $reservation['qr_code']; ?></p>
                    
                    <div class="d-grid gap-2">
                        <a href="<?php echo $qr_url; ?>" download="qr-code-<?php echo $reservation['id_reservation']; ?>.png" class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>Télécharger le QR Code
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-primary">
                            <i class="fas fa-print me-2"></i>Imprimer
                        </button>
                    </div>
                </div>
                
                <div class="instructions">
                    <h6><i class="fas fa-info-circle me-2"></i>Instructions</h6>
                    <ol class="mb-0">
                        <li>Rendez-vous au point de départ</li>
                        <li>Présentez ce QR code au propriétaire</li>
                        <li>Le propriétaire scannera le code</li>
                        <li>Votre location démarrera automatiquement</li>
                        <li>Profitez de votre vélo !</li>
                    </ol>
                </div>
            </div>
            
            <!-- Reservation Details -->
            <div class="col-md-6">
                <div class="info-card">
                    <h4><i class="fas fa-bicycle me-2 text-primary"></i>Détails de la Réservation</h4>
                    <hr>
                    
                    <div class="mb-3">
                        <strong>Statut:</strong><br>
                        <span class="status-badge mt-2">
                            <i class="far fa-clock me-1"></i>En attente de scan
                        </span>
                    </div>
                    
                    <p><strong>Vélo:</strong> <?php echo htmlspecialchars($reservation['marque'] ?? 'Vélo standard'); ?></p>
                    <?php if ($reservation['couleur']): ?>
                        <p><strong>Couleur:</strong> <?php echo htmlspecialchars($reservation['couleur']); ?></p>
                    <?php endif; ?>
                    <p><strong>Point de départ:</strong> <?php echo htmlspecialchars($reservation['depart']); ?></p>
                    
                    <hr>
                    
                    <h6>Durée de location:</h6>
                    <p>
                        <i class="fas fa-calendar-alt me-2"></i>
                        <strong><?php echo $reservation['duree_quantite']; ?> 
                        <?php 
                            switch($reservation['duree_type']) {
                                case 'heure': echo $reservation['duree_quantite'] > 1 ? 'heures' : 'heure'; break;
                                case 'jour': echo $reservation['duree_quantite'] > 1 ? 'jours' : 'jour'; break;
                                case 'semaine': echo $reservation['duree_quantite'] > 1 ? 'semaines' : 'semaine'; break;
                            }
                        ?></strong>
                    </p>
                    
                    <?php if ($reservation['datetime_fin_prevue']): ?>
                        <p><strong>Fin prévue:</strong> <?php echo date('d/m/Y H:i', strtotime($reservation['datetime_fin_prevue'])); ?></p>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <div class="text-center" style="background: #033b09; color: white; padding: 15px; border-radius: 10px;">
                        <h3 class="mb-0"><?php echo number_format($reservation['prix_total'], 2); ?> DT</h3>
                        <small>Prix Total</small>
                    </div>
                </div>
                
                <?php if ($reservation['owner_nom']): ?>
                    <div class="info-card">
                        <h6><i class="fas fa-user me-2 text-primary"></i>Contact Propriétaire</h6>
                        <p class="mb-1"><?php echo htmlspecialchars($reservation['owner_prenom'] . ' ' . $reservation['owner_nom']); ?></p>
                        <?php if ($reservation['owner_telephone']): ?>
                            <p class="mb-0">
                                <i class="fas fa-phone me-1"></i>
                                <a href="tel:<?php echo $reservation['owner_telephone']; ?>">
                                    <?php echo htmlspecialchars($reservation['owner_telephone']); ?>
                                </a>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                
                <div class="d-grid gap-2 no-print">
                    <a href="scanner_qr.php" class="btn btn-success btn-lg">
                        <i class="fas fa-qrcode me-2"></i>Scanner ce QR Code maintenant
                    </a>
                    <a href="mes_reservations.php" class="btn btn-outline-primary">
                        <i class="fas fa-list me-2"></i>Voir mes réservations
                    </a>
                    <a href="carte_velos.php" class="btn btn-outline-secondary">
                        <i class="fas fa-bicycle me-2"></i>Réserver un autre vélo
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
