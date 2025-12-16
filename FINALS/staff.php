<?php
$serverName="DESKTOP-863B6PI\SQLEXPRESS";
$connectionOptions=[
    "Database"=>"DLSU",
    "Uid"=>"",
    "PWD"=>""
];
$conn=sqlsrv_connect($serverName, $connectionOptions);

$username=$_POST['username'];
$password=$_POST['password'];

$sql="SELECT PASS FROM STAFF WHERE (USERNAME='$username' AND POSITION='STAFF')";
$result=sqlsrv_query($conn,$sql);
$resultarray=sqlsrv_fetch_array($result);

if($resultarray){
    $usercheck=$resultarray['PASS'];
    if ($usercheck==$password) {

        header("location:order.php");

    } else {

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
                <div class="container">
                    <div class="row">
                        <div class="container" align="center">
                            <div class="col-8 border custom-radius p-5 mt-5" align="center" style="background-color: #cb997e;">
                                <h1 align="center">Log-in failed: Incorrect password.</h1>
                                <a class="btn btn-dark mt-4" href="home.html">Return</button></a>
                            </div>
                        </div>
                    </div>
                    <div class="row d-flex align-items-center">
                        <div class="col mt-4" align="center">
                            <img align="center" src="assets/Icon.png" style="width: 250px; height: 250px;">
                        </div>
                    </div>
                </div>
                

                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
            </body>
        </html>
        
        <?php
    }
} else {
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
            <div class="container">
                <div class="row">
                    <div class="container" align="center">
                        <div class="col-8 border custom-radius p-5 mt-5" align="center" style="background-color: #cb997e;">
                            <h1 align="center">Log-in failed: Invalid username.</h1>
                            <a class="btn btn-dark mt-4" href="home.html">Return</button></a>
                        </div>
                    </div>
                </div>
                <div class="row d-flex align-items-center">
                    <div class="col mt-4" align="center">
                        <img align="center" src="assets/Icon.png" style="width: 250px; height: 250px;">
                    </div>
                </div>
            </div>
            

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        </body>
    </html>
    
    <?php

}

?>

<style>
.btn-dark {
    background-color: #5f432c;
    color: #ffe8d6;
    width: 50%;
    font-family: 'Playfair Display', serif;
    padding: 12px 30px;
    font-size: 18px;
    border-radius: 10px;
}
.btn-outline-dark {
    background-color: #5f432c;
    color: #ffe8d6;
    padding: 12px 30px;
    font-size: 18px;
    border-radius: 10px;
    font-family: 'Playfair Display', serif;
}
.custom-radius{
    border-radius: 20px;
}
h1{
    color: #5f432c;
    font-family: 'Playfair Display', serif;
}
.my-nav{
   background-color: #cb997e;
  }
</style>