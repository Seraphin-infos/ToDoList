<?php
session_start();
require_once("./includes/connection.php");
// empêcher de reconnecter si déjà conneté
if (isset($_COOKIE["actifUser"])) {
    header("Location: ./dashboards/user.php");
}
// Selection de tous les utilisateurs
$sql = "SELECT * FROM users";
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
$email = "";
$mdp = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $mdp = $_POST["mdp"];

    foreach($users as $user) {
        if ($user["email"] === $email && $user["password"] === $mdp) {
            // selection d'un compte
            $sql = "SELECT * FROM users WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(["email" => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["role"] = $user["role"];
            $_SESSION["email"] = $user["email"];
            setcookie("actifUser","actif",time() + 86400*30,"/");
            setcookie("id",$user["id"], time() + 86400*30, "/");
            setcookie("role",$user["role"],time() + 86400*30, "/");

            if ($_SESSION["role"] === "user") {
                header("Location: ./dashboards/user.php");
            } elseif ($_SESSION["role"] === "admin") {
                header("Location: ./dashboards/admin.php");
            }
            exit();
        } else {
            $errors["incorrect"] = "Email ou mot de passe incorrect !";
        }
    }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style.css">
    <title>Connexion</title>
</head>
<body>
    <div id="connection">
        <form method="POST" class="cont-inscription">
            <h1 class="titre-inscription">Connexion</h1><br><br>
            <p class="error"><?php echo $errors["incorrect"] ?? ""; ?></p>
            <div class="email cont-input">
                <label>Email</label><br>
                <input type="text" name="email" value="<?= $email ?>">
            </div>
            <div class="mdp cont-input">
                <label>Mot de passe</label><br>
                <input type="password" name="mdp" value="<?= $mdp ?>">
            </div><br><br>
            <button class="btn-inscription" type="submit">Connexion</button><br>
            <a href="./register.php">Si Vous n'avez pas de compte ry zareo ?</a>
        </form>
    </div>
    <script src="./assets/js/interact.js"></script>
</body>
</html>