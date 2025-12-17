<!-- Sidebar -->
<div class="col-md-3 col-lg-2 bg-dark text-white sidebar">
    <div class="sidebar-sticky pt-3">
        <h4 class="text-center mb-4">Server Manager</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i>Overview
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'servers.php' ? 'active' : ''; ?>" href="servers.php">
                    <i class="fas fa-server me-2"></i>Servers
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'applications.php' ? 'active' : ''; ?>" href="applications.php">
                    <i class="fas fa-cube me-2"></i>Applications
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'move.php' ? 'active' : ''; ?>" href="move.php">
                    <i class="fas fa-exchange-alt me-2"></i>Move VMs & Applications
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'history.php' ? 'active' : ''; ?>" href="history.php">
                    <i class="fas fa-history me-2"></i>History
                </a>
            </li>
        </ul>
    </div>
</div>