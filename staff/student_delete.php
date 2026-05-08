<?php
	session_start();
	include"./assets/includes/_config.php";

    if(!isset($_SESSION["stfid"])){
		header("location:login.php");
	}

	$sql="delete from tbl_student where stdid='{$_GET["id"]}'";
	if($con->query($sql)){
        header("location:student_view.php");
	    flash("delete_std","STAFF DELETED","danger");
    }else{
        flash("delete_std","STAFF DELETED FAIL!","danger");
    }
?>