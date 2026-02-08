<?php
// Inclure les fichiers nécessaires
require_once 'config/database.php';
require_once 'models/ReservationTransport.php';

// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();

// Initialiser le modèle
$reservation = new ReservationTransport($db);

// Récupérer toutes les réservations
$stmt = $reservation->getAll();
$reservations = $stmt->fetchAll();

// Traiter les actions (confirmer/annuler)
if(isset($_GET['action']) && isset($_GET['id'])) {
    if($_GET['action'] == 'confirm') {
        $reservation->confirm($_GET['id']);
        header('Location: Table_Reservation.php');
        exit();
    } elseif($_GET['action'] == 'cancel') {
        $reservation->cancel($_GET['id']);
        header('Location: Table_Reservation.php');
        exit();
    }
}
?>

<!doctype html>
<html class="fixed">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Réservations | EcoTrack</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

    <!-- Web Fonts  -->
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="assets/vendor/font-awesome/css/font-awesome.css" />
    <link rel="stylesheet" href="assets/vendor/jquery-datatables-bs3/assets/css/datatables.css" />

    <!-- Theme CSS -->
    <link rel="stylesheet" href="assets/stylesheets/theme.css" />
    <link rel="stylesheet" href="assets/stylesheets/skins/default.css" />
    <link rel="stylesheet" href="assets/stylesheets/theme-custom.css">

    <script src="assets/vendor/modernizr/modernizr.js"></script>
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
                                <li class="nav-parent nav-expanded nav-active">
                                    <a><i class="fa fa-table"></i><span>Tables</span></a>
                                    <ul class="nav nav-children">
                                        <li class="nav-active">
                                            <a href="#" class="toggle-menu">Gestion du transport</a>
                                            <ul class="submenu">
                                                <li><a href="Table_Transport.php">Affichage Transport</a></li>
                                                <li class="nav-active"><a href="Table_Reservation.php">Affichage Réservation</a></li>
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
                    <h2>Gestion des Réservations</h2>
                    <div class="right-wrapper pull-right">
                        <ol class="breadcrumbs">
                            <li><a href="index.php"><i class="fa fa-home"></i></a></li>
                            <li><span>Tables</span></li>
                            <li><span>Réservations</span></li>
                        </ol>
                    </div>
                </header>

                <!-- start: page -->
                <section class="panel">
                    <header class="panel-heading">
                        <h2 class="panel-title">Liste des Réservations</h2>
                    </header>
                    <div class="panel-body">
                        <table class="table table-bordered table-striped mb-none" id="datatable-reservation">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Transport</th>
                                    <th>Départ → Destination</th>
                                    <th>Date Trajet</th>
                                    <th>Places Réservées</th>
                                    <th>Date Réservation</th>
                                    <th>Statut</th>
                                    <th>Région/Ville</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($reservations as $r): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($r['id_reservation']); ?></td>
                                    <td>
                                        <span class="label label-info">
                                            <?php echo htmlspecialchars($r['type_transport']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($r['depart']); ?></strong>
                                        <i class="fa fa-arrow-right"></i>
                                        <strong><?php echo htmlspecialchars($r['destination']); ?></strong>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($r['date_heure_depart'])); ?></td>
                                    <td class="text-center">
                                        <span class="badge badge-primary"><?php echo $r['nbr_places_reservees']; ?></span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($r['date_reservation'])); ?></td>
                                    <td>
                                        <?php 
                                        if($r['statut_reservation'] == 'confirmée') {
                                            echo '<span class="label label-success">Confirmée</span>';
                                        } else {
                                            echo '<span class="label label-warning">Non confirmée</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                        if($r['region'] || $r['ville']) {
                                            echo htmlspecialchars($r['region'] . ' - ' . $r['ville']);
                                        } else {
                                            echo '<span class="text-muted">N/A</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="actions">
                                        <?php if($r['statut_reservation'] == 'non confirmée'): ?>
                                        <a href="?action=confirm&id=<?php echo $r['id_reservation']; ?>" 
                                           class="btn btn-xs btn-success"
                                           onclick="return confirm('Confirmer cette réservation ?');">
                                            <i class="fa fa-check"></i> Confirmer
                                        </a>
                                        <?php else: ?>
                                        <a href="?action=cancel&id=<?php echo $r['id_reservation']; ?>" 
                                           class="btn btn-xs btn-warning"
                                           onclick="return confirm('Annuler cette réservation ?');">
                                            <i class="fa fa-times"></i> Annuler
                                        </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
                <!-- end: page -->
            </section>
        </div>
    </section>

    <!-- Vendor -->
    <script src="assets/vendor/jquery/jquery.js"></script>
    <script src="assets/vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.js"></script>
    <script src="assets/vendor/nanoscroller/nanoscroller.js"></script>
    <script src="assets/vendor/jquery-datatables/media/js/jquery.dataTables.js"></script>
    <script src="assets/vendor/jquery-datatables-bs3/assets/js/datatables.js"></script>
    
    <!-- Theme Base, Components and Settings -->
    <script src="assets/javascripts/theme.js"></script>
    <script src="assets/javascripts/theme.custom.js"></script>
    <script src="assets/javascripts/theme.init.js"></script>

    <!-- DataTables Initialization -->
    <script>
    $(document).ready(function() {
        $('#datatable-reservation').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json"
            },
            "order": [[ 5, "desc" ]],
            "pageLength": 10
        });
    });
    </script>
</body>
</html>
