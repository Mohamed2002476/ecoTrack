<?php
session_start();
require_once '../BackOffice/config/database.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

$message = "";
$success = false;

// Traiter le scan QR
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['qr_code'])) {
    $qr_code = trim($_POST['qr_code']);
    
    // Vérifier si le QR code existe et appartient à l'utilisateur connecté
    $query = "SELECT r.*, t.marque, t.couleur, t.depart 
              FROM ReservationTransport r
              LEFT JOIN Transport t ON r.id_transport = t.id_transport
              WHERE r.qr_code = :qr_code 
              AND r.id_user = :user_id
              AND r.statut_location = 'en_attente'";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':qr_code', $qr_code);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();
    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($reservation) {
        // Activer la réservation et démarrer le timer
        $update_query = "UPDATE ReservationTransport 
                        SET statut_location = 'actif',
                            datetime_debut_reel = NOW()
                        WHERE id_reservation = :id";
        
        $update_stmt = $db->prepare($update_query);
        $update_stmt->bindParam(':id', $reservation['id_reservation']);
        
        if ($update_stmt->execute()) {
            $success = true;
            $message = '<div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <strong>Location activée avec succès !</strong><br>
                Votre timer a démarré. Profitez de votre vélo !
            </div>';
        } else {
            $message = '<div class="alert alert-danger">
                <i class="fas fa-times-circle"></i> Erreur lors de l\'activation de la location.
            </div>';
        }
    } else {
        $message = '<div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> QR code invalide ou déjà utilisé.
        </div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Scanner QR Code | EcoTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <!-- HTML5 QR Code Scanner -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    
    <style>
        .scanner-header {
            background: linear-gradient(135deg, #033b09, #2ecc71);
            padding: 60px 0;
            color: white;
        }
        
        .scanner-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin: 30px 0;
        }
        
        #qr-reader {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .manual-input {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        .success-animation {
            text-align: center;
            padding: 40px;
        }
        
        .success-icon {
            font-size: 80px;
            color: #2ecc71;
            animation: scaleIn 0.5s ease-in-out;
        }
        
        @keyframes scaleIn {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="scanner-header text-center">
        <div class="container">
            <h1><i class="fas fa-qrcode me-3"></i>Scanner votre QR Code</h1>
            <p class="lead">Scannez le code pour démarrer votre location</p>
        </div>
    </div>

    <!-- Scanner Section -->
    <div class="container py-5">
        <?php echo $message; ?>
        
        <?php if ($success): ?>
            <div class="scanner-card">
                <div class="success-animation">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="mt-4">Location Activée !</h3>
                    <p class="text-muted">Vélo: <?php echo htmlspecialchars($reservation['marque']); ?></p>
                    <p class="text-muted">Localisation: <?php echo htmlspecialchars($reservation['depart']); ?></p>
                    
                    <div class="mt-4">
                        <a href="mes_reservations.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-list me-2"></i>Voir mes réservations actives
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="scanner-card">
                <h4 class="mb-4"><i class="fas fa-camera me-2 text-primary"></i>Scanner avec la caméra</h4>
                
                <div id="qr-reader"></div>
                
                <div class="text-center mt-3">
                    <button id="startScanBtn" class="btn btn-primary" onclick="startScanner()">
                        <i class="fas fa-camera me-2"></i>Démarrer le scanner
                    </button>
                    <button id="stopScanBtn" class="btn btn-danger" onclick="stopScanner()" style="display:none;">
                        <i class="fas fa-stop me-2"></i>Arrêter le scanner
                    </button>
                </div>
            </div>
            
            <div class="scanner-card">
                <div class="manual-input">
                    <h5 class="mb-3"><i class="fas fa-keyboard me-2"></i>Ou entrer le code manuellement</h5>
                    
                    <form method="POST" id="manualForm">
                        <div class="input-group">
                            <input type="text" name="qr_code" class="form-control" placeholder="VELO-XXX-XXXXX..." required>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check me-2"></i>Valider
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="mes_reservations.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à mes réservations
            </a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let html5QrCode;
        
        function startScanner() {
            html5QrCode = new Html5Qrcode("qr-reader");
            
            Html5Qrcode.getCameras().then(cameras => {
                if (cameras && cameras.length) {
                    const cameraId = cameras[0].id;
                    
                    html5QrCode.start(
                        cameraId,
                        {
                            fps: 10,
                            qrbox: { width: 250, height: 250 }
                        },
                        (decodedText, decodedResult) => {
                            // QR code détecté
                            console.log(`Code détecté: ${decodedText}`);
                            
                            // Soumettre automatiquement le formulaire
                            stopScanner();
                            submitQRCode(decodedText);
                        },
                        (errorMessage) => {
                            // Erreur de scan (normal pendant le scan)
                        }
                    ).then(() => {
                        $('#startScanBtn').hide();
                        $('#stopScanBtn').show();
                    }).catch((err) => {
                        alert('Impossible de démarrer la caméra: ' + err);
                    });
                }
            }).catch(err => {
                alert('Aucune caméra trouvée. Veuillez utiliser la saisie manuelle.');
            });
        }
        
        function stopScanner() {
            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    $('#startScanBtn').show();
                    $('#stopScanBtn').hide();
                }).catch(err => {
                    console.log(err);
                });
            }
        }
        
        function submitQRCode(qrCode) {
            // Créer un formulaire et le soumettre
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `<input type="hidden" name="qr_code" value="${qrCode}">`;
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>
