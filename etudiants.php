<?php include 'config.php';

if (isset($_GET['sup'])) {
    $stmt = $conn->prepare("DELETE FROM etudiants WHERE matricule=?");
    $stmt->bind_param("s", $_GET['sup']);
    $stmt->execute();
    header("Location: etudiants.php"); exit;
}
if (isset($_POST['save'])) {
    if (!empty($_POST['matricule_ancien'])) {
        $stmt = $conn->prepare("UPDATE etudiants SET matricule=?, nom=?, prenom=?, date_naissance=?, email=?, id_filiere=?, id_niveau=? WHERE matricule=?");
        $stmt->bind_param("sssssiis", $_POST['matricule'], $_POST['nom'], $_POST['prenom'], $_POST['date_naissance'], $_POST['email'], $_POST['id_filiere'], $_POST['id_niveau'], $_POST['matricule_ancien']);
    } else {
        $stmt = $conn->prepare("INSERT INTO etudiants VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssii", $_POST['matricule'], $_POST['nom'], $_POST['prenom'], $_POST['date_naissance'], $_POST['email'], $_POST['id_filiere'], $_POST['id_niveau']);
    }
    $stmt->execute();
    header("Location: etudiants.php"); exit;
}
$edit = null;
if (isset($_GET['mod'])) {
    $edit = $conn->query("SELECT * FROM etudiants WHERE matricule='".$_GET['mod']."'")->fetch_assoc();
}
$filieres = $conn->query("SELECT * FROM filieres");
$niveaux = $conn->query("SELECT * FROM niveaux");
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT e.*, f.libelle as filiere, n.libelle as niveau FROM etudiants e LEFT JOIN filieres f ON e.id_filiere=f.id LEFT JOIN niveaux n ON e.id_niveau=n.id";
if($search != ''){ $sql .= " WHERE e.nom LIKE '%".$search."%' OR e.prenom LIKE '%".$search."%' OR e.matricule LIKE '%".$search."%'"; }
$liste = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Etudiants</title><link rel="stylesheet" href="style.css"></head>
<body>
<header><h1>Gestion des Etudiants</h1></header>
<nav><a href="index.php">Accueil</a><a href="etudiants.php">Etudiants</a><a href="filieres.php">Filieres</a><a href="niveaux.php">Niveaux</a></nav>
<div class="container">
<h2><?php echo $edit ? "Modifier" : "Ajouter"; ?> un etudiant</h2>
<form method="POST">
  <input type="hidden" name="matricule_ancien" value="<?php echo isset($edit['matricule']) ? $edit['matricule'] : ''; ?>">
  Matricule : <input type="text" name="matricule" required value="<?php echo isset($edit['matricule']) ? $edit['matricule'] : ''; ?>">
  Nom : <input type="text" name="nom" required value="<?php echo isset($edit['nom']) ? $edit['nom'] : ''; ?>">
  Prenom : <input type="text" name="prenom" required value="<?php echo isset($edit['prenom']) ? $edit['prenom'] : ''; ?>">
  Date de naissance : <input type="date" name="date_naissance" required value="<?php echo isset($edit['date_naissance']) ? $edit['date_naissance'] : ''; ?>">
  Email : <input type="email" name="email" required value="<?php echo isset($edit['email']) ? $edit['email'] : ''; ?>">
  Filiere : <select name="id_filiere"><?php while($f=$filieres->fetch_assoc()){ $sel = (isset($edit['id_filiere']) && $edit['id_filiere']==$f['id'])?'selected':''; echo "<option value='".$f['id']."' ".$sel.">".$f['libelle']."</option>"; } ?></select>
  Niveau : <select name="id_niveau"><?php while($n=$niveaux->fetch_assoc()){ $sel = (isset($edit['id_niveau']) && $edit['id_niveau']==$n['id'])?'selected':''; echo "<option value='".$n['id']."' ".$sel.">".$n['libelle']."</option>"; } ?></select>
  <button class="btn" name="save">Enregistrer</button>
</form>
<form method="GET" style="display:flex; gap:10px;">
<input type="text" name="search" placeholder="Rechercher nom, prenom ou matricule..." value="<?php echo $search; ?>">
<button class="btn">Rechercher</button>
<a class="btn" href="etudiants.php" style="background:#7f8c8d; text-align:center;">Effacer</a>
</form>
<h2>Liste des etudiants</h2>
<table><tr><th>Matricule</th><th>Nom</th><th>Prenom</th><th>Naissance</th><th>Email</th><th>Filiere</th><th>Niveau</th><th>Actions</th></tr>
<?php while($e=$liste->fetch_assoc()){ ?>
<tr>
  <td><?php echo $e['matricule']; ?></td><td><?php echo $e['nom']; ?></td><td><?php echo $e['prenom']; ?></td><td><?php echo $e['date_naissance']; ?></td><td><?php echo $e['email']; ?></td><td><?php echo $e['filiere']; ?></td><td><?php echo $e['niveau']; ?></td>
  <td><a class="btn btn-edit" href="?mod=<?php echo $e['matricule']; ?>">Modifier</a> <a class="btn btn-del" href="?sup=<?php echo $e['matricule']; ?>" onclick="return confirm('Supprimer ?')">Supprimer</a></td>
</tr>
<?php } ?>
</table>
</div>
</body></html>