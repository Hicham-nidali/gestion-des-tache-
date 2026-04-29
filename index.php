<?php
require 'connexion.php';

// READ - Lire toutes les tâches avec pagination
$page = (int)($_GET['page'] ?? 1);
$parPage = 5;
$offset = ($page - 1) * $parPage;

$stmt = $conn->prepare("SELECT * FROM tache ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $parPage, $offset);
$stmt->execute();
$taches = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Compter total
$total = $conn->query("SELECT COUNT(*) FROM tache")->fetch_row()[0];
$nbPages = ceil($total / $parPage);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Tâches</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        h2 { color: #333; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #4CAF50; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn { padding: 6px 12px; margin: 2px; border: none; cursor: pointer; border-radius: 4px; text-decoration: none; font-size: 13px; }
        .btn-edit { background: #2196F3; color: white; }
        .btn-delete { background: #f44336; color: white; }
        .btn-add { background: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; }
        .pagination { margin-top: 15px; }
        .pagination a { margin: 3px; padding: 6px 12px; border: 1px solid #ccc; text-decoration: none; border-radius: 4px; }
        .pagination a:hover { background: #4CAF50; color: white; }
        .etat-fait { color: green; font-weight: bold; }
        .etat-cours { color: orange; font-weight: bold; }
        .etat-pas { color: red; font-weight: bold; }
        .success { color: green; padding: 10px; background: #e8f5e9; border-radius: 4px; margin-bottom: 10px; }
    </style>
</head>
<body>

<h2>📋 Gestion des Tâches</h2>

<?php if (isset($_GET['msg'])): ?>
    <div class="success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<a href="create.php" class="btn-add">+ Ajouter une tâche</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>État</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($taches as $t): ?>
    <tr>
        <td><?= htmlspecialchars($t['id']) ?></td>
        <td><?= htmlspecialchars($t['nom']) ?></td>
        <td>
            <?php
            if ($t['etat'] === 'fait') echo '<span class="etat-fait">✔ Fait</span>';
            elseif ($t['etat'] === 'en cours') echo '<span class="etat-cours">⏳ En cours</span>';
            else echo '<span class="etat-pas">✘ Pas fait</span>';
            ?>
        </td>
        <td><?= htmlspecialchars($t['description']) ?></td>
        <td>
            <a href="update.php?id=<?= $t['id'] ?>" class="btn btn-edit">✏ Modifier</a>
            <a href="delete.php?id=<?= $t['id'] ?>" class="btn btn-delete" onclick="return confirm('Supprimer cette tâche ?')">🗑 Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<div class="pagination">
    <?php for ($i = 1; $i <= $nbPages; $i++): ?>
        <a href="?page=<?= $i ?>"><?= $i ?></a>
    <?php endfor; ?>
</div>

</body>
</html>
<?php $conn->close(); ?>