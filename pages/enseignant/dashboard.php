<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('enseignant');

$enseignant_id = get_user_id();

$total_cours = $conn->query("SELECT COUNT(*) as total FROM cours WHERE enseignant_id = $enseignant_id")->fetch_assoc()['total'];
$total_lecons = $conn->query("SELECT COUNT(*) as total FROM lecons l JOIN cours c ON l.cours_id = c.id WHERE c.enseignant_id = $enseignant_id")->fetch_assoc()['total'];
$total_etudiants = $conn->query("SELECT COUNT(DISTINCT i.etudiant_id) as total FROM inscriptions i JOIN cours c ON i.cours_id = c.id WHERE c.enseignant_id = $enseignant_id")->fetch_assoc()['total'];

$page_titre = 'Dashboard Enseignant';
require_once '../../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
        <p>Bienvenue, <?php echo get_nom_complet(); ?></p>
    </div>

    <div class="cards-grid">
        <div class="card">
            <div class="card-icon blue">
                <i class="fas fa-book"></i>
            </div>
            <h3><?php echo $total_cours; ?></h3>
            <p>Mes Cours</p>
        </div>
        <div class="card">
            <div class="card-icon green">
                <i class="fas fa-file-alt"></i>
            </div>
            <h3><?php echo $total_lecons; ?></h3>
            <p>Leçons créées</p>
        </div>
        <div class="card">
            <div class="card-icon orange">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h3><?php echo $total_etudiants; ?></h3>
            <p>Etudiants inscrits</p>
        </div>
    </div>

    <div class="section">
        <h2>Actions rapides</h2>
        <div class="actions-grid">
            <a href="/LMS_EDUCATION/pages/enseignant/cours.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Créer un cours
            </a>
            <a href="/LMS_EDUCATION/pages/enseignant/resultats.php" class="btn btn-success">
                <i class="fas fa-chart-bar"></i> Voir les résultats
            </a>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>