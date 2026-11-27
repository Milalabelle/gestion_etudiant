<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Gestion Étudiants</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Gestion des Étudiants - UADB</h1></header>
<nav>
  <a href="index.php">Accueil</a>
  <a href="etudiants.php">Étudiants</a>
  <a href="filieres.php">Filières</a>
  <a href="niveaux.php">Niveaux</a>
</nav>
<div class="container">
  <h2>Bienvenue</h2>
  <p>Application de gestion des étudiants. Vous pouvez ajouter, afficher, modifier et supprimer des étudiants, filières et niveaux.</p>
  <?php
    $nb = $conn->query("SELECT COUNT(*) as n FROM etudiants")->fetch_assoc();
    echo "<p><b>Nombre d'étudiants : ".$nb['n']."</b></p>";
  ?>
</div>
</body></html>