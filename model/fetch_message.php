<?php
include 'config.php';

$sql = "SELECT name, message FROM messages ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($sql);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="item">';
        echo '<div class="testimonials-thumb d-flex">';
        echo '<div class="testimonials-image">';
        echo '<img src="images/testimonials/testimonial-image01.jpg" class="img-fluid" alt="testimonials image">';
        echo '</div>';
        echo '<div class="testimonials-info">';
        echo '<p>' . htmlspecialchars($row["message"]) . '</p>';
        echo '<h6 class="mb-0">' . htmlspecialchars($row["name"]) . '</h6>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo "<p>Belum ada pesan yang diterima.</p>";
}

$conn->close();
