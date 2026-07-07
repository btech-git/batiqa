<?php
include("dbConnector.php");
$connector = new DbConnector();

$email = trim(strtolower($_POST['email']));
$email = mysql_real_escape_string($email);

$query = "SELECT email FROM `tblbk_users` WHERE email = '$email' LIMIT 1";
$result = $connector->query($query);
$num = mysql_num_rows($result);

echo $num;
mysql_close();
