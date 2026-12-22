$(document).ready(function () {
  loadStudents();

  // Create and Update
  $("#studentForm").submit(function (e) {
    e.preventDefault();

    var error = validateForm();
    if (error !== "") {
      showMessage(error, "error");
      return;
    }

    // If there is an id, we are editing
    var url = $("#id").val() === "" ? "create.php" : "update.php";

    $.post(
      url,
      $(this).serialize(),
      function (response) {
        showMessage(response.message, response.success ? "success" : "error");
        if (response.success) {
          resetForm();
          loadStudents();
        }
      },
      "json",
    ).fail(requestFailed);
  });

  // Edit button: put the data back in the form
  $("#studentList").on("click", ".editBtn", function () {
    var student = $(this).closest("tr").data("student");

    $("#id").val(student.id);
    $("#name").val(student.name);
    $("#email").val(student.email);
    $("#phone").val(student.phone);
    $("#course").val(student.course);

    $("#saveBtn").text("Update Student");
    $("#cancelBtn").show();
    $("#message").text("");
  });

  // Delete button
  $("#studentList").on("click", ".deleteBtn", function () {
    if (!confirm("Delete this student?")) {
      return;
    }

    var student = $(this).closest("tr").data("student");

    $.post(
      "delete.php",
      { id: student.id },
      function (response) {
        showMessage(response.message, response.success ? "success" : "error");
        resetForm();
        loadStudents();
      },
      "json",
    ).fail(requestFailed);
  });

  $("#cancelBtn").click(function () {
    resetForm();
    $("#message").text("");
  });
});

// Client-side validation
function validateForm() {
  var name = $("#name").val().trim();
  var email = $("#email").val().trim();
  var phone = $("#phone").val().trim();
  var course = $("#course").val();

  if (!/^[A-Za-z ]{3,50}$/.test(name)) {
    return "Name must be 3 to 50 letters.";
  }
  if (email.length > 100 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    return "Enter a valid email.";
  }
  if (!/^[0-9]{10}$/.test(phone)) {
    return "Phone must be 10 digits.";
  }
  if (course === "") {
    return "Select a course.";
  }
  return "";
}

// Read
function loadStudents() {
  $.getJSON("read.php", function (students) {
    $("#studentList").empty();

    $.each(students, function (i, student) {
      var row = $("<tr>").data("student", student);

      // .text() stops user input from running as HTML
      row.append($("<td>").text(student.name));
      row.append($("<td>").text(student.email));
      row.append($("<td>").text(student.phone));
      row.append($("<td>").text(student.course));
      row.append(
        '<td><button class="editBtn">Edit</button> <button class="deleteBtn">Delete</button></td>',
      );

      $("#studentList").append(row);
    });
  }).fail(requestFailed);
}

function resetForm() {
  $("#studentForm")[0].reset();
  $("#id").val("");
  $("#saveBtn").text("Add Student");
  $("#cancelBtn").hide();
}

function showMessage(text, type) {
  $("#message").text(text).attr("class", type);
}

function requestFailed() {
  showMessage(
    "Server error. Check that Apache and MySQL are running.",
    "error",
  );
}
