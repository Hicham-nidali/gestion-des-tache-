<?php
require 'connexion.php';

$id = (int)($_GET['id'] ?? 0);

// Récupérer la tâche
$stmt = $conn->prepare("SELECT * FROM tache WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$tache = $stmt->get_result()->fetch_assoc();

if (!$tache) {
    echo 'Tâche introuvable';
    exit;
}

// UPDATE - Modifier une tâche
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id          = (int)$_POST['id'];
    $nom         = trim($_POST['nom']);
    $etat        = $_POST['etat'];
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("UPDATE tache SET nom=?, etat=?, description=? WHERE id=?");
    $stmt->bind_param("sssi", $nom, $etat, $description, $id);

    if ($stmt->execute()) {
        $succes = $stmt->affected_rows > 0;
        echo $succes ? 'Modifié avec succès' : 'Aucune modification';
        header('Location: index.php?msg=Tâche modifiée avec succès');
        exit;
    } else {
        echo "Erreur : " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la tâche</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        label { font-weight: bold; display: block; margin-top: 15px; }
        input, select, textarea { width: 350px; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #2196F3; color: white; padding: 10px 25px; border: none; cursor: pointer; border-radius: 4px; margin-top: 15px; font-size: 14px; }
        button:hover { background: #1976D2; }
        a { color: #2196F3; text-decoration: none; }
    </style>
</head>
<body>

<h2>✏ Modifier la tâche</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $tache['id'] ?>">

    <label>Nom :</label>
    <input type="text" name="nom" value="<?= htmlspecialchars($tache['nom']) ?>" required>

    <label>État :</label>
    <select name="etat">
        <option value="pas fait" <?= $tache['etat'] === 'pas fait' ? 'selected' : '' ?>>Pas fait</option>
        <option value="en cours" <?= $tache['etat'] === 'en cours' ? 'selected' : '' ?>>En cours</option>
        <option value="fait"     <?= $tache['etat'] === 'fait'     ? 'selected' : '' ?>>Fait</option>
    </select>

    <label>Description :</label>
    <textarea name="description" rows="4"><?= htmlspecialchars($tache['description']) ?></textarea>

    <button type="submit">✔ Modifier</button>
</form>

<br><a href="index.php">← Retour à la liste</a>

</body>
</html>
<?php $conn->close(); ?>