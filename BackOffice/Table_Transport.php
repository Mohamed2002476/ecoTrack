
<?php
// Inclure les fichiers nécessaires
require_once 'config/database.php';
require_once 'models/Transport.php';

// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();

// Initialiser le modèle Transport
$transport = new Transport($db);

// Récupérer tous les transports
$stmt = $transport->getAll();
$transports = $stmt->fetchAll();
?>

<!doctype html>
<html class="fixed">
	<head>

		<!-- Basic -->
		<meta charset="UTF-8">

		<title>Gestion des Transports | EcoTrack</title>
		<meta name="keywords" content="EcoTrack Transport" />
		<meta name="description" content="EcoTrack - Gestion des Transports">
		<meta name="author" content="EcoTrack">

		<!-- Mobile Metas -->
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

		<!-- Web Fonts  -->
		<link href="http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

		<!-- Vendor CSS -->
		<link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.css" />
		<link rel="stylesheet" href="assets/vendor/font-awesome/css/font-awesome.css" />
		<link rel="stylesheet" href="assets/vendor/magnific-popup/magnific-popup.css" />
		<link rel="stylesheet" href="assets/vendor/bootstrap-datepicker/css/datepicker3.css" />

		<!-- Specific Page Vendor CSS -->
		<link rel="stylesheet" href="assets/vendor/select2/select2.css" />
		<link rel="stylesheet" href="assets/vendor/jquery-datatables-bs3/assets/css/datatables.css" />

		<!-- Theme CSS -->
		<link rel="stylesheet" href="assets/stylesheets/theme.css" />

		<!-- Skin CSS -->
		<link rel="stylesheet" href="assets/stylesheets/skins/default.css" />

		<!-- Theme Custom CSS -->
		<link rel="stylesheet" href="assets/stylesheets/theme-custom.css">

		<!-- Head Libs -->
		<script src="assets/vendor/modernizr/modernizr.js"></script>
	</head>
	<body>
		<section class="body">

			<header class="header">
    <div class="logo-container">
        <a href="index.php" class="logo">
            <img src="images/EcoTrack.png" alt="EcoTrack" class="logo-main" />
        </a>

        <div class="visible-xs toggle-sidebar-left" data-toggle-class="sidebar-left-opened" data-target="html" data-fire-event="sidebar-left-opened">
            <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
		
        </div>
    </div>
	<div class="contname">
		<a href="../" class="logo">
            <img src="images/nom.png" alt="Nom du logo" class="logo-name" />
        </a></div>

<style>
/* Logo principal */
.logo-main {
    height: 150px;
    width: auto;
	
}

/* Logo du nom */
.logo-name {
    height: 200px;
    width: auto;
	padding-bottom: 80px;
	padding-left: 50px;
	
}
  
.logo-container {
    position: absolute;
    bottom: -40px;
    left: -20px;
	
}
</style>

				<!-- start: search & user box -->
				<div class="header-right">
			
					<form action="pages-search-results.html" class="search nav-form">
						<div class="input-group input-search">
							<input type="text" class="form-control" name="q" id="q" placeholder="Search...">
							<span class="input-group-btn">
								<button class="btn btn-default" type="submit"><i class="fa fa-search"></i></button>
							</span>
						</div>
					</form>
			
					<span class="separator"></span>
			
					<div id="userbox" class="userbox">
						<a href="#" data-toggle="dropdown">
							<figure class="profile-picture">
								<img src="assets/images/!logged-user.jpg" alt="Admin" class="img-circle" data-lock-picture="assets/images/!logged-user.jpg" />
							</figure>
							<div class="profile-info" data-lock-name="Admin" data-lock-email="admin@ecotrack.com">
								<span class="name">Admin EcoTrack</span>
								<span class="role">administrator</span>
							</div>
			
							<i class="fa custom-caret"></i>
						</a>
			
						<div class="dropdown-menu">
							<ul class="list-unstyled">
								<li class="divider"></li>
								<li>
									<a role="menuitem" tabindex="-1" href="pages-user-profile.html"><i class="fa fa-user"></i> My Profile</a>
								</li>
								<li>
									<a role="menuitem" tabindex="-1" href="#" data-lock-screen="true"><i class="fa fa-lock"></i> Lock Screen</a>
								</li>
								<li>
									<a role="menuitem" tabindex="-1" href="pages-signin.html"><i class="fa fa-power-off"></i> Logout</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<!-- end: search & user box -->
			</header>
			<!-- end: header -->

			<div class="inner-wrapper">
				<!-- start: sidebar -->
				<aside id="sidebar-left" class="sidebar-left">
				
					<div class="sidebar-header">
						<div class="sidebar-title">
							Navigation
						</div>
						<div class="sidebar-toggle hidden-xs" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
							<i class="fa fa-bars" aria-label="Toggle sidebar"></i>
						</div>
					</div>
				
					<div class="nano">
						<div class="nano-content">
							<nav id="menu" class="nav-main" role="navigation">
								<ul class="nav nav-main">
									<li>
										<a href="index.php">
											<i class="fa fa-home" aria-hidden="true"></i>
											<span>Dashboard</span>
										</a>
									</li>
									
									<li class="nav-parent nav-expanded nav-active">
										<a>
											<i class="fa fa-table" aria-hidden="true"></i>
											<span>Tables</span>
										</a>
										<ul class="nav nav-children">
											<li class="nav-active">
												<a href="#" class="toggle-menu">Gestion du transport</a>
												<ul class="submenu">
													<li class="nav-active"><a href="Table_Transport.php">Affichage Transport</a></li>
													<li><a href="Table_Reservation.php">Affichage Réservation</a></li>
												</ul>
											</li>
										</ul>
									</li>
								</ul>
							</nav>
						</div>
					</div>
				
				</aside>
				<!-- end: sidebar -->

				<section role="main" class="content-body">
					<header class="page-header">
						<h2>Gestion des Transports</h2>

						<div class="right-wrapper pull-right">
							<ol class="breadcrumbs">
								<li>
									<a href="index.html">
										<i class="fa fa-home"></i>
									</a>
								</li>
								<li><span>Tables</span></li>
								<li><span>Transports</span></li>
							</ol>
						
							<a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
						</div>
					</header>

					<!-- start: page -->
					<section class="panel">
						<header class="panel-heading">
							<div class="panel-actions">
								<a href="CRUD_Transport.php" class="btn btn-success btn-sm">
									<i class="fa fa-plus"></i> Nouveau Transport
								</a>
							</div>
						
							<h2 class="panel-title">Liste des Transports</h2>
						</header>
						<div class="panel-body">
							<table class="table table-bordered table-striped mb-none" id="datatable-transport">
								<thead>
									<tr>
										<th>ID</th>
										<th>Type</th>
										<th>Départ</th>
										<th>Destination</th>
										<th>Date Départ</th>
										<th>Tarif (DT)</th>
										<th>Places Dispo</th>
										<th>Statut</th>
										<th>Actions</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach($transports as $t): ?>
									<tr>
										<td><?php echo htmlspecialchars($t['id_transport']); ?></td>
										<td>
											<span class="label label-info">
												<?php echo htmlspecialchars($t['type_transport']); ?>
											</span>
										</td>
										<td><?php echo htmlspecialchars($t['depart']); ?></td>
										<td><?php echo htmlspecialchars($t['destination']); ?></td>
										<td><?php echo date('d/m/Y H:i', strtotime($t['date_heure_depart'])); ?></td>
										<td><?php echo number_format($t['tarif'], 2); ?> DT</td>
										<td class="text-center">
											<?php 
											if($t['place_dispo'] !== null) {
												echo '<span class="badge badge-primary">' . $t['place_dispo'] . '</span>';
											} else {
												echo '<span class="text-muted">N/A</span>';
											}
											?>
										</td>
										<td>
											<?php 
											if($t['statut'] == 'disponible') {
												echo '<span class="label label-success">Disponible</span>';
											} else if($t['statut'] == 'complet') {
												echo '<span class="label label-danger">Complet</span>';
											} else {
												echo '<span class="label label-default">N/A</span>';
											}
											?>
										</td>
										<td class="actions">
											<a href="CRUD_Transport.php?id=<?php echo $t['id_transport']; ?>" class="btn btn-xs btn-primary">
												<i class="fa fa-pencil"></i> Modifier
											</a>
											<a href="delete_transport.php?id=<?php echo $t['id_transport']; ?>" 
											   class="btn btn-xs btn-danger delete-transport" 
											   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce transport ?');">
												<i class="fa fa-trash-o"></i> Supprimer
											</a>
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
		<script src="assets/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
		<script src="assets/vendor/magnific-popup/magnific-popup.js"></script>
		<script src="assets/vendor/jquery-placeholder/jquery.placeholder.js"></script>
		
		<!-- Specific Page Vendor -->
		<script src="assets/vendor/select2/select2.js"></script>
		<script src="assets/vendor/jquery-datatables/media/js/jquery.dataTables.js"></script>
		<script src="assets/vendor/jquery-datatables-bs3/assets/js/datatables.js"></script>
		
		<!-- Theme Base, Components and Settings -->
		<script src="assets/javascripts/theme.js"></script>
		
		<!-- Theme Custom -->
		<script src="assets/javascripts/theme.custom.js"></script>
		
		<!-- Theme Initialization Files -->
		<script src="assets/javascripts/theme.init.js"></script>

		<!-- DataTables Initialization -->
		<script>
		$(document).ready(function() {
			$('#datatable-transport').DataTable({
				"language": {
					"url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json"
				},
				"order": [[ 4, "desc" ]],
				"pageLength": 10
			});
		});
		</script>

	</body>
</html>
