<?php
// login.php
require_once 'config/database.php';
require_once 'includes/auth.php';

// Si déjà connecté → rediriger vers son dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: /LMS_EDUCATION/pages/' . $_SESSION['role'] . '/dashboard.php');
    exit();
}

$erreur = '';
$succes = '';

// Traitement du formulaire quand on clique sur "Se connecter"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Récupérer et nettoyer les données du formulaire
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    
    // Vérifier que les champs ne sont pas vides
    if (empty($email) || empty($mot_de_passe)) {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        // Chercher l'utilisateur dans la base de données
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        // Vérifier le mot de passe
        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
            // Mot de passe correct → créer la session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            // Rediriger vers le bon dashboard selon le rôle
            header('Location: /LMS_EDUCATION/pages/' . $user['role'] . '/dashboard.php');
            exit();
        } else {
            $erreur = 'Email ou mot de passe incorrect.';
        }
    }
}
?>

<?php
$page_titre = 'Connexion - LMS Education';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_titre; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/LMS_EDUCATION/assets/css/style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        
        <!-- Logo et titre -->
        <div class="auth-logo">
            <i class="fas fa-graduation-cap"></i>
            <h1>LMS Education</h1>
            <p>Connectez-vous a votre espace</p>
        </div>

        <!-- Message d'erreur -->
        <?php if ($erreur): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $erreur; ?>
            </div>
        <?php endif; ?>

        <!-- Message de succès -->
        <?php if ($succes): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $succes; ?>
            </div>
        <?php endif; ?>

        <!-- Formulaire de connexion -->
        <form method="POST" action="">

            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> Adresse email
                </label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="exemple@email.com"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="mot_de_passe">
                    <i class="fas fa-lock"></i> Mot de passe
                </label>
                <div class="input-password">
                    <input 
                        type="password" 
                        id="mot_de_passe" 
                        name="mot_de_passe" 
                        placeholder="Votre mot de passe"
                        required
                    >
                    <i class="fas fa-eye" onclick="togglePassword()"></i>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                <i class="fas fa-sign-in-alt"></i>
                Se connecter
            </button>

        </form>

        <!-- Lien vers inscription -->
        <p style="text-align:center; margin-top:1.5rem; color:#6B7280; font-size:0.9rem;">
            Pas encore de compte ?
            <a href="/LMS_EDUCATION/register.php" style="color:#4F46E5; font-weight:600;">
                S'inscrire
            </a>
        </p>

    </div>
</div>

<script src="/LMS_EDUCATION/assets/js/main.js"></script>
<script>
// Afficher/cacher le mot de passe
function togglePassword() {
    const input = document.getElementById('mot_de_passe');
    const icon = document.querySelector('.input-password .fa-eye');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>

</body>
</html>