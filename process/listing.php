<?php
	include "connect.php";
		
	$query = "SELECT * FROM openbooking2";
	$result = mysql_query($query);
	$nbrows = mysql_num_rows($result);	
	if($nbrows>0){
		while($rec = mysql_fetch_array($result)){
            $arr[] = $rec;
		}
		$jsonresult = json_encode($arr);
		echo $jsonresult;
		}
	

?>