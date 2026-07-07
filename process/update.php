<?php
	include "connect.php";
	
	$query0 = "SELECT COUNT(*) FROM hotel";
	$query = "SELECT COUNT(*) FROM hotel WHERE HotelArea = 'Java'";
	$query2 = "SELECT COUNT(*) FROM hotel WHERE HotelArea = 'Bali'";
	$query3 = "SELECT COUNT(*) FROM hotel WHERE HotelArea = 'Sumatera'";
	$query4 = "SELECT COUNT(*) FROM hotel WHERE HotelArea = 'Kalimantan'";
	$query5 = "SELECT COUNT(*) FROM hotel WHERE HotelArea = 'Sulawesi'";
	$query6 = "SELECT COUNT(*) FROM hotel WHERE HotelArea = 'Papua'";
	
	$all = mysql_fetch_row(mysql_query($query0));
	$jawa = mysql_fetch_row(mysql_query($query));
	$bali = mysql_fetch_row(mysql_query($query2));
	$sum = mysql_fetch_row(mysql_query($query3));
	$kal = mysql_fetch_row(mysql_query($query4));
	$sul = mysql_fetch_row(mysql_query($query5));
	$papua = mysql_fetch_row(mysql_query($query6));
	
	$str ="[{";
	
	$str.="\"All\":\"".$all[0]."\", \"Java\":\"".$jawa[0]."\", \"Bali\":\"".$bali[0]."\", \"Sumatera\":\"".$sum[0]."\", \"Kalimantan\":\"".$kal[0]."\", \"Sulawesi\":\"".$sul[0]."\", \"Papua\":\"".$papua[0]."\"";
	$str.="}]";
	echo $str;
?>