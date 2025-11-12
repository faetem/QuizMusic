<?php
session_start();

// Simuler un utilisateur connecté (pour les tests)
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1; // par exemple
}
