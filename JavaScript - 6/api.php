<?php
require "config.php";
header("Content-Type: application/json");

function respond($ok, $msg, $extra = [])
{
    echo json_encode(array_merge(["ok" => $ok, "msg" => $msg], $extra));
    exit();
}

if (!isset($_SESSION["user"])) {
    http_response_code(401);
    respond(false, "Please login first.");
}

$action = $_REQUEST["action"] ?? "";
$courses = ["BCA", "BIT", "BBA", "BSc CSIT"];

// ---------- Server-side validation ----------
function validateStudent($d, $courses)
{
    $errors = [];
    if (!preg_match("/^[A-Za-z ]{2,50}$/", $d["name"])) {
        $errors[] = "Name must be 2-50 letters.";
    }
    if (!filter_var($d["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }
    if (!preg_match("/^[0-9]{10}$/", $d["phone"])) {
        $errors[] = "Phone must be 10 digits.";
    }
    if (!in_array($d["course"], $courses)) {
        $errors[] = "Select a valid course.";
    }
    return $errors;
}

// ---------- File upload ----------
function uploadPhoto()
{
    if (
        !isset($_FILES["photo"]) ||
        $_FILES["photo"]["error"] === UPLOAD_ERR_NO_FILE
    ) {
        return [null, null];
    }
    $f = $_FILES["photo"];
    if ($f["error"] !== UPLOAD_ERR_OK) {
        return [null, "Photo upload failed."];
    }
    if ($f["size"] > 2 * 1024 * 1024) {
        return [null, "Photo must be under 2MB."];
    }

    $mime = mime_content_type($f["tmp_name"]);
    $ext = ["image/jpeg" => "jpg", "image/png" => "png"][$mime] ?? null;
    if (!$ext) {
        return [null, "Only JPG and PNG images are allowed."];
    }

    if (!is_dir("uploads")) {
        mkdir("uploads", 0755);
    }
    $name = uniqid("stu_") . "." . $ext;
    move_uploaded_file($f["tmp_name"], "uploads/" . $name);
    return [$name, null];
}

function deletePhotoFile($photo)
{
    if ($photo && file_exists("uploads/" . $photo)) {
        unlink("uploads/" . $photo);
    }
}

// ---------- READ ----------
if ($action === "list") {
    $q = "%" . trim($_GET["q"] ?? "") . "%";
    $stmt = $conn->prepare("SELECT id, name, email, phone, course, photo FROM students
                            WHERE name LIKE ? OR email LIKE ? OR course LIKE ? ORDER BY id DESC");
    $stmt->bind_param("sss", $q, $q, $q);
    $stmt->execute();
    respond(true, "OK", [
        "data" => $stmt->get_result()->fetch_all(MYSQLI_ASSOC),
    ]);
}

// ---------- CREATE / UPDATE ----------
if ($action === "add" || $action === "update") {
    $d = [
        "name" => trim($_POST["name"] ?? ""),
        "email" => trim($_POST["email"] ?? ""),
        "phone" => trim($_POST["phone"] ?? ""),
        "course" => trim($_POST["course"] ?? ""),
    ];
    $errors = validateStudent($d, $courses);
    if ($errors) {
        respond(false, implode(" ", $errors));
    }

    [$photo, $uploadErr] = uploadPhoto();
    if ($uploadErr) {
        respond(false, $uploadErr);
    }

    if ($action === "add") {
        $stmt = $conn->prepare(
            "INSERT INTO students (name, email, phone, course, photo) VALUES (?,?,?,?,?)",
        );
        $stmt->bind_param(
            "sssss",
            $d["name"],
            $d["email"],
            $d["phone"],
            $d["course"],
            $photo,
        );
        if (!$stmt->execute()) {
            deletePhotoFile($photo);
            respond(
                false,
                $conn->errno === 1062
                    ? "Email already exists."
                    : "Could not add student.",
            );
        }
        respond(true, "Student added successfully.");
    }

    $id = (int) ($_POST["id"] ?? 0);
    if ($photo) {
        // new photo uploaded: remove old one
        $old = $conn
            ->query("SELECT photo FROM students WHERE id = $id")
            ->fetch_assoc();
        deletePhotoFile($old["photo"] ?? null);
        $stmt = $conn->prepare(
            "UPDATE students SET name=?, email=?, phone=?, course=?, photo=? WHERE id=?",
        );
        $stmt->bind_param(
            "sssssi",
            $d["name"],
            $d["email"],
            $d["phone"],
            $d["course"],
            $photo,
            $id,
        );
    } else {
        $stmt = $conn->prepare(
            "UPDATE students SET name=?, email=?, phone=?, course=? WHERE id=?",
        );
        $stmt->bind_param(
            "ssssi",
            $d["name"],
            $d["email"],
            $d["phone"],
            $d["course"],
            $id,
        );
    }
    if (!$stmt->execute()) {
        respond(
            false,
            $conn->errno === 1062
                ? "Email already exists."
                : "Could not update student.",
        );
    }
    respond(true, "Student updated successfully.");
}

// ---------- DELETE ----------
if ($action === "delete") {
    $id = (int) ($_POST["id"] ?? 0);
    $old = $conn
        ->query("SELECT photo FROM students WHERE id = $id")
        ->fetch_assoc();
    deletePhotoFile($old["photo"] ?? null);
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    respond(true, "Student deleted.");
}

respond(false, "Invalid action.");
