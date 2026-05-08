<?php
	session_start();
	include"./assets/includes/_config.php";
	$sql="delete from tbl_assignment where asgid='{$_GET["id"]}'";
	$con->query($sql);
	header("location:view_assignment.php");
	flash("delete_asg","ASSIGNMENT RECORD DELETED","danger");
?>