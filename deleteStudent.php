<?php
require_once __DIR__ . '/conf.php';
require_once __DIR__ . '/functions.php';




$id = (int)($_GET['id'] ?? 0); //si $_GET['id'] existe → on l’utilise sinon → on met 0 (opérateur null coalescent)
$classe = (int)($_GET['classe'] ?? 0); // on peut faire un if else
// TODO : supprimer l’élève par id
$stmt = $pdo->prepare('DELETE FROM eleves WHERE id = ?');
$stmt->execute([$id]);

header('Location: getClass.php?id='.(int)$_GET['classe']);
exit;
