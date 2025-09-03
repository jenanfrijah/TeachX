<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="login.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <div class="login">
    <form action="login.php" method="post">
        <h1>Log in</h1>
        <input type="text" name="userName"  placeholder="username" required>
        
        <input type="password" name="pass" placeholder="password" required>
        
        <input class="submit" type="submit" value="Log in" name="Login" >
    </form>
    <p>Forgot your password ? <span><a href="change.php">Change password</a> </span></p>

       <p>Don't have an account ? <span><a href="signUp.php">Sign up</a> </span></p>
       <p>Delete your account ? <span><a href="Delete.php">Delete account</a> </span></p>

       <?php
 
    $conn = mysqli_connect("localhost", "root", "", "users");
    if($conn === false){
        die("ERROR: Could not connect. " . mysqli_connect_error());
    }

    $username=$_POST['userName'];
    $password=$_POST['pass'];
    
    $query="SELECT * FROM user_info WHERE userName='$username' AND password='$password'";
    $result=mysqli_query($conn,$query);
    $count=mysqli_num_rows($result);
    if($count==1){
        echo "username Valide";
        header('Location:index.php');
    }
    else
        echo "Invalid username or password.";

    mysqli_close($conn);


?>
    </div>

</body>
</html>