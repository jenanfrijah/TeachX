<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="signUp.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp</title>
</head>

<body>
    <div class="login">
    <form action="signUp.php" method="post">
        <h1>Sign Up</h1>
        <input type="text" name="name" id="" placeholder="name" required>
        <input type="text" name="userName" id="" placeholder="userName" required>
        <input type="text" name="email" id="" placeholder="email" required>
        <input type="password" name="pass" id="" placeholder="password" required>
        <input type="password" name="passw" id="" placeholder="retype password" required>

        <input class="submit" type="submit" value="Sign up" name="Login" >
    </form>
    <p>Have an account ? <span><a href="login.php">Log In</a> </span></p>
    <?php             
//step 1 connect with the server
$conn = mysqli_connect("localhost", "root", "", "users");

if($conn === false){
            die("ERROR: Could not connect. " 
                . mysqli_connect_error());
        }
//step 2 Query
  
$id=$_POST['userName'];
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['pass'];
$repassword=$_POST['passw'];

$username_pattern = '/^[A-Za-z][A-Za-z0-9]{0,24}$/'; 
if (preg_match($username_pattern, $id)) {
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
    } else {
        // Proceed only if passwords match
        if (strcmp($password, $repassword) == 0) {
            // Prepare and execute the SQL query
            $sql = "INSERT INTO user_info (userName, name, email, password) VALUES ('$id', '$name', '$email', '$password')";
            if (mysqli_query($conn, $sql)) {
                echo "New user has been added successfully!";
            } else {
                echo "ُerror :user already exists";
            }
        } else {
            echo "Passwords do not match!";
        }
    }
} else {
    echo "Invalid username format!";
}
 



//step 3 close connection
mysqli_close($db);
?>

</div>
</body>
</html>