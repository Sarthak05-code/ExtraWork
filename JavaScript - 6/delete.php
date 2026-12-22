<?php
require "db.php";
require "functions.php";

$id = (int) ($_POST["id"] ?? 0);

$stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

sendResponse(true, "Student deleted.");
