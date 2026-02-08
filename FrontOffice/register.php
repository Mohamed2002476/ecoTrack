<?php
session_start();
require_once '../BackOffice/config/database.php';

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $type_utilisateur = $_POST['type_utilisateur'] ?? 'client';
    $adresse = $_POST['adresse'] ?? '';
    
    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } elseif ($password !== $password_confirm) {
        $error = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        $database = new Database();
        $db = $database->getConnection();
        
        // Vérifier si l'email existe déjà
        $check_query = "SELECT id_user FROM User WHERE email = :email";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':email', $email);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() > 0) {
            $error = "Un compte existe déjà avec cet email.";
        } else {
            // Créer le compte
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            $query = "INSERT INTO User (nom, prenom, email, telephone, password, type_utilisateur, adresse, statut) 
                      VALUES (:nom, :prenom, :email, :telephone, :password, :type_utilisateur, :adresse, 'actif')";
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':prenom', $prenom);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telephone', $telephone);
            $stmt->bindParam(':password', $password_hash);
            $stmt->bindParam(':type_utilisateur', $type_utilisateur);
            $stmt->bindParam(':adresse', $adresse);
            
            if ($stmt->execute()) {
                $message = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
                // Redirection automatique après 2 secondes
                header("refresh:2;url=login.php");
            } else {
                $error = "Erreur lors de la création du compte.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Inscription | EcoTrack</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <style>
        .register-section {
            background: linear-gradient(135deg, #033b09, #2ecc71);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }
        
        .register-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }
        
        .register-card h2 {
            color: #033b09;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .btn-register {
            background: #033b09;
            color: white;
            padding: 12px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            background: #2ecc71;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>

<body>
    <div class="register-section">
        <div class="register-card">
            <h2><i class="fas fa-user-plus me-2"></i>Créer un compte</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nom *</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prénom *</label>
                        <input type="text" name="prenom" class="form-control" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" name="telephone" class="form-control" placeholder="+216 XX XXX XXX">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Adresse</label>
                    <input type="text" name="adresse" class="form-control" placeholder="Ville, Région">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Type de compte</label>
                    <select name="type_utilisateur" class="form-control">
                        <option value="client">Client</option>
                        <option value="chauffeur_taxi">Chauffeur de Taxi</option>
                        <option value="conducteur_covoiturage">Conducteur Covoiturage</option>
                        <option value="owner_velo">Propriétaire de Vélo</option>
                    </select>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mot de passe *</label>
                        <input type="password" name="password" class="form-control" required>
                        <small class="text-muted">Min. 6 caractères</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirmer le mot de passe *</label>
                        <input type="password" name="password_confirm" class="form-control" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-register w-100 mb-3">
                    <i class="fas fa-user-plus me-2"></i>S'inscrire
                </button>
                
                <div class="text-center">
                    <p class="mb-0">Déjà un compte ? <a href="login.php">Se connecter</a></p>
                    <p class="mt-2"><a href="Affichage_Transport.php">← Retour à l'accueil</a></p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
