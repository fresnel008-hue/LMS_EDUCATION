<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_titre) ? $page_titre : 'LMS Education'; ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome (icônes) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Notre CSS principal -->
    <link rel="stylesheet" href="/LMS_EDUCATION/assets/css/style.css">
</head>
<body>

<?php if (isset($_SESSION['user_id'])): ?>
<!-- Barre de navigation (visible uniquement si connecté) -->
<nav class="navbar">
    <div class="nav-brand">
        <i class="fas fa-graduation-cap"></i>
        <span>LMS Education</span>
    </div>
    <div class="nav-links">
        <?php if ($_SESSION['role'] === 'promoteur'): ?>
            <a href="/LMS_EDUCATION/pages/promoteur/dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="/LMS_EDUCATION/pages/promoteur/modules.php">
                <i class="fas fa-layer-group"></i> Modules
            </a>
            <a href="/LMS_EDUCATION/pages/promoteur/utilisateurs.php">
                <i class="fas fa-users"></i> Utilisateurs
            </a>
        <?php elseif ($_SESSION['role'] === 'enseignant'): ?>
            <a href="/LMS_EDUCATION/pages/enseignant/dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="/LMS_EDUCATION/pages/enseignant/cours.php">
                <i class="fas fa-book"></i> Mes Cours
            </a>
            <a href="/LMS_EDUCATION/pages/enseignant/resultats.php">
                <i class="fas fa-chart-bar"></i> Résultats
            </a>
        <?php elseif ($_SESSION['role'] === 'etudiant'): ?>
            <a href="/LMS_EDUCATION/pages/etudiant/dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="/LMS_EDUCATION/pages/etudiant/cours.php">
                <i class="fas fa-book-open"></i> Mes Cours
            </a>
            <a href="/LMS_EDUCATION/pages/etudiant/certificats.php">
                <i class="fas fa-certificate"></i> Certificats
            </a>
        <?php endif; ?>
    </div>
    <div class="nav-user">
        <i class="fas fa-user-circle"></i>
        <span><?php echo isset($_SESSION['prenom']) ? $_SESSION['prenom'] : ''; ?></span>
        <a href="/LMS_EDUCATION/logout.php" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
    </div>
</nav>
<?php endif; ?>