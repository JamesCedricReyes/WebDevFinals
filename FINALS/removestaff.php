<?php
$serverName="DESKTOP-863B6PI\SQLEXPRESS";
$connectionOptions=[
    "Database"=>"DLSU",
    "Uid"=>"",
    "PWD"=>""
];
$conn=sqlsrv_connect($serverName, $connectionOptions);

$ids=$_POST['delete'];

if(!empty($ids)){
    $ids_list = implode(',', $ids);

    $sql="DELETE FROM STAFF WHERE USER_NO IN ($ids_list)";
    $delete=sqlsrv_query($conn,$sql);

    if($delete){
        header("location:user.php");
    } else {
        die(print_r(sqlrv_errors(),true));
    }

} else{
    header("location:user.php");
}

?>