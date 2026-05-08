<?php
	session_start();
	include"./assets/includes/_config.php";
	$sql="delete from tbl_department where depid='{$_GET["id"]}'";
	if($con->query($sql)){
        header("location:view_department.php");
	    flash("delete_dep","DEPARTMENT DELETED","danger");
    }else{
        flash("delete_dep","DEPARTMENT DELETED FAIL!","danger");
    }
?>