<?php
session_start();

if(isset($_GET['map'])){
	$q = $_GET['map'];
	if(!isset($_SESSION['page_location']) || isset($_SESSION['page_location'])){
		$_SESSION['page_location']=$q;
	}
}
?>