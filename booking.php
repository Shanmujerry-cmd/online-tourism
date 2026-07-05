<?php

$location=$_POST['location'];

?>

<!DOCTYPE html>

<html>

<head>

<h1>✈ Book Your Tour</h1>

<p>Fill in your travel details</p>
<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="box">

<h2>Booking Form</h2>

<form action="save_booking.php"
method="post">

<input type="hidden"
name="location"
value="<?php echo $location;?>">

<input type="text"
name="name"
placeholder="Full Name"
required>

<input type="email"
name="email"
placeholder="Email"
required>

<input type="number"
name="persons"
placeholder="No of Persons"
required>

<input type="date"
name="travel_date"
required>

<input type="submit"
value="Book Tour">

</form>

</div>

</body>

</html>