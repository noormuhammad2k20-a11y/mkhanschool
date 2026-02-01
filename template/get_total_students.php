<?php
include 'include/db.php';
$res = $conn->query("SELECT COUNT(*) as total FROM students");
$row = $res->fetch_assoc();
echo json_encode(['total' => intval($row['total'])]);
