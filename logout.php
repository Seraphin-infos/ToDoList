<?php
session_start();
// require_once("actionUsers/actifUser.php");
require_once("includes/connection.php");

session_destroy();
setcookie("actifUser","actif",time() - 3600,"/");
setcookie("role",$_SESSION["role"],time() - 3600, "/");
setcookie("id",$user["id"], time() - 3600, "/");

 $sql = "UPDATE users SET actif = :actif WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "actif" => "false",
        "id" => $_SESSION["user_id"]
    ]);

header("Location:./index.php");
exit();

?>