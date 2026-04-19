<?php

require_once("../includes/auth.php");
require_once("../includes/connection.php");
require_once("../actionUsers/actifUser.php");

// protection page admin
if ($_COOKIE["role"] !== "admin") {
    header("Location: ./user.php");
    exit();
}


// Tous les utilisateurs
$sql = "SELECT * FROM users ORDER BY created_at DESC";
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// un utilisateur
// $sqlUser = "SELECT * FROM users WHERE id = :id";
// $stmtUser = $pdo->prepare($sqlUser);
// $stmtUser->execute(["id" => $_SESSION["user_id"]]) ;
// $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

// Tâche d'utilisateur
$id = $_GET["id"] ?? "";
$sqlTache = "SELECT * FROM tasks WHERE user_id = :user_id ORDER BY created_at DESC";
$stmtTache = $pdo->prepare($sqlTache);
$stmtTache->execute(["user_id" => $id]);
$resTache = $stmtTache->fetchAll(PDO::FETCH_ASSOC);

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
    <title>To-Do-Lis</title>
</head>
<body>
    <div class="separation">
        <aside>
            <div class="profil profil-admin">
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
            </div><br><br><br>
            <div class="cont-btn-aside">
                <button class="btn-aside gestion-tache active-aside">Tâches</button>
                <button class="btn-aside gestion-user">Utilisateurs</button>
                <a class="logout" href="../logout.php"><p>Logout</p><i class="fas fa-sign-out-alt"></i></a>
            </div>
            <button class="btnX">X</button>
        </aside>
        <section class="cont-liste-tache">
            <div class="humberger"><i class="fas fa-bars"></i></div>
            <div class="container-taches">
                <br><br><h1 class="titre-liste titre-liste-admin">Liste de Tâches</h1><br><br>
                <div class="cont-filtre cont-filtre-admin">
                    <div>
                        <a href="../tasks/create.php" class="lien-ajouter">Ajouter</a>
                    </div>
                    <div class="filtre">
                        <a href="admin.php?filtre=tous" class="<?= $filtre === "tous" ? "btn-filtre-tous" :  "tous-filtre"?>">Tous</a>
                        <a href="admin.php?filtre=En cours" class="<?= $filtre === "En cours" ? "btn-filtre-en-cours" :  "en-cours-filtre"?>">En cours</a>
                        <a href="admin.php?filtre=Terminer" class="<?= $filtre === "Terminer" ? "btn-filtre-terminer" : "termnier-filtre" ?>">Términer</a>
                    </div>
                    <div class="cont-recherche">
                        <form method="GET">
                            <input type="text" class="input-recherche" name="recherche" value="<?= $recherche ?>">
                            <button class="rechercher" type="submit">Rechercher</button>
                        </form>
                    </div>
                </div><br><br>
                <hr>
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
            </div>
            <div class="container-utilisateurs">
                <br><br><h1 id="title-tache" class="titre-liste">Liste des Utilisateurs</h1><br><br>
                <table>
                    <tr>
                        <th>Nom</th>
                        <th class="th">Email</th>
                        <th>Status</th>
                        <th>Rôle</th>
                        <th class="th">Date_création</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach($users as $user): ?>
                    <tr class="tr">
                        <td><?= $user["name"] ?></td>
                        <td class="th"><?= $user["email"] ?></td>
                        <?php if ($user["actif"] === "true"): ?>
                            <td>En ligne</td>
                        <?php else: ?>
                            <td>Hors ligne</td>
                        <?php endif; ?>
                        <td><?= $user["role"] ?></td>
                        <td class="th"><?= $user["created_at"] ?></td>
                        <td>
                            <?php if($user["role"] === "user"): ?>
                                <a class="btn-action-listS" href="../actionUsers/deleteUser.php?id=<?= $user["id"]; ?>" onclick="return confirm('Tu est sûr pour supprimer un Utilisateur avec tous ses contenus ?')">Supprimer</a>
                                <a class="btn-action-listV" href="admin.php?id=<?= $user["id"] ?>">Voir tâches</a>
                            <?php elseif($_SESSION["user_id"] === $user["id"]): ?>
                                <p style="color:green;text-align:center">Vous</p>
                            <?php else :?>
                                <p style="text-align:center">Pas d'accès</p>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
                <!-- Taches d'un Utilisateur -->
                <div class="cont-taches">
                    <?php if (empty($resTache)): ?>
                        <div class="tache-vide">
                        <h1 class="h1" style="color:gray">Aucune tâche trouvé</h1>
                        <span style="color:gray">Clique sur le bouton voir tâches pour voir les tâches d'un utilisateurs</span>
                        </div>
                    <?php else : ?>
                        <?php  foreach($resTache as $tache): ?>
                        <div class="box-liste">
                            <div class="cont-titre-tache">
                                <h3><?= $tache["title"] ?></h3>
                                <div class="statut-tache">
                                    <?php if ($tache["status"] === "En cours") : ?>
                                        <p class="stat-en-cours"><?= $tache["status"]; ?></p>
                                    <?php else: ?>
                                        <p class="stat-terminer"><?= $tache["status"]; ?></p>
                                    <?php endif ?>
                                    <p class="date-tache">|   <?= $tache["created_at"]; ?></p>
                                </div>
                            </div>
                            <p><?= $tache["description"] ?></p>
                            <!-- <div class="btn-tache">
                                <a href="../tasks/edit.php?id=<?= $tache["id"] ?>"><i class="fas fa-edit"></i></a>
                                <a href="../tasks/toggle.php?id=<?= $tache["id"] ?>"><i class="fas fa-check-circle"></i></a>
                                <a href="../tasks/delete.php?id=<?= $tache["id"] ?>" onclick="return confirm('Est-vous sûr pour supprimer une tâche !')"><i class="fas fa-trash"></i></a>
                            </div> -->
                        </div>
                        <?php  endforeach ;?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </div>
    <script src="../assets/js/interactions.js"></script>
</body>
</html>