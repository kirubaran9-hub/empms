<?php
session_start();
require_once('include/config.php');

// // ✅ Session check (same as dashboard.php)
// if(!isset($_SESSION['admin_id'])){
//     header("Location: admin_login.php");
//     exit();
// }

// ✅ Handle attendance form submission
if(isset($_POST['mark_attendance'])){
    $empid = $_POST['empid'];
    $status = $_POST['status'];
    $date = date("Y-m-d");

    $sql = "INSERT INTO tblattendance (empid, status, date) VALUES (:empid, :status, :date)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':empid', $empid, PDO::PARAM_INT);
    $query->bindParam(':status', $status, PDO::PARAM_STR);
    $query->bindParam(':date', $date, PDO::PARAM_STR);
    $query->execute();
    $msg = "Attendance marked successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Manage Attendance</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" type="text/css" href="../css/main.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body class="app sidebar-mini">

<?php include 'include/header.php'; ?>
<?php include 'include/sidebar.php'; ?>

<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-calendar"></i> Manage Attendance</h1>
    </div>
    <ul class="app-breadcrumb breadcrumb">
      <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
      <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
      <li class="breadcrumb-item">Attendance</li>
    </ul>
  </div>

  <?php if(isset($msg)){ ?>
    <div class="alert alert-success"><?php echo htmlentities($msg); ?></div>
  <?php } ?>

  <!-- Attendance Form -->
 

  <!-- Attendance Records -->
  <div class="row">
    <div class="col-md-12">
      <div class="tile">
        <h3 class="tile-title">Attendance Records</h3>
        <div class="tile-body">
          <table class="table table-bordered" id="sampleTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Employee</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT a.id, CONCAT(e.fname,' ',e.lname) AS EmpName, a.status, a.date
                      FROM tblattendance a 
                      JOIN tblemployee e ON e.id = a.empid
                      ORDER BY a.date DESC";
              $query = $dbh->prepare($sql);
              $query->execute();
              $results = $query->fetchAll(PDO::FETCH_OBJ);
              $cnt=1;
              if($query->rowCount() > 0){
                foreach($results as $row){ ?>
                  <tr>
                    <td><?php echo htmlentities($cnt); ?></td>
                    <td><?php echo htmlentities($row->EmpName); ?></td>
                    <td><?php echo htmlentities($row->status); ?></td>
                    <td><?php echo htmlentities($row->date); ?></td>
                  </tr>
              <?php $cnt++; } } else { ?>
                <tr><td colspan="4">No records found</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Attendance Summary -->
  <div class="row mt-4">
    <div class="col-md-12">
      <div class="tile">
        <h3 class="tile-title">Attendance Summary Report</h3>
        <div class="tile-body">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>#</th>
                <th>Employee</th>
                <th>Present</th>
                <th>Absent</th>
                <th>Leave</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT 
                          e.id,
                          CONCAT(e.fname, ' ', e.lname) AS EmpName,
                          SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END) AS PresentCount,
                          SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END) AS AbsentCount,
                          SUM(CASE WHEN a.status = 'Leave' THEN 1 ELSE 0 END) AS LeaveCount
                      FROM tblemployee e
                      LEFT JOIN tblattendance a ON e.id = a.empid
                      GROUP BY e.id
                      ORDER BY e.fname ASC";
              $query = $dbh->prepare($sql);
              $query->execute();
              $results = $query->fetchAll(PDO::FETCH_OBJ);
              $cnt=1;
              if($query->rowCount() > 0){
                foreach($results as $row){ ?>
                  <tr>
                    <td><?php echo htmlentities($cnt); ?></td>
                    <td><?php echo htmlentities($row->EmpName); ?></td>
                    <td><?php echo htmlentities($row->PresentCount); ?></td>
                    <td><?php echo htmlentities($row->AbsentCount); ?></td>
                    <td><?php echo htmlentities($row->LeaveCount); ?></td>
                  </tr>
              <?php $cnt++; } } else { ?>
                <tr><td colspan="5">No Employees Found</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</main>

<!-- JS -->
<script src="../js/jquery-3.2.1.min.js"></script>
<script src="../js/popper.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/main.js"></script>
<script src="../js/plugins/pace.min.js"></script>
<script src="../js/plugins/jquery.dataTables.min.js"></script>
<script src="../js/plugins/dataTables.bootstrap.min.js"></script>
<script type="text/javascript">$('#sampleTable').DataTable();</script>

</body>
</html>
