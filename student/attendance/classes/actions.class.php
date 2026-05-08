<?php
class Actions{
    private $conn;
    function __construct(){
        require_once(realpath(__DIR__.'/../db-connect.php'));
        $this->conn = $conn;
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
    
    public function attendanceStudentMonthly($stdid = "", $class_month = ""){
        if(empty($stdid) || empty($class_month))
            return [];
        $sql = "SELECT * FROM `tbl_student` where `stdid` = '{$stdid}' ";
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
    
    function __destruct()
    {
        if($this->conn)
        $this->conn->close(); 
    }
}