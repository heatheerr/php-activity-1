<?php

$About = "Information About Me";
$Name = "Allen Francis Popatco";
$Age = "18";
$School_ID = "24-SHS-QC100435";
$Address = "Imus, Cavite";
$School_Address = "960 Aurora Blvd, Quezon City";
$Course = "ICT";
$Section = "ICT 1";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head> 
<body>
    <h1> <?php print($About)?> </h1> 
    <h2>Name: <?php print($Name)?> </h2>
    <h2>Age: <?php print($Age)?> </h2>
    <h2>Address: <?php print($Address)?> </h2>
    <h2>School ID: <?php print($School_ID)?> </h2>
    <h2>School Address: <?php print($School_Address)?> </h2>
    <h2>Course: <?php print($Course)?> </h2>
    <h2>Section: <?php print($Section)?> </h2>
</body> 
</html>

