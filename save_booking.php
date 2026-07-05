<?php
include("db.php");

$name = $_POST['name'];
$email = $_POST['email'];
$location = $_POST['location'];
$persons = $_POST['persons'];
$travel_date = $_POST['travel_date'];

$sql = "INSERT INTO bookings(name,email,location,persons,travel_date)
VALUES('$name','$email','$location','$persons','$travel_date')";

if(mysqli_query($conn,$sql))
{
?>
<!DOCTYPE html>
<html>
<head>

    <title>Booking Successful</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="box">

    <div class="success">🎉</div>

    <h1>Booking Confirmed</h1>

    <p>Thank you for choosing our Tourism Management System.</p>

    <hr>

    <div class="details">

        <p><b>👤 Name :</b> <?php echo $name; ?></p>

        <p><b>📧 Email :</b> <?php echo $email; ?></p>

        <p><b>📍 Destination :</b> <?php echo $location; ?></p>

        <p><b>👥 Number of Persons :</b> <?php echo $persons; ?></p>

        <p><b>📅 Travel Date :</b> <?php echo $travel_date; ?></p>

    </div>

    <br>

    <h3>🌴 Have a Safe and Happy Journey! 🌴</h3>

    <br>

    <a href="login.html" class="button">🏠 Book Another Tour</a>

</div>

</body>
</html>

<?php
}
else
{
?>
<!DOCTYPE html>
<html>
<head>

    <title>Booking Failed</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="box">

    <h1>❌ Booking Failed</h1>

    <p>Sorry! Something went wrong while saving your booking.</p>

    <br>

    <a href="booking.php" class="button">Try Again</a>

</div>

</body>
</html>

<?php
}

mysqli_close($conn);
?>