<?php
//1.讀取資料庫
    require_once("db.php");
    // include_once("db.php");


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