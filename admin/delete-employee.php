<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'include/config.php';

if(isset($_GET['empid'])){
    $empid = intval($_GET['empid']); // sanitize input

    // 1️⃣ Fetch employee record first
    $sqlFetch = "SELECT photo FROM tblemployee WHERE id=:empid";
    $queryFetch = $dbh->prepare($sqlFetch);
    $queryFetch->bindParam(':empid', $empid, PDO::PARAM_INT);
    $queryFetch->execute();
    $result = $queryFetch->fetch(PDO::FETCH_OBJ);

    if($result){

        // 2️⃣ Delete attendance records linked to this employee
        $sqlDeleteAttendance = "DELETE FROM tblattendance WHERE empid=:empid";
        $queryDeleteAttendance = $dbh->prepare($sqlDeleteAttendance);
        $queryDeleteAttendance->bindParam(':empid', $empid, PDO::PARAM_INT);
        $queryDeleteAttendance->execute();

        // 3️⃣ Delete salary records linked to this employee
        $sqlDeleteSalary = "DELETE FROM tbladdsalary WHERE empid=:empid";
        $queryDeleteSalary = $dbh->prepare($sqlDeleteSalary);
        $queryDeleteSalary->bindParam(':empid', $empid, PDO::PARAM_INT);
        $queryDeleteSalary->execute();

        // 4️⃣ Delete employee record
        $sqlDeleteEmployee = "DELETE FROM tblemployee WHERE id=:empid";
        $queryDeleteEmployee = $dbh->prepare($sqlDeleteEmployee);
        $queryDeleteEmployee->bindParam(':empid', $empid, PDO::PARAM_INT);
        $queryDeleteEmployee->execute();

        // 5️⃣ Delete photo file if exists
        if(!empty($result->photo) && file_exists("../" . $result->photo)){
            unlink("../" . $result->photo);
        }

        echo "<script>alert('Employee, their attendance, and salary records deleted successfully');</script>";
        echo "<script>window.location.href='manage-employee.php';</script>";
        exit;

    } else {
        echo "<script>alert('Employee not found');</script>";
        echo "<script>window.location.href='manage-employee.php';</script>";
        exit;
    }

} else {
    header("Location: manage-employee.php");
    exit();
}
?>
