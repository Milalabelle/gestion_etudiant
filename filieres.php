<?php include 'config.php';
if(isset($_GET['sup'])){ $conn->query("DELETE FROM filieres WHERE id=".$_GET['sup']); header("Location: filieres.php"); exit; }
if(isset($_POST['save'])){
  if(!empty($_POST['id'])) $conn->query("UPDATE filieres SET libelle='".$_POST['libelle']."' WHERE id=".$_POST['id']);
  else $conn->query("INSERT INTO filieres (libelle) VALUES ('".$_POST['libelle']."')");
  header("Location: filieres.php"); exit;
}
$edit=null; if(isset($_GET['mod'])) $edit=$conn->query("SELECT * FROM filieres WHERE id=".$_GET['mod'])->fetch_assoc();
$liste=$conn->query("SELECT * FROM filieres");
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Filieres</title><link rel="stylesheet" href="style.css"></head>
<body><header><h1>Filieres</h1></header>
<nav><a href="index.php">Accueil</a><a href="etudiants.php">Etudiants</a><a href="filieres.php">Filieres</a><a href="niveaux.php">Niveaux</a></nav>
<div class="container">
<h2><?php echo $edit?"Modifier":"Ajouter"; ?> une filiere</h2>
<form method="POST"><input type="hidden" name="id" value="<?php echo isset($edit['id']) ? $edit['id'] : ''; ?>">Libelle : <input type="text" name="libelle" required value="<?php echo isset($edit['libelle']) ? $edit['libelle'] : ''; ?>"><button class="btn" name="save">Enregistrer</button></form>
<h2>Liste</h2><table><tr><th>ID</th><th>Libelle</th><th>Actions</th></tr>
<?php while($f=$liste->fetch_assoc()){ echo "<tr><td>".$f['id']."</td><td>".$f['libelle']."</td><td><a class='btn btn-edit' href='?mod=".$f['id']."'>Modifier</a> <a class='btn btn-del' href='?sup=".$f['id']."' onclick=\"return confirm('Supprimer ?')\">Supprimer</a></td></tr>"; } ?>
</table></div></body></html>