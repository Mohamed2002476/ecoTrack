<?php
// Inclure les fichiers nécessaires
require_once 'config/database.php';
require_once 'models/Transport.php';

// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();

// Initialiser le modèle Transport
$transport = new Transport($db);

// Variables
$edit_mode = false;
$message = '';
$transport_data = null;

// Vérifier si on est en mode édition
if(isset($_GET['id'])) {
    $edit_mode = true;
    $transport_data = $transport->getById($_GET['id']);
}

// Traitement du formulaire
    // Validation côté serveur (Exigence Prof)
    $errors = [];
    if (empty($_POST['type_transport'])) $errors[] = "Le type de transport est requis.";
    if (empty($_POST['depart'])) $errors[] = "La ville de départ est requise.";
    if (empty($_POST['destination'])) $errors[] = "La destination est requise.";
    if (empty($_POST['date_heure_depart'])) $errors[] = "La date de départ est requise.";
    if (empty($_POST['date_heure_arrivee'])) $errors[] = "La date d'arrivée est requise.";
    if (!isset($_POST['tarif']) || $_POST['tarif'] < 0) $errors[] = "Le tarif doit être positif.";

    // Validation des dates
    if (!empty($_POST['date_heure_depart']) && !empty($_POST['date_heure_arrivee'])) {
        if (strtotime($_POST['date_heure_arrivee']) <= strtotime($_POST['date_heure_depart'])) {
            $errors[] = "La date d'arrivée doit être postérieure à la date de départ.";
        }
    }

    if (empty($errors)) {
        $transport->type_transport = $_POST['type_transport'];
        $transport->depart = $_POST['depart'];
        $transport->destination = $_POST['destination'];
        $transport->date_heure_depart = $_POST['date_heure_depart'];
        $transport->date_heure_arrivee = $_POST['date_heure_arrivee'];
        $transport->tarif = $_POST['tarif'];
        $transport->commentaire = $_POST['commentaire'];
        
        // Attributs spécifiques pour Covoiturage/Taxi
        if(in_array($_POST['type_transport'], ['Covoiturage', 'Taxi'])) {
            $transport->matricule_voiture = $_POST['matricule_voiture'];
            $transport->marque = $_POST['marque'];
            $transport->couleur = $_POST['couleur'];
            $transport->place_dispo = $_POST['place_dispo'];
            $transport->statut = 'disponible';
        } else {
            $transport->matricule_voiture = null;
            $transport->marque = null;
            $transport->couleur = null;
            $transport->place_dispo = null;
            $transport->statut = null;
        }
        
        if($edit_mode) {
            $transport->id_transport = $_POST['id_transport'];
            if($transport->update()) {
                $message = '<div class="alert alert-success">Transport modifié avec succès!</div>';
                $transport_data = $transport->getById($_POST['id_transport']);
            } else {
                $message = '<div class="alert alert-danger">Erreur lors de la modification.</div>';
            }
        } else {
            if($transport->create()) {
                $message = '<div class="alert alert-success">Transport créé avec succès!</div>';
                header('Location: Table_Transport.php');
                exit();
            } else {
                $message = '<div class="alert alert-danger">Erreur lors de la création.</div>';
            }
        }
    } else {
        // Afficher les erreurs
        $message = '<div class="alert alert-danger"><strong>Erreur(s) :</strong><ul>';
        foreach ($errors as $error) {
            $message .= "<li>" . htmlspecialchars($error) . "</li>";
        }
        $message .= '</ul></div>';
        
        // Recharger les données saisies
        $transport_data = $_POST;
    }
}
?>

<!doctype html>
<html class="fixed">
<head>
    <meta charset="UTF-8">
    <title><?php echo $edit_mode ? 'Modifier' : 'Nouveau'; ?> Transport | EcoTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

    <!-- Web Fonts  -->
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="assets/vendor/font-awesome/css/font-awesome.css" />
    <link rel="stylesheet" href="assets/vendor/bootstrap-datepicker/css/datepicker3.css" />
    <link rel="stylesheet" href="assets/vendor/bootstrap-timepicker/css/bootstrap-timepicker.css" />

    <!-- Theme CSS -->
    <link rel="stylesheet" href="assets/stylesheets/theme.css" />
    <link rel="stylesheet" href="assets/stylesheets/skins/default.css" />
    <link rel="stylesheet" href="assets/stylesheets/theme-custom.css">

    <script src="assets/vendor/modernizr/modernizr.js"></script>
    
    <style>
        .vehicle-fields {
            display: none;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-top: 15px;
        }
        .required-field::after {
            content: " *";
            color: red;
        }
    </style>
</head>
<body>
    <section class="body">
        <header class="header">
            <div class="logo-container">
                <a href="index.php" class="logo">
                    <img src="images/EcoTrack.png" alt="EcoTrack" class="logo-main" style="height: 150px; width: auto;" />
                </a>
            </div>
            <div class="contname">
                <a href="index.php" class="logo">
                    <img src="images/nom.png" alt="Nom du logo" class="logo-name" style="height: 200px; width: auto; padding-bottom: 80px; padding-left: 50px;" />
                </a>
            </div>

            <div class="header-right">
                <div id="userbox" class="userbox">
                    <a href="#" data-toggle="dropdown">
                        <figure class="profile-picture">
                            <img src="assets/images/!logged-user.jpg" alt="Admin" class="img-circle" />
                        </figure>
                        <div class="profile-info">
                            <span class="name">Admin EcoTrack</span>
                            <span class="role">administrator</span>
                        </div>
                        <i class="fa custom-caret"></i>
                    </a>
                    <div class="dropdown-menu">
                        <ul class="list-unstyled">
                            <li class="divider"></li>
                            <li><a role="menuitem" tabindex="-1" href="pages-signin.html"><i class="fa fa-power-off"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>

        <div class="inner-wrapper">
            <aside id="sidebar-left" class="sidebar-left">
                <div class="sidebar-header">
                    <div class="sidebar-title">Navigation</div>
                    <div class="sidebar-toggle hidden-xs" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
                        <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
                    </div>
                </div>
                <div class="nano">
                    <div class="nano-content">
                        <nav id="menu" class="nav-main" role="navigation">
                            <ul class="nav nav-main">
                                <li><a href="index.php"><i class="fa fa-home"></i><span>Dashboard</span></a></li>
                                <li class="nav-parent nav-active">
                                    <a><i class="fa fa-list-alt"></i><span>Forms</span></a>
                                    <ul class="nav nav-children">
                                        <li class="nav-active">
                                            <a href="#">Gestion du transport</a>
                                            <ul class="submenu">
                                                <li class="nav-active"><a href="CRUD_Transport.php">CRUD Transport</a></li>
                                                <li><a href="CRUD_Reservation.php">CRUD Réservation</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </aside>

            <section role="main" class="content-body">
                <header class="page-header">
                    <h2><?php echo $edit_mode ? 'Modifier' : 'Nouveau'; ?> Transport</h2>
                    <div class="right-wrapper pull-right">
                        <ol class="breadcrumbs">
                            <li><a href="index.php"><i class="fa fa-home"></i></a></li>
                            <li><span>Forms</span></li>
                            <li><span>Transport</span></li>
                        </ol>
                    </div>
                </header>

                <!-- start: page -->
                <div class="row">
                    <div class="col-lg-12">
                        <?php echo $message; ?>
                        
                        <section class="panel">
                            <header class="panel-heading">
                                <div class="panel-actions">
                                    <a href="Table_Transport.php" class="btn btn-default btn-sm">
                                        <i class="fa fa-arrow-left"></i> Retour à la liste
                                    </a>
                                </div>
                                <h2 class="panel-title">Informations du Transport</h2>
                            </header>
                            <div class="panel-body">
                                <form method="POST" action="" class="form-horizontal">
                                    <?php if($edit_mode): ?>
                                    <input type="hidden" name="id_transport" value="<?php echo $transport_data['id_transport']; ?>">
                                    <?php endif; ?>

                                    <!-- Type de transport -->
                                    <div class="form-group">
                                        <label class="col-md-3 control-label required-field">Type de Transport</label>
                                        <div class="col-md-6">
                                            <select name="type_transport" id="type_transport" class="form-control" required>
                                                <option value="">-- Sélectionner --</option>
                                                <option value="Covoiturage" <?php echo ($transport_data && $transport_data['type_transport'] == 'Covoiturage') ? 'selected' : ''; ?>>Covoiturage</option>
                                                <option value="Taxi" <?php echo ($transport_data && $transport_data['type_transport'] == 'Taxi') ? 'selected' : ''; ?>>Taxi</option>
                                                <option value="Bus" <?php echo ($transport_data && $transport_data['type_transport'] == 'Bus') ? 'selected' : ''; ?>>Bus</option>
                                                <option value="Vélo" <?php echo ($transport_data && $transport_data['type_transport'] == 'Vélo') ? 'selected' : ''; ?>>Vélo</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Départ -->
                                    <div class="form-group">
                                        <label class="col-md-3 control-label required-field">Départ</label>
                                        <div class="col-md-6">
                                            <input type="text" name="depart" class="form-control" 
                                                   value="<?php echo $transport_data ? htmlspecialchars($transport_data['depart']) : ''; ?>" 
                                                   placeholder="Ville de départ" required>
                                        </div>
                                    </div>

                                    <!-- Destination -->
                                    <div class="form-group">
                                        <label class="col-md-3 control-label required-field">Destination</label>
                                        <div class="col-md-6">
                                            <input type="text" name="destination" class="form-control" 
                                                   value="<?php echo $transport_data ? htmlspecialchars($transport_data['destination']) : ''; ?>" 
                                                   placeholder="Ville de destination" required>
                                        </div>
                                    </div>

                                    <!-- Date et heure de départ -->
                                    <div class="form-group">
                                        <label class="col-md-3 control-label required-field">Date et Heure de Départ</label>
                                        <div class="col-md-6">
                                            <input type="datetime-local" name="date_heure_depart" class="form-control" 
                                                   value="<?php echo $transport_data ? date('Y-m-d\TH:i', strtotime($transport_data['date_heure_depart'])) : ''; ?>" 
                                                   required>
                                        </div>
                                    </div>

                                    <!-- Date et heure d'arrivée -->
                                    <div class="form-group">
                                        <label class="col-md-3 control-label required-field">Date et Heure d'Arrivée</label>
                                        <div class="col-md-6">
                                            <input type="datetime-local" name="date_heure_arrivee" class="form-control" 
                                                   value="<?php echo $transport_data ? date('Y-m-d\TH:i', strtotime($transport_data['date_heure_arrivee'])) : ''; ?>" 
                                                   required>
                                        </div>
                                    </div>

                                    <!-- Tarif -->
                                    <div class="form-group">
                                        <label class="col-md-3 control-label required-field">Tarif (DT)</label>
                                        <div class="col-md-6">
                                            <input type="number" name="tarif" class="form-control" step="0.01" min="0"
                                                   value="<?php echo $transport_data ? $transport_data['tarif'] : ''; ?>" 
                                                   placeholder="0.00" required>
                                        </div>
                                    </div>

                                    <!-- Commentaire -->
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Commentaire</label>
                                        <div class="col-md-6">
                                            <textarea name="commentaire" class="form-control" rows="3" 
                                                      placeholder="Quotidien / Occasionnel / Autre..."><?php echo $transport_data ? htmlspecialchars($transport_data['commentaire']) : ''; ?></textarea>
                                        </div>
                                    </div>

                                    <!-- Champs spécifiques véhicule (Covoiturage/Taxi) -->
                                    <div id="vehicle-fields" class="vehicle-fields">
                                        <h4 class="text-primary"><i class="fa fa-car"></i> Informations du Véhicule</h4>
                                        <hr>

                                        <div class="form-group">
                                            <label class="col-md-3 control-label">Matricule</label>
                                            <div class="col-md-6">
                                                <input type="text" name="matricule_voiture" class="form-control vehicle-input" 
                                                       value="<?php echo $transport_data ? htmlspecialchars($transport_data['matricule_voiture']) : ''; ?>" 
                                                       placeholder="123TU4567">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-md-3 control-label">Marque</label>
                                            <div class="col-md-6">
                                                <input type="text" name="marque" class="form-control vehicle-input" 
                                                       value="<?php echo $transport_data ? htmlspecialchars($transport_data['marque']) : ''; ?>" 
                                                       placeholder="Peugeot, Renault...">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-md-3 control-label">Couleur</label>
                                            <div class="col-md-6">
                                                <input type="text" name="couleur" class="form-control vehicle-input" 
                                                       value="<?php echo $transport_data ? htmlspecialchars($transport_data['couleur']) : ''; ?>" 
                                                       placeholder="Blanc, Noir, Gris...">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-md-3 control-label">Places Disponibles</label>
                                            <div class="col-md-6">
                                                <input type="number" name="place_dispo" class="form-control vehicle-input" min="1" max="8"
                                                       value="<?php echo $transport_data ? $transport_data['place_dispo'] : ''; ?>" 
                                                       placeholder="Nombre de places">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Boutons -->
                                    <div class="form-group">
                                        <div class="col-md-9 col-md-offset-3">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fa fa-save"></i> <?php echo $edit_mode ? 'Modifier' : 'Créer'; ?>
                                            </button>
                                            <a href="Table_Transport.php" class="btn btn-default">
                                                <i class="fa fa-times"></i> Annuler
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </section>
                    </div>
                </div>
                <!-- end: page -->
            </section>
        </div>
    </section>

    <!-- Vendor -->
    <script src="assets/vendor/jquery/jquery.js"></script>
    <script src="assets/vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.js"></script>
    <script src="assets/vendor/nanoscroller/nanoscroller.js"></script>
    <script src="assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
    <script src="assets/vendor/bootstrap-timepicker/js/bootstrap-timepicker.js"></script>
    
    <!-- Theme Base, Components and Settings -->
    <script src="assets/javascripts/theme.js"></script>
    <script src="assets/javascripts/theme.custom.js"></script>
    <script src="assets/javascripts/theme.init.js"></script>

    <!-- Custom Script -->
    <script>
    $(document).ready(function() {
        // Afficher/masquer les champs véhicule selon le type
        function toggleVehicleFields() {
            var type = $('#type_transport').val();
            if(type === 'Covoiturage' || type === 'Taxi') {
                $('#vehicle-fields').slideDown();
                $('.vehicle-input').prop('required', true);
            } else {
                $('#vehicle-fields').slideUp();
                $('.vehicle-input').prop('required', false);
            }
        }

        // Au chargement
        toggleVehicleFields();

        // Au changement
        $('#type_transport').change(function() {
            toggleVehicleFields();
        });

        // Validation des dates
        $('form').submit(function(e) {
            var depart = new Date($('[name="date_heure_depart"]').val());
            var arrivee = new Date($('[name="date_heure_arrivee"]').val());
            
            if(arrivee <= depart) {
                e.preventDefault();
                alert('La date d\'arrivée doit être postérieure à la date de départ!');
                return false;
            }
        });
    });
    </script>
</body>
</html>
