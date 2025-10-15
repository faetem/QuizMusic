<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pochette'])) {
    $fichier = $_FILES['pochette'];

    // Vérifier erreurs
    if ($fichier['error'] === 0) {
        $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
        $extensionsOK = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($extension, $extensionsOK)) {
            if ($fichier['size'] <= 2 * 1024 * 1024) { // max 2 Mo
                $dossier = "uploads/pochettes/";
                if (!is_dir($dossier)) {
                    mkdir($dossier, 0755, true);
                }

                $nouveauNom = "pochette_" . time() . "." . $extension;
                $chemin = $dossier . $nouveauNom;

                if (move_uploaded_file($fichier['tmp_name'], $chemin)) {
                    echo "✅ Pochette uploadée avec succès : <br>";
                    echo "<img src='$chemin' width='200'>";
                } else {
                    echo "❌ Erreur lors du déplacement du fichier.";
                }
            } else {
                echo "⚠️ Fichier trop volumineux (max 2 Mo).";
            }
        } else {
            echo "⚠️ Extension non autorisée ($extension).";
        }
    } else {
        echo "❌ Erreur lors de l’upload.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Upload une pochette - QuizMusic 🎵</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900 min-h-screen text-white p-8">
    <a href="index.php" class="inline-block text-purple-300 hover:text-white transition-colors mb-4">← Retour à l'accueil</a>
    <h1 class="text-3xl font-bold mb-6">📤 Upload une pochette</h1>
    <form method="POST" enctype="multipart/form-data" action="upload.php">
        <label for="pochette">Choisir une pochette :</label><br>
        <input type="file" name="pochette" accept="image/*" required>
        <br><br>
        <input type="submit" value="Uploader" class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-bold py-4 px-8 rounded-2xl text-lg shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-200">
    </form>
</body>
</html>
