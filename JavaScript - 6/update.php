<?php
require "db.php";
require "functions.php";

$id = (int) ($_POST["id"] ?? 0);
[$name, $email, $phone, $course] = getStudentData();

try {
    $stmt = mysqli_prepare(
        $conn,
        "UPDATE students SET name = ?, email = ?, phone = ?, course = ? WHERE id = ?",
    );
    mysqli_stmt_bind_param($stmt, "ssssi", $name, $email, $phone, $course, $id);
    mysqli_stmt_execute($stmt);
    sendResponse(true, "Student updated.");
} catch (mysqli_sql_exception $e) {
    sendResponse(
        false,
        $e->getCode() == 1062
            ? "Email already exists."
            : "Could not update student.",
    );
}
