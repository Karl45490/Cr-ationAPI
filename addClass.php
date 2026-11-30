<?php
require_once __DIR__ . '/conf.php';

$pdo = new PDO('mysql:host=localhost;dbname=gestion_ecole;charset=utf8','root','',[
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // TODO : insérer la classe
    $stmt = $pdo->prepare("INSERT INTO classes (nom) VALUES (?)");
    $stmt->execute([$_POST['nom']]);
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Ajouter une classe</title>
</head>
<body>
  <p><a href="index.php">Retour</a></p>
  <h1>Ajouter une classe</h1>

  <form method="post">
    <input name="nom" required>
    <button>Ajouter</button>
  </form>
</body>
</html>
