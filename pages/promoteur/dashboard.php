<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('promoteur');

// Statistiques
$total_modules = $conn->query("SELECT COUNT(*) as total FROM modules")->fetch_assoc()['total'];
$total_cours = $conn->query("SELECT COUNT(*) as total FROM cours")->fetch_assoc()['total'];
$total_etudiants = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='etudiant'")->fetch_assoc()['total'];
$total_enseignants = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='enseignant'")->fetch_assoc()['total'];
$total_certificats = $conn->query("SELECT COUNT(*) as total FROM certificats")->fetch_assoc()['total'];

$page_titre = 'Dashboard Promoteur';
require_once '../../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
        <p>Bienvenue, <?php echo get_nom_complet(); ?></p>
    </div>

    <!-- Statistiques -->
    <div class="cards-grid">
        <div class="card">
            <div class="card-icon blue">
                <i class="fas fa-layer-group"></i>
            </div>
            <h3><?php echo $total_modules; ?></h3>
            <p>Modules</p>
        </div>
        <div class="card">
            <div class="card-icon green">
                <i class="fas fa-book"></i>
            </div>
            <h3><?php echo $total_cours; ?></h3>
            <p>Cours</p>
        </div>
        <div class="card">
            <div class="card-icon orange">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h3><?php echo $total_etudiants; ?></h3>
            <p>Etudiants</p>
        </div>
        <div class="card">
            <div class="card-icon red">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <h3><?php echo $total_enseignants; ?></h3>
            <p>Enseignants</p>
        </div>
        <div class="card">
            <div class="card-icon blue">
                <i class="fas fa-certificate"></i>
            </div>
            <h3><?php echo $total_certificats; ?></h3>
            <p>Certificats</p>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="section">
        <h2>Actions rapides</h2>
        <div class="actions-grid">
            <a href="/LMS_EDUCATION/pages/promoteur/modules.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Créer un module
            </a>
            <a href="/LMS_EDUCATION/pages/promoteur/utilisateurs.php" class="btn btn-success">
                <i class="fas fa-users"></i> Gérer les utilisateurs
            </a>
            <a href="/LMS_EDUCATION/pages/promoteur/certificats.php" class="btn btn-warning">
                <i class="fas fa-certificate"></i> Voir les certificats
            </a>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>