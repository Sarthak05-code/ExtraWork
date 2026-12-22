<?php

require "db.php";

$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");

echo json_encode(mysqli_fetch_all($result, MYSQLI_ASSOC));
