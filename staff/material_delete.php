<?php
	session_start();
	include "./assets/includes/_config.php";
	$sql="delete from tbl_material where mtlid='{$_GET["id"]}'";
	$con->query($sql);
	header("location:material_view.php");
	flash("delete_mtl","MATERIAL DELETED","danger");
?>