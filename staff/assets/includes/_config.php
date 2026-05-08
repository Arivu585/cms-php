<?php
    // connection
	$con = mysqli_connect("localhost" , "root" , "" , "db_cms_php");
	
    // Flash Alert
	function flash($name='',$msg='',$cate='success'){
		if(!empty($name)){
			if(!empty($msg)&&empty($_SESSION[$name])){
				$_SESSION[$name]=$name;
				$_SESSION[$name."_msg"]=$msg;
				$_SESSION[$name."_cate"]=$cate;
			}else if (empty($msg)&&!empty($_SESSION[$name])){
				echo"<div class='alert alert-{$_SESSION[$name."_cate"]} alert-dismissible' role='alert'>
				<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
				{$_SESSION[$name."_msg"]}</div>";
				unset($_SESSION[$name]);
				unset($_SESSION[$name."_msg"]);
				unset($_SESSION[$name."_cate"]);
			}
		}
	}
	
    // Format Date as DD-MM-YYYY
	function date_user_format($date){
		return date("d - m - 20y",strtotime($date));
	}
?>