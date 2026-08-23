<?php
session_start();
require_once('include/config.php');

if(isset($_POST['mark_attendance'])){
    $empid = $_POST['empid'];
    $status = $_POST['status'];
    $date = date("Y-m-d");

    // Prevent duplicate entry for the same employee today
    $checkSql = "SELECT * FROM tblattendance WHERE empid=:empid AND date=:date";
    $checkQuery = $dbh->prepare($checkSql);
    $checkQuery->bindParam(':empid', $empid, PDO::PARAM_INT);
    $checkQuery->bindParam(':date', $date, PDO::PARAM_STR);
    $checkQuery->execute();

    if($checkQuery->rowCount() > 0){
        $msg = "Attendance already marked for today!";
    } else {
        $sql = "INSERT INTO tblattendance (empid, status, date) VALUES (:empid, :status, :date)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':empid', $empid, PDO::PARAM_INT);
        $query->bindParam(':status', $status, PDO::PARAM_STR);
        $query->bindParam(':date', $date, PDO::PARAM_STR);
        $query->execute();
        $msg = "Attendance marked successfully!";
    }
}

// Fetch today’s attendance for display
$today = date("Y-m-d");
$attSql = "SELECT t.id, t.status, t.date, e.fname, e.lname 
           FROM tblattendance t
           LEFT JOIN tblemployee e ON t.empid = e.id
           WHERE t.date=:today
           ORDER BY e.fname ASC";
$attQuery = $dbh->prepare($attSql);
$attQuery->bindParam(':today', $today, PDO::PARAM_STR);
$attQuery->execute();
$attendanceList = $attQuery->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Attendance</title>
<link rel="stylesheet" type="text/css" href="../css/main.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="../js/plugins/dataTables.bootstrap.min.css"/>
</head>
<body class="app sidebar-mini">

<?php include 'include/header.php'; ?>
<?php include 'include/sidebar.php'; ?>

<main class="app-content">
  <div class="app-title">
    <div>
      <h1><i class="fa fa-calendar"></i> Mark Attendance</h1>
    </div>
  </div>

  <?php if(isset($msg)){ ?>
    <div class="alert alert-info"><?php echo htmlentities($msg); ?></div>
  <?php } ?>

  <div class="row">
    <div class="col-md-6">
      <div class="tile">
        <h3 class="tile-title">Mark Attendance</h3>
        <div class="tile-body">
          <form method="post">
            <div class="form-group">
              <label for="empid">Select Employee</label>
              <select name="empid" id="empid" class="form-control" required>
                <option value="">-- Select --</option>
                <?php
                $sql = "SELECT id, fname, lname FROM tblemployee ORDER BY fname ASC";
                $query = $dbh->prepare($sql);
                $query->execute();
                $results = $query->fetchAll(PDO::FETCH_OBJ);
                foreach($results as $row){ ?>
                    <option value="<?php echo htmlentities($row->id); ?>">
                      <?php echo htmlentities($row->fname . " " . $row->lname); ?>
                    </option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group">
              <label for="status">Status</label>
              <select name="status" id="status" class="form-control" required>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Leave">Leave</option>
              </select>
            </div>
            <button type="submit" name="mark_attendance" class="btn btn-primary">Mark Attendance</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Today’s Attendance Table -->
    <div class="col-md-6">
      <div class="tile">
        <h3 class="tile-title">Today’s Attendance</h3>
        <div class="tile-body">
          <table class="table table-bordered table-hover" id="attendanceTable">
            <thead>
              <tr>
                <th>Sr.No</th>
                <th>Employee Name</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if(count($attendanceList) > 0){
                  $cnt = 1;
                  foreach($attendanceList as $att){
                      echo "<tr>
                              <td>{$cnt}</td>
                              <td>{$att->fname} {$att->lname}</td>
                              <td>{$att->status}</td>
                              <td>{$att->date}</td>
                            </tr>";
                      $cnt++;
                  }
              } else {
                  echo "<tr><td colspan='4' style='text-align:center;'>No attendance marked today</td></tr>";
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
  $('#attendanceTable').DataTable();
</script>

</body>
</html>
