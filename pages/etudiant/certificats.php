<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('etudiant');

$etudiant_id = get_user_id();

$certificats = $conn->query("
    SELECT c.*, m.titre as module_titre, u.nom, u.prenom
    FROM certificats c
    JOIN modules m ON c.module_id = m.id
    JOIN users u ON c.etudiant_id = u.id
    WHERE c.etudiant_id = $etudiant_id
    ORDER BY c.date_obtention DESC
");

$page_titre = 'Mes Certificats';
require_once '../../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-certificate"></i> Mes Certificats</h1>
    </div>

    <div class="certificats-grid">
        <?php while ($cert = $certificats->fetch_assoc()): ?>
        <div class="certificat-card">
            <div class="certificat-header">
                <i class="fas fa-award"></i>
                <h2>Certificat de Réussite</h2>
            </div>
            <div class="certificat-body">
                <p>Ce certificat est décerné à</p>
                <h3><?php echo htmlspecialchars($cert['prenom'] . ' ' . $cert['nom']); ?></h3>
                <p>Pour avoir validé le module</p>
                <h4><?php echo htmlspecialchars($cert['module_titre']); ?></h4>
                <p>Avec une progression de <strong><?php echo $cert['progression_finale']; ?>%</strong></p>
                <p class="cert-numero">N° <?php echo $cert['numero_certificat']; ?></p>
                <p class="cert-date">
                    Obtenu le <?php echo date('d/m/Y', strtotime($cert['date_obtention'])); ?>
                </p>
            </div>
            <div class="certificat-footer">
                <span>LMS Education</span>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>