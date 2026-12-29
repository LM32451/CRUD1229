<?php
// 1.讀取資料庫->2.接收傳送直->3.新增到資料庫

//1.讀取資料庫
// require_once("db.php");
// include_once("db.php");
//severname
//username
//password
//$dbname

$server_name = "localhost";//servername
$user_name = "root";//username
$pass_word = "";//password
$db_name = "product_try";//dbname

$connect = new mysqli($server_name, $user_name, $pass_word, $db_name );


if(!$connect){
    die("連接失敗". mysqli_connect_error());
}
echo "連接成功"."<br>";

//2.接收傳送值 輸入在這個頁面
    $goods_name = $_POST['goods_name'];
    $price = $_POST['price'];
    $total = $_POST['total'];
    
    echo "商品名稱:" . $goods_name.'<br>';
    echo "商品價格:" . $price.'<br>';
    echo "商品庫存:" . $total;


//3.新增到資料庫

$sql = "INSERT INTO goods (`goods_name`, `price`, `total`)
VALUES ('$goods_name', '$price', '$total')";
echo $sql;
$connect->query($sql);


// if ($connect->query($sql) === TRUE) {
//   echo "新增資料成功";
//   }
header('location:index.php');

$connect->close();

?>