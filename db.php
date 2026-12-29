<?php

//severname
//username
//password
//dbname

$server_name = "localhost";//servername
$user_name = "root";//username
$pass_word = "";//password
$db_name = "product_try";//dbname

$connect = mysqli_connect($server_name, $user_name, $pass_word, $db_name );



if(!$connect){
    die("連接失敗". mysqli_connect_error());
}
echo "連接成功"."<br>";

?>