<?php

//loops

$hackers = ["Danial", "Hacker", "Programmer"];
//for ($i = 0; $i < count($hackers); $i++) {
//    echo $hackers[$i] . "<br>";
//}

//foreach ($hackers as $hacker){
//    ech $hacker . "<br>";
//}

$products = [
    ["name" => "Laptop", "price" => 1000],
    ["name" => "Mobile", "price" => 500],
    ["name" => "Tablet", "price" => 300]
];

$i  = 0;

while ($i < count($hackers)) {
    echo $products[$i]["name"];
    echo '<br>';
    $i++;
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>PHP Tutorials</title>
</head>

<body>
    <h1>Products</h1>
    <ul>
        <?php foreach ($products as $product): ?>
            <h3><?php echo $product['name']; ?></h3>
            <p><?php echo $product['price']; ?></p>

        <?php endforeach; ?>
    </ul>

</body>

</html>