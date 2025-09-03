<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="change.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change password</title>
</head>
<body>
    <div class="login">
    <form action="" method="post">
        <h1>Change 
            <br>password</h1>
        <input type="text" name="userName" placeholder="username"required>
        
        <input type="password" name="pass"  placeholder="password" required>
        <input type="password" name="newpass" placeholder="new password" required>
        <input type="password" name="repass"  placeholder="retype new password" required>

        <input class="submit" type="submit" value="Change password" name="Changepass" >
    </form>
    <p><span><a href="login.php">Back to Login</a> </span></p>
    <?php

//step 1 connect with the server and select a database
$conn = mysqli_connect("localhost", "root", "", "users");

if($conn === false){
            die("ERROR: Could not connect. " . mysqli_connect_error());
        }

extract($_POST);
if($newpass == $repass){
    $query = "SELECT * FROM user_info WHERE userName='$userName' AND password='$pass'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $change = "UPDATE user_info SET password='$newpass' WHERE userName='$userName' AND password='$pass'";
        if(mysqli_query($conn, $change)){
            echo "Password changed successfully!";
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    } else {
        echo "Invalid username or password.";
    }
} else {
    echo "Passwords do not match!";
}


mysqli_close($conn);
?>
</div>
</body>
</html>