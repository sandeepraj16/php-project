<?php
$name = $_POST["name"];
$email = $_POST["email"];
$address = $_POST["address"];
$course = $_POST["course"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <link rel="stylesheet" href="success.css">
</head>
<body>

<div class="success-box">
    <h2>Registration Successful!</h2>

    <p><b>Name:</b> <?php echo $name; ?></p>
    <p><b>Email:</b> <?php echo $email; ?></p>
    <p><b>Address:</b> <?php echo $address; ?></p>
    <p><b>Course Selected:</b> <?php echo $course; ?></p>

    <div class="msg">Your details have been submitted successfully.</div>

    <a href="index.html" class="back-btn">Back to Form</a>
</div>

</body>
</html>