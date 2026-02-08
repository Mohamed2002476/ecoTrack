<?php
session_start();
require_once '../BackOffice/config/database.php';
require_once '../BackOffice/models/Transport.php';

$database = new Database();
$db = $database->getConnection();

// Récupérer toutes les lignes de bus
$query = "SELECT * FROM Transport WHERE type_transport = 'Bus' ORDER BY depart, destination";
$stmt = $db->prepare($query);
$stmt->execute();
$bus_lines = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Lignes de Bus - Tunis | EcoTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .bus-header {
            background: linear-gradient(135deg, #033b09, #2ecc71);
            padding: 80px 0 40px;
            color: white;
        }
        
        .bus-line-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            border-left: 5px solid #ff9800;
        }
        
        .bus-line-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .bus-number {
            background: #ff9800;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 24px;
            display: inline-block;
            margin-right: 15px;
        }
        
        .route-info {
            display: flex;
            align-items: center;
            margin: 15px 0;
        }
        
        .route-arrow {
            color: #2ecc71;
            font-size: 24px;
            margin: 0 15px;
        }
        
        .price-badge {
            background: #033b09;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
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
                <a href="lignes_bus.php" class="nav-item nav-link active">Lignes de Bus</a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (in_array($_SESSION['user_type'], ['chauffeur_taxi', 'conducteur_covoiturage', 'owner_velo'])): ?>
                        <a href="dashboard.php" class="nav-item nav-link">Mes Trajets</a>
                    <?php endif; ?>
                    <a href="mes_reservations.php" class="nav-item nav-link">Mes Réservations</a>
                <?php endif; ?>
            </div>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="d-flex align-items-center">
                    <span class="text-primary me-3">
                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </span>
                    <a href="logout.php" class="btn btn-primary rounded-pill px-3 d-none d-lg-block">
                        <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                    </a>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary rounded-pill px-3 d-none d-lg-block">
                    <i class="fas fa-sign-in-alt me-1"></i> Connexion
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Header -->
    <div class="bus-header text-center">
        <div class="container">
            <h1><i class="fas fa-bus me-3"></i>Lignes de Bus - Tunis</h1>
            <p class="lead">Réseau de transport public de Tunis</p>
        </div>
    </div>

    <!-- Bus Lines -->
    <div class="container py-5">
        <?php if (empty($bus_lines)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>Aucune ligne de bus disponible pour le moment.
            </div>
        <?php else: ?>
            <div class="row">
                <?php 
                $line_number = 1;
                foreach ($bus_lines as $bus): 
                ?>
                    <div class="col-md-6 mb-4">
                        <div class="bus-line-card">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="bus-number">Ligne <?php echo $line_number++; ?></span>
                                </div>
                                <div class="text-end">
                                    <span class="price-badge">
                                        <i class="fas fa-ticket-alt"></i> <?php echo number_format($bus['tarif'], 2); ?> DT
                                    </span>
                                </div>
                            </div>
                            
                            <div class="route-info">
                                <div>
                                    <i class="fas fa-map-marker-alt text-primary"></i>
                                    <strong><?php echo htmlspecialchars($bus['depart']); ?></strong>
                                </div>
                                <div class="route-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                                <div>
                                    <i class="fas fa-map-marker-alt text-danger"></i>
                                    <strong><?php echo htmlspecialchars($bus['destination']); ?></strong>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <p class="text-muted mb-1">
                                    <i class="far fa-clock"></i> Départ: <?php echo date('H:i', strtotime($bus['date_heure_depart'])); ?>
                                    - Arrivée: <?php echo date('H:i', strtotime($bus['date_heure_arrivee'])); ?>
                                </p>
                                <?php if ($bus['commentaire']): ?>
                                    <p class="text-muted mb-0">
                                        <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($bus['commentaire']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="text-end">
                                <a href="Reservation_Form.php?id=<?php echo $bus['id_transport']; ?>" class="btn btn-primary">
                                    <i class="fas fa-ticket-alt me-1"></i> Réserver un ticket
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
