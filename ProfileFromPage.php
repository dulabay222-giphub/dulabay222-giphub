<!DOCTYPE html>
<html>
<head>
<title>Personal Profile Generator</title>
<style>
body{
    font-family: Arial;
    background:#f2f2f2;
    text-align:center;
}

.container{
    width:500px;
    margin:auto;
    background:cyan;
    padding:20px;
    border-radius:10px;
}

img{
    border-radius:50%;
}
</style>
</head>
<body>

<div class="container">

<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $fullname = $_POST['fullname'];
    $age = $_POST['age'];
    $course = $_POST['course'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $bio = $_POST['bio'];

    $hobbies = $_POST['hobbies'];
    $hobbyList = implode(", ", $hobbies);

    $imageName = $_FILES['profileImage']['name'];
    $tempName = $_FILES['profileImage']['tmp_name'];

    $uploadFolder = "uploads/";
    move_uploaded_file($tempName, $uploadFolder.$imageName);

    echo "<h2>User Profile</h2>";
    echo "<img src='uploads/$imageName' width='150'><br><br>";

    echo "<b>Name:</b> $fullname <br>";
    echo "<b>Age:</b> $age <br>";
    echo "<b>Course:</b> $course <br>";
    echo "<b>Email:</b> $email <br>";
    echo "<b>Gender:</b> $gender <br>";
    echo "<b>Hobbies:</b> $hobbyList <br>";
    echo "<b>Biography:</b> $bio <br>";

}
else{
?>

<h2>Personal Profile Form</h2>

<form method="POST" enctype="multipart/form-data">

Full Name:<br>
<input type="text" name="fullname" required><br><br>

Age:<br>
<input type="number" name="age" required><br><br>

Course / Program:<br>
<input type="text" name="course" required><br><br>

Email Address:<br>
<input type="email" name="email" required><br><br>

Gender:<br>
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
<br><br>

Hobbies:<br>
<input type="checkbox" name="hobbies[]" value="Reading"> Reading
<input type="checkbox" name="hobbies[]" value="Gaming"> Gaming
<input type="checkbox" name="hobbies[]" value="Music"> Music
<input type="checkbox" name="hobbies[]" value="Sports"> Sports
<input type="checkbox" name="hobbies[]" value="Travel"> Travel
<input type="checkbox" name="hobbies[]" value="Drawing"> Drawing
<br><br>

Short Biography:<br>
<textarea name="bio"></textarea><br><br>

Upload Profile Image:<br>
<input type="file" name="profileImage"><br><br>

<input type="submit" value="Generate Profile">

</form>

<?php
}
?>

</div>

</body>
</html>
