<?php
require_once __DIR__ . '/conf.php';

$pdo = new PDO('mysql:host=localhost;dbname=gestion_ecole;charset=utf8','root','',[
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

$classId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// TODO 1 : récupérer la classe par son id
// $classe = ...
$classe = $pdo->query("SELECT * FROM classes WHERE id = $classId")->fetch();

// TODO 2 : récupérer les élèves de la classe (champ = classe_id)
// $students = ...
$students = $pdo->query("SELECT * FROM eleves WHERE classe_id = $classId")->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Élèves</title>
</head>
<body>
  <p><a href="index.php">Retour</a></p>
  <h1>Élèves de <?= htmlspecialchars($classe['nom']) ?></h1>

  <p><a href="addStudent.php?classe=<?= (int)$classe['id'] ?>">Ajouter un élève</a></p>

  <ul>
    <?php foreach ($students as $s): ?>
      <li>
        <?= htmlspecialchars($s['prenom'].' '.$s['nom']) ?>
        <a href="deleteStudent.php?id=<?= (int)$s['id'] ?>&classe=<?= (int)$classe['id'] ?>">Supprimer</a>
      </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
