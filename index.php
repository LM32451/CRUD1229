<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/jquery@4.1.0/dist/jquery.min.js"></script>
   
</head>
<body>
    <form action="insert.php" method="post">

        商品名稱: <input type="text" name="goods_name"><br>
        商品價格: <input type="text" name="price"><br>
        商品庫存: <input type="text" name="total"><br>

        <input type="submit">
    </form>

    <!-- <form id="" class="" action="" method="post">
    <button id="check" class="">
    確認
    </button>

    </form> -->
    
    <p>hello world</p>

<!-- JQ -->
 <script>
    $("#check").click(function(){
        alert("connect OK");
    })

     $("p").click(function(){
        $(this).hide();
    })

 </script>



</body>
</html>