<?php
require "config.php";
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Student Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="topbar">
    <h2>Student Management System</h2>
    <span>Hello, <?= htmlspecialchars(
        $_SESSION["user"],
    ) ?> | <a href="logout.php">Logout</a></span>
  </div>

  <div class="card">
    <h3 id="formTitle">Add Student</h3>
    <p id="msg"></p>
    <form id="studentForm" enctype="multipart/form-data">
      <input type="hidden" name="id" id="id">
      <input type="text" name="name" id="name" placeholder="Full name">
      <input type="text" name="email" id="email" placeholder="Email">
      <input type="text" name="phone" id="phone" placeholder="Phone (10 digits)">
      <select name="course" id="course">
        <option value="">-- Select course --</option>
        <option>BCA</option>
        <option>BIT</option>
        <option>BBA</option>
        <option>BSc CSIT</option>
      </select>
      <input type="file" name="photo" id="photo" accept="image/jpeg,image/png">
      <button type="submit" id="saveBtn">Save</button>
      <button type="button" id="cancelBtn" class="grey" style="display:none">Cancel</button>
    </form>
  </div>

  <div class="card">
    <input type="text" id="search" placeholder="Search by name, email or course...">
    <table>
      <thead>
        <tr><th>ID</th><th>Photo</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Actions</th></tr>
      </thead>
      <tbody id="tableBody"></tbody>
    </table>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="app.js"></script>
</body>
</html>
