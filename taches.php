<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<?php
$file = "taches.json";
$taches = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
if (!is_array($taches)) $taches = [];

$tache_a_modifier = null;
$indice_modif = null;

// Supprimer
if (isset($_GET['supprimer'])) {
    $indice = $_GET['supprimer'];
    if (isset($taches[$indice])) {
        array_splice($taches, $indice, 1);
        file_put_contents($file, json_encode($taches, JSON_PRETTY_PRINT));
    }
    header("Location: Tp.php"); 
}

// Préparer modification
if (isset($_GET['modifier'])) {
    $indice_modif = $_GET['modifier'];
    if (isset($taches[$indice_modif])) {
        $tache_a_modifier = $taches[$indice_modif];
    }
}

// Ajouter / Modifier
if (isset($_POST['enregistrer'])) {
    $nouvelleTache = [
        "titre" => $_POST['titre'],
        "description" => $_POST['description'],
        "statut" => $_POST['statut']
    ];
    if ($_POST['indice'] !== '') {
        $taches[$_POST['indice']] = $nouvelleTache; // modification
    } else {
        $taches[] = $nouvelleTache; // ajout
    }
    file_put_contents($file, json_encode($taches, JSON_PRETTY_PRINT));
    header("Location: Tp.php");
}
?>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="text-center mb-4">Gestion des Tâches</h2>

    <!-- Formulaire ajout / modification -->
    <div class="card mb-5">
        <div class="card-header bg-primary text-white">
            <?= $tache_a_modifier ? "Modifier la tâche" : "Ajouter une tâche" ?>
        </div>
        <div class="card-body">
            <form method="post">
                <input type="hidden" name="indice" value="<?= $tache_a_modifier ? $indice_modif : '' ?>">
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" name="titre" class="form-control"
                           value="<?= $tache_a_modifier ? htmlspecialchars($tache_a_modifier['titre']) : '' ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"><?= $tache_a_modifier ? htmlspecialchars($tache_a_modifier['description']) : '' ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select">
                        <option <?= $tache_a_modifier && $tache_a_modifier['statut']=='En cours' ? 'selected' : '' ?>>En cours</option>
                        <option <?= $tache_a_modifier && $tache_a_modifier['statut']=='Terminée' ? 'selected' : '' ?>>Terminée</option>
                    </select>
                </div>
                <button type="submit" name="enregistrer" class="btn btn-success">
                    <?= $tache_a_modifier ? "Mettre à jour" : "Ajouter la tâche" ?>
                </button>
            </form>
        </div>
    </div>

    <!-- Liste des tâches -->
    <h4 class="mb-3">Liste des tâches</h4>
    <div class="row g-3">
        <?php foreach ($taches as $key => $t): ?>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5><?= htmlspecialchars($t['titre']) ?></h5>
                    <p class="text-muted"><?= htmlspecialchars($t['description']) ?></p>
                    <span class="badge <?= $t['statut']=='Terminée' ? 'bg-success' : 'bg-warning text-dark' ?>">
                        <?= htmlspecialchars($t['statut']) ?>
                    </span>
                </div>
                <div class="card-footer">
                    <a href="?modifier=<?= $key ?>" class="btn btn-primary btn-sm">Modifier</a>
                    <a onclick="return confirm('Voulez-vous supprimer cette tâche ?')" href="?supprimer=<?= $key ?>" class="btn btn-danger btn-sm">Supprimer</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>