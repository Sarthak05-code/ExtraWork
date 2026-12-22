<?php

require "db.php";
require "functions.php";

[$name, $email, $phone, $course] = getStudentData();

try {
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO students(name ,email, phone, course) VALUES (?,?,?,?)",
    );
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $course);
    mysqli_stmt_execute($stmt);
    sendResponse(true, "Student Added.");
} catch (mysqli_sql_exception $e) {
    sendResponse(
        false,
        $e->getCode() == 1062
            ? "Email already exists."
            : "Could not add student",
    );
}
