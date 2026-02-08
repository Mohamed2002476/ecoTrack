<?php
session_start();
require_once '../BackOffice/config/database.php';
require_once '../BackOffice/models/Transport.php';

$database = new Database();
$db = $database->getConnection();

// Récupérer tous les vélos disponibles avec leurs positions
$query = "SELECT t.*, u.nom, u.prenom, u.telephone 
          FROM Transport t 
          LEFT JOIN User u ON t.id_user = u.id_user
          WHERE t.type_transport = 'Velo'
          ORDER BY t.id_transport DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$velos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Carte des Vélos | EcoTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <style>
        #map {
            height: 600px;
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .map-header {
            background: linear-gradient(135deg, #033b09, #2ecc71);
            padding: 60px 0;
            color: white;
        }
        
        .bike-popup {
            min-width: 250px;
        }
        
        .bike-popup h6 {
            color: #033b09;
            margin-bottom: 10px;
        }
        
        .bike-popup .price {
            background: #2ecc71;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            display: inline-block;
            margin: 10px 0;
        }
        
        .bike-marker {
            background: #2ecc71;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            border: 3px solid white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .legend {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            margin: 5px 0;
        }
        
        .legend-icon {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            margin-right: 10px;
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
                <a href="carte_velos.php" class="nav-item nav-link active">Carte des Vélos</a>
                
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
    <div class="map-header text-center">
        <div class="container">
            <h1><i class="fas fa-bicycle me-3"></i>Carte des Vélos Disponibles</h1>
            <p class="lead">Trouvez un vélo près de vous et réservez-le facilement</p>
            <p><i class="fas fa-map-marker-alt me-2"></i><?php echo count($velos); ?> vélo(s) disponible(s)</p>
        </div>
    </div>

    <!-- Map Section -->
    <div class="container py-5">
        <div id="map"></div>
        
        <div class="legend">
            <h6><i class="fas fa-info-circle me-2"></i>Légende</h6>
            <div class="legend-item">
                <div class="legend-icon" style="background: #2ecc71;"></div>
                <span>Vélo disponible</span>
            </div>
            <div class="legend-item">
                <i class="fas fa-mouse-pointer me-2 text-primary"></i>
                <span>Cliquez sur un marqueur pour voir les détails et réserver</span>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Initialiser la carte centrée sur Tunis
        var map = L.map('map').setView([36.8065, 10.1815], 12);
        
        // Ajouter le layer OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Icône personnalisée pour vélo
        var bikeIcon = L.divIcon({
            className: 'bike-marker',
            html: '<i class="fas fa-bicycle"></i>',
            iconSize: [30, 30],
            iconAnchor: [15, 15],
            popupAnchor: [0, -15]
        });
        
        // Ajouter les marqueurs pour chaque vélo
        <?php foreach ($velos as $velo): ?>
            // Générer position aléatoire autour de Tunis (à remplacer par vraies coordonnées)
            var lat = 36.8065 + (Math.random() - 0.5) * 0.1;
            var lng = 10.1815 + (Math.random() - 0.5) * 0.1;
            
            var popupContent = `
                <div class="bike-popup">
                    <h6><i class="fas fa-bicycle me-2"></i><?php echo htmlspecialchars($velo['marque'] ?? 'Vélo'); ?></h6>
                    <p class="mb-1"><strong>Départ:</strong> <?php echo htmlspecialchars($velo['depart']); ?></p>
                    <div class="price">
                        <i class="fas fa-money-bill-wave me-1"></i>
                        <?php echo number_format($velo['tarif'], 2); ?> DT
                    </p>
                    <?php if ($velo['nom']): ?>
                        <p class="mb-1 text-muted"><small>Propriétaire: <?php echo htmlspecialchars($velo['prenom'] . ' ' . $velo['nom']); ?></small></p>
                    <?php endif; ?>
                    <?php if ($velo['commentaire']): ?>
                        <p class="mb-2"><small><?php echo htmlspecialchars($velo['commentaire']); ?></small></p>
                    <?php endif; ?>
                    <a href="reservation_velo_form.php?id=<?php echo $velo['id_transport']; ?>" class="btn btn-sm btn-primary w-100">
                        <i class="fas fa-calendar-check me-1"></i> Réserver ce vélo
                    </a>
                </div>
            `;
            
            L.marker([lat, lng], {icon: bikeIcon})
                .addTo(map)
                .bindPopup(popupContent);
        <?php endforeach; ?>
        
        // Ajouter contrôle de géolocalisation
        if (navigator.geolocation) {
            var locationButton = L.control({position: 'topright'});
            locationButton.onAdd = function(map) {
                var div = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-custom');
                div.innerHTML = '<a href="#" title="Ma position" style="background-color:white; width:30px; height:30px; display:flex; align-items:center; justify-content:center; text-decoration:none;"><i class="fas fa-crosshairs" style="color:#033b09;"></i></a>';
                div.onclick = function(){
                    navigator.geolocation.getCurrentPosition(function(position) {
                        map.setView([position.coords.latitude, position.coords.longitude], 15);
                        L.marker([position.coords.latitude, position.coords.longitude])
                            .addTo(map)
                            .bindPopup('Vous êtes ici')
                            .openPopup();
                    });
                    return false;
                };
                return div;
            };
            locationButton.addTo(map);
        }
    </script>
</body>
</html>
