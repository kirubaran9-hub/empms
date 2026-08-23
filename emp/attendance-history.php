<?php 
session_start();
error_reporting(0);
include 'include/config.php';

if(strlen($_SESSION["Empid"])==0) {   
    header('location:index.php');
    exit;
}

// Get actual employee id from tblemployee
$empcode = $_SESSION['Empid'];
$sqlEmp = "SELECT id FROM tblemployee WHERE EmpId=:empcode";
$queryEmp = $dbh->prepare($sqlEmp);
$queryEmp->bindParam(':empcode', $empcode, PDO::PARAM_STR);
$queryEmp->execute();
$emp = $queryEmp->fetch(PDO::FETCH_OBJ);

$results = [];
if ($emp) {
    $empid = $emp->id;

    $sql = "SELECT date, status FROM tblattendance WHERE empid=:empid ORDER BY date DESC";
    $query = $dbh->prepare($sql);
    $query->bindParam(':empid', $empid, PDO::PARAM_INT);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance History</title>
<link rel="stylesheet" type="text/css" href="../css/main.css">
<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="../js/plugins/dataTables.bootstrap.min.css"/>
</head>
<body class="app sidebar-mini rtl">
<?php include 'include/header.php'; ?>
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<?php include 'include/sidebar.php'; ?>

<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-calendar-check-o"></i> Attendance History</h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="#">Attendance</a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="tile">
        <div class="tile-body">
          <table class="table table-hover table-bordered" id="sampleTable">
            <thead>
              <tr>
                <th>Sr.No</th>
                <th>Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
            <?php 
            if(count($results) > 0) {
                $cnt = 1;
                foreach($results as $result) {
                    echo "<tr>
                            <td>{$cnt}</td>
                            <td>{$result->date}</td>
                            <td>{$result->status}</td>
                          </tr>";
                    $cnt++;
                }
            } else {
                echo "<tr><td colspan='3' style='text-align:center;'>No attendance data available</td></tr>";
            }
            ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

<script src="../js/jquery-3.2.1.min.js"></script>
<script src="../js/popper.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/main.js"></script>
<script src="../js/plugins/jquery.dataTables.min.js"></script>
<script src="../js/plugins/dataTables.bootstrap.min.js"></script>
<script>
  $('#sampleTable').DataTable();
</script>
</body>
</html>
