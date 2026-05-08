<?php
	session_start();
	include"./assets/includes/_config.php";
	$sql="delete from tbl_staff where stfid='{$_GET["id"]}'";
	if($con->query($sql)){
        header("location:view_staff.php");
	    flash("delete_stf","STAFF DELETED","danger");
    }else{
        flash("delete_stf","STAFF DELETED FAIL!","danger");
    }
?>