
<?php
session_start(); // Démarrer la session
// Inclure les fichiers nécessaires
require_once '../BackOffice/config/database.php';
require_once '../BackOffice/models/Transport.php';

// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();

// Initialiser le modèle Transport
$transport = new Transport($db);

$message = "";

// Traiter le formulaire d'ajout de transport
if ($_SERVER["REQUEST_METHOD"] == "POST" && (isset($_POST['add_transport']) || (isset($_POST['action']) && $_POST['action'] == 'create_transport'))) {
    $transport = new Transport($db);
    
    // Validation du type de transport selon le rôle utilisateur
    $allowed_types = [];
    $user_type = $_SESSION['user_type'] ?? '';
    
    // Si admin ou pas de type restreint (pour test), on autorise tout
    if (empty($user_type) || $user_type == 'admin') {
        $allowed_types = ['Covoiturage', 'Taxi', 'Vélo', 'Bus'];
    } else {
        switch($user_type) {
            case 'conducteur_covoiturage':
                $allowed_types = ['Covoiturage'];
                break;
            case 'chauffeur_taxi':
                $allowed_types = ['Taxi'];
                break;
            case 'owner_velo':
                $allowed_types = ['Vélo'];
                break;
        }
    }
    
    $submitted_type = $_POST['type_transport'];
    
    // Vérifier si le type soumis est autorisé
    // Note: On peut assouplir pour le développement si nécessaire
    if (!empty($allowed_types) && !in_array($submitted_type, $allowed_types)) {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Erreur : Vous n\'êtes pas autorisé à proposer ce type de transport.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
    } else {
        $transport->type_transport = $submitted_type;
        $transport->depart = $_POST['depart'];
        $transport->destination = $_POST['destination'];
        $transport->date_heure_depart = $_POST['date_heure_depart'];
        $transport->date_heure_arrivee = $_POST['date_heure_arrivee'] ?? null;
        $transport->tarif = $_POST['tarif'];
        $transport->commentaire = $_POST['commentaire'] ?? null;
        $transport->id_user = $_SESSION['user_id'] ?? null;
        
        // Champs spécifiques
        if (in_array($transport->type_transport, ['Covoiturage', 'Taxi'])) {
            $transport->matricule_voiture = $_POST['matricule_voiture'] ?? null;
            $transport->marque = $_POST['marque'] ?? null;
            $transport->couleur = $_POST['couleur'] ?? null;
            $transport->place_dispo = $_POST['place_dispo'] ?? null;
            $transport->statut = 'disponible';
        } else {
            $transport->matricule_voiture = null;
            $transport->marque = null;
            $transport->couleur = null;
            $transport->place_dispo = null;
            $transport->statut = null;
        }

        // Créer le transport
        if ($transport->create()) {
            $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            Transport proposé avec succès !
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
        } else {
            $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            Erreur lors de la création du transport.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Module Transport | EcoTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow border-top border-5 border-primary sticky-top p-0">
        <a href="Affichage_Transport.php" class="navbar-brand bg-primary d-flex align-items-center px-4 px-lg-5">
            <h2 class="mb-2 text-white">EcoTrack</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="Affichage_Transport.php" class="nav-item nav-link">Accueil</a>
                <a href="about.html" class="nav-item nav-link">À propos</a>
                <a href="service.html" class="nav-item nav-link">Services</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu fade-up m-0">
                        <a class="dropdown-item">Module Eco</a>
                        <a href="Affichage_Transport.php" class="dropdown-item active">Module Transport</a>
                        <a class="dropdown-item">Module Evenement</a>
                        <a class="dropdown-item">Module Don</a>
                    </div>
                </div>
                <a href="Connexion.fxml" class="nav-item nav-link">Contact</a>
                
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
    <!-- Navbar End -->

<!-- ===== Page Header Start ===== -->
<div class="page-header">

    <!-- Slider -->
    <div class="swiper header-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide" style="background-image:url('images/transport1.jpg')"></div>
            <div class="swiper-slide" style="background-image:url('images/transport2.jpg')"></div>
            <div class="swiper-slide" style="background-image:url('images/transport3.jpg')"></div>
        </div>
    </div>

    <!-- Overlay -->
    <div class="header-overlay"></div>

    <!-- Content -->
    <div class="container py-5 header-content">
        <?php echo $message; ?>
        <h1 class="display-3 text-white text-center mb-3">Gestion des Transports</h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent justify-content-center">
                <li class="breadcrumb-item"><a class="text-white" href="Affichage_Transport.php">Accueil</a></li>
                <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                <li class="breadcrumb-item text-white active">Module Transport</li>
            </ol>
        </nav>

        <!-- Transport Mode Selection -->
        <div class="row transport-modes text-center mt-5">
            <div class="col-md-3 mb-4">
                <div class="mode-card" data-mode="Covoiturage">
                    <div class="mode-icon">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <h5>Covoiturage</h5>
                    <p>Partagez votre trajet</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="mode-card" data-mode="Taxi">
                    <div class="mode-icon">
                        <i class="fas fa-taxi"></i>
                    </div>
                    <h5>Taxi</h5>
                    <p>Service de taxi</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="mode-card" data-mode="Bus">
                    <div class="mode-icon">
                        <i class="fas fa-bus"></i>
                    </div>
                    <h5>Bus</h5>
                    <p>Transport en commun</p>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="mode-card" data-mode="Vélo">
                    <div class="mode-icon">
                        <i class="fas fa-bicycle"></i>
                    </div>
                    <h5>Vélo</h5>
                    <p>Mobilité douce</p>
                </div>
            </div>
        </div>

        <!-- Role Selection (hidden by default) -->
        <div class="row role-selection text-center mt-4" id="role-selection" style="display: none;">
            <div class="col-md-6 mb-3">
                <button class="btn btn-lg btn-success w-75" onclick="window.location.href='Proposition_Transport.php'">
                    <i class="fas fa-user-tie"></i> Je suis Conducteur
                </button>
            </div>
            <div class="col-md-6 mb-3">
                <button class="btn btn-lg btn-primary w-75" onclick="window.location.href='Recherche_Transport.php'">
                    <i class="fas fa-search"></i> Je cherche un trajet
                </button>
            </div>
        </div>

        <!-- Eco Cards -->
        <div class="row eco-cards text-center mt-5">

            <!-- Réduire CO2 -->
            <div class="col-md-4 mb-4">
                <div class="eco-card">
                    <img src="images/nature.jpg" alt="CO2">
                    <div class="eco-card-overlay">
                        <i class="fas fa-cloud"></i>
                        <p>
                            Le covoiturage et les transports en commun réduisent les émissions de CO2
                            et contribuent à un air plus pur pour tous.
                        </p>
                    </div>
                </div>
                <h5 class="eco-card-title text-white mt-3">Réduire les émissions CO2</h5>
            </div>

            <!-- Partager -->
            <div class="col-md-4 mb-4">
                <div class="eco-card">
                    <img src="images/envronnement.jpg" alt="Partage">
                    <div class="eco-card-overlay">
                        <i class="fas fa-users"></i>
                        <p>
                            Partager vos trajets crée du lien social, réduit les coûts
                            et optimise l'utilisation des véhicules.
                        </p>
                    </div>
                </div>
                <h5 class="eco-card-title text-white mt-3">Partager les trajets</h5>
            </div>

            <!-- Économiser -->
            <div class="col-md-4 mb-4">
                <div class="eco-card">
                    <img src="images/plants.jpg" alt="Économie">
                    <div class="eco-card-overlay">
                        <i class="fas fa-coins"></i>
                        <p>
                            Économisez sur vos frais de transport tout en participant
                            à la transition écologique.
                        </p>
                    </div>
                </div>
                <h5 class="eco-card-title text-white mt-3">Économiser ensemble</h5>
            </div>

        </div>
    </div>
</div>
<!-- ===== Page Header End ===== -->

<div class="container-fluid py-5 bg-light">
    <div class="container">
        <!-- Recent Transports Section -->
        <div class="row recent-transports">
            <div class="col-12 text-center mb-5 section-title">
                <h2 class="text-primary">Derniers Trajets Disponibles</h2>
                <p class="text-muted">Découvrez les dernières annonces de covoiturage et transports partagés.</p>
            </div>
            
            <?php
            // Fetch recent 3 available transports (Newest first)
            $stmt = $transport->search(); // Now sorts by DESC
            $all_transports = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $recent_transports = array_slice($all_transports, 0, 3);
            ?>

            <?php if(count($recent_transports) > 0): ?>
                <?php foreach($recent_transports as $t): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm transport-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-success"><?php echo htmlspecialchars($t['type_transport']); ?></span>
                                <h5 class="text-primary m-0"><?php echo number_format($t['tarif'], 2); ?> DT</h5>
                            </div>
                            <h5 class="card-title mb-3">
                                <small class="text-muted">De</small> <?php echo htmlspecialchars($t['depart']); ?> 
                                <br>
                                <small class="text-muted">À</small> <?php echo htmlspecialchars($t['destination']); ?>
                            </h5>
                            <p class="card-text text-muted mb-2">
                                <i class="far fa-calendar-alt me-2"></i><?php echo date('d/m/Y H:i', strtotime($t['date_heure_depart'])); ?>
                            </p>
                            <?php if($t['place_dispo']): ?>
                            <p class="card-text text-success mb-3">
                                <i class="fas fa-chair me-2"></i><?php echo $t['place_dispo']; ?> places dispo
                            </p>
                            <?php endif; ?>
                            <a href="Reservation_Form.php?id=<?php echo $t['id_transport']; ?>" class="btn btn-outline-primary w-100">Réserver</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="col-12 text-center mt-4">
                    <a href="Recherche_Transport.php" class="btn btn-primary px-5 py-3">
                        <i class="fas fa-search me-2"></i>Voir toutes les offres
                    </a>
                </div>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">Aucun trajet disponible pour le moment.</div>
                    <a href="Proposition_Transport.php" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Proposer un trajet
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* Page Header */
.page-header {
    position: relative;
    min-height: 100vh;
    margin-bottom: 6rem;
    overflow: hidden;
    background: #000; /* Fallback for missing images */
}

/* Slider */
.header-slider {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
}

.header-slider .swiper-slide {
    height: 100%;
    background-size: cover;
    background-position: center;
}

/* Overlay */
.header-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        135deg,
        rgba(0, 100, 60, 0.7),
        rgba(0, 0, 0, 0.6)
    );
    z-index: 1;
}

/* Content */
.header-content {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Transport Mode Cards */
.transport-modes {
    animation: fadeUp 1.2s ease forwards;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.mode-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 30px 20px;
    cursor: pointer;
    transition: all 0.4s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.mode-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
    background: rgba(255, 255, 255, 1);
}

.mode-card.selected {
    background: linear-gradient(135deg, #033b09, #2ecc71);
    color: white;
}

.mode-card.selected h5,
.mode-card.selected p {
    color: white;
}

.mode-icon {
    font-size: 50px;
    color: #033b09;
    margin-bottom: 15px;
}

.mode-card.selected .mode-icon {
    color: white;
}

.mode-card h5 {
    font-weight: 600;
    color: #033b09;
    margin-bottom: 10px;
}

.mode-card p {
    font-size: 14px;
    color: #666;
    margin: 0;
}

/* Eco Cards */
.eco-cards {
    animation: fadeUp 1.4s ease forwards;
}

.eco-card {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    cursor: pointer;
    transition: transform 0.4s ease;
}

.eco-card img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.eco-card:hover img {
    transform: scale(1.1);
}

.eco-card-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to top,
        rgba(3,59,9,0.95),
        rgba(3,59,9,0.65)
    );
    color: #fff;
    padding: 25px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    transform: translateY(100%);
    transition: transform 0.5s ease;
}

.eco-card:hover .eco-card-overlay {
    transform: translateY(0);
}

.eco-card-overlay i {
    font-size: 40px;
    margin-bottom: 15px;
    color: #2ecc71;
}

.eco-card-overlay p {
    font-size: 14px;
    line-height: 1.6;
}

.eco-card-title {
    margin-top: 15px;
    font-weight: 600;
    color: #033b09;
}

/* Role Selection */
.role-selection {
    animation: fadeIn 0.6s ease forwards;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

/* Recent Transports Section */
.recent-transports {
    padding: 20px 0;
}

.transport-card {
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: #fff;
}

.transport-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
}

.transport-card .card-body {
    padding: 1.5rem;
}

.transport-card .badge {
    padding: 8px 12px;
    border-radius: 20px;
    font-weight: 500;
}

.transport-card .btn-outline-primary {
    border-radius: 30px;
    padding: 8px 20px;
    font-weight: 600;
    transition: all 0.3s;
}

.transport-card .btn-outline-primary:hover {
    background: var(--primary);
    color: #fff;
    transform: scale(1.05);
}

.section-title h2 {
    font-weight: 700;
    position: relative;
    display: inline-block;
    padding-bottom: 15px;
}

.section-title h2::after {
    content: '';
    position: absolute;
    left: 50%;
    bottom: 0;
    transform: translateX(-50%);
    width: 50px;
    height: 3px;
    background: var(--primary);
}</style>

<!-- Footer Start -->
<div class="container-fluid bg-dark text-light footer pt-5 wow fadeIn" data-wow-delay="0.1s" style="margin-top: 6rem;">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6">
                <h4 class="text-light mb-4">Address</h4>
                <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Tunis, Tunisie</p>
                <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+216 XX XXX XXX</p>
                <p class="mb-2"><i class="fa fa-envelope me-3"></i>contact@ecotrack.tn</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="text-light mb-4">Quick Links</h4>
                <a class="btn btn-link" href="">À propos</a>
                <a class="btn btn-link" href="">Contact</a>
                <a class="btn btn-link" href="">Services</a>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a class="border-bottom" href="#">EcoTrack</a>, All Right Reserved.
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-0 back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- Modal Proposition Transport -->
    <div class="modal fade" id="propositionModal" tabindex="-1" aria-labelledby="propositionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="propositionModalLabel">Proposer un Trajet</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="" id="transportForm">
                        <input type="hidden" name="action" value="create_transport">
                        
                        <!-- Type de Transport -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Type de Transport</label>
                            <select name="type_transport" id="type_transport" class="form-control" required>
                                <?php if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] == 'admin'): ?>
                                    <!-- Admin peut proposer: Covoiturage, Taxi, Vélo -->
                                    <option value="Covoiturage">Covoiturage</option>
                                    <option value="Taxi">Taxi</option>
                                    <option value="Vélo">Vélo</option>
                                <?php elseif ($_SESSION['user_type'] == 'conducteur_covoiturage'): ?>
                                    <option value="Covoiturage">Covoiturage</option>
                                <?php elseif ($_SESSION['user_type'] == 'chauffeur_taxi'): ?>
                                    <option value="Taxi">Taxi</option>
                                <?php elseif ($_SESSION['user_type'] == 'owner_velo'): ?>
                                    <option value="Vélo">Vélo</option>
                                <?php else: ?>
                                    <option value="">-- Sélectionnez --</option>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <!-- Informations Générales -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Départ</label>
                                <input type="text" name="depart" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Destination</label>
                                <input type="text" name="destination" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date et Heure de Départ</label>
                                <input type="datetime-local" name="date_heure_depart" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date et Heure d'Arrivée (Estimée)</label>
                                <input type="datetime-local" name="date_heure_arrivee" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tarif (DT)</label>
                                <input type="number" step="0.01" name="tarif" class="form-control" required>
                            </div>
                        </div>
                        
                        <!-- Champs Spécifiques (Véhicule) -->
                        <div id="vehicle-fields" class="mb-3 p-3 bg-light rounded">
                            <h6 class="mb-2">Informations Véhicule</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Matricule</label>
                                    <input type="text" name="matricule_voiture" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Marque</label>
                                    <input type="text" name="marque" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Couleur</label>
                                    <input type="text" name="couleur" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Places Disponibles</label>
                                    <input type="number" name="place_dispo" class="form-control">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Commentaire -->
                        <div class="mb-3">
                            <label class="form-label">Commentaire</label>
                            <textarea name="commentaire" class="form-control" rows="2"></textarea>
                        </div>
                        
                        <div class="text-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-success">Publier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
    // Swiper initialization
    new Swiper(".header-slider", {
        loop: true,
        effect: "fade",
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
            pauseOnMouseEnter: false,
        },
        speed: 1200,
    });

    // Toggle fields based on transport type
    function toggleFields() {
        const type = document.getElementById('type_transport').value;
        const vehicleFields = document.getElementById('vehicle-fields');
        
        if (type === 'Covoiturage' || type === 'Taxi') {
            vehicleFields.style.display = 'block';
        } else {
            vehicleFields.style.display = 'none';
        }
    }

    // Mode selection
    let selectedMode = null;

    $('.mode-card').click(function() {
        selectedMode = $(this).data('mode');
        
        // Remove selected class from all cards
        $('.mode-card').removeClass('selected');
        
        // Add selected class to clicked card
        $(this).addClass('selected');
        
        // Update button text based on mode
        const driverBtn = $('#role-selection .col-md-6:first-child button');
        const passengerBtn = $('#role-selection .col-md-6:last-child button');
        
        // Reset default behavior
        driverBtn.attr('onclick', '').off('click');
        
        if(selectedMode === 'Taxi') {
            driverBtn.html('<i class="fas fa-taxi me-2"></i> Je suis Chauffeur de Taxi');
            passengerBtn.html('<i class="fas fa-hand-paper me-2"></i> Je cherche un Taxi');
        } else if(selectedMode === 'Covoiturage') {
            driverBtn.html('<i class="fas fa-car-side me-2"></i> Je suis un Conducteur');
            passengerBtn.html('<i class="fas fa-search me-2"></i> Je suis un Passager');
        } else if(selectedMode === 'Bus') {
            driverBtn.html('<i class="fas fa-bus me-2"></i> Proposer un Trajet Bus');
            passengerBtn.html('<i class="fas fa-ticket-alt me-2"></i> Réserver un Ticket');
        } else if(selectedMode === 'Vélo') {
            driverBtn.html('<i class="fas fa-bicycle me-2"></i> Louer mon Vélo');
            passengerBtn.html('<i class="fas fa-search me-2"></i> Chercher un Vélo');
        }

        // Configure Driver Button to open Modal
        driverBtn.click(function() {
            // Vérifier si l'utilisateur est connecté
            <?php if (!isset($_SESSION['user_id'])): ?>
                if(confirm('Vous devez être connecté pour proposer un trajet. Voulez-vous vous connecter maintenant ?')) {
                    window.location.href = 'login.php';
                }
                return false;
            <?php elseif (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'client'): ?>
                alert('Désolé, seuls les conducteurs, chauffeurs et propriétaires peuvent proposer des trajets.\n\nVous êtes actuellement connecté en tant que Client.\n\nVous pouvez uniquement rechercher et réserver des trajets.');
                return false;
            <?php endif; ?>
            
            // Set the transport type in the modal
            $('#type_transport').val(selectedMode);
            toggleFields(); // Update fields visibility
            
            // Open Modal
            var myModal = new bootstrap.Modal(document.getElementById('propositionModal'));
            myModal.show();
        });

        // Configure Passenger Button to go to Search with filter
        passengerBtn.click(function() {
            // Vérifier si l'utilisateur est connecté
            <?php if (!isset($_SESSION['user_id'])): ?>
                if(confirm('Vous devez être connecté pour rechercher un trajet. Voulez-vous vous connecter maintenant ?')) {
                    window.location.href = 'login.php';
                }
                return false;
            <?php endif; ?>
            
            // Si le mode est Vélo, rediriger vers la carte des vélos
            if (selectedMode === 'Vélo') {
                window.location.href = 'carte_velos.php';
            } else {
                window.location.href = 'Recherche_Transport.php?type=' + encodeURIComponent(selectedMode);
            }
        });

        // Show role selection with animation
        $('#role-selection').hide().removeClass('d-none').slideDown();
        
        // Store selected mode in sessionStorage
        sessionStorage.setItem('selectedTransportMode', selectedMode);
    });
    </script>
</body>

</html>
