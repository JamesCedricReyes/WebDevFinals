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

        <title>Byte & Brew — Manage Menu</title>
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
                        <li class="nav-item"><a class="nav-link" href="#"><button class="btn btn-dark">Manage Menu</button></a></li>
                        <li class="nav-item"><a class="nav-link" href="user.php"><button class="btn btn-dark">Manage Users</button></a></li>
                        <li class="nav-item"><a class="nav-link active" href="report.php"><button class="btn btn-dark">View Reports</button></a></li>
                    </ul>
                    <span class="navbar-text"><a href="home.html"><button class="btn btn-dark">Log Out</button></a></span>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row g-3">
                <div class="col-7 my-window m-4">
                    <form id="removemenu" name="removemenu" action="removemenu.php" method="POST" enctype="multipart/form-data">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1>Current Menu</h1>
                            <button class="btn btn-dark" type="submit">Delete Selected</button>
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
                                                <input value="'. $row["PRODUCT_NO"] .'" name="delete[]" class="form-check-input" type="checkbox" id="checkbox'. $row["PRODUCT_NO"] .'" aria-label="...">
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
                                                <input value="'. $row["PRODUCT_NO"] .'" name="delete[]" class="form-check-input" type="checkbox" id="checkbox'. $row["PRODUCT_NO"] .'" aria-label="...">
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
                                                <input value="'. $row["PRODUCT_NO"] .'" name="delete[]" class="form-check-input" type="checkbox" id="checkbox'. $row["PRODUCT_NO"] .'" aria-label="...">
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
                                                <input value="'. $row["PRODUCT_NO"] .'" name="delete[]" class="form-check-input" type="checkbox" id="checkbox'. $row["PRODUCT_NO"] .'" aria-label="...">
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
                                                <input value="'. $row["PRODUCT_NO"] .'" name="delete[]" class="form-check-input" type="checkbox" id="checkbox'. $row["PRODUCT_NO"] .'" aria-label="...">
                                            </div>
                                        </div>';
                                    }
                                ?>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-4 my-window m-4">
                    <form id="addmenu" name="addmenu" action="addmenu.php" method="POST" enctype="multipart/form-data">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1>Add to Menu</h1>
                            <button class="btn btn-dark" type="submit">Confirm</button>
                        </div>
                        <div class="container-fluid border rounded scroll-box p-4">
                            <table align="center">
                                <tr>
                                    <td><label> Name </label></td>
                                    <td><input class="form-control" type="text" id="addname" name="addname" required style="width: 245px;"></td>
                                </tr>
                                <tr>
                                    <td><label> Price </label></td>
                                    <td><input class="form-control" type="text" id="addprice" name="addprice" required style="width: 245px;"></td>
                                </tr>
                                <tr>
                                    <td><label> Image </label></td>
                                    <td><input class="form-control" type="file" id="addimg" name="addimg" accept=".jpg, .jpeg, .png, .gif" required required style="width: 245px;"></td>
                                </tr>
                                <tr>
                                    <td><label> Info </label></td>
                                    <td><textarea class="form-control" rows="5" placeholder="Tell us something about your product (max 280 char)" maxlength="280" id="addinfo" name="addinfo" style="width: 245px;"></textarea></td>
                                </tr>
                            </table>
                            <br>
                            <label> Category </label>
                            <br><br>
                            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                                <input type="radio" value="COFFEE" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" checked>
                                <label class="btn btn-outline-dark" for="btnradio1">Coffee Drink</label>

                                <input type="radio" value="NONCOFFEE" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
                                <label class="btn btn-outline-dark" for="btnradio2">Non-Coffee Drink</label>

                                <input type="radio" value="PASTRY" class="btn-check" name="btnradio" id="btnradio3" autocomplete="off">
                                <label class="btn btn-outline-dark" for="btnradio3">Pastries</label>

                                <input type="radio" value="MEAL" class="btn-check" name="btnradio" id="btnradio4" autocomplete="off">
                                <label class="btn btn-outline-dark" for="btnradio4">Meals</label>

                                <input type="radio" value="OTHER" class="btn-check" name="btnradio" id="btnradio5" autocomplete="off">
                                <label class="btn btn-outline-dark" for="btnradio5">Other</label>
                            </div>

                        </div>
                    </form>
                </div>
            </row>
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
.card{
    width: 250px; flex: 0 0 auto;
    background-color: #ddbea9;
}
</style>