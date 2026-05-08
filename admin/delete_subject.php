<?php
	session_start();
	include"./assets/includes/_config.php";
	$sql="delete from tbl_subject where subjid='{$_GET["id"]}'";
	if($con->query($sql)){
        header("location:view_subject.php");
	    flash("delete_subj","SUBJECT DELETED","danger");
    }else{
        flash("delete_subj","SUBJECT DELETE FAIL!","danger");
    }
?>