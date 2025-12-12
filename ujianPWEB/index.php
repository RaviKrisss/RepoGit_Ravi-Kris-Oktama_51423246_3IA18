<?php
date_default_timezone_set('Asia/Jakarta');
include 'config/db.php';

// BAGIAN DELETE
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $set_id = $conn->real_escape_string($_GET['id']);
    
    $sql_delete = "DELETE FROM Sets WHERE set_id = '$set_id'";
    
    if ($conn->query($sql_delete) === TRUE) {
        header("Location: index.php?status=deleted");
        exit();
    } else {
        $error_message = "Error menghapus: " . $conn->error;
    }
}


// BAGIAN CREATE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_set'])) {
    $exercise_id = $conn->real_escape_string($_POST['exercise_id']);
    $weight      = $conn->real_escape_string($_POST['weight']);
    $reps        = $conn->real_escape_string($_POST['reps']);
    $session_date= date('Y-m-d H:i:s'); 

    // Query CREATE
    $sql_insert = "INSERT INTO Sets (exercise_id, session_date, weight, reps) 
                   VALUES ('$exercise_id', '$session_date', '$weight', '$reps')";

    if ($conn->query($sql_insert) === TRUE) {
        header("Location: index.php?status=success");
        exit();
    } else {
        $error_message = "Error saat menambahkan set: " . $conn->error;
    }
}


// BAGIAN READ

// Ambil daftar latihan
$exercises_result = $conn->query("SELECT exercise_id, name FROM Exercises ORDER BY name ASC");
$exercises = [];
while ($row = $exercises_result->fetch_assoc()) {
    $exercises[] = $row;
}

$sql_read = "SELECT 
                s.set_id, s.session_date, s.weight, s.reps, e.name AS exercise_name
             FROM Sets s
             JOIN Exercises e ON s.exercise_id = e.exercise_id
             ORDER BY s.session_date DESC
             LIMIT 20";

$history_result = $conn->query($sql_read);

// BAGIAN TOTAL ANGKATAN
$today = date('Y-m-d');
$total_volume_today = 0;

// QUERY AMBIL TOTAL ANGKATAN TODAY
$sql_volume = "SELECT weight, reps 
               FROM Sets 
               WHERE DATE(session_date) = '$today'";

$volume_result = $conn->query($sql_volume);

if ($volume_result->num_rows > 0) {
    while ($row = $volume_result->fetch_assoc()) {
        
        $volume_set = $row['weight'] * $row['reps'];
        
        
        $total_volume_today += $volume_set;
    }
}

$conn->close();

include 'index.html'
?>