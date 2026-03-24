<?php
require 'C:/Users/Krishna/vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->testdb->testcollection;

echo "MongoDB connection successful!";

?>
