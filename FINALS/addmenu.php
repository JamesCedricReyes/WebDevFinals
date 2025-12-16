<?php
$serverName="DESKTOP-863B6PI\SQLEXPRESS";
$connectionOptions=[
    "Database"=>"DLSU",
    "Uid"=>"",
    "PWD"=>""
];
$conn=sqlsrv_connect($serverName, $connectionOptions);

$addname=$_POST['addname'];
$addprice=$_POST['addprice'];
$addinfo=$_POST['addinfo'];
$addcategory = $_POST['btnradio'];

$destination="uploads/";
$filename=basename($_FILES["addimg"]["name"]);
$targetfilepath=$destination.$filename;
$allowtypes=array('jpg','png','jpeg','gif');
$filetype=pathinfo($targetfilepath, PATHINFO_EXTENSION);

if (in_array(strtolower($filetype),$allowtypes)){
    $finalfolder=move_uploaded_file($_FILES["addimg"]["tmp_name"], $targetfilepath);
    if($finalfolder){
        $sql="INSERT INTO MENU (PRODUCT_NAME, PRICE, CATEGORY, INFO, FILENAME, FILEPATH) VALUES ('$addname', '$addprice', '$addcategory', '$addinfo', '$filename', '$targetfilepath')";
        $upload=sqlsrv_query($conn,$sql);
        
        if($upload){
            header("location:menu.php");
        } else {
            die(print_r(sqlrv_errors(),true));
        }
    }
}

?>