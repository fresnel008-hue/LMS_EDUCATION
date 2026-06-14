<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('etudiant');

$etudiant_id = get_user_id();
$cours_id = intval($_GET['cours_id']);

$cours = $conn->query("SELECT * FROM cours WHERE id = $cours_id")->fetch_assoc();
$lecons = $conn->query("
    SELECT l.*,
    (SELECT COUNT(*) FROM lecons_suivies WHERE lecon_id = l.id AND etudiant_id = $etudiant_id) as est_suivie,
    (SELECT COUNT(*) FROM evaluations WHERE lecon_id = l.id) as a_quiz
    FROM lecons l
    WHERE l.cours_id = $cours_id
    ORDER BY l.ordre ASC
");

// Marquer une leçon comme suivie
if (isset($_GET['suivre'])) {
    $lecon_id = intval($_GET['suivre']);
    $sql = "INSERT IGNORE INTO lecons_suivies (etudiant_id, lecon_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $etudiant_id, $lecon_id);
    $stmt->execute();
    header('Location: /LMS_EDUCATION/pages/etudiant/lecons.php?cours_id=' . $cours_id);
    exit();
}

$page_titre = 'Leçons du cours';
require_once '../../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-book-open"></i> <?php echo htmlspecialchars($cours['titre']); ?></h1>
        <a href="/LMS_EDUCATION/pages/etudiant/cours.php" class="btn btn-primary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="lecons-list">
        <?php while ($lecon = $lecons->fetch_assoc()): ?>
        <div class="lecon-item <?php echo $lecon['est_suivie'] ? 'suivie' : ''; ?>">
            <div class="lecon-icon">
                <?php if ($lecon['type'] === 'pdf'): ?>
                    <i class="fas fa-file-pdf"></i>
                <?php else: ?>
                    <i class="fas fa-video"></i>
                <?php endif; ?>
            </div>
            <div class="lecon-info">
                <h3><?php echo htmlspecialchars($lecon['titre']); ?></h3>
                <span><?php echo $lecon['type'] === 'pdf' ? 'Document PDF' : 'Vidéo'; ?></span>
            </div>
            <div class="lecon-actions">
                <?php if ($lecon['type'] === 'pdf'): ?>
                    <a href="/LMS_EDUCATION/uploads/pdf/<?php echo $lecon['contenu']; ?>"
                       target="_blank" class="btn btn-primary">
                        <i class="fas fa-eye"></i> Voir
                    </a>
                <?php else: ?>
                    <a href="<?php echo htmlspecialchars($lecon['contenu']); ?>"
                       target="_blank" class="btn btn-primary">
                        <i class="fas fa-play"></i> Regarder
                    </a>
                <?php endif; ?>

                <?php if (!$lecon['est_suivie']): ?>
                    <a href="?cours_id=<?php echo $cours_id; ?>&suivre=<?php echo $lecon['id']; ?>"
                       class="btn btn-success">
                        <i class="fas fa-check"></i> Marquer comme vue
                    </a>
                <?php else: ?>
                    <span class="badge-suivie"><i class="fas fa-check-circle"></i> Vue</span>
                <?php endif; ?>

                <?php if ($lecon['a_quiz'] && $lecon['est_suivie']): ?>
                    <a href="/LMS_EDUCATION/pages/etudiant/quiz.php?lecon_id=<?php echo $lecon['id']; ?>"
                       class="btn btn-warning">
                        <i class="fas fa-question-circle"></i> Quiz
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>