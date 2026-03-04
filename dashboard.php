<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialisation session
if (!isset($_SESSION['exorcistes'])) {
    $_SESSION['exorcistes'] = [];
}

$editIndex = null;
$editData = null;

// SUPPRESSION
if (isset($_GET['delete'])) {
    $index = $_GET['delete'];
    unset($_SESSION['exorcistes'][$index]);
    $_SESSION['exorcistes'] = array_values($_SESSION['exorcistes']); // réindexe
    header("Location: Dashboard.php");
    exit();
}

// MODE EDITION
if (isset($_GET['edit'])) {
    $editIndex = $_GET['edit'];
    $editData = $_SESSION['exorcistes'][$editIndex];
}

// AJOUT OU MODIFICATION
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = htmlspecialchars($_POST["nom"]);
    $arc = htmlspecialchars($_POST["arc"]);

    // Si nouvelle image uploadée
    if (!empty($_FILES["photo"]["name"])) {

        $uploadDir = __DIR__ . "/images/";
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $photo = time() . "_" . $_FILES["photo"]["name"];
        $tmp = $_FILES["photo"]["tmp_name"];
        move_uploaded_file($tmp, $uploadDir . $photo);

        $photoPath = "images/" . $photo;
    }

    // Si modification
    if (isset($_POST['editIndex'])) {
        $index = $_POST['editIndex'];

        $_SESSION['exorcistes'][$index]['nom'] = $nom;
        $_SESSION['exorcistes'][$index]['arc'] = $arc;

        if (isset($photoPath)) {
            $_SESSION['exorcistes'][$index]['photo'] = $photoPath;
        }

    } else {
        // Sinon ajout
        $_SESSION['exorcistes'][] = [
            "nom" => $nom,
            "arc" => $arc,
            "photo" => $photoPath ?? null
        ];
    }

    header("Location: Dashboard.php");
    exit();
}

$exorcistes = $_SESSION['exorcistes'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Exorcistes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
    <h1 class="mb-4">Dashboard des Exorcistes</h1>

<!-- FORMULAIRE AJOUT / MODIFICATION -->
<div class="card p-4 mb-4">
    <h4 class="mb-3">
        <?= $editData ? "Modifier un Exorciste" : "Ajouter un Exorciste" ?>
    </h4>

    <form method="POST" enctype="multipart/form-data">

        <!-- Champ caché si on est en modification -->
        <?php if ($editData !== null): ?>
            <input type="hidden" name="editIndex" value="<?= $editIndex ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" 
                   name="nom" 
                   class="form-control"
                   value="<?= $editData['nom'] ?? '' ?>" 
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Arc</label>
            <input type="text" 
                   name="arc" 
                   class="form-control"
                   value="<?= $editData['arc'] ?? '' ?>" 
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Photo <?= $editData ? "(laisser vide pour garder l'actuelle)" : "" ?>
            </label>
            <input type="file" name="photo" class="form-control">
        </div>

        <button type="submit" class="btn btn-dark">
            <?= $editData ? "Modifier" : "Ajouter" ?>
        </button>

    </form>
</div>

  <!-- TABLEAU RECAP -->
<div class="card p-4">
    <h4 class="mb-3">Liste des Exorcistes</h4>

    <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Photo</th>
                <th>Nom</th>
                <th>Arc</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($exorcistes as $index => $exo): ?>
            <tr>
                <td><?= $index + 1 ?></td>

                <!-- Affichage miniature image -->
                <td>
                    <?php if (!empty($exo["photo"])): ?>
                        <img src="<?= $exo["photo"] ?>" 
                             width="80" height="80"
                             style="object-fit:cover;border-radius:8px;">
                    <?php else: ?>
                        Aucune
                    <?php endif; ?>
                </td>

                <td><?= $exo["nom"] ?></td>
                <td><?= $exo["arc"] ?></td>

                <td>
                    <!-- Bouton modifier -->
                    <a href="?edit=<?= $index ?>" 
                       class="btn btn-warning btn-sm">
                       Modifier
                    </a>

                    <!-- Bouton supprimer -->
                    <a href="?delete=<?= $index ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Supprimer cet exorciste ?')">
                       Supprimer
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>