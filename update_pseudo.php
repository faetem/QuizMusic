<?php
require_once 'db.php';
require_once 'session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_pseudo = trim($_POST['new_pseudo']);
    $user_id = $_SESSION['user_id'];

    if (!empty($new_pseudo)) {
        $sql = "UPDATE users SET pseudo = :pseudo WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'pseudo' => $new_pseudo,
            'id' => $user_id
        ]);
    }
}

header('Location: profile.php');
exit;
