<?php
$serverName="DESKTOP-863B6PI\SQLEXPRESS";
$connectionOptions=[
    "Database"=>"DLSU",
    "Uid"=>"",
    "PWD"=>""
];
$conn=sqlsrv_connect($serverName, $connectionOptions);



?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

        <title>Byte & Brew — Showing Orders</title>
    </head>
    <body style="background-image: url('assets/Coffee Bean.jpg');background-size: cover; background-repeat: no-repeat; background-position: center;">

        <nav class="navbar my-nav">
            <div class="container-fluid">
                <a class="navbar-brand">
                    <img src="assets/Icon.png" alt="" width="60" height="60" class="d-inline-block align-text-top">
                    <img src="assets/Title Light.png" alt="" height="60" class="d-inline-block align-text-top">
                </a>
                <a href="home.html">
                    <button class="btn btn-dark" type="submit">Log Out</button>
                </a>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row g-3">
                <div class="col-7 my-window m-4">
                    <form id="cart" name="cart" action="cart.php" method="POST" enctype="multipart/form-data">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1>Add an Order</h1>
                            <button class="btn btn-dark" type="submit">Confirm</button>
                        </div>
                        <div class="container-fluid border rounded scroll-box p-4">
                            <label>Coffee Drinks</label>
                            <div class="row side-scroll">
                                <?php
                                    $sql = "SELECT PRODUCT_NO, PRODUCT_NAME, PRICE, INFO, FILEPATH FROM MENU WHERE CATEGORY='COFFEE'";
                                    $result = sqlsrv_query($conn, $sql);

                                    while ($row = sqlsrv_fetch_array($result)) {

                                        echo '
                                        <div class="card me-2">
                                            <img src="'. $row["FILEPATH"] .'" class="card-img-top" alt="" style="height:120px; object-fit:cover;">
                                            <div class="card-body p-2">
                                                <h6 class="card-title mb-1">'. $row["PRODUCT_NAME"] .'</h6>
                                                <p class="card-text mb-1">₱'. $row["PRICE"] .'</p>
                                                <p class="card-text mb-1 small">'. $row["INFO"] .'</p>
                                            </div>
                                            <div class="card-footer">
                                                <label for="qty'. $row["PRODUCT_NO"] .'">Quantity:</label>
                                                <input type="number" name="cart['. $row["PRODUCT_NO"] .']" min="0" value="0" class="form-control" style="width: 80px;">
                                            </div>
                                        </div>';
                                    }
                                ?>
                            </div>
                            <label>Non-Coffee Drinks</label>
                            <div class="row side-scroll">
                                <?php
                                    $sql = "SELECT PRODUCT_NO, PRODUCT_NAME, PRICE, INFO, FILEPATH FROM MENU WHERE CATEGORY='NONCOFFEE'";
                                    $result = sqlsrv_query($conn, $sql);

                                    while ($row = sqlsrv_fetch_array($result)) {

                                        echo '
                                        <div class="card me-2">
                                            <img src="'. $row["FILEPATH"] .'" class="card-img-top" alt="" style="height:120px; object-fit:cover;">
                                            <div class="card-body p-2">
                                                <h6 class="card-title mb-1">'. $row["PRODUCT_NAME"] .'</h6>
                                                <p class="card-text mb-1">₱'. $row["PRICE"] .'</p>
                                                <p class="card-text mb-1 small">'. $row["INFO"] .'</p>
                                            </div>
                                            <div class="card-footer">
                                                <label for="qty'. $row["PRODUCT_NO"] .'">Quantity:</label>
                                                <input type="number" name="cart['. $row["PRODUCT_NO"] .']" min="0" value="0" class="form-control" style="width: 80px;">
                                            </div>
                                        </div>';
                                    }
                                ?>
                            </div>
                            <label>Pastries</label>
                            <div class="row side-scroll">
                                <?php
                                    $sql = "SELECT PRODUCT_NO, PRODUCT_NAME, PRICE, INFO, FILEPATH FROM MENU WHERE CATEGORY='PASTRY'";
                                    $result = sqlsrv_query($conn, $sql);

                                    while ($row = sqlsrv_fetch_array($result)) {

                                        echo '
                                        <div class="card me-2">
                                            <img src="'. $row["FILEPATH"] .'" class="card-img-top" alt="" style="height:120px; object-fit:cover;">
                                            <div class="card-body p-2">
                                                <h6 class="card-title mb-1">'. $row["PRODUCT_NAME"] .'</h6>
                                                <p class="card-text mb-1">₱'. $row["PRICE"] .'</p>
                                                <p class="card-text mb-1 small">'. $row["INFO"] .'</p>
                                            </div>
                                            <div class="card-footer">
                                                <label for="qty'. $row["PRODUCT_NO"] .'">Quantity:</label>
                                                <input type="number" name="cart['. $row["PRODUCT_NO"] .']" min="0" value="0" class="form-control" style="width: 80px;">
                                            </div>
                                        </div>';
                                    }
                                ?>
                            </div>
                            <label>Meals</label>
                            <div class="row side-scroll">
                                <?php
                                    $sql = "SELECT PRODUCT_NO, PRODUCT_NAME, PRICE, INFO, FILEPATH FROM MENU WHERE CATEGORY='MEAL'";
                                    $result = sqlsrv_query($conn, $sql);

                                    while ($row = sqlsrv_fetch_array($result)) {

                                        echo '
                                        <div class="card me-2">
                                            <img src="'. $row["FILEPATH"] .'" class="card-img-top" alt="" style="height:120px; object-fit:cover;">
                                            <div class="card-body p-2">
                                                <h6 class="card-title mb-1">'. $row["PRODUCT_NAME"] .'</h6>
                                                <p class="card-text mb-1">₱'. $row["PRICE"] .'</p>
                                                <p class="card-text mb-1 small">'. $row["INFO"] .'</p>
                                            </div>
                                            <div class="card-footer">
                                                <label for="qty'. $row["PRODUCT_NO"] .'">Quantity:</label>
                                                <input type="number" name="cart['. $row["PRODUCT_NO"] .']" min="0" value="0" class="form-control" style="width: 80px;">
                                            </div>
                                        </div>';
                                    }
                                ?>
                            </div>
                            <label>Others</label>
                            <div class="row side-scroll">
                                <?php
                                    $sql = "SELECT PRODUCT_NO, PRODUCT_NAME, PRICE, INFO, FILEPATH FROM MENU WHERE CATEGORY='OTHER'";
                                    $result = sqlsrv_query($conn, $sql);

                                    while ($row = sqlsrv_fetch_array($result)) {

                                        echo '
                                        <div class="card me-2">
                                            <img src="'. $row["FILEPATH"] .'" class="card-img-top" alt="" style="height:120px; object-fit:cover;">
                                            <div class="card-body p-2">
                                                <h6 class="card-title mb-1">'. $row["PRODUCT_NAME"] .'</h6>
                                                <p class="card-text mb-1">₱'. $row["PRICE"] .'</p>
                                                <p class="card-text mb-1 small">'. $row["INFO"] .'</p>
                                            </div>
                                            <div class="card-footer">
                                                <label for="qty'. $row["PRODUCT_NO"] .'">Quantity:</label>
                                                <input type="number" name="cart['. $row["PRODUCT_NO"] .']" min="0" value="0" class="form-control" style="width: 80px;">
                                            </div>
                                        </div>';
                                    }
                                ?>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-4 my-window m-4">
                    <form id="update" name="update" action="update.php" method="POST" enctype="multipart/form-data">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1>Pending Orders</h1>
                            <button class="btn btn-dark" type="submit">Mark as Served</button>
                        </div>
                        <div class="container-fluid border rounded scroll-box p-4">
                            
                            <div class="col" align="center" style="height: 385px; overflow-y: auto; gap: 0.5rem; padding: 0.5rem; background-color: #ffe8d6;">
                                <?php
                                    $sql = "SELECT o.ORDER_ID, o.ORDER_TIME, o.REMARK, i.PRODUCT_NAME, i.PRICE, i.QUANTITY FROM YOURORDER AS o LEFT JOIN ORDERITEM AS i ON o.ORDER_ID = i.ORDER_ID WHERE o.REMARK='PENDING' ORDER BY o.ORDER_TIME ASC, o.ORDER_ID ASC";
                                    $result = sqlsrv_query($conn, $sql);
                                    
                                    if (!$result) {
                                        echo "<p>Error fetching orders: " . print_r(sqlsrv_errors(), true) . "</p>";
                                    }
                                    $orders = [];

                                    while ($row = sqlsrv_fetch_array($result)) {
                                        $orderID = $row['ORDER_ID'];

                                        if (!isset($orders[$orderID])) {
                                            $orders[$orderID] = [
                                                'ORDER_ID' => $row['ORDER_ID'],
                                                'ORDER_TIME' => $row['ORDER_TIME'],
                                                'REMARK' => $row['REMARK'],
                                                'items' => []
                                            ];
                                        }

                                        if ($row['PRODUCT_NAME']) {
                                            $orders[$orderID]['items'][] = [
                                                'PRODUCT_NAME' => $row['PRODUCT_NAME'],
                                                'PRICE' => $row['PRICE'],
                                                'QUANTITY' => $row['QUANTITY'],
                                                'SUBTOTAL' => $row['PRICE'] * $row['QUANTITY']
                                            ];
                                        }
                                    }

                                    foreach ($orders as $order) {
                                        $total = 0;
                                        foreach ($order['items'] as $item) {
                                            $total += $item['SUBTOTAL'];
                                        }
                                        ?>

                                        <div class="card order-card mb-3">
                                            <div class="card-header">
                                                <label><strong>Order #<?php echo $order['ORDER_ID']; ?></strong> / <?php echo $order['ORDER_TIME']->format('Y-m-d H:i'); ?></label>
                                            </div>
                                            <div class="card-body p-2">
                                                <table class="table table-sm mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Item</th>
                                                            <th class="text-end">Price</th>
                                                            <th class="text-center">Qty</th>
                                                            <th class="text-end">Subtotal</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($order['items'] as $item){ ?>
                                                            <tr>
                                                                <td><?php echo $item['PRODUCT_NAME']; ?></td>
                                                                <td class="text-end">₱<?php echo number_format($item['PRICE'], 2); ?></td>
                                                                <td class="text-center"><?php echo $item['QUANTITY']; ?></td>
                                                                <td class="text-end">₱<?php echo number_format($item['SUBTOTAL'], 2); ?></td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th colspan="3" class="text-end">Total</th>
                                                            <th class="text-end">₱<?php echo number_format($total, 2); ?></th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <div class="card-footer text-end">
                                                <input class="form-check-input" type="checkbox" name="served[]" value="<?php echo $order['ORDER_ID']; ?>"> <label>Mark as Served</label>
                                            </div>
                                        </div>

                                    <?php
                                    }
                                    ?>
                            </div>
                            
                        </div>
                    </form>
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
    font-size: 26px;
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
    height: 550px; 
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
tr{
    color: #5f432c;
    font-family: 'Playfair Display', serif;
}
.card{
    width: 250px; flex: 0 0 auto;
    background-color: #ddbea9;
}
.order-card{
    width: auto;
}
</style>