<?php

require_once("../includes/auth.php");
require_once("../includes/connection.php");

// Récupéré id à partir d'url
$id = $_GET["id"];

$sql = "DELETE FROM users WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id" => $id]);

header("Location: ../dashboards/user.php");
exit();

?>