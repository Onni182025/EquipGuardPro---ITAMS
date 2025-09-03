<?php
session_start();
function require_login(){
    if (empty($_SESSION['user'])) {
        header('Location: /public/login.php');
        exit;
    }
}
function is_admin(){
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}
