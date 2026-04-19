<?php 
session_start();
require_once("connection.php");

if(!isset($_COOKIE["actifUser"])) {
    header("Location:../index.php");
    exit();
} else {
     // selection d'un compte
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["id" => $_COOKIE["id"]]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["email"] = $user["email"];
}
?>
