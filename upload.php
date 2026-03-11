<!DOCTYPE html>
<html>
<head>
<title>Upload Notes</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">
</head>
<body style="align-items: center; display: flex; flex-direction: column;">
<h2>Upload Notes</h2>
<form action="upload.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Notes Title" required>
    <input type="text" name="subject" placeholder="Subject" required>
    <input type="file" name="file" required>
    <button type="submit" name="submit" accept=".pdf,.ppt,.pptx,.jpg,.jpeg,.png">Upload</button>
</form> <br> <br>
<?php
include "connect.php";
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $subject = $_POST['subject'];
    $allowed = ['pdf','ppt','pptx','jpg','jpeg','png'];
    $file = $_FILES['file']['name'];
    $temp = $_FILES['file']['tmp_name'];
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if(in_array($ext,$allowed)){
        if($_FILES['file']['size'] > 5000000){
            echo "File too large (Max 5MB)";
        }else{
            move_uploaded_file($temp,"uploads/".$file);
            $sql = "INSERT INTO notes(title,subject,filename)
            VALUES('$title','$subject','$file')";
            $conn->query($sql);
            echo "File Uploaded Successfully";
            }
    }else{
        echo "Only PDF, PPT, and image files are allowed.";
        }
}
?> <br><br>
<button class="ton"><a href="view_notes.php">View Notes</a></button>
</body>
</html>