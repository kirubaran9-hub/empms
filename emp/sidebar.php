<?php
// Get current page filename
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<li>
  <a class="app-menu__item <?php echo ($currentPage == 'my-profile.php') ? 'active' : ''; ?>" href="my-profile.php">
    <i class="app-menu__icon fa fa-user"></i>
    <span class="app-menu__label">My Profile</span>
  </a>
</li>

<li>
  <a class="app-menu__item <?php echo ($currentPage == 'leave-history.php') ? 'active' : ''; ?>" href="leave-history.php">
    <i class="app-menu__icon fa fa-calendar-minus-o"></i>
    <span class="app-menu__label">Leave History</span>
  </a>
</li>

<li>
  <a class="app-menu__item <?php echo ($currentPage == 'salary-history.php') ? 'active' : ''; ?>" href="salary-history.php">
    <i class="app-menu__icon fa fa-money"></i>
    <span class="app-menu__label">Salary History</span>
  </a>
</li>

<li>
  <a class="app-menu__item <?php echo ($currentPage == 'change-password.php') ? 'active' : ''; ?>" href="change-password.php">
    <i class="app-menu__icon fa fa-key"></i>
    <span class="app-menu__label">Change Password</span>
  </a>
</li>

<li>
  <a class="app-menu__item <?php echo ($currentPage == 'view-attendance.php') ? 'active' : ''; ?>" href="view-attendance.php">
    <i class="app-menu__icon fa fa-calendar"></i>
    <span class="app-menu__label">View Attendance</span>
  </a>
</li>

<li>
  <a class="app-menu__item" href="logout.php">
    <i class="app-menu__icon fa fa-sign-out"></i>
    <span class="app-menu__label">Sign Out</span>
  </a>
</li>
