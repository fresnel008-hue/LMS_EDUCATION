<?php
// includes/auth.php

session_start();

// Vérifie si l'utilisateur est connecté
function verifier_connexion() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /LMS_EDUCATION/login.php');
        exit();
    }
}

// Vérifie le rôle de l'utilisateur
function verifier_role($role_requis) {
    verifier_connexion();
    if ($_SESSION['role'] !== $role_requis) {
        header('Location: /LMS_EDUCATION/login.php');
        exit();
    }
}

// Retourne l'id de l'utilisateur connecté
function get_user_id() {
    return $_SESSION['user_id'];
}

// Retourne le rôle de l'utilisateur connecté
function get_role() {
    return $_SESSION['role'];
}

// Retourne le nom complet de l'utilisateur
function get_nom_complet() {
    return $_SESSION['prenom'] . ' ' . $_SESSION['nom'];
}
?>