<?php
session_start();
require_once("./includes/connection.php");

if (isset($_COOKIE["actifUser"])) {
    header("Location: ./dashboards/user.php");
}

    

    // requete selection 
    $res = "SELECT * FROM users";
    $rstmt = $pdo->query($res);
    $response = $rstmt->fetchAll(PDO::FETCH_ASSOC);

    $nom = "";
    $email = "";
    $mdp = "";
    $confirme = "";
    $errors = [];
    $success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom"] ?? "";
    $email = $_POST["email"] ?? "";
    $mdp = $_POST["mdp"] ?? "";
    $confirme = $_POST["confirme"];

    $ok = false;

    foreach($response as $reponse) {
        if ($reponse["email"] === $email) {
            $ok = true;
        }
    }
    if ($ok) {
        $errors["email"] = "Votre email est déjà exist !";
    }

    if ($mdp !== $confirme) {
        $errors["confirme"] = "Confirmation de mot de passe invalide !";
    }

    // validation si vide
    if (empty($nom) || empty($email) || empty($mdp)) {
        $errors["vide"] = "Tous les champs sont obligatoires";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email invalide";
    }
    
    // si aucune erreur
    if(empty($errors)) {
        $success = "Formulaire envoyé avec succès ✅";
        // requete ajouter
        $sql = "INSERT INTO users (name,email,password,role) VALUES (:name,:email,:password,:role)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            "name" => $nom,
            "email" => $email,
            "password" => $mdp,
            "role" => "user"
        ]);
        header("Location: index.php");
        exit();
    }

}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style.css">
    <title>Inscription</title>
</head>
<body>
    <div id="inscription">
        <form method="POST" class="cont-inscription">
            <h1 class="titre-inscription">INSCRIPTION</h1><br><br>
            <?php if($success): ?>
                <p class="success"><?php echo $success; ?></p>
            <?php endif ?>
            <p class="error"><?php echo $errors["vide"] ?? ""; ?></p>
            <p class="error"><?php echo $errors["email"] ?? ""; ?></p>
            <p class="error"><?php echo $errors["confirme"] ?? ""; ?></p>
            <div class="nom cont-input">
                <label>Nom</label><br>
                <input type="text" name="nom" value="<?php echo $nom  ; ?>">
            </div>
            <div class="email cont-input">
                <label>Email</label><br>
                <input type="text" name="email" id="" value="<?php echo $email; ?>">
            </div>
            <div class="mdp cont-input">
                <label>Mot de passe</label><br>
                <input type="password" name="mdp" id="" value="<?php echo $mdp; ?>">
            </div>
            <div class="confirme cont-input">
                <label>Confirmation mot de passe</label><br>
                <input type="password" name="confirme" value="<?php echo $confirme; ?>">
            </div><br><br>
            <button class="btn-inscription" type="submit">Inscription</button><br>
            <a href="./index.php">Si Vous avez un compte ry reto ?</a>
        </form>
    </div>
</body>
</html>