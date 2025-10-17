<?php
// Retrieve data from the form using POST method
$name = $_POST['Fname'];
$age = $_POST['Age'];
$gender = $_POST['Gender'];
$quote = $_POST['Quote'];

// Display the retrieved data
echo "You are $name, $age years-old, $gender.</br>";
echo "Your motto in life is: $quote";
?>