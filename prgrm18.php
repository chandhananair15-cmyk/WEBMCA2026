<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>

<h2>Student Details Form</h2>

<form method="POST" action="">

    Name:
    <input type="text" name="name" chandhana>
    <br><br>

    Email ID:
    <input type="email" name="email" chandhana123@gmail.com>
    <br><br>

    Address:
    <textarea name="address" required></textarea>
    <br><br>

    Gender:
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <br><br>

    Date of Birth:
    <input type="date" name="dob" 05/05/2005>
    <br><br>

    <input type="submit" name="submit" value="Submit">

</form>

<?php
if (isset($_REQUEST['submit']))
{
    echo "<h2>Student Details</h2>";

    echo "Name: " . htmlspecialchars($_REQUEST['name']) . "<br>";
    echo "Email ID: " . htmlspecialchars($_REQUEST['email']) . "<br>";
    echo "Address: " . htmlspecialchars($_REQUEST['address']) . "<br>";
    echo "Gender: " . htmlspecialchars($_REQUEST['gender']) . "<br>";
    echo "Date of Birth: " . htmlspecialchars($_REQUEST['dob']) . "<br>";
}
?>

</body>
</html>

