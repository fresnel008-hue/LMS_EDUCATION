<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('enseignant');

$cours_id = intval($_GET['cours_id']);
$enseignant_id = get_user_id();
$erreur = '';
$succes = '';

// Vérifier que ce cours appartient à l'enseignant
$cours = $conn->query("SELECT * FROM cours WHERE id = $cours_id AND enseignant_id = $enseignant_id")->fetch_assoc();
if (!$cours) {
    header('Location: /LMS_EDUCATION/pages/enseignant/cours.php');
    exit();
}

// Créer une leçon
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'creer_lecon') {
    $titre = trim($_POST['titre']);
    $type = $_POST['type'];
    $ordre = intval($_POST['ordre']);
    $contenu = '';

    if ($type === 'video') {
        $contenu = trim($_POST['url_video']);
    } elseif ($type === 'pdf') {
        if (!empty($_FILES['pdf']['name'])) {
            $nom_fichier = uniqid() . '_' . basename($_FILES['pdf']['name']);
            $destination = '../../uploads/pdf/' . $nom_fichier;
            if (move_uploaded_file($_FILES['pdf']['tmp_name'], $destination)) {
                $contenu = $nom_fichier;
            }
        }
    }

    if (!empty($titre) && !empty($contenu)) {
        $sql = "INSERT INTO lecons (titre, cours_id, type, contenu, ordre) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisi", $titre, $cours_id, $type, $contenu, $ordre);
        if ($stmt->execute()) {
            $succes = 'Leçon créée avec succès !';
        }
    } else {
        $erreur = 'Veuillez remplir tous les champs.';
    }
}

// Récupérer les leçons du cours
$lecons = $conn->query("SELECT * FROM lecons WHERE cours_id = $cours_id ORDER BY ordre ASC");

$page_titre = 'Gestion des Leçons';
require_once '../../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-file-alt"></i> Leçons - <?php echo htmlspecialchars($cours['titre']); ?></h1>
        <a href="/LMS_EDUCATION/pages/enseignant/cours.php" class="btn btn-primary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <?php if ($erreur): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $erreur; ?></div>
    <?php endif; ?>
    <?php if ($succes): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $succes; ?></div>
    <?php endif; ?>

    <!-- Formulaire ajout leçon -->
    <div class="card" style="margin-bottom:2rem; padding:2rem;">
        <h2 style="margin-bottom:1.5rem;"><i class="fas fa-plus"></i> Ajouter une leçon</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="creer_lecon">
            <div class="form-group">
                <label>Titre de la leçon</label>
                <input type="text" name="titre" placeholder="Ex: Introduction aux variables" required>
            </div>
            <div class="form-group">
                <label>Ordre</label>
                <input type="number" name="ordre" value="1" min="1" required>
            </div>
            <div class="form-group">
                <label>Type de leçon</label>
                <select name="type" id="type_lecon" onchange="changerType(this.value)" required>
                    <option value="pdf">PDF</option>
                    <option value="video">Vidéo YouTube</option>
                </select>
            </div>

            <!-- Champ PDF -->
            <div class="form-group" id="champ_pdf">
                <label>Fichier PDF</label>
                <input type="file" name="pdf" accept=".pdf">
            </div>

            <!-- Champ Vidéo -->
            <div class="form-group" id="champ_video" style="display:none;">
                <label>Lien YouTube</label>
                <input type="url" name="url_video" placeholder="https://www.youtube.com/watch?v=...">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Ajouter la leçon
            </button>
        </form>
    </div>

    <!-- Liste des leçons -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Ordre</th>
                    <th>Titre</th>
                    <th>Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($lecon = $lecons->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $lecon['ordre']; ?></td>
                    <td><?php echo htmlspecialchars($lecon['titre']); ?></td>
                    <td>
                        <?php if ($lecon['type'] === 'pdf'): ?>
                            <span class="badge badge-pdf"><i class="fas fa-file-pdf"></i> PDF</span>
                        <?php else: ?>
                            <span class="badge badge-video"><i class="fas fa-video"></i> Vidéo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="/LMS_EDUCATION/pages/enseignant/quiz.php?lecon_id=<?php echo $lecon['id']; ?>"
                           class="btn btn-success">
                            <i class="fas fa-question-circle"></i> Quiz
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function changerType(type) {
    document.getElementById('champ_pdf').style.display = type === 'pdf' ? 'block' : 'none';
    document.getElementById('champ_video').style.display = type === 'video' ? 'block' : 'none';
}
</script>

<?php require_once '../../includes/footer.php'; ?>