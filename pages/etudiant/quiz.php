<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('etudiant');

$etudiant_id = get_user_id();
$lecon_id = intval($_GET['lecon_id']);

$lecon = $conn->query("SELECT l.*, c.id as cours_id FROM lecons l JOIN cours c ON l.cours_id = c.id WHERE l.id = $lecon_id")->fetch_assoc();
$evaluation = $conn->query("SELECT * FROM evaluations WHERE lecon_id = $lecon_id")->fetch_assoc();
$evaluation_id = $evaluation['id'];

// Vérifier si déjà passé
$deja_passe = $conn->query("SELECT * FROM resultats WHERE etudiant_id = $etudiant_id AND evaluation_id = $evaluation_id")->fetch_assoc();

$questions = $conn->query("SELECT * FROM questions WHERE evaluation_id = $evaluation_id");
$total_questions = $questions->num_rows;

$resultat = null;

// Traitement du quiz soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$deja_passe) {
    $bonnes = 0;
    foreach ($_POST['reponses'] as $question_id => $reponse) {
        $q = $conn->query("SELECT bonne_reponse FROM questions WHERE id = $question_id")->fetch_assoc();
        if ($q['bonne_reponse'] === $reponse) {
            $bonnes++;
        }
    }

    $note = ($bonnes / $total_questions) * 20;
    $progression = ($bonnes / $total_questions) * 100;

    // Sauvegarder le résultat
    $sql = "INSERT INTO resultats (etudiant_id, evaluation_id, note_obtenue, progression) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iidd", $etudiant_id, $evaluation_id, $note, $progression);
    $stmt->execute();

    // Vérifier si certificat à attribuer
    verifier_certificat($etudiant_id, $lecon['cours_id'], $conn);

    $resultat = ['note' => round($note, 2), 'progression' => round($progression, 1), 'bonnes' => $bonnes, 'total' => $total_questions];
    $deja_passe = true;
}

function verifier_certificat($etudiant_id, $cours_id, $conn) {
    $cours = $conn->query("SELECT module_id FROM cours WHERE id = $cours_id")->fetch_assoc();
    $module_id = $cours['module_id'];

    $stats = $conn->query("
        SELECT AVG(r.progression) as moy_progression
        FROM resultats r
        JOIN evaluations e ON r.evaluation_id = e.id
        JOIN lecons l ON e.lecon_id = l.id
        JOIN cours c ON l.cours_id = c.id
        WHERE c.module_id = $module_id AND r.etudiant_id = $etudiant_id
    ")->fetch_assoc();

    if ($stats['moy_progression'] >= 70) {
        $existe = $conn->query("SELECT id FROM certificats WHERE etudiant_id = $etudiant_id AND module_id = $module_id")->num_rows;
        if (!$existe) {
            $numero = 'CERT-' . strtoupper(uniqid());
            $prog = round($stats['moy_progression'], 2);
            $conn->query("INSERT INTO certificats (etudiant_id, module_id, numero_certificat, progression_finale) VALUES ($etudiant_id, $module_id, '$numero', $prog)");
        }
    }
}

$questions = $conn->query("SELECT * FROM questions WHERE evaluation_id = $evaluation_id");
$page_titre = 'Quiz';
require_once '../../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-question-circle"></i> Quiz - <?php echo htmlspecialchars($lecon['titre']); ?></h1>
    </div>

    <?php if ($resultat): ?>
        <div class="card" style="padding:2rem; text-align:center;">
            <i class="fas fa-check-circle" style="font-size:4rem; color:#10B981;"></i>
            <h2 style="margin-top:1rem;">Quiz terminé !</h2>
            <p>Vous avez obtenu <strong><?php echo $resultat['bonnes']; ?>/<?php echo $resultat['total']; ?></strong> bonnes réponses</p>
            <h3 style="color:#4F46E5; font-size:2rem; margin-top:1rem;"><?php echo $resultat['note']; ?>/20</h3>
            <div class="progress-bar" style="margin:1rem auto; max-width:300px;">
                <div class="progress-fill" data-width="<?php echo $resultat['progression']; ?>"></div>
            </div>
            <p><?php echo $resultat['progression']; ?>% de progression</p>
            <?php if ($resultat['progression'] >= 70): ?>
                <div class="alert alert-success" style="margin-top:1rem;">
                    <i class="fas fa-trophy"></i> Félicitations ! Vous avez validé cette leçon !
                </div>
            <?php endif; ?>
            <a href="/LMS_EDUCATION/pages/etudiant/lecons.php?cours_id=<?php echo $lecon['cours_id']; ?>"
               class="btn btn-primary" style="margin-top:1rem;">
                <i class="fas fa-arrow-left"></i> Retour aux leçons
            </a>
        </div>

    <?php elseif ($deja_passe): ?>
        <?php $res = $conn->query("SELECT * FROM resultats WHERE etudiant_id = $etudiant_id AND evaluation_id = $evaluation_id")->fetch_assoc(); ?>
        <div class="card" style="padding:2rem; text-align:center;">
            <i class="fas fa-info-circle" style="font-size:3rem; color:#4F46E5;"></i>
            <h2 style="margin-top:1rem;">Quiz déjà passé</h2>
            <h3 style="color:#4F46E5;">Note : <?php echo $res['note_obtenue']; ?>/20</h3>
            <p>Progression : <?php echo $res['progression']; ?>%</p>
            <a href="/LMS_EDUCATION/pages/etudiant/lecons.php?cours_id=<?php echo $lecon['cours_id']; ?>"
               class="btn btn-primary" style="margin-top:1rem;">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

    <?php else: ?>
        <form method="POST" action="">
            <?php $i = 1; while ($q = $questions->fetch_assoc()): ?>
            <div class="card" style="padding:2rem; margin-bottom:1.5rem;">
                <h3 style="margin-bottom:1.5rem;">
                    <?php echo $i++; ?>. <?php echo htmlspecialchars($q['question']); ?>
                </h3>
                <div class="options-grid">
                    <?php foreach (['a', 'b', 'c', 'd'] as $lettre): ?>
                    <label class="option-label">
                        <input type="radio" name="reponses[<?php echo $q['id']; ?>]"
                               value="<?php echo $lettre; ?>" required>
                        <span><?php echo strtoupper($lettre); ?>. <?php echo htmlspecialchars($q['choix_' . $lettre]); ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endwhile; ?>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:15px;">
                <i class="fas fa-paper-plane"></i> Soumettre le quiz
            </button>
        </form>
    <?php endif; ?>
</div>

<?php require_once '../../includes/footer.php'; ?>