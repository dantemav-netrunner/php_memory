<?php

//multi-dimensional array
$blogs = [
    ['title' => 'daniel party', 'author' => 'dune', 'content' => 'doom', 'likes' => 30],
    ['title' => 'daniel room', 'author' => 'dante', 'content' => 'dunkirk', 'likes' => 25],
    ['title' => 'daniel house', 'author' => 'dweller', 'content' => 'dysfunction', 'likes' => 50]
];

//print_r($blogs[1][1]);
//echo $blogs[2]['author'];

$blogs[]   = ['title' => 'daniel home', 'author' => 'dune', 'content' => 'doom', 'likes' => 100];

$popped  = array_pop($blogs);
print_r($popped);



?>
<!DOCTYPE html>
<html>

<head>
    <title>PHP Tutorials</title>
</head>

<body>


</body>

</html>