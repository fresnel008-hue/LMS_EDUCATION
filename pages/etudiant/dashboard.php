<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('etudiant');

$etudiant_id = get_user_id();

$total_cours = $conn->query("SELECT COUNT(*) as total FROM inscriptions WHERE etudiant_id = $etudiant_id")->fetch_assoc()['total'];
$total_certificats = $conn->query("SELECT COUNT(*) as total FROM certificats WHERE etudiant_id = $etudiant_id")->fetch_assoc()['total'];

// Progression moyenne
$progression = $conn->query("
    SELECT AVG(r.progression) as moy
    FROM resultats r
    WHERE r.etudiant_id = $etudiant_id
")->fetch_assoc()['moy'];
$progression = round($progression ?? 0, 1);

// Cours en cours
$cours_inscrits = $conn->query("
    SELECT c.*, m.titre as module_titre,
    (SELECT COUNT(*) FROM lecons WHERE cours_id = c.id) as nb_lecons,
    (SELECT COUNT(*) FROM lecons_suivies ls
     JOIN lecons l ON ls.lecon_id = l.id
     WHERE l.cours_id = c.id AND ls.etudiant_id = $etudiant_id) as lecons_suivies
    FROM inscriptions i
    JOIN cours c ON i.cours_id = c.id
    JOIN modules m ON c.module_id = m.id
    WHERE i.etudiant_id = $etudiant_id
    ORDER BY i.date_inscription DESC
");

$page_titre = 'Dashboard Etudiant';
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
                <i class="fas fa-book-open"></i>
            </div>
            <h3><?php echo $total_cours; ?></h3>
            <p>Cours suivis</p>
        </div>
        <div class="card">
            <div class="card-icon green">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3><?php echo $progression; ?>%</h3>
            <p>Progression moyenne</p>
        </div>
        <div class="card">
            <div class="card-icon orange">
                <i class="fas fa-certificate"></i>
            </div>
            <h3><?php echo $total_certificats; ?></h3>
            <p>Certificats obtenus</p>
        </div>
    </div>

    <!-- Mes cours en cours -->
    <div class="section">
        <h2 style="margin-bottom:1.5rem;">Mes cours en cours</h2>
        <?php while ($c = $cours_inscrits->fetch_assoc()):
            $pct = $c['nb_lecons'] > 0
                ? round(($c['lecons_suivies'] / $c['nb_lecons']) * 100)
                : 0;
        ?>
        <div class="card" style="margin-bottom:1rem; padding:1.5rem;">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <span class="badge-module"><?php echo htmlspecialchars($c['module_titre']); ?></span>
                    <h3 style="margin-top:8px;"><?php echo htmlspecialchars($c['titre']); ?></h3>
                    <p style="color:#6B7280; font-size:0.9rem; margin-top:4px;">
                        <?php echo $c['lecons_suivies']; ?> / <?php echo $c['nb_lecons']; ?> leçons
                    </p>
                </div>
                <a href="/LMS_EDUCATION/pages/etudiant/cours.php?cours_id=<?php echo $c['id']; ?>"
                   class="btn btn-primary">
                    <i class="fas fa-play"></i> Continuer
                </a>
            </div>
            <div class="progress-bar" style="margin-top:1rem;">
                <div class="progress-fill" data-width="<?php echo $pct; ?>"></div>
            </div>
            <p style="font-size:0.85rem; color:#6B7280; margin-top:4px;"><?php echo $pct; ?>% complété</p>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>