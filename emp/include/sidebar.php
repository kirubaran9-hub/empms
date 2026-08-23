<?php
// Get current page filename
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="app-sidebar">
  <ul class="app-menu">
    <li><a class="app-menu__item <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php"><i class="app-menu__icon fa fa-dashboard"></i><span class="app-menu__label">Dashboard</span></a></li>

    <li><a class="app-menu__item <?php echo ($currentPage == 'my-profile.php') ? 'active' : ''; ?>" href="my-profile.php"><i class="app-menu__icon fa fa-key"></i><span class="app-menu__label">My Profile</span></a></li>

    <li class="treeview">
      <a class="app-menu__item <?php echo ($currentPage == 'apply-leave.php' || $currentPage == 'leave-history.php') ? 'active' : ''; ?>" href="#" data-toggle="treeview">
        <i class="app-menu__icon fa fa-laptop"></i>
        <span class="app-menu__label">Leave</span>
        <i class="treeview-indicator fa fa-angle-right"></i>
      </a>
      <ul class="treeview-menu">
        <li><a class="treeview-item <?php echo ($currentPage == 'apply-leave.php') ? 'active' : ''; ?>" href="apply-leave.php"><i class="icon fa fa-circle-o"></i> Apply Leave</a></li>
        <li><a class="treeview-item <?php echo ($currentPage == 'leave-history.php') ? 'active' : ''; ?>" href="leave-history.php"><i class="icon fa fa-circle-o"></i> Leave History</a></li>
      </ul>
    </li>

    <li><a class="app-menu__item <?php echo ($currentPage == 'salary-history.php') ? 'active' : ''; ?>" href="salary-history.php"><i class="app-menu__icon fa fa-money"></i><span class="app-menu__label">Salary History</span></a></li>

    <li><a class="app-menu__item <?php echo ($currentPage == 'change-password.php') ? 'active' : ''; ?>" href="change-password.php"><i class="app-menu__icon fa fa-key"></i><span class="app-menu__label">Change Password</span></a></li>

    <!-- View Attendance Button -->
    <li><a class="app-menu__item <?php echo ($currentPage == 'attendance-history.php') ? 'active' : ''; ?>" href="attendance-history.php"><i class="app-menu__icon fa fa-calendar"></i><span class="app-menu__label">View Attendance</span></a></li>

    <li><a class="app-menu__item" href="logout.php"><i class="app-menu__icon fa fa-sign-out"></i><span class="app-menu__label">Sign Out</span></a></li>
  </ul>
</aside>
