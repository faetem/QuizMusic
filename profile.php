<?php
require_once 'classes/Database.php';
require_once 'session.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // redirection si pas connecté
    exit;
}

// Récupérer la connexion PDO via Database.php
$pdo = Database::getConnexion();

// Récupérer les infos de l'utilisateur
$user_id = $_SESSION['user_id'];

$sql = "SELECT pseudo, email, created_at FROM users WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Nombre total de parties
$sql = "SELECT COUNT(*) AS total_parties FROM parties WHERE user_id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $user_id]);
$total_parties = $stmt->fetch(PDO::FETCH_ASSOC)['total_parties'];

// Thème préféré
$sql = "SELECT COUNT(*) AS total_parties FROM parties WHERE user_id = :id";
$sql = "
    SELECT theme, COUNT(*) AS nb
    FROM parties
    WHERE user_id = :id
    GROUP BY theme
    ORDER BY nb DESC
    LIMIT 1
";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $user_id]);
$theme_pref = $stmt->fetch(PDO::FETCH_ASSOC)['theme'] ?? 'Aucun thème joué';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎵 Mon Profil - QuizMusic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                backgroundImage: {
                    'gradient-quiz': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                    'gradient-alt': 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'
                }
            }
        }
    }
    </script>
</head>

<body class="bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900 min-h-screen flex items-center justify-center">

    <div class="container mx-auto px-4 py-8 max-w-3xl">

        <!-- Carte principale -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 shadow-xl border border-white/10 text-center">

            <!-- Titre -->
            <h2 class="text-3xl font-bold text-white mb-6">👤 Mon Profil</h2>

            <!-- Infos utilisateur -->
            <div class="text-purple-100 text-lg space-y-3 mb-6">
                <p><span class="font-semibold text-white">Pseudo :</span> <?php echo htmlspecialchars($user['pseudo']); ?></p>
                <p><span class="font-semibold text-white">Email :</span> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><span class="font-semibold text-white">Date d'inscription :</span> <?php echo htmlspecialchars($user['created_at']); ?></p>
                <p><span class="font-semibold text-white">Total de parties jouées :</span> <?php echo $total_parties; ?></p>
                <p><span class="font-semibold text-white">Thème préféré :</span> <?php echo htmlspecialchars($theme_pref); ?></p>
            </div>

            <div class="border-t border-white/20 my-6"></div>

            <!-- 🔗 Lien de retour -->
            <div class="mb-6">
                <a href="index.php"
                   class="inline-flex items-center gap-2 bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition-all duration-200 backdrop-blur-sm">
                    ← Retour à l'accueil
                </a>
            </div>

            <!-- Formulaire de changement de pseudo -->
            <h3 class="text-xl font-semibold text-white mb-4">Modifier mon pseudo</h3>

            <form action="update_pseudo.php" method="POST" class="flex flex-col items-center space-y-4">
                <input type="text" name="new_pseudo" placeholder="Nouveau pseudo"
                    class="w-3/4 bg-white/20 border border-white/30 text-white placeholder-purple-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-400 focus:outline-none"
                    required>

                <button type="submit"
                    class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-semibold py-2 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl">
                    💾 Enregistrer
                </button>
            </form>
        </div>

        <!-- Footer -->
        <footer class="text-center mt-8">
            <p class="text-purple-300 text-sm">
                🎵 QuizMusic - Page de profil utilisateur
            </p>
        </footer>
    </div>

</body>
</html>