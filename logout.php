<?php
require __DIR__.'/functions.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php');exit;}
verify_public_csrf();
unset($_SESSION['user_id'],$_SESSION['user_name'],$_SESSION['user_email']);session_regenerate_id(true);header('Location: index.php');exit;
