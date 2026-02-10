<?php
// Inclure les fichiers nécessaires
require_once '../BackOffice/config/database.php';
require_once '../BackOffice/models/Transport.php';

// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();

// Initialiser le modèle Transport
$transport = new Transport($db);

// Récupérer le mode sélectionné
$selectedMode = isset($_GET['mode']) ? $_GET['mode'] : '';

// Traiter la recherche
$results = [];

// Récupérer les paramètres (GET ou POST)
$depart = $_REQUEST['depart'] ?? null;
$destination = $_REQUEST['destination'] ?? null;
$type = $_REQUEST['type'] ?? $_GET['mode'] ?? null; // 'mode' fallback for previous links
$date = $_REQUEST['date'] ?? null;

// Si des critères sont présents ou si on vient de la page d'accueil avec un mode
if ($_SERVER['REQUEST_METHOD'] == 'POST' || !empty($type) || !empty($depart) || !empty($destination)) {
    $stmt = $transport->search($depart, $destination, $type, $date);
    $results = $stmt->fetchAll();
} else {
    // Par défaut, afficher tout ou les plus récents
    $stmt = $transport->search();
    $results = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Recherche de Transport | EcoTrack</title>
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

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        .search-section {
            background: linear-gradient(135deg, #033b09, #2ecc71);
            padding: 60px 0;
            margin-bottom: 40px;
        }
        
        .search-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        
        .result-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .result-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .transport-type-badge {
            background: #033b09;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .price-tag {
            font-size: 24px;
            font-weight: 700;
            color: #2ecc71;
        }
        
        #map {
            height: 400px;
            border-radius: 15px;
            margin-top: 30px;
        }
    </style>
</head>

<body>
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
                <a href="Affichage_Transport.php" class="nav-item nav-link active">Transport</a>
                <a href="Connexion.fxml" class="nav-item nav-link">Contact</a>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Search Section -->
    <div class="search-section">
        <div class="container">
            <div class="search-card">
                <h2 class="text-center mb-4" style="color: #033b09;">
                    <i class="fas fa-search"></i> Rechercher un Trajet
                </h2>
                
                <form method="POST" action="">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Type de Transport</label>
                            <select name="type" class="form-control">
                                <option value="">Tous</option>
                                <option value="Covoiturage" <?php echo ($selectedMode == 'Covoiturage') ? 'selected' : ''; ?>>Covoiturage</option>
                                <option value="Taxi" <?php echo ($selectedMode == 'Taxi') ? 'selected' : ''; ?>>Taxi</option>
                                <option value="Bus">Bus</option>
                                <option value="Vélo">Vélo</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">Départ</label>
                            <input type="text" name="depart" class="form-control" placeholder="Ville de départ">
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">Destination</label>
                            <input type="text" name="destination" class="form-control" placeholder="Ville d'arrivée">
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-control">
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-search"></i> Rechercher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Results Section -->
    <div class="container mb-5">
        <h3 class="mb-4">
            <?php echo count($results); ?> trajet(s) trouvé(s)
        </h3>
        
        <div class="row">
            <div class="col-lg-8">
                <?php if(empty($results)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Aucun trajet trouvé. Essayez de modifier vos critères de recherche.
                    </div>
                <?php else: ?>
                    <?php foreach($results as $t): ?>
                    <div class="result-card">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="transport-type-badge me-3">
                                        <?php echo htmlspecialchars($t['type_transport']); ?>
                                    </span>
                                    <?php if($t['place_dispo']): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-users"></i> <?php echo $t['place_dispo']; ?> places
                                    </span>
                                    <?php endif; ?>
                                </div>
                                
                                <h5 class="mb-3">
                                    <i class="fas fa-map-marker-alt text-primary"></i>
                                    <strong><?php echo htmlspecialchars($t['depart']); ?></strong>
                                    <i class="fas fa-arrow-right mx-2"></i>
                                    <i class="fas fa-map-marker-alt text-danger"></i>
                                    <strong><?php echo htmlspecialchars($t['destination']); ?></strong>
                                </h5>
                                
                                <p class="mb-2">
                                    <i class="far fa-calendar"></i>
                                    <?php echo date('d/m/Y', strtotime($t['date_heure_depart'])); ?>
                                    <span class="mx-2">|</span>
                                    <i class="far fa-clock"></i>
                                    <?php echo date('H:i', strtotime($t['date_heure_depart'])); ?>
                                    →
                                    <?php echo date('H:i', strtotime($t['date_heure_arrivee'])); ?>
                                </p>
                                
                                <?php if($t['commentaire']): ?>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-comment"></i>
                                    <?php echo htmlspecialchars($t['commentaire']); ?>
                                </p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-4 text-center">
                                <div class="price-tag mb-3">
                                    <?php echo number_format($t['tarif'], 2); ?> DT
                                </div>
                                <a href="Reservation_Form.php?id=<?php echo $t['id_transport']; ?>" 
                                   class="btn btn-success btn-lg w-100">
                                    <i class="fas fa-check-circle"></i> Réserver
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-4">
                <div id="map"></div>
            </div>
        </div>
    </div>

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">EcoTrack</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Tunis, Tunisie</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>contact@ecotrack.tn</p>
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

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="js/main.js"></script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
    // Initialize map
    var map = L.map('map').setView([36.8065, 10.1815], 7); // Tunisia center

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Add "My Position" control
    var myLocationMarker = null;

    L.Control.MyLocation = L.Control.extend({
        onAdd: function(map) {
            var btn = L.DomUtil.create('button', 'btn btn-light btn-sm shadow bg-white border-0 mt-2 ms-2');
            btn.innerHTML = '<i class="fas fa-crosshairs text-primary"></i> Ma Position';
            btn.style.padding = '5px 10px';
            btn.style.cursor = 'pointer';
            
            btn.onclick = function() {
                if (navigator.geolocation) {
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Localisation...';
                    navigator.geolocation.getCurrentPosition(function(position) {
                        var lat = position.coords.latitude;
                        var lng = position.coords.longitude;
                        
                        if (myLocationMarker) {
                            map.removeLayer(myLocationMarker);
                        }
                        
                        myLocationMarker = L.marker([lat, lng], {
                            icon: L.divIcon({
                                className: 'my-location-icon',
                                html: '<div style="background-color: #2ecc71; width: 15px; height: 15px; border-radius: 50%; border: 3px solid white; box-shadow: 0 0 5px rgba(0,0,0,0.3);"></div>',
                                iconSize: [20, 20]
                            })
                        }).addTo(map);
                        
                        map.setView([lat, lng], 13);
                        btn.innerHTML = '<i class="fas fa-crosshairs text-primary"></i> Ma Position';
                    }, function() {
                        alert("Impossible de récupérer votre position.");
                        btn.innerHTML = '<i class="fas fa-crosshairs text-primary"></i> Ma Position';
                    });
                } else {
                    alert("La géolocalisation n'est pas supportée par ce navigateur.");
                }
            };
            
            return btn;
        },
        onRemove: function(map) {}
    });

    new L.Control.MyLocation({ position: 'topleft' }).addTo(map);

    // Add markers for results
    <?php foreach($results as $t): ?>
    var markerContent = '<b><?php echo htmlspecialchars($t['type_transport']); ?></b><br>' +
                        '<?php echo htmlspecialchars($t['depart']); ?> → <?php echo htmlspecialchars($t['destination']); ?><br>' +
                        '<b><?php echo number_format($t['tarif'], 2); ?> DT</b><br>';
    
    // Custom button for Taxi
    <?php if($t['type_transport'] == 'Taxi'): ?>
        markerContent += '<a href="Reservation_Form.php?id=<?php echo $t['id_transport']; ?>" class="btn btn-sm btn-success w-100 mt-2 text-white"><i class="fas fa-taxi me-1"></i> Proposer Destination</a>';
    <?php else: ?>
        markerContent += '<a href="Reservation_Form.php?id=<?php echo $t['id_transport']; ?>" class="btn btn-sm btn-primary w-100 mt-2 text-white"><i class="fas fa-check me-1"></i> Réserver</a>';
    <?php endif; ?>

    L.marker([36.8 + (Math.random() - 0.5) * 0.5, 10.2 + (Math.random() - 0.5) * 0.5]).addTo(map) // Random pos demo
        .bindPopup(markerContent);
    <?php endforeach; ?>
    </script>
</body>
</html>
