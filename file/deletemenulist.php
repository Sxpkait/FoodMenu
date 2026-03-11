<?php
require 'connect.php';

if (isset($_GET['foodmenuID'])) {
    $foodmenuID = $_GET['foodmenuID'];

    $sql = "DELETE FROM food_menu WHERE foodmenuID = :foodmenuID";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':foodmenuID', $foodmenuID);

    if ($stmt->execute()) {
        header('Location: index.php');
        exit();
    } else {
        echo "เกิดข้อผิดพลาดในการลบข้อมูล";
    }
} else {
    header('Location: index.php');
    exit();
}
