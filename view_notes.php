<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body action="view_notes.php">
    <h2>Available Notes</h2>
    
</body>
</html>

<?php
include "connect.php";

$sql = "SELECT * FROM notes";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<div class='notecard'>";
    echo "<b>Title:</b> ".$row['title']."<br>";
    echo "<b>Subject:</b> ".$row['subject']."<br>";
    echo "<a href='uploads/".$row['filename']."' download>Download</a>";
    echo "</div><hr>";
}
?>
<button class="ton"><a href="upload.php">Upload Notes</a></button>