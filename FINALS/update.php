<?php
$serverName = "DESKTOP-863B6PI\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "DLSU",
    "Uid" => "",
    "PWD" => ""
];
$conn = sqlsrv_connect($serverName, $connectionOptions);

$ids = $_POST['served'];

if (!empty($_POST['served'])) {
    $ids_list = implode(',', $ids);

    $sql = "UPDATE YOURORDER SET REMARK='SERVED' WHERE ORDER_ID IN ($ids_list)";
    $result = sqlsrv_query($conn, $sql);

    if ($result) {
        header("location:order.php");
    } else {
        die(print_r(sqlrv_errors(),true));
    }
} else {
    header("location:order.php");
}
?>