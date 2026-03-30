<?php
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$summary = $_POST['summary'];
$skills = $_POST['skills'];

// FILE UPLOAD
$photo = $_FILES['photo']['name'];
$temp = $_FILES['photo']['tmp_name'];

move_uploaded_file($temp, "uploads/" . $photo);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Resume</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="cv-container">

    <div class="left">
        <img src="uploads/<?php echo $photo; ?>" class="profile">
        <h2><?php echo $name; ?></h2>
        <p><?php echo $email; ?></p>
        <p><?php echo $phone; ?></p>
    </div>

    <div class="right">
        <h3>Summary</h3>
        <p><?php echo $summary; ?></p>

        <h3>Skills</h3>
        <p><?php echo $skills; ?></p>
    </div>

</div>

</body>
</html>