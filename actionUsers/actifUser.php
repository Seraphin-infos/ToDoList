<?php
require_once("../includes/connection.php");
// actif si connecté
if ($_SESSION["user_id"]  && $_COOKIE["actifUser"]) {
    $sql = "UPDATE users SET actif = :actif WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "actif" => "true",
        "id" => $_SESSION["user_id"]
    ]);

} else {
    $sql = "UPDATE users SET actif = :actif WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "actif" => "false",
        "id" => $_SESSION["user_id"] 
    ]);
}

?>