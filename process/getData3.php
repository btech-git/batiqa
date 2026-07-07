<?php
session_start();
$task = '';
	include "connect.php";
  
	$q = $_GET['q'];
	$sorting = $_GET['sort'];
	$query = "SELECT * FROM tblbk_hotel hotel LEFT JOIN tblbk_hotel_image img ON hotel.id = img.hotel_id WHERE img.is_primary_image = 1";
	
	if($q==1)	{		
	if($sorting!="default"){
		$query.=" ORDER BY hotel.".$sorting." ASC";
	}
	$result = mysql_query($query);
	$nbrows = mysql_num_rows($result);	
	
	if($nbrows>0){
		while($rec = mysql_fetch_array($result)){
            $arr[] = $rec;
		}		
		$jsonresult = json_encode($arr);
		echo $jsonresult;
		}
		$_SESSION['page_location']="location";
	}	
	else {
		$task = $q;
		if($task=="cb0"){
			//$query = "SELECT * FROM tblbk_hotel";
			$_SESSION['page_location']="location";
		}
		else if($task=="cb1"){
			$query.=" AND hotel.area_eng='Java'";
			$_SESSION['page_location']="java";
		}
		else if($task=="cb2"){
			$query.=" AND hotel.area_eng='Sumatera'";
			$_SESSION['page_location']="sumatera";
		}
		else if($task=="cb3"){
			$query.=" AND hotel.area_eng='Sumatera'";
			$_SESSION['page_location']="sumatera";
		}
		else if($task=="cb4"){
			$query.=" AND hotel.area_eng='Kalimantan'";
			$_SESSION['page_location']="kalimantan";
		}
		else if($task=="cb5"){
			$query.=" AND hotel.area_eng='Sulawesi'";
			$_SESSION['page_location']="sulawesi";
		}
		else if($task=="cb6"){
			$query.=" AND hotel.area_eng='Papua'";
			$_SESSION['page_location']="papua";
		}
		else {
			$query.=" AND hotel.name LIKE '%".$task."%'";
			$_SESSION['page_location']="location";
		}

		if($sorting!="default"){
			$query.=" ORDER BY hotel.".$sorting." ASC";
		}
		$result = mysql_query($query);
		$nbrows = mysql_num_rows($result);	
		$n=0;

		if($nbrows>0){
			while($rec = mysql_fetch_array($result)){
					$arr[] = $rec;
					$n++;					
			}				
			$jsonresult = json_encode($arr);
			echo $jsonresult;
		}else
			echo "null";
			
	}

?>