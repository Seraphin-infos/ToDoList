<?php
require_once("../includes/auth.php");
require_once("../includes/connection.php");

$id = $_GET["id"];

echo "Voici l'id $id";


// Récupération tache
$sql = "SELECT * FROM tasks WHERE id = :id ";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id" => $id]);
$tache = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"] ?? "";
    $description = $_POST["description"] ?? "";
    $status = $_POST["status"] ?? "";

    //requete ajouter
    $sql = "UPDATE tasks SET title = :title , description = :description , status = :status WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "title" => $title,
        "description" => $description,
        "status" => $status,
        "id" => $id
    ]);

    header("Location: ../dashboards/user.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Modifier</title>
</head>
<body>
    <div id="cont-modifier">
        <form method="POST" class="cont-inscription">
            <h1 class="titre-inscription">Modifier Tâche</h1><br><br>
            <div class="nom cont-input">
                <label>Titre</label><br>
                <input type="text" name="title" value="<?= $tache["title"]; ?>">
            </div>
            <div class="email cont-input">
                <label>description</label><br>
                <textarea name="description" ><?= $tache["description"]; ?></textarea>
            </div>
            <div class="ajouter cont-input">
                <div>
                    Status : 
                    <select name="status" class="status">
                        <?php if ($tache["status"] === "En cours") : ?>
                            <option value="En cours">En cours</option>
                            <option value="terminer">Terminer</option>
                        <?php else : ?>
                            <option value="Terminer">Terminer</option>
                            <option value="En cours">En cours</option>
                        <?php endif; ?>
                    </select>
                </div>
                <div>
                    <button class="btn-ajouter" type="submit">Modifier</button>
                </div>
            </div><br><br>
        </form>
    </div>
</body>
</html>