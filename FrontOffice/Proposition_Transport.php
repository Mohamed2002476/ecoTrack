<?php
// Inclure les fichiers nécessaires
require_once '../BackOffice/config/database.php';
require_once '../BackOffice/models/Transport.php';

session_start();
// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();

// Initialiser le modèle Transport
$transport = new Transport($db);
$transport->id_user = $_SESSION['user_id'] ?? null;

$message = "";

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $transport->type_transport = $_POST['type_transport'];
    $transport->depart = $_POST['depart'];
    $transport->destination = $_POST['destination'];
    $transport->date_heure_depart = $_POST['date_heure_depart'];
    $transport->date_heure_arrivee = $_POST['date_heure_arrivee'];
    $transport->tarif = $_POST['tarif'];
    $transport->commentaire = $_POST['commentaire'];

    // Champs spécifiques (si applicable)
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
        $message = '<div class="alert alert-success">Transport proposé avec succès !</div>';
    } else {
        $message = '<div class="alert alert-danger">Une erreur est survenue lors de la création du transport.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Proposer un Transport | EcoTrack</title>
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
        .form-section {
            background: #f8f9fa;
            padding: 60px 0;
        }
        
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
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

    <!-- Form Section -->
    <div class="form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="form-card">
                        <h2 class="text-center mb-4" style="color: #033b09;">Proposer un Trajet</h2>
                        
                        <?php echo $message; ?>
                        
                        <form method="POST" action="" onsubmit="return validateForm()">
                            <!-- Type de Transport -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Type de Transport</label>
                                <select name="type_transport" id="type_transport" class="form-control" required onchange="toggleFields()">
                                    <option value="Covoiturage">Covoiturage</option>
                                    <option value="Taxi">Taxi</option>
                                    <option value="Bus">Bus</option>
                                    <option value="Vélo">Vélo</option>
                                </select>
                            </div>
                            
                            <!-- Informations Générales -->
                            <div class="row g-3 mb-4">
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
                            <div id="vehicle-fields" class="mb-4 p-3 bg-light rounded">
                                <h5 class="mb-3">Informations Véhicule</h5>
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
                            <div class="mb-4">
                                <label class="form-label">Commentaire</label>
                                <textarea name="commentaire" class="form-control" rows="3"></textarea>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-success btn-lg px-5">
                                    <i class="fas fa-check-circle me-2"></i> Publier le Trajet
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="js/main.js"></script>

    <script>
        function toggleFields() {
            const type = document.getElementById('type_transport').value;
            const vehicleFields = document.getElementById('vehicle-fields');
            
            if (type === 'Covoiturage' || type === 'Taxi') {
                vehicleFields.style.display = 'block';
                // Set required attributes if needed
            } else {
                vehicleFields.style.display = 'none';
            }
        }
        
        // Initial call
        toggleFields();
        
        function validateForm() {
            // Basic validation logic
            return true;
        }
    </script>
</body>
</html>
