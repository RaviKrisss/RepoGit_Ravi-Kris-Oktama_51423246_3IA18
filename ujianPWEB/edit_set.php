<?php
include 'config/db.php';

// Cek ID yang diupdate
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$set_id = $conn->real_escape_string($_GET['id']);

// BAGIAN UPDATE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_set'])) {
    $new_weight = $conn->real_escape_string($_POST['weight']);
    $new_reps   = $conn->real_escape_string($_POST['reps']);

    // Query UPDATE
    $sql_update = "UPDATE Sets SET weight = '$new_weight', reps = '$new_reps' WHERE set_id = '$set_id'";

    if ($conn->query($sql_update) === TRUE) {
        header("Location: index.php?status=updated");
        exit();
    } else {
        $error_message = "Error saat mengupdate set: " . $conn->error;
    }
}

// --- BAGIAN READ DATA LAMA BUAAT DI DASHBORDNYA
$sql_read_one = "SELECT s.weight, s.reps, e.name AS exercise_name 
                 FROM Sets s
                 JOIN Exercises e ON s.exercise_id = e.exercise_id
                 WHERE s.set_id = '$set_id'";

$result = $conn->query($sql_read_one);

if ($result->num_rows == 0) {
    header("Location: index.php");
    exit();
}
$data = $result->fetch_assoc();

$conn->close();
include 'edit_set.html'
?>