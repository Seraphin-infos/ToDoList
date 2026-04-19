<?php
require_once("../includes/auth.php");
require_once("../includes/connection.php");
require_once("../actionUsers/actifUser.php");


// protection page user
if ($_COOKIE["role"] !== "user") {
    header("Location: ./admin.php");
    exit();
}

// récupération valeur input
$recherche = $_GET["recherche"] ?? "";
// récupération filtre
$filtre = isset($_GET["filtre"]) ? $_GET["filtre"] : "tous";
if (trim($recherche) !== "" && isset($_SESSION["user_id"])) {
    $sqls = "SELECT * FROM tasks WHERE user_id = :user_id AND
    ( title LIKE :recherche
    OR description LIKE :recherche )
    ORDER BY created_at DESC";
    $stmts = $pdo->prepare($sqls);
    $stmts->bindValue(':recherche',"%$recherche%",PDO::PARAM_STR);
    $stmts->bindValue(':user_id',$_SESSION["user_id"],PDO::PARAM_INT);
    $stmts->execute();
    $tasks = $stmts->fetchAll(PDO::FETCH_ASSOC);
} elseif ($filtre === "En cours") {
    // Requete selon filtre
    $sql = "SELECT * FROM tasks WHERE status = :status AND user_id = :user_id ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["status" => "En cours", "user_id" => $_SESSION["user_id"]]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif ($filtre === "Terminer") {
    $sql = "SELECT * FROM tasks WHERE status = :status AND user_id = :user_id ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["status" => "Terminer", "user_id" => $_SESSION["user_id"]]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $sql = "SELECT * FROM tasks  WHERE user_id = :user_id ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["user_id" => $_SESSION["user_id"]]);
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../image/icone/fontawesome-free-5.15.4-web/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Dashboard | user</title>
</head>
<body>
    <div class="header-taches">
        <div class="titre-tache">
            <div class="profil">
                <div class="img-profil"></div>
                <div class="identite">
                    <h3 class="nom-profil"><?= $_SESSION["user_name"]; ?></h3>
                    <p class="email-profil"><?= $_SESSION["email"]; ?></p>
                    <?php if($_SESSION["user_id"]) : ?>
                        <div class="actif">En ligne</div>
                    <?php else : ?>
                        <div class="actif">hors ligne</div>
                    <?php  endif; ?>
                </div>
            </div>
            <h1 class="titre-liste">Liste de Tâches</h1><br><br>
            <div>
                <a class="logout" href="../logout.php"><p>Logout</p><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
        <div class="cont-recherche"></div><br><br><br>
        <div class="cont-filtre">
            <div class="cont-ajouter">
                <a href="../tasks/create.php" class="lien-ajouter">Ajouter</a>
            </div>
            <div class="filtre">
                <a href="user.php?filtre=tous" class="<?= $filtre === "tous" ? "btn-filtre-tous" :  "tous-filtre"?>">Tous</a>
                <a href="user.php?filtre=En cours" class="<?= $filtre === "En cours" ? "btn-filtre-en-cours" :  "en-cours-filtre"?>">En cours</a>
                <a href="user.php?filtre=Terminer" class="<?= $filtre === "Terminer" ? "btn-filtre-terminer" : "termnier-filtre" ?>">Términer</a>
            </div>
            <div class="cont-recheche">
                <form method="GET">
                    <input type="text" class="input-recherche" name="recherche" value="<?= $recherche ?>">
                    <button class="rechercher" type="submit">Rechercher</button>
                </form>
            </div>
    </div><br>
    <hr>
    <!-- LISTE TACHE -->
    <div class="cont-taches">
            <?php if (empty($tasks)): ?>
                <div class="tache-vide">
                <h1 class="h1" style="color:gray">Aucune tâche trouvé</h1>
                <span style="color:gray">Clique sur le bouton ajouter pour ajouter une tâche</span>
                </div>
            <?php else : ?>
                <?php  foreach($tasks as $task): ?>
                <div class="box-liste">
                    <div class="cont-titre-tache">
                        <h3><?= $task["title"] ?></h3>
                        <div class="statut-tache">
                            <?php if ($task["status"] === "En cours") : ?>
                                <p class="stat-en-cours"><?= $task["status"]; ?></p>
                            <?php else: ?>
                                <p class="stat-terminer"><?= $task["status"]; ?></p>
                            <?php endif ?>

                            <p class="date-tache">|   <?= $task["created_at"]; ?></p>
                        </div>
                    </div>
                    <p><?= $task["description"] ?></p>
                    <div class="btn-tache">
                        <a href="../tasks/edit.php?id=<?= $task["id"] ?>"><i class="fas fa-edit"></i></a>
                        <a href="../tasks/toggle.php?id=<?= $task["id"] ?>"><i class="fas fa-check-circle"></i></a>
                        <a href="../tasks/delete.php?id=<?= $task["id"] ?>" onclick="return confirm('Est-vous sûr pour supprimer une tâche !')"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
                <?php  endforeach ;?>
            <?php endif; ?>
    </div>
    <script src="../assets/js/interactions.js"></script>
</body>
</html>