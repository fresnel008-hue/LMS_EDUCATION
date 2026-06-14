<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('etudiant');

$etudiant_id = get_user_id();

// Récupérer tous les cours disponibles
$tous_cours = $conn->query("
    SELECT c.*, m.titre as module_titre,
    u.nom as enseignant_nom, u.prenom as enseignant_prenom,
    (SELECT COUNT(*) FROM lecons WHERE cours_id = c.id) as nb_lecons,
    (SELECT COUNT(*) FROM inscriptions WHERE cours_id = c.id AND etudiant_id = $etudiant_id) as est_inscrit
    FROM cours c
    JOIN modules m ON c.module_id = m.id
    JOIN users u ON c.enseignant_id = u.id
    ORDER BY c.date_creation DESC
");

// S'inscrire à un cours
if (isset($_GET['inscrire'])) {
    $cours_id = intval($_GET['inscrire']);
    $sql = "INSERT IGNORE INTO inscriptions (etudiant_id, cours_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $etudiant_id, $cours_id);
    $stmt->execute();
    header('Location: /LMS_EDUCATION/pages/etudiant/lecons.php?cours_id=' . $cours_id);
    exit();
}

$page_titre = 'Catalogue des Cours';
require_once '../../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-book-open"></i> Catalogue des Cours</h1>
    </div>

    <!-- Barre de recherche -->
    <div class="form-group" style="margin-bottom:2rem;">
        <input type="text" id="recherche" placeholder="Rechercher un cours..."
               onkeyup="rechercherCours()" style="max-width:400px;">
    </div>

    <div class="cours-grid" id="liste-cours">
        <?php while ($c = $tous_cours->fetch_assoc()): ?>
        <div class="cours-card">
            <?php if ($c['image_couverture']): ?>
                <img src="/LMS_EDUCATION/uploads/images/<?php echo $c['image_couverture']; ?>"
                     alt="<?php echo htmlspecialchars($c['titre']); ?>">
            <?php else: ?>
                <div class="cours-no-image"><i class="fas fa-book"></i></div>
            <?php endif; ?>
            <div class="cours-card-body">
                <span class="badge-module"><?php echo htmlspecialchars($c['module_titre']); ?></span>
                <h3><?php echo htmlspecialchars($c['titre']); ?></h3>
                <p style="color:#6B7280; font-size:0.85rem;">
                    Par <?php echo htmlspecialchars($c['enseignant_prenom'] . ' ' . $c['enseignant_nom']); ?>
                </p>
                <div class="cours-card-footer">
                    <span><i class="fas fa-file-alt"></i> <?php echo $c['nb_lecons']; ?> leçons</span>
                    <?php if ($c['est_inscrit']): ?>
                        <a href="/LMS_EDUCATION/pages/etudiant/lecons.php?cours_id=<?php echo $c['id']; ?>"
                           class="btn btn-success">
                            <i class="fas fa-play"></i> Continuer
                        </a>
                    <?php else: ?>
                        <a href="?inscrire=<?php echo $c['id']; ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> S'inscrire
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
function rechercherCours() {
    const recherche = document.getElementById('recherche').value.toLowerCase();
    const cards = document.querySelectorAll('.cours-card');
    cards.forEach(function(card) {
        const titre = card.querySelector('h3').textContent.toLowerCase();
        card.style.display = titre.includes(recherche) ? 'block' : 'none';
    });
}
</script>

<?php require_once '../../includes/footer.php'; ?>