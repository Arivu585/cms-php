<?php
class Actions{
    private $conn;
    function __construct(){
        require_once(realpath(__DIR__.'/../db-connect.php'));
        $this->conn = $conn;
    }
    /** 
     * Class Actions
     */
    public function list_class(){
        $sql = "SELECT * FROM tbl_class order by clsname asc";
        $qry = $this->conn->query($sql);
        return $qry->fetch_all(MYSQLI_ASSOC);
    }

    /** 
     * Period Actions
     */
    public function list_period(){
        $sql = "SELECT * FROM tbl_period";
        $qry = $this->conn->query($sql);
        return $qry->fetch_all(MYSQLI_ASSOC);
    }
    
	//attendance part
    public function attendanceStudents($class_id = "", $class_date = "", $period = ""){
        if(empty($class_id) || empty($class_date) || empty($period))
            return [];
        $sql = "SELECT `tbl_student`.*, COALESCE((SELECT `status` FROM `tbl_attendance` where `stdid` = `tbl_student`.stdid and `class_date` = '{$class_date}' and `period` = '{$period}' ), 0) as `status` FROM `tbl_student` where `stdcls` = '{$class_id}' order by `stdname` ASC";
        $qry = $this->conn->query($sql);
        $result = $qry->fetch_all(MYSQLI_ASSOC);
        return $result;
    }
    
    public function attendanceStudentsMonthly($class_id = "", $class_month = ""){
        if(empty($class_id) || empty($class_month))
            return [];
        $sql = "SELECT * FROM `tbl_student` where `stdcls` = '{$class_id}' order by `stdname` ASC";
        $qry = $this->conn->query($sql);
        $result = $qry->fetch_all(MYSQLI_ASSOC);
        foreach($result as $k => $row){
            $att_sql = "SELECT `status`, `class_date`,`period` FROM `tbl_attendance` where `stdid` = '{$row['stdid']}' ";
            $att_qry = $this->conn->query($att_sql);
            foreach($att_qry as $att_row){
                $result[$k]['attendance'][$att_row['class_date']]['period'][$att_row['period']]['status'] = $att_row['status'];
            }
        }
        return $result;
    }

    public function attendanceStudentByDay($stdid = "", $date = ""){
        if(empty($stdid) || empty($date))
            return [];
        $sql = "SELECT * FROM `tbl_student` where `stdid` = '{$stdid}' ";
        $qry = $this->conn->query($sql);
        $result = $qry->fetch_all(MYSQLI_ASSOC);
        foreach($result as $k => $row){
            $att_sql = "SELECT `status`, `class_date`,`period`,`stfid` FROM `tbl_attendance` where `stdid` = '{$row['stdid']}' and `class_date` = '$date' order by period asc";
            $att_qry = $this->conn->query($att_sql);
            foreach($att_qry as $att_row){
                $result[$k]['attendance'][$att_row['class_date']]['period'][$att_row['period']]['status'] = $att_row['status'];
                $result[$k]['attendance'][$att_row['class_date']]['period'][$att_row['period']]['staff'] = $att_row['stfid'];
            }
        }
        return $result;
    }

    public function save_attendance(){
        extract($_POST);

        $sql_values = "";
        $errors = "";
        foreach($stdid as $k => $sid){
            $stat = $status[$k] ?? 3;

            $check = $this->conn->query("SELECT attid FROM `tbl_attendance` where `stdid` = '{$sid}' and `class_date` = '{$class_date}' and `period` = '{$period}'");
            if($check->num_rows > 0){
                
                $result = $check->fetch_assoc();
                $att_id = $result['attid'];

                try{
                    $update = $this->conn->query("UPDATE tbl_attendance set status= '{$stat}',stfid='{$_SESSION["stfid"]}' where attid='{$att_id}'");

                }catch(Exception $e){
                    if(!empty($errors)) $errors .= "<br>";
                    $errors .= $e->getMessage();
                }
               
            }else{
                if(!empty($sql_values)) $sql_values .= ", ";
                $sql_values .= "( '{$sid}', '{$class_date}','{$period}', '{$stat}','{$_SESSION["stfid"]}' )";
            }
        }
        if(!empty($sql_values))
        {
            try{
                $sql =  $this->conn->query("INSERT INTO tbl_attendance (stdid,class_date,period,status,stfid) VALUES {$sql_values}");
            }catch(Exception $e){
                if(!empty($errors)) $errors .= "<br>";
                $errors .= $e->getMessage();
            }
        }
        if(empty($errors)){
            $resp['status'] = "success";
            $_SESSION['flashdata'] = [ "type" => "success", "msg" => "Class Attendance Data has been saved successfully." ];
        }else{
            $resp['status'] = "error";
            $resp['msg'] = $errors;
        }
        return $resp;
    }
    
    function __destruct()
    {
        if($this->conn)
        $this->conn->close(); 
    }
}