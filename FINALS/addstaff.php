<?php
$serverName="DESKTOP-863B6PI\SQLEXPRESS";
$connectionOptions=[
    "Database"=>"DLSU",
    "Uid"=>"",
    "PWD"=>""
];
$conn=sqlsrv_connect($serverName, $connectionOptions);

$addname=$_POST['addname'];
$addpass=$_POST['addpass'];
$addposition=$_POST['btnradio'];

$sql="INSERT INTO STAFF (USERNAME, PASS, POSITION) VALUES ('$addname', '$addpass', '$addposition')";
$upload=sqlsrv_query($conn,$sql);

if($upload){
    header("location:user.php");
} else {
    die(print_r(sqlrv_errors(),true));
}

?>