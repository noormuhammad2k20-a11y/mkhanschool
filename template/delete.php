<?php
include "include/db.php"; 

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 

    $query = "SELECT photo FROM students WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $filePath = $row['photo']; 

        if (!empty($filePath) && file_exists($filePath)) {
            unlink($filePath);
        }

        $deleteQuery = "DELETE FROM students WHERE id = $id";
        if (mysqli_query($conn, $deleteQuery)) {
            echo "✅ Record aur photo dono delete ho gaye.";
        } else {
            echo "❌ Database record delete karne me error: " . mysqli_error($conn);
        }
    } else {
        echo "❌ Record nahi mila.";
    }
} else {
    echo "❌ ID provide karo (example: delete.php?id=5)";
}
