<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>
</head>
<body>
    <h1>Rohirrim Tour Booking Confirmation</h1>
<?php
$firstname  = isset($_POST['firstname'])  ? $_POST['firstname']  : '';
$lastname   = isset($_POST['lastname'])   ? $_POST['lastname']   : '';
$age        = isset($_POST['age'])        ? $_POST['age']        : '';
$species    = isset($_POST['species'])    ? $_POST['species']    : '';
$food       = isset($_POST['food'])       ? $_POST['food']       : '';
$travellers = isset($_POST['partysize'])  ? $_POST['partysize']  : '';

// Checkboxes
$accom = isset($_POST['accom'])  ? $_POST['accom']  : '';
$day4  = isset($_POST['4day'])   ? $_POST['4day']   : '';
$day10 = isset($_POST['10day'])  ? $_POST['10day']  : '';

// Build tour list
$tours = array();
if ($accom) $tours[] = $accom;
if ($day4)  $tours[] = $day4;
if ($day10) $tours[] = $day10;
$tourlist = implode(" and ", $tours);

echo "<p>Welcome $firstname $lastname !</p>";
echo "<p>You are now booked on the $tourlist</p>";
echo "<p>Species: $species</p>";
echo "<p>Age: $age</p>";
echo "<p>Meal Preference: $food</p>";
echo "<p>Number of travellers: $travellers</p>";
?>
</body>
</html>