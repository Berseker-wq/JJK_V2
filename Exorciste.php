<?php
session_start();

// Si vide, initialise tableau
if (!isset($_SESSION['exorcistes'])) {
    $_SESSION['exorcistes'] = [];
}

$exorcistes = $_SESSION['exorcistes'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exorcistes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
    <h1 class="mb-4">Liste des Exorcistes</h1>

    <div class="row">
        <?php foreach ($exorcistes as $exo): ?>
            <div class="col-md-4">
                <div class="card shadow mb-4">

                    <?php if (!empty($exo["photo"])): ?>
                        <img src="<?= $exo["photo"] ?>" 
                             class="card-img-top"
                             style="height:300px;object-fit:cover;">
                    <?php endif; ?>

                    <div class="card-body">
                        <h5><?= $exo["nom"] ?></h5>
                        <p>Arc : <?= $exo["arc"] ?></p>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>