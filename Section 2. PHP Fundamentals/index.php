<?php

declare(strict_types=1);


// Define constants with define() ;
define('TITLE', 'PHP Fundamentals');
define('DESCRIPTION', 'Learn the basics of PHP, a popular server-side scripting language used for');
define('KEYWORDS', 'PHP, fundamentals, server-side scripting, web development');
define('AUTHOR', 'Moniruzzaman');


echo constant('TITLE');
echo "<br/>";
echo DESCRIPTION;
echo "<br/>";
echo KEYWORDS;
echo "<br/>";
echo AUTHOR;

echo "<br/>";
const VERSION = '1.0.0';
echo VERSION;
echo "<br/>";


// Define a constant using the const keyword;
const NAME = "Moniruzzaman";
echo NAME;
echo "<br/>";

// pre-define constant;

echo dirname(__DIR__);
echo "<br/>";
var_dump(NAME);

echo "<br/>";


// declare some variables;
$age = 31;
echo $age;
echo "<br/>";

$name = 'Moniruzzaman';
echo $name;
echo "<br/>";


$language = 'PHP';
echo $language;
echo "<br/>";
