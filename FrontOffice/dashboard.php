<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../BackOffice/config/database.php';
require_once '../BackOffice/models/Transport.php';

$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];

// Gestion de la suppression
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    
    // Vérifier que le transport appartient bien à l'utilisateur
    $check_query = "SELECT id_user FROM Transport WHERE id_transport = :id";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->bindParam(':id', $id_to_delete);
    $check_stmt->execute();
    $transport_check = $check_stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($transport_check && $transport_check['id_user'] == $user_id) {
        $delete_query = "DELETE FROM Transport WHERE id_transport = :id";
        $delete_stmt = $db->prepare($delete_query);
        $delete_stmt->bindParam(':id', $id_to_delete);
        if ($delete_stmt->execute()) {
            header("Location: dashboard.php?success=deleted");
            exit();
        }
    }
}

// Gestion de la modification
$edit_transport = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_to_edit = $_GET['id'];
    
    // Vérifier que le transport appartient bien à l'utilisateur
    $edit_query = "SELECT * FROM Transport WHERE id_transport = :id AND id_user = :user_id";
    $edit_stmt = $db->prepare($edit_query);
    $edit_stmt->bindParam(':id', $id_to_edit);
    $edit_stmt->bindParam(':user_id', $user_id);
    $edit_stmt->execute();
    $edit_transport = $edit_stmt->fetch(PDO::FETCH_ASSOC);
}

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_transport'])) {
    $transportModel = new Transport($db);
    
    $transportModel->id_transport = $_POST['id_transport'];
    $transportModel->type_transport = $_POST['type_transport'];
    $transportModel->depart = $_POST['depart'];
    $transportModel->destination = $_POST['destination'];
    $transportModel->date_heure_depart = $_POST['date_heure_depart'];
    $transportModel->date_heure_arrivee = $_POST['date_heure_arrivee'] ?? null;
    $transportModel->tarif = $_POST['tarif'];
    $transportModel->commentaire = $_POST['commentaire'] ?? null;
    $transportModel->matricule_voiture = $_POST['matricule_voiture'] ?? null;
    $transportModel->marque = $_POST['marque'] ?? null;
    $transportModel->couleur = $_POST['couleur'] ?? null;
    $transportModel->place_dispo = $_POST['place_dispo'] ?? null;
    $transportModel->statut = $_POST['statut'] ?? 'disponible';
    
    if ($transportModel->update()) {
        header("Location: dashboard.php?success=updated");
        exit();
    }
}

// Récupérer les transports de l'utilisateur
$query = "SELECT * FROM Transport WHERE id_user = :user_id ORDER BY date_heure_depart DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$transports = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Pour chaque transport, récupérer les réservations avec les infos du client
$reservations_by_transport = [];
foreach ($transports as $transport) {
    $res_query = "SELECT r.*, r.date_reservation, r.nbr_places_reservees, r.statut_reservation, r.region, r.ville,
                         u.nom as client_nom, u.prenom as client_prenom, u.email as client_email, u.telephone as client_telephone
                  FROM ReservationTransport r
                  LEFT JOIN User u ON r.id_user = u.id_user
                  WHERE r.id_transport = :id_transport
                  ORDER BY r.date_reservation DESC";
    $res_stmt = $db->prepare($res_query);
    $res_stmt->bindParam(':id_transport', $transport['id_transport']);
    $res_stmt->execute();
    $reservations_by_transport[$transport['id_transport']] = $res_stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Mes Trajets | EcoTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .dashboard-section {
            background: #f8f9fa;
            padding: 60px 0;
            min-height: 100vh;
        }
        
        .transport-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .reservation-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 4px solid #2ecc71;
        }
        
        .badge-status {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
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
                <a href="dashboard.php" class="nav-item nav-link active">Mes Trajets</a>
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

    <div class="dashboard-section">
        <div class="container">
            <h2 class="mb-4"><i class="fas fa-car me-2"></i>Mes Trajets Proposés</h2>
            
            <?php if (isset($_GET['success'])): ?>
                <?php if ($_GET['success'] == 'deleted'): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> Trajet supprimé avec succès !
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif ($_GET['success'] == 'updated'): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> Trajet modifié avec succès !
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <?php if ($edit_transport): ?>
                <!-- Modal de modification -->
                <div class="card mb-4 border-warning">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-edit"></i> Modifier le trajet</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <input type="hidden" name="update_transport" value="1">
                            <input type="hidden" name="id_transport" value="<?php echo $edit_transport['id_transport']; ?>">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Type de transport</label>
                                    <select name="type_transport" class="form-control" required>
                                        <option value="Covoiturage" <?php echo $edit_transport['type_transport']=='Covoiturage'?'selected':''; ?>>Covoiturage</option>
                                        <option value="Taxi" <?php echo $edit_transport['type_transport']=='Taxi'?'selected':''; ?>>Taxi</option>
                                        <option value="Vélo" <?php echo $edit_transport['type_transport']=='Vélo'?'selected':''; ?>>Vélo</option>
                                        <option value="Bus" <?php echo $edit_transport['type_transport']=='Bus'?'selected':''; ?>>Bus</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tarif (DT)</label>
                                    <input type="number" step="0.01" name="tarif" class="form-control" value="<?php echo $edit_transport['tarif']; ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Départ</label>
                                    <input type="text" name="depart" class="form-control" value="<?php echo htmlspecialchars($edit_transport['depart']); ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Destination</label>
                                    <input type="text" name="destination" class="form-control" value="<?php echo htmlspecialchars($edit_transport['destination']); ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date et heure de départ</label>
                                    <input type="datetime-local" name="date_heure_depart" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($edit_transport['date_heure_depart'])); ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date et heure d'arrivée</label>
                                    <input type="datetime-local" name="date_heure_arrivee" class="form-control" value="<?php echo $edit_transport['date_heure_arrivee'] ? date('Y-m-d\TH:i', strtotime($edit_transport['date_heure_arrivee'])) : ''; ?>">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Places disponibles</label>
                                    <input type="number" name="place_dispo" class="form-control" value="<?php echo $edit_transport['place_dispo']; ?>">
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Matricule</label>
                                    <input type="text" name="matricule_voiture" class="form-control" value="<?php echo htmlspecialchars($edit_transport['matricule_voiture']); ?>">
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Marque</label>
                                    <input type="text" name="marque" class="form-control" value="<?php echo htmlspecialchars($edit_transport['marque']); ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Commentaire</label>
                                <textarea name="commentaire" class="form-control" rows="2"><?php echo htmlspecialchars($edit_transport['commentaire']); ?></textarea>
                            </div>
                            
                            <div class="text-end">
                                <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save"></i> Enregistrer les modifications
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (empty($transports)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>Vous n'avez pas encore proposé de trajet.
                    <a href="Affichage_Transport.php" class="alert-link">Proposer un trajet</a>
                </div>
            <?php else: ?>
                <?php foreach ($transports as $transport): ?>
                    <div class="transport-card">
                        <div class="row">
                            <div class="col-md-8">
                                <h4>
                                    <span class="badge bg-primary"><?php echo htmlspecialchars($transport['type_transport']); ?></span>
                                    <?php echo htmlspecialchars($transport['depart']); ?> → <?php echo htmlspecialchars($transport['destination']); ?>
                                </h4>
                                <p class="mb-2">
                                    <i class="far fa-calendar"></i> <?php echo date('d/m/Y H:i', strtotime($transport['date_heure_depart'])); ?>
                                    <span class="mx-2">|</span>
                                    <i class="fas fa-money-bill-wave"></i> <?php echo $transport['tarif']; ?> DT
                                </p>
                                <?php if ($transport['place_dispo'] !== null): ?>
                                    <p><i class="fas fa-users"></i> Places disponibles: <?php echo $transport['place_dispo']; ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-4 text-end">
                                <a href="?action=edit&id=<?php echo $transport['id_transport']; ?>" class="btn btn-warning btn-sm mb-2">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>
                                <a href="?action=delete&id=<?php echo $transport['id_transport']; ?>" 
                                   class="btn btn-danger btn-sm mb-2"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce trajet ?');">
                                    <i class="fas fa-trash"></i> Supprimer
                                </a>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h5 class="mt-3"><i class="fas fa-users me-2"></i>Réservations (<?php echo count($reservations_by_transport[$transport['id_transport']]); ?>)</h5>
                        
                        <?php if (empty($reservations_by_transport[$transport['id_transport']])): ?>
                            <p class="text-muted">Aucune réservation pour le moment.</p>
                        <?php else: ?>
                            <?php foreach ($reservations_by_transport[$transport['id_transport']] as $reservation): ?>
                                <div class="reservation-item">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <p class="mb-1">
                                                <strong>Réservation #<?php echo $reservation['id_reservation']; ?></strong>
                                                <span class="badge-status bg-<?php echo $reservation['statut_reservation'] == 'confirmée' ? 'success' : 'warning'; ?> text-white ms-2">
                                                    <?php echo $reservation['statut_reservation']; ?>
                                                </span>
                                            </p>
                                            <p class="mb-0">
                                                <i class="fas fa-calendar"></i> <?php echo date('d/m/Y H:i', strtotime($reservation['date_reservation'])); ?>
                                                <span class="mx-2">|</span>
                                                <i class="fas fa-user"></i> <?php echo $reservation['nbr_places_reservees']; ?> place(s)
                                                <?php if ($transport['type_transport'] == 'Taxi' && $reservation['region']): ?>
                                                    <span class="mx-2">|</span>
                                                    <i class="fas fa-map-marker-alt"></i> Destination: <?php echo htmlspecialchars($reservation['region']); ?>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <?php if ($reservation['client_nom']): ?>
                                                <p class="mb-1">
                                                    <strong><i class="fas fa-user-circle text-primary"></i> <?php echo htmlspecialchars($reservation['client_prenom'] . ' ' . $reservation['client_nom']); ?></strong>
                                                </p>
                                                <p class="mb-0 text-muted small">
                                                    <?php if ($reservation['client_email']): ?>
                                                        <i class="fas fa-envelope"></i> 
                                                        <a href="mailto:<?php echo htmlspecialchars($reservation['client_email']); ?>">
                                                            <?php echo htmlspecialchars($reservation['client_email']); ?>
                                                        </a>
                                                    <?php endif; ?>
                                                </p>
                                                <p class="mb-0 text-muted small">
                                                    <?php if ($reservation['client_telephone']): ?>
                                                        <i class="fas fa-phone"></i> 
                                                        <a href="tel:<?php echo htmlspecialchars($reservation['client_telephone']); ?>">
                                                            <?php echo htmlspecialchars($reservation['client_telephone']); ?>
                                                        </a>
                                                    <?php endif; ?>
                                                </p>
                                            <?php else: ?>
                                                <p class="text-muted mb-0"><i>Client non enregistré</i></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
