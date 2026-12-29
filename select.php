<?php
require_once('db.php');

$sql = "SELECT id, firstname, lastname FROM MyGuests";
// Execute the SQL query
$result = $connect->query($sql);

?>