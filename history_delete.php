<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id']);
if ($id <= 0){
    header("Location: history.php");
    exit;
}

$stmt = $mysqli->prepare("DELETE FROM perhitungan WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: history.php?msg=deleted");
exit;
?>
