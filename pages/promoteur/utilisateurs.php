<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
verifier_role('promoteur');

$users = $conn->query("
    SELECT * FROM users
    WHERE role != 'promoteur'
    ORDER BY role, nom
");

$page_titre = 'Gestion des Utilisateurs';
require_once '../../includes/header.php';
?>

<div class="main-content">
    <div class="page-header">
        <h1><i class="fas fa-users"></i> Gestion des Utilisateurs</h1>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom complet</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Date inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $user['role']; ?>">
                            <?php echo ucfirst($user['role']); ?>
                        </span>
                    </td>
                    <td><?php echo date('d/m/Y', strtotime($user['date_inscription'])); ?></td>
                    <td>
                        <a href="?supprimer=<?php echo $user['id']; ?>"
                           class="btn btn-danger"
                           onclick="return confirmerSuppression('Supprimer cet utilisateur ?')">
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