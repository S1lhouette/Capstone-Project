<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Capstone/Main/conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updated_items = json_decode($_POST['updated_items'], true);
    $stmt = $dbConn->prepare("UPDATE itineraryitems SET position = ?, dayLabel = ? WHERE itemID = ?");
    foreach ($updated_items as $item) {
        $stmt->bind_param("isi", $item['position'], $item['day'], $item['itemID']);
        $stmt->execute();
    }
    $stmt->close();

    header("Location: results.php?tripID=" . $_POST['tripID']);
}
?>
