<div class="topbar">
  <div class="topbar-left">
    <div class="app-title">Attendance System</div>
  </div>
  <div class="topbar-right">
    <div class="user-info">
      <span class="user-name"><?php echo $student->fname . ' ' . $student->lname ?></span>
      <span class="fa-solid fa-user"></span>
      <a href="/backend/logout.php" class="logout-link">
        Log Out
      </a>
    </div>
    <button class="notification-button fa-solid fa-bell">
    </button>
    <button class="settings-button fa-solid fa-gear">
    </button>
  </div>
</div>
