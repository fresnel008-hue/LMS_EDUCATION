<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('enseignant');

$enseignant_id = get_user_id();
$erreur = '';
$succes = '';

// Créer un cours
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'creer') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $module_id = intval($_POST['module_id']);

    // Upload image de couverture
    $image_couverture = null;
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $nom_fichier = uniqid() . '.' . $ext;
        $destination = '../../uploads/images/' . $nom_fichier;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            $image_couverture = $nom_fichier;
        }
    }

    $sql = "INSERT INTO cours (titre, description, module_id, enseignant_id, image_couverture) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiis", $titre, $description, $module_id, $enseignant_id, $image_couverture);
    if ($stmt->execute()) {
        $succes = 'Cours créé avec succès !';
    } else {
        $erreur = 'Erreur lors de la création.';
    }
}

// Récupérer les modules disponibles
$modules = $conn->query("SELECT * FROM modules ORDER BY titre");

// Récupérer les cours de l'enseignant
$cours = $conn->query("
    SELECT c.*, m.titre as module_titre,
    (SELECT COUNT(*) FROM lecons WHERE cours_id = c.id) as nb_lecons
    FROM cours c
    JOIN modules m ON c.module_id = m.id
    WHERE c.enseignant_id = $enseignant_id
    ORDER BY c.date_creation DESC
");

$page_titre = 'Mes Cours';
require_once '../../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-book"></i> Mes Cours</h1>
    </div>

    <?php if ($erreur): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $erreur; ?></div>
    <?php endif; ?>
    <?php if ($succes): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $succes; ?></div>
    <?php endif; ?>

    <!-- Formulaire création cours -->
    <div class="card" style="margin-bottom:2rem; padding:2rem;">
        <h2 style="margin-bottom:1.5rem;"><i class="fas fa-plus"></i> Créer un cours</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="action" value="creer">
            <div class="form-group">
                <label>Titre du cours</label>
                <input type="text" name="titre" placeholder="Ex: Introduction à PHP" required>
            </div>
            <div class="form-group">
                <label>Module</label>
                <select name="module_id" required>
                    <option value="">Choisir un module</option>
                    <?php while ($module = $modules->fetch_assoc()): ?>
                        <option value="<?php echo $module['id']; ?>">
                            <?php echo htmlspecialchars($module['titre']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="3" placeholder="Description du cours..."></textarea>
            </div>
            <div class="form-group">
                <label>Image de couverture</label>
                <input type="file" name="image" accept="image/*"
                       onchange="apercuImage(this, 'apercu_img')">
                <img id="apercu_img" src="" style="max-width:200px; margin-top:10px; display:none; border-radius:8px;">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Créer le cours
            </button>
        </form>
    </div>

    <!-- Liste des cours -->
    <div class="cours-grid">
        <?php while ($c = $cours->fetch_assoc()): ?>
        <div class="cours-card">
            <?php if ($c['image_couverture']): ?>
                <img src="/LMS_EDUCATION/uploads/images/<?php echo $c['image_couverture']; ?>"
                     alt="<?php echo htmlspecialchars($c['titre']); ?>">
            <?php else: ?>
                <div class="cours-no-image">
                    <i class="fas fa-book"></i>
                </div>
            <?php endif; ?>
            <div class="cours-card-body">
                <span class="badge-module"><?php echo htmlspecialchars($c['module_titre']); ?></span>
                <h3><?php echo htmlspecialchars($c['titre']); ?></h3>
                <p><?php echo htmlspecialchars($c['description']); ?></p>
                <div class="cours-card-footer">
                    <span><i class="fas fa-file-alt"></i> <?php echo $c['nb_lecons']; ?> leçons</span>
                    <a href="/LMS_EDUCATION/pages/enseignant/lecons.php?cours_id=<?php echo $c['id']; ?>"
                       class="btn btn-primary">
                        <i class="fas fa-edit"></i> Gérer
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>