<?php

$peopleOne = ['Danial', 'John', 'Doe'];

//echo $peopleOne[1];

$peopleTwo = array('Kyle', 'Joe',);

//echo $peopleTwo[1];

$ages = ['20', '30', '40', '50'];
//print_r($ages); //readable format
$ages[1] = 25;
//print_r($ages);
$ages[] = 60;
//print_r($ages);

array_push($ages, 70);
//print_r($ages);

//echo count($ages); //count the number of elements in the array

$peopleThree = array_merge($peopleOne, $peopleTwo);
//print_r($peopleThree);

$hackersOne = ['Vincent' => 'John', 'Don' => 'Doe'];
//echo $hackersOne['Vincent'];

$hackersTwo = array('bowser' => 'Kyle', 'Dino' => 'Joe');
//print_r($hackerTwo);

$hackersTwo['Dima'] = 'William';
//print_r($hackersTwo);

$hackersThree = array_merge($hackersOne, $hackersTwo);
print_r($hackersThree);

?>
<!DOCTYPE html>
<html>

<head>
    <title>PHP Tutorials</title>
</head>

<body>


</body>

</html>