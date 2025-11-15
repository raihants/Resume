<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['cf-name']);
    $email = $conn->real_escape_string($_POST['cf-email']);
    $message = $conn->real_escape_string($_POST['cf-message']);

    // Query untuk memasukkan data ke tabel 'messages'
    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        header("location:../index.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}

