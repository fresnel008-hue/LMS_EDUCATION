<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('promoteur');

$erreur = '';
$succes = '';

// Créer un module
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'creer') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $promoteur_id = get_user_id();

    if (empty($titre)) {
        $erreur = 'Le titre est obligatoire.';
    } else {
        $sql = "INSERT INTO modules (titre, description, promoteur_id) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $titre, $description, $promoteur_id);
        if ($stmt->execute()) {
            $succes = 'Module créé avec succès !';
        } else {
            $erreur = 'Erreur lors de la création.';
        }
    }
}

// Supprimer un module
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $conn->query("DELETE FROM modules WHERE id = $id");
    $succes = 'Module supprimé avec succès !';
}

// Récupérer tous les modules
$modules = $conn->query("
    SELECT m.*, u.nom, u.prenom,
    (SELECT COUNT(*) FROM cours WHERE module_id = m.id) as nb_cours
    FROM modules m
    JOIN users u ON m.promoteur_id = u.id
    ORDER BY m.date_creation DESC
");

$page_titre = 'Gestion des Modules';
require_once '../../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-layer-group"></i> Gestion des Modules</h1>
    </div>

    <?php if ($erreur): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $erreur; ?></div>
    <?php endif; ?>
    <?php if ($succes): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $succes; ?></div>
    <?php endif; ?>

    <!-- Formulaire création module -->
    <div class="card" style="margin-bottom:2rem; padding:2rem;">
        <h2 style="margin-bottom:1.5rem;">
            <i class="fas fa-plus"></i> Créer un nouveau module
        </h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="creer">
            <div class="form-group">
                <label>Titre du module</label>
                <input type="text" name="titre" placeholder="Ex: Développement Web" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3" placeholder="Description du module..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Créer le module
            </button>
        </form>
    </div>

    <!-- Liste des modules -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Nb Cours</th>
                    <th>Date création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($module = $modules->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $module['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($module['titre']); ?></strong></td>
                    <td><?php echo htmlspecialchars($module['description']); ?></td>
                    <td><?php echo $module['nb_cours']; ?> cours</td>
                    <td><?php echo date('d/m/Y', strtotime($module['date_creation'])); ?></td>
                    <td>
                        <a href="?supprimer=<?php echo $module['id']; ?>"
                           class="btn btn-danger"
                           onclick="return confirmerSuppression('Supprimer ce module ?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>