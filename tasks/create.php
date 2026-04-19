<?php
require_once("../includes/auth.php");
require_once("../includes/connection.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"] ?? "";
    $description = $_POST["description"] ?? "";
    $status = $_POST["status"] ?? "";
    // Requete Ajouter tâche
    $sql = "INSERT INTO tasks (title,description,status,user_id) VALUES (:title,:description,:status,:user_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "title" => $title,
        "description" => $description,
        "status" => $status,
        "user_id" => $_SESSION["user_id"]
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
    <title>Ajouter tâche</title>
</head>
<body>
    <div id="ajouter-tache">
        <form method="POST" class="cont-inscription">
            <h1 class="titre-inscription">Ajouter Tâche</h1><br><br>
            <div class="nom cont-input">
                <label>Titre</label><br>
                <input type="text" name="title">
            </div>
            <div class="email cont-input">
                <label>description</label><br>
                <textarea name="description" id=""></textarea>
            </div>
            <div class="ajouter cont-input">
                <div>
                    Status : 
                    <select name="status" class="status">
                        <option value="En cours">En cours</option>
                        <option value="Terminer">Terminer</option>
                    </select>
                </div>
                <div>
                    <button class="btn-ajouter" type="submit">Ajouter</button>
                </div>
            </div><br><br>
        </form>
    </div>
</body>
</html>