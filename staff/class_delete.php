<?php
	session_start();
	include"./assets/includes/_config.php";

	if(!isset($_SESSION["stfid"])){
		header("location:login.php");
	}
	
	$sql="delete from tbl_class where clsid='{$_GET["id"]}'";
	if($con->query($sql)){
        header("location:class_view.php");
	    flash("delete_cls","CLASS DELETED","danger");
    }else{
        flash("delete_cls","CLASS DELETED FAIL!","danger");
    }
?>