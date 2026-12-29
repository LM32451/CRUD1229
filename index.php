<?php
$server_name = "localhost";//servername
$user_name = "root";//username
$pass_word = "";//password
$db_name = "product_try";//dbname
$connect = new mysqli($server_name, $user_name, $pass_word, $db_name);

$sql = "SELECT `id`, `goods_name`, `price`, `total` FROM goods";
$result = $connect->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/jquery@4.1.0/dist/jquery.min.js"></script>
   
</head>
<body>
            <!-- ****1.傳送資料**** -->
    <form action="insert.php" method="post">

        商品名稱: <input type="text" name="goods_name"><br>
        商品價格: <input type="text" name="price"><br>
        商品庫存: <input type="text" name="total"><br>

        <input type="submit">
    </form>
            <!-- 2.印出資料庫的list表單 -->
    <?php
     if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "id: " . $row["id"]. 
            " - 商品名稱: " . $row["goods_name"]. 
            " - 價格:" . $row["price"].
            " - 庫存" .$row["total"]."<br>";
        }
    } 
    $connect->close();
     ?>



<!-- JQ -->
 <script>
    $("#check").click(function(){
        alert("connect OK");
    });
 </script>



</body>
</html>