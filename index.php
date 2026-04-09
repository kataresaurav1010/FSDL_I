<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form action="insert.php" method="POST" autocomplete="off">

    First Name: 
    <input type="text" name="first_name" required autocomplete="off"><br><br>

    Last Name: 
    <input type="text" name="last_name" required autocomplete="off"><br><br>

    Roll No: 
    <input type="text" name="roll_no" required autocomplete="off"><br><br>

    Password: 
    <input type="password" name="password" required autocomplete="new-password"><br><br>

    Confirm Password: 
    <input type="password" name="confirm_password" required autocomplete="new-password"><br><br>

    Contact: 
    <input type="text" name="contact" required autocomplete="off"><br><br>

    <input type="submit" value="Register">
</form>

<br>
<a href="display.php">View Students</a>

</body>
</html>