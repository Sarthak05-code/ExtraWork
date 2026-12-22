<?php

function sendResponse($sucess, $message)
{
    echo json_encode(["sucess" => $sucess, "message" => $message]);
    exit();
}

function getStudentData()
{
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $course = $_POST["course"] ?? "";

    if (!preg_match("/^[A-Za-z ]{3,50}$/", $name)) {
        sendResponse(false, "Name must be between 3 and 50 character.");
    }

    if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendResponse(false, "Enter a valid email");
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        sendResponse(false, "Enter a valid phone number");
    }

    if (!in_array($course, ["BCA", "BBA", "CSIT"])) {
        sendResponse(false, "Select a course");
    }

    return [$name, $email, $phone, $course];
}
