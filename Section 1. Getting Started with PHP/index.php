<?php
$title = "Hello World";
$message = "Welcome to PHP programming!";
$description = "This is a simple PHP script to demonstrate basic syntax and structure.";
$keywords = "PHP, programming, tutorial, beginner";
$author = "Moniruzzaman";

$value = null;

unset($value);;
$value = "This is a value that can be set or unset dynamically.";

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="<?= $title ?>">
    <meta name="description" content="<?= $description ?>">
    <meta name="keywords" content="<?= $keywords ?>">
    <meta name="author" content="<?= $author ?>">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <title><?= $title ?></title>
</head>

<body>
    <h1><?= $title ?></h1>
    <p><?= $message ?></p>
    <p><?= $description ?></p>

    <p><?= $value ?></p>
</body>

</html>