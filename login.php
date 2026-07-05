<?php

include("db.php");

$username=$_POST['username'];
$password=$_POST['password'];

$sql="SELECT * FROM users
WHERE username='$username'
AND password='$password'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
    header("Location: locations.php");
}
else
{
    echo "
    <html>

    <head>

    <link rel='stylesheet' href='style.css'>

    </head>

    <body>

    <div class='box'>

    <h2>❌ Login Failed</h2>

    <p>Invalid Username or Password</p>

    <br>

    <a class='button' href='login.html'>Try Again</a>

    </div>

    </body>

    </html>";
}

?>