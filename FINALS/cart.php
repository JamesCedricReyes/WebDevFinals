<?php

$serverName="DESKTOP-863B6PI\SQLEXPRESS";
$connectionOptions=[
    "Database"=>"DLSU",
    "Uid"=>"",
    "PWD"=>""
];
$conn=sqlsrv_connect($serverName, $connectionOptions);

$cart=$_POST['cart'];

?>
    
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

        <title>Byte & Brew — Order Summary</title>
    </head>
    <body style="background-color: #ffe8d6;">

        <div class="container-fluid">
            <div class="row g-3 m-4">
                <div class="col my-window m-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1>Order Summary</h1>
                    </div>
                    <table class="table table-bordered" style="background:#ffe8d6;">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-end">Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Sub-total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $finalTotal = 0;

                            foreach ($cart as $product_no => $qty) {
                                if ($qty > 0) {

                                    $sql = "SELECT PRODUCT_NAME, PRICE FROM MENU WHERE PRODUCT_NO = $product_no";
                                    $result = sqlsrv_query($conn, $sql);
                                    $row = sqlsrv_fetch_array($result);

                                    if ($row) {
                                        $lineTotal = $row["PRICE"] * $qty;
                                        $finalTotal += $lineTotal;

                                        echo '
                                        <tr>
                                            <td>'.$row['PRODUCT_NAME'].'</td>
                                            <td class="text-end">₱'.$row['PRICE'].'</td>
                                            <td class="text-center">'.$qty.'</td>
                                            <td class="text-end">₱'.$lineTotal.'</td>
                                        </tr>';
                                    }
                                }
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th class="text-end">₱<?php echo $finalTotal; ?></th>
                            </tr>
                        </tfoot>
                    </table>
                    <div class="d-flex m-4">
                        <a class="btn btn-secondary me-3" href="order.php">Cancel</button></a>

                        <form id="submitorder" name="submitorder" action="submitorder.php" method="POST" enctype="multipart/form-data">
                            
                            <?php
                                foreach ($cart as $productNo => $qty) {
                                    echo '<input type="hidden" name="cart['.$productNo.']" value="'.$qty.'">';
                                }
                            ?>
                            
                            <button class="btn btn-dark" type="submit">Confirm Order</button>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
        

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    </body>
</html>

<style>
.btn-dark {
    background-color: #5f432c;
    color: #ffe8d6;
    font-family: 'Playfair Display', serif;
    padding: 12px 30px;
    font-size: 18px;
    border-radius: 10px;
}
.btn-secondary {
    color: #ffe8d6;
    font-family: 'Playfair Display', serif;
    padding: 12px 30px;
    font-size: 18px;
    border-radius: 10px;
}
.btn-outline-dark {
    color: #5f432c;
    border-color: #5f432c;
    border-radius: 10px;
    font-family: 'Playfair Display', serif;
}
.btn-outline-dark:hover {
    background-color: #5f432c;
}
.custom-radius{
    border-radius: 20px;
}
h1{
    color: #5f432c;
    font-family: 'Playfair Display', serif;
    margin:20px;
}
h6{
    color: #5f432c;
    font-family: 'Playfair Display', serif;
}
p{
    color: #5f432c;
    font-family: 'Playfair Display', serif;
}
.my-nav{
   background-color: #7a5239;
}
.scroll-box {
    height: 460px;
    overflow-y: auto;
    background-color: #ffe8d6;
    border: 20px solid #5f432c;
    border-radius: 20px;
}
.side-scroll {
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    gap: 0.5rem;
    padding: 0.5rem;
    background-color: #ffe8d6;
    border: 2px solid #5f432c;
    border-radius: 10px;

}
.my-window{
    background-color: #ddbea9; 
    border: 5px solid #5f432c; 
    border-radius: 20px;
}
label{
    color: #5f432c;
    font-family: 'Playfair Display', serif;
    font-weight: bold;
}
td{
    padding-right:5px;
}
.card{
    width: 250px; flex: 0 0 auto;
    background-color: #ddbea9;
}
</style>