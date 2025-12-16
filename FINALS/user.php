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
                        <li class="nav-item"><a class="nav-link" href="menu.php"><button class="btn btn-dark">Manage Menu</button></a></li>
                        <li class="nav-item"><a class="nav-link" href="#"><button class="btn btn-dark">Manage Users</button></a></li>
                        <li class="nav-item"><a class="nav-link active" href="report.php"><button class="btn btn-dark">View Reports</button></a></li>
                    </ul>
                    <span class="navbar-text"><a href="home.html"><button class="btn btn-dark">Log Out</button></a></span>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row g-3">
                <div class="col-7 my-window m-4">
                    <form id="removestaff" name="removestaff" action="removestaff.php" method="POST" enctype="multipart/form-data">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1>Current Staff</h1>
                            <button class="btn btn-dark" type="submit">Delete Selected</button>
                        </div>
                        <div class="container-fluid border rounded scroll-box p-4">
                            <div class="row">
                                <div class="col">
                                    <label>Admin</label>
                                    <div class="col side-scroll" align="center">
                                        <?php
                                            $sql = "SELECT USER_NO, USERNAME FROM STAFF WHERE POSITION='ADMIN'";
                                            $result = sqlsrv_query($conn, $sql);

                                            while ($row = sqlsrv_fetch_array($result)) {
                                                echo '
                                                <div class="card mb-2">
                                                    <div class="card-body p-2 d-flex justify-content-between align-items-center">
                                                        <h6 class="card-title mb-0">'. $row["USERNAME"] .'</h6>
                                                        <input value="'. $row["USER_NO"] .'" name="delete[]" class="form-check-input" type="checkbox" id="checkbox'. $row["USER_NO"] .'" aria-label="...">
                                                    </div>
                                                </div>';
                                            }
                                        ?>
                                    </div>
                                </div>

                                <div class="col">
                                    <label>Regular Staff</label>
                                    <div class="col side-scroll" align="center">
                                        <?php
                                            $sql = "SELECT USER_NO, USERNAME FROM STAFF WHERE POSITION='STAFF'";
                                            $result = sqlsrv_query($conn, $sql);

                                            while ($row = sqlsrv_fetch_array($result)) {
                                                echo '
                                                <div class="card mb-2">
                                                    <div class="card-body p-2 d-flex justify-content-between align-items-center">
                                                        <h6 class="card-title mb-0">'. $row["USERNAME"] .'</h6>
                                                        <input value="'. $row["USER_NO"] .'" name="delete[]" class="form-check-input" type="checkbox" id="checkbox'. $row["USER_NO"] .'" aria-label="...">
                                                    </div>
                                                </div>';
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-4 my-window m-4">
                    <form id="addstaff" name="addstaff" action="addstaff.php" method="POST" enctype="multipart/form-data">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1>Add to Staff</h1>
                            <button class="btn btn-dark" type="submit">Confirm</button>
                        </div>
                        <div class="container-fluid border rounded scroll-box p-4">
                            <table align="center">
                                <tr>
                                    <td><label style="font-size: 26px;"> Name </label></td>
                                    <td><input class="form-control" type="text" id="addname" name="addname" required style="width: 245px;"></td>
                                </tr>
                                <tr>
                                    <td><label style="font-size: 26px;"> Password </label></td>
                                    <td><input class="form-control" type="text" id="addpass" name="addpass" required style="width: 245px;"></td>
                                </tr>
                            </table>
                            <br><br>
                            <label style="font-size: 26px;"> Position </label>
                            <br>
                            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                                <input type="radio" value="ADMIN" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" checked>
                                <label class="btn btn-outline-dark" for="btnradio1">Admin</label>

                                <input type="radio" value="STAFF" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
                                <label class="btn btn-outline-dark" for="btnradio2">Staff</label>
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
    height: 385px;
    overflow-y: auto;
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
    padding-top:10px;
    padding-bottom:10px;
}
.card{
    width: 350px; flex: 0 0 auto;
    background-color: #ddbea9;
}
</style>