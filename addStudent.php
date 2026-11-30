<?php
require_once __DIR__ . '/conf.php';

$pdo = new PDO('mysql:host=localhost;dbname=gestion_ecole;charset=utf8','root','',[
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);

// TODO : récupérer classes pour le select
// $classes = ...
$classes = $pdo->query('SELECT * FROM classes ORDER BY nom')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
  // TODO : insérer élève (classe_id)
    $stmt = $pdo->prepare('INSERT INTO eleves (nom, prenom, date_naissance, classe_id) VALUES (?, ?, ?, ?)');
    $stmt->execute([$_POST['nom'], $_POST['prenom'], $_POST['date'], $_POST['classe']]);

    header('Location: getClass.php?id='.$_POST['classe']);
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Ajouter un élève</title>
</head>
<body>
  <p><a href="index.php">Retour</a></p>
  <h1>Ajouter un élève</h1>

  <form method="post">
    <input name="nom" placeholder="Nom" required>
    <input name="prenom" placeholder="Prénom" required>
    <input type="date" name="date" required>
    <select name="classe" required>
      <?php foreach ($classes as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= $defaultClasse===$c['id']?'selected':'' ?>>
          <?= htmlspecialchars($c['nom']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button>Ajouter</button>
  </form>
</body>
</html>
