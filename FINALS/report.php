<?php
$serverName = "DESKTOP-863B6PI\SQLEXPRESS";
$connectionOptions = [
    "Database" => "DLSU",
    "Uid" => "",
    "PWD" => ""
];
$conn = sqlsrv_connect($serverName, $connectionOptions);

$dateFilter = $_GET['date'] ?? '';
$periodFilter = $_GET['period'] ?? 'daily';
$productFilter = $_GET['product'] ?? '';

$sql = "SELECT o.ORDER_ID, o.ORDER_TIME, i.PRODUCT_NAME, i.QUANTITY, i.PRICE, (i.QUANTITY*i.PRICE) AS SUBTOTAL FROM YOURORDER AS o INNER JOIN ORDERITEM AS i ON o.ORDER_ID = i.ORDER_ID WHERE 1=1";

if (!empty($dateFilter)) {

    if ($periodFilter == 'daily') {
        $sql .= " AND CAST(o.ORDER_TIME AS DATE) = '$dateFilter'";
    }

    elseif ($periodFilter == 'weekly') {
        $sql .= " AND o.ORDER_TIME >= DATEADD(DAY, -6, '$dateFilter')
                  AND o.ORDER_TIME < DATEADD(DAY, 1, '$dateFilter')";
    }

    elseif ($periodFilter == 'monthly') {
        $sql .= " AND YEAR(o.ORDER_TIME) = YEAR('$dateFilter')
                  AND MONTH(o.ORDER_TIME) = MONTH('$dateFilter')";
    }
}

if (!empty($productFilter)) {
    $sql = $sql." AND i.PRODUCT_NAME='$productFilter'";
}

$sql = $sql." ORDER BY o.ORDER_TIME DESC";
$result = sqlsrv_query($conn, $sql);

$orders = [];
if ($result) {
    while ($row = sqlsrv_fetch_array($result)) {
        $orderID = $row['ORDER_ID'];
        if (!isset($orders[$orderID])) {
            $orders[$orderID] = [
                'ORDER_ID' => $orderID,
                'ORDER_TIME' => $row['ORDER_TIME'],
                'items' => []
            ];
        }
        $orders[$orderID]['items'][] = $row;
    }
}

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

        <title>Byte & Brew — View Reports</title>
    </head>
    <body style="background-image: url('assets/Coffee Bean.jpg');background-size: cover; background-repeat: no-repeat; background-position: center;">

        <nav class="navbar my-nav navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand">
                    <img src="assets/Icon.png" width="60" height="60">
                    <img src="assets/Title Light.png" height="60">
                </a>
                <div class="collapse navbar-collapse" id="navbarText">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="menu.php"><button class="btn btn-dark">Manage Menu</button></a></li>
                        <li class="nav-item"><a class="nav-link" href="user.php"><button class="btn btn-dark">Manage Users</button></a></li>
                        <li class="nav-item"><a class="nav-link active" href="#"><button class="btn btn-dark">View Reports</button></a></li>
                    </ul>
                    <span class="navbar-text"><a href="home.html"><button class="btn btn-dark">Log Out</button></a></span>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row g-3">
                
                <div class="col-7 my-window m-4">
                    <h1>Sales Report</h1>
                    <div class="container-fluid border rounded scroll-box p-4">
                        <?php
                        $grandTotal = 0;

                        if (!$orders) {
                            echo "<p>No orders found for these filters.</p>";
                        }

                        foreach ($orders as $order) {
                            $total = 0;
                            
                            foreach ($order['items'] as $item) {
                                $total += $item['SUBTOTAL'];
                            }
                            $grandTotal += $total;
                            ?>
                            
                            <div class="card mb-3">
                                <div class="card-header">
                                    <strong>Order #<?php echo $order['ORDER_ID']; ?></strong> / <?php echo $order['ORDER_TIME']->format('Y-m-d H:i'); ?>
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
                                            <?php foreach($order['items'] as $item) { ?>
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
                            </div>

                        <?php
                        }

                        if ($grandTotal > 0) { ?>
                            <div class="alert alert-secondary">
                                <strong>Grand Total: ₱<?php echo number_format($grandTotal, 2); ?></strong>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="col-4 my-window m-4">
                    <form method="GET">
                        <h1>Set Filters</h1>
                        <div class="container-fluid border rounded scroll-box p-4">
                            <div class="mb-3">
                                <label for="date">Date</label>
                                <input type="date" id="date" name="date" class="form-control" value="<?php echo $dateFilter; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="product">Product (optional)</label>
                                <input type="text" id="product" name="product" class="form-control" value="<?php echo $productFilter; ?>" placeholder="e.g., Espresso">
                            </div>
                            <div class="mb-3">
                                <label for="period">Period</label>
                                <select id="period" name="period" class="form-control">
                                    <option value="daily" <?php if($periodFilter=='daily') echo 'selected'; ?>>Daily</option>
                                    <option value="weekly" <?php if($periodFilter=='weekly') echo 'selected'; ?>>Weekly</option>
                                    <option value="monthly" <?php if($periodFilter=='monthly') echo 'selected'; ?>>Monthly</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-dark">Apply</button>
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
.my-nav { 
    background-color: #7a5239; 
}
.my-window{ 
    height:550px; 
    background-color:#ddbea9; 
    border:5px solid #5f432c; 
    border-radius:20px; 
}
.scroll-box{ 
    height:460px;
    overflow-y:auto; 
    background-color:#ffe8d6; 
    border:20px solid #5f432c; 
    border-radius:20px; 
}
.card-header { 
    background-color: #5f432c;
    color: #ffe8d6; 
}
h1{ 
    color:#5f432c;
    font-family:'Playfair Display', serif; 
    font-size:26px; 
    margin:20px; 
}
p{ 
    color:#5f432c;
    font-family:'Playfair Display', serif; 
}
</style>