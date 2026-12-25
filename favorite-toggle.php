<?php
require __DIR__.'/functions.php';require __DIR__.'/config.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Method not allowed');}
verify_public_csrf();if(!current_user()){header('Location: login.php?return='.rawurlencode('artwork.php?id='.(int)($_POST['artwork_id']??0)));exit;}
$id=(int)($_POST['artwork_id']??0);$q=$pdo->prepare('SELECT id FROM artworks WHERE id=? AND is_published=1');$q->execute([$id]);if(!$q->fetchColumn()){http_response_code(404);exit('Artwork not found');}
$uid=(int)$_SESSION['user_id'];$q=$pdo->prepare('SELECT 1 FROM user_favorites WHERE user_id=? AND artwork_id=?');$q->execute([$uid,$id]);if($q->fetchColumn()){$pdo->prepare('DELETE FROM user_favorites WHERE user_id=? AND artwork_id=?')->execute([$uid,$id]);}else{$pdo->prepare('INSERT IGNORE INTO user_favorites(user_id,artwork_id) VALUES(?,?)')->execute([$uid,$id]);}
header('Location: artwork.php?id='.$id);exit;
