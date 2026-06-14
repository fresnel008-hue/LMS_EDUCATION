<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('enseignant');

$lecon_id = intval($_GET['lecon_id']);
$erreur = '';
$succes = '';

$lecon = $conn->query("SELECT l.*, c.titre as cours_titre FROM lecons l JOIN cours c ON l.cours_id = c.id WHERE l.id = $lecon_id")->fetch_assoc();

// Créer l'évaluation si elle n'existe pas
$evaluation = $conn->query("SELECT * FROM evaluations WHERE lecon_id = $lecon_id")->fetch_assoc();
if (!$evaluation) {
    $conn->query("INSERT INTO evaluations (lecon_id, titre) VALUES ($lecon_id, 'Quiz - {$lecon['titre']}')");
    $evaluation = $conn->query("SELECT * FROM evaluations WHERE lecon_id = $lecon_id")->fetch_assoc();
}

$evaluation_id = $evaluation['id'];

// Ajouter une question
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'ajouter_question') {
    $question = trim($_POST['question']);
    $choix_a = trim($_POST['choix_a']);
    $choix_b = trim($_POST['choix_b']);
    $choix_c = trim($_POST['choix_c']);
    $choix_d = trim($_POST['choix_d']);
    $bonne_reponse = $_POST['bonne_reponse'];

    $sql = "INSERT INTO questions (evaluation_id, question, choix_a, choix_b, choix_c, choix_d, bonne_reponse)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssss", $evaluation_id, $question, $choix_a, $choix_b, $choix_c, $choix_d, $bonne_reponse);
    if ($stmt->execute()) {
        $succes = 'Question ajoutée avec succès !';
    }
}

// Récupérer les questions
$questions = $conn->query("SELECT * FROM questions WHERE evaluation_id = $evaluation_id");

$page_titre = 'Gestion du Quiz';
require_once '../../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-question-circle"></i> Quiz - <?php echo htmlspecialchars($lecon['titre']); ?></h1>
        <a href="/LMS_EDUCATION/pages/enseignant/lecons.php?cours_id=<?php echo $lecon['cours_id']; ?>"
           class="btn btn-primary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <?php if ($succes): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $succes; ?></div>
    <?php endif; ?>

    <!-- Formulaire ajout question -->
    <div class="card" style="margin-bottom:2rem; padding:2rem;">
        <h2 style="margin-bottom:1.5rem;"><i class="fas fa-plus"></i> Ajouter une question</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="ajouter_question">
            <div class="form-group">
                <label>Question</label>
                <textarea name="question" rows="2" placeholder="Entrez votre question..." required></textarea>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label>Choix A</label>
                    <input type="text" name="choix_a" placeholder="Choix A" required>
                </div>
                <div class="form-group">
                    <label>Choix B</label>
                    <input type="text" name="choix_b" placeholder="Choix B" required>
                </div>
                <div class="form-group">
                    <label>Choix C</label>
                    <input type="text" name="choix_c" placeholder="Choix C" required>
                </div>
                <div class="form-group">
                    <label>Choix D</label>
                    <input type="text" name="choix_d" placeholder="Choix D" required>
                </div>
            </div>
            <div class="form-group">
                <label>Bonne réponse</label>
                <select name="bonne_reponse" required>
                    <option value="a">A</option>
                    <option value="b">B</option>
                    <option value="c">C</option>
                    <option value="d">D</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Ajouter la question
            </button>
        </form>
    </div>

    <!-- Liste des questions -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Question</th>
                    <th>A</th>
                    <th>B</th>
                    <th>C</th>
                    <th>D</th>
                    <th>Bonne réponse</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while ($q = $questions->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($q['question']); ?></td>
                    <td><?php echo htmlspecialchars($q['choix_a']); ?></td>
                    <td><?php echo htmlspecialchars($q['choix_b']); ?></td>
                    <td><?php echo htmlspecialchars($q['choix_c']); ?></td>
                    <td><?php echo htmlspecialchars($q['choix_d']); ?></td>
                    <td><strong><?php echo strtoupper($q['bonne_reponse']); ?></strong></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>