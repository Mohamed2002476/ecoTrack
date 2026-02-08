<?php
/**
 * EcoTrack - Dashboard BackOffice
 * Vue d'ensemble des statistiques du système
 */

require_once 'config/database.php';
require_once 'models/Transport.php';

// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();

// --- Statistiques ---

// 1. Nombre total de transports
$query_transports = "SELECT COUNT(*) as total FROM Transport";
$stmt_transports = $db->query($query_transports);
$total_transports = $stmt_transports->fetch(PDO::FETCH_ASSOC)['total'];

// 2. Nombre total de réservations
$query_reservations = "SELECT COUNT(*) as total FROM ReservationTransport";
$stmt_reservations = $db->query($query_reservations);
$total_reservations = $stmt_reservations->fetch(PDO::FETCH_ASSOC)['total'];

// 3. Nombre total d'utilisateurs
$query_users = "SELECT COUNT(*) as total FROM User";
$stmt_users = $db->query($query_users);
$total_users = $stmt_users->fetch(PDO::FETCH_ASSOC)['total'];

// 4. Nombre de vélos disponibles
$query_velos = "SELECT COUNT(*) as total FROM Transport WHERE type_transport = 'Velo'";
$stmt_velos = $db->query($query_velos);
$total_velos = $stmt_velos->fetch(PDO::FETCH_ASSOC)['total'];

// 5. Récent Transports
$query_recent_t = "SELECT * FROM Transport ORDER BY id_transport DESC LIMIT 5";
$stmt_recent_t = $db->query($query_recent_t);
$recent_transports = $stmt_recent_t->fetchAll(PDO::FETCH_ASSOC);

// 6. Récent Réservations
$query_recent_r = "SELECT r.*, u.nom, u.prenom, t.type_transport 
                   FROM ReservationTransport r 
                   LEFT JOIN User u ON r.id_user = u.id_user 
                   LEFT JOIN Transport t ON r.id_transport = t.id_transport 
                   ORDER BY r.id_reservation DESC LIMIT 5";
$stmt_recent_r = $db->query($query_recent_r);
$recent_reservations = $stmt_recent_r->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html class="fixed">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | EcoTrack BackOffice</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="assets/vendor/font-awesome/css/font-awesome.css" />
    <link rel="stylesheet" href="assets/stylesheets/theme.css" />
    <link rel="stylesheet" href="assets/stylesheets/skins/default.css" />
    <link rel="stylesheet" href="assets/stylesheets/theme-custom.css">
    
    <style>
        .logo-main { height: 150px; width: auto; }
        .logo-name { height: 200px; width: auto; padding-bottom: 80px; padding-left: 50px; }
        .logo-container { position: absolute; bottom: -40px; left: -20px; }
        .widget-summary .summary-icon { border-radius: 50%; width: 50px; height: 50px; line-height: 50px; text-align: center; font-size: 24px; color: #FFF; float: left; }
        .bg-primary-custom { background-color: #0088cc; }
        .bg-success-custom { background-color: #47a447; }
        .bg-warning-custom { background-color: #ed9c28; }
        .bg-danger-custom { background-color: #d2322d; }
    </style>
</head>
<body>
    <section class="body">
        <header class="header">
            <div class="logo-container">
                <a href="index.php" class="logo">
                    <img src="images/EcoTrack.png" alt="EcoTrack" class="logo-main" />
                </a>
            </div>
            <div class="contname">
                <a href="index.php" class="logo">
                    <img src="images/nom.png" alt="Nom du logo" class="logo-name" />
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
                                <li class="nav-active">
                                    <a href="index.php">
                                        <i class="fa fa-home" aria-hidden="true"></i>
                                        <span>Dashboard</span>
                                    </a>
                                </li>
                                <li class="nav-parent">
                                    <a>
                                        <i class="fa fa-table" aria-hidden="true"></i>
                                        <span>Tables</span>
                                    </a>
                                    <ul class="nav nav-children">
                                        <li><a href="Table_Transport.php">Affichage Transport</a></li>
                                        <li><a href="Table_Reservation.php">Affichage Réservation</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </aside>

            <section role="main" class="content-body">
                <header class="page-header">
                    <h2>Dashboard</h2>
                </header>

                <!-- start: page -->
                <div class="row">
                    <div class="col-md-6 col-lg-3">
                        <section class="panel">
                            <div class="panel-body">
                                <div class="widget-summary">
                                    <div class="widget-summary-col widget-summary-col-icon">
                                        <div class="summary-icon bg-primary-custom">
                                            <i class="fa fa-car"></i>
                                        </div>
                                    </div>
                                    <div class="widget-summary-col">
                                        <div class="summary">
                                            <h4 class="title">Transports</h4>
                                            <div class="info">
                                                <strong class="amount"><?php echo $total_transports; ?></strong>
                                            </div>
                                        </div>
                                        <div class="summary-footer">
                                            <a class="text-muted text-uppercase" href="Table_Transport.php">(Voir tout)</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <section class="panel">
                            <div class="panel-body">
                                <div class="widget-summary">
                                    <div class="widget-summary-col widget-summary-col-icon">
                                        <div class="summary-icon bg-success-custom">
                                            <i class="fa fa-ticket"></i>
                                        </div>
                                    </div>
                                    <div class="widget-summary-col">
                                        <div class="summary">
                                            <h4 class="title">Réservations</h4>
                                            <div class="info">
                                                <strong class="amount"><?php echo $total_reservations; ?></strong>
                                            </div>
                                        </div>
                                        <div class="summary-footer">
                                            <a class="text-muted text-uppercase" href="Table_Reservation.php">(Voir tout)</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <section class="panel">
                            <div class="panel-body">
                                <div class="widget-summary">
                                    <div class="widget-summary-col widget-summary-col-icon">
                                        <div class="summary-icon bg-warning-custom">
                                            <i class="fa fa-users"></i>
                                        </div>
                                    </div>
                                    <div class="widget-summary-col">
                                        <div class="summary">
                                            <h4 class="title">Utilisateurs</h4>
                                            <div class="info">
                                                <strong class="amount"><?php echo $total_users; ?></strong>
                                            </div>
                                        </div>
                                        <div class="summary-footer">
                                            <span class="text-muted text-uppercase">(Inscrits)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <section class="panel">
                            <div class="panel-body">
                                <div class="widget-summary">
                                    <div class="widget-summary-col widget-summary-col-icon">
                                        <div class="summary-icon bg-danger-custom">
                                            <i class="fa fa-bicycle"></i>
                                        </div>
                                    </div>
                                    <div class="widget-summary-col">
                                        <div class="summary">
                                            <h4 class="title">Vélos</h4>
                                            <div class="info">
                                                <strong class="amount"><?php echo $total_velos; ?></strong>
                                            </div>
                                        </div>
                                        <div class="summary-footer">
                                            <span class="text-muted text-uppercase">(Total dispo)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <section class="panel">
                            <header class="panel-heading">
                                <h2 class="panel-title">Derniers Transports Ajoutés</h2>
                            </header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-none">
                                        <thead>
                                            <tr>
                                                <th>Type</th>
                                                <th>Départ</th>
                                                <th>Destination</th>
                                                <th>Tarif</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_transports as $t): ?>
                                            <tr>
                                                <td><?php echo $t['type_transport']; ?></td>
                                                <td><?php echo $t['depart']; ?></td>
                                                <td><?php echo $t['destination']; ?></td>
                                                <td><?php echo $t['tarif']; ?> DT</td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="col-md-6">
                        <section class="panel">
                            <header class="panel-heading">
                                <h2 class="panel-title">Dernières Réservations</h2>
                            </header>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-none">
                                        <thead>
                                            <tr>
                                                <th>Client</th>
                                                <th>Transport</th>
                                                <th>Places</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_reservations as $r): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($r['prenom'] . ' ' . $r['nom']); ?></td>
                                                <td><?php echo $r['type_transport']; ?></td>
                                                <td><?php echo $r['nbr_places_reservees']; ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($r['date_reservation'])); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
                <!-- end: page -->
            </section>
        </div>
    </section>

    <script src="assets/vendor/jquery/jquery.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.js"></script>
    <script src="assets/vendor/nanoscroller/nanoscroller.js"></script>
    <script src="assets/javascripts/theme.js"></script>
    <script src="assets/javascripts/theme.custom.js"></script>
    <script src="assets/javascripts/theme.init.js"></script>
</body>
</html>
