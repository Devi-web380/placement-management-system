<?php
$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT title, details, date_time, place FROM placement_news ORDER BY date_time DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='news-item'>";
        echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
        echo "<p><strong>Date & Time:</strong> " . $row['date_time'] . "</p>";
        echo "<p><strong>Place:</strong> " . htmlspecialchars($row['place']) . "</p>";
        echo "<p>" . nl2br(htmlspecialchars($row['details'])) . "</p>";
        echo "</div>";
    }
} else {
    echo "<p>No news available.</p>";
}