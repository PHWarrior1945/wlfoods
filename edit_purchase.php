<?php
include 'db_connect.php';
$qry = $conn->query("SELECT * FROM purchase where purchase_number = ".$_GET['num'])->fetch_array();
foreach($qry as $k => $v){
	$$k = $v;
}
include 'new_purchase.php';
?>