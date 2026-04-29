<?php
require 'connexion.php';

// CREATE - Insérer une tâche
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim($_POST['nom']);
    $etat        = $_POST['etat'];
    $description = trim($_POST['description']);

    $stmt = $conn->prepare("INSERT INTO tache (nom, etat, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nom, $etat, $description);

    if ($stmt->execute()) {
        $nouveauId = $conn->insert_id;
        echo "Tâche créée avec l'ID : " . $nouveauId;
        header('Location: index.php?msg=Tâche ajoutée avec succès');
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
    <title>Ajouter une tâche</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        label { font-weight: bold; display: block; margin-top: 15px; }
        input, select, textarea { width: 350px; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #4CAF50; color: white; padding: 10px 25px; border: none; cursor: pointer; border-radius: 4px; margin-top: 15px; font-size: 14px; }
        button:hover { background: #45a049; }
        a { color: #2196F3; text-decoration: none; }
    </style>
</head>
<body>

<h2>➕ Ajouter une tâche</h2>

<form method="POST">
    <label>Nom :</label>
    <input type="text" name="nom" required placeholder="Nom de la tâche">

    <label>État :</label>
    <select name="etat">
        <option value="pas fait">Pas fait</option>
        <option value="en cours">En cours</option>
        <option value="fait">Fait</option>
    </select>

    <label>Description :</label>
    <textarea name="description" rows="4" placeholder="Description de la tâche"></textarea>

    <button type="submit">✔ Ajouter</button>
</form>

<br><a href="index.php">← Retour à la liste</a>

</body>
</html>
<?php $conn->close(); ?>