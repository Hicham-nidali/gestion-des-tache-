<?php
require 'connexion.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    // DELETE - Supprimer une tâche
    $stmt = $conn->prepare("DELETE FROM tache WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo 'Produit désactivé.';
            header('Location: index.php?msg=Tâche supprimée avec succès');
        } else {
            echo 'Produit introuvable.';
            header('Location: index.php?msg=Tâche introuvable');
        }
    } else {
        echo "Erreur : " . $conn->error;
    }
    exit;
}

$conn->close();
?>