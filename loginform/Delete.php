<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="login.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete account</title>
</head>
<body>
    <div class="login">
    <form action="Delete.php" method="post">
        <h1>Delete<br> Account</h1>
        <input type="text" name="userName"  placeholder="username" required>
        
        <input type="password" name="pass"  placeholder="password" required>
        
        <input class="submit" type="submit" value="Delete" name="Delete" >
    </form>
    <p><span><a href="login.php">Back to Login</a> </span></p>

    <?php
$conn = mysqli_connect("localhost", "root", "", "users");
if($conn === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

$username = $_POST['userName'];
$password = $_POST['pass'];

$query = "DELETE FROM user_info WHERE userName='$username' AND password='$password'";
mysqli_query($conn, $query);

if(mysqli_affected_rows($conn) > 0){
    echo "User is deleted";
} else {
    echo "Invalid username or password.";
}

mysqli_close($conn);
?>
</div>
</body>
</html>