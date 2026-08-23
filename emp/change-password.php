<?php 
session_start();
error_reporting(0);
require_once('include/config.php');

if(strlen($_SESSION["Empid"])==0){   
    header('location:index.php');
    exit();
}

if(isset($_POST['submit'])) {
    $password = md5($_POST['password']);          // old password
    $newpassword = md5($_POST['newpassword']);    // new password
    $email = $_SESSION['email'];

    // Check current password in employee table
    $sql ="SELECT password FROM tblemployee WHERE email=:email AND password=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();

    if($query->rowCount() > 0) {
        // Update password
        $con = "UPDATE tblemployee SET password=:newpassword WHERE email=:email";
        $chngpwd1 = $dbh->prepare($con);
        $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
        $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
        $chngpwd1->execute();
        $msg = "Your Password successfully changed";
    } else {
        $error = "Your current password is not valid."; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Employee Change Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../css/main.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .errorWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #dd3d36;
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
        .succWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #5cb85c;
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
    </style>
</head>
<body class="app sidebar-mini rtl">
<?php include 'include/header.php'; ?>
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<?php include 'include/sidebar.php'; ?>
<main class="app-content">
    <div class="row">
        <div class="col-md-6">
            <div class="tile">
                <h2 align="center">Change Password</h2>
                <hr />
                <?php if($error){?>
                    <div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error); ?> </div>
                <?php } else if($msg){?>
                    <div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg); ?> </div>
                <?php } ?>
                <div class="tile-body">
                    <form class="row" method="post" onsubmit="return validatePasswords();">
                        <div class="form-group col-md-12">
                            <label class="control-label">Old Password</label>
                            <input type="password" name="password" id="password" placeholder="Old Password" class="form-control" autocomplete="off">
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label">New Password</label>
                            <input type="password" name="newpassword" id="newpassword" class="form-control" placeholder="New Password" autocomplete="off">
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label">Confirm Password</label>
                            <input type="password" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password" autocomplete="off" class="form-control">
                        </div>
                        <div class="form-group col-md-4 align-self-end">
                            <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    function validatePasswords() {
        var newPass = document.getElementById('newpassword').value;
        var confirmPass = document.getElementById('confirmpassword').value;
        if(newPass !== confirmPass) {
            alert("New Password and Confirm Password do not match!");
            document.getElementById('confirmpassword').focus();
            return false;
        }
        return true;
    }
</script>
<script src="../js/jquery-3.2.1.min.js"></script>
<script src="../js/popper.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/main.js"></script>
<script src="../js/plugins/pace.min.js"></script>
<script type="text/javascript" src="../js/plugins/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="../js/plugins/dataTables.bootstrap.min.js"></script>
</body>
</html>
