<?php
require_once("../includes/auth.php");
require_once("../includes/connection.php");

$id = $_GET["id"];

$sql = "SELECT * FROM tasks WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id" => $id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if ($task["status"] === "En cours") {
    $sql = "UPDATE tasks SET status = :status WHERE id = :id ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "status" => "Terminer",
        "id" => $id
    ]);
} else {
    $sql = "UPDATE tasks SET status = :status WHERE id = :id ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "status" => "En cours",
        "id" => $id
    ]);
}

header("Location: ../dashboards/user.php");
exit();
?>