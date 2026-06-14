<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

if (isset($_SESSION['user_id'])) {
    header('Location: /LMS_EDUCATION/pages/' . $_SESSION['role'] . '/dashboard.php');
    exit();
}

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirmer = $_POST['confirmer'];
    $role = $_POST['role'];

    if (empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe)) {
        $erreur = 'Veuillez remplir tous les champs.';
    } elseif ($mot_de_passe !== $confirmer) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($mot_de_passe) < 6) {
        $erreur = 'Le mot de passe doit contenir au moins 6 caractères.';
    } else {
        // Vérifier si email existe déjà
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $erreur = 'Cet email est déjà utilisé.';
        } else {
            // Hasher le mot de passe
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

            // Insérer l'utilisateur
            $sql = "INSERT INTO users (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssss", $nom, $prenom, $email, $hash, $role);

            if ($stmt->execute()) {
                $succes = 'Compte créé avec succès ! Vous pouvez vous connecter.';
            } else {
                $erreur = 'Erreur lors de la création du compte.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - LMS Education</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/LMS_EDUCATION/assets/css/style.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <i class="fas fa-graduation-cap"></i>
            <h1>LMS Education</h1>
            <p>Créer votre compte</p>
        </div>

        <?php if ($erreur): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $erreur; ?>
            </div>
        <?php endif; ?>

        <?php if ($succes): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $succes; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Nom</label>
                <input type="text" name="nom" placeholder="Votre nom" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-user"></i> Prénom</label>
                <input type="text" name="prenom" placeholder="Votre prénom" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" placeholder="exemple@email.com" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-user-tag"></i> Rôle</label>
                <select name="role" required>
                    <option value="etudiant">Etudiant</option>
                    <option value="enseignant">Enseignant</option>
                </select>
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Mot de passe</label>
                <input type="password" name="mot_de_passe" placeholder="Min. 6 caractères" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Confirmer le mot de passe</label>
                <input type="password" name="confirmer" placeholder="Répétez le mot de passe" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                <i class="fas fa-user-plus"></i> S'inscrire
            </button>
        </form>

        <p style="text-align:center; margin-top:1.5rem; color:#6B7280; font-size:0.9rem;">
            Déjà un compte ?
            <a href="/LMS_EDUCATION/login.php" style="color:#4F46E5; font-weight:600;">Se connecter</a>
        </p>
    </div>
</div>
<script src="/LMS_EDUCATION/assets/js/main.js"></script>
</body>
</html>