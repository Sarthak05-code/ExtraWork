$(function () {
  // ---------- LOGIN PAGE ----------
  $("#loginForm").on("submit", function (e) {
    if (
      $.trim($("[name=username]").val()) === "" ||
      $("[name=password]").val() === ""
    ) {
      e.preventDefault();
      $("#loginError").text("Username and password are required.");
    }
  });
  if (!$("#studentForm").length) return;

  // ---------- STUDENT PAGE ----------
  function showMsg(text, ok) {
    $("#msg")
      .text(text)
      .attr("class", ok ? "success" : "error")
      .show()
      .delay(3000)
      .fadeOut();
  }

  // READ: load (and search) records via AJAX
  function loadStudents() {
    $.getJSON(
      "api.php",
      { action: "list", q: $("#search").val() },
      function (res) {
        const $body = $("#tableBody").empty();
        if (!res.data.length) {
          $body.append('<tr><td colspan="7">No records found</td></tr>');
          return;
        }
        $.each(res.data, function (i, s) {
          const $photo = s.photo
            ? $("<img>")
                .attr("src", "uploads/" + s.photo)
                .addClass("thumb")
            : "-";
          const $tr = $("<tr>")
            .data("student", s)
            .append($("<td>").text(s.id))
            .append($("<td>").append($photo))
            .append($("<td>").text(s.name))
            .append($("<td>").text(s.email))
            .append($("<td>").text(s.phone))
            .append($("<td>").text(s.course))
            .append(
              $("<td>").html(
                '<button class="edit">Edit</button> <button class="del red">Delete</button>',
              ),
            );
          $body.append($tr);
        });
      },
    ).fail(function (xhr) {
      if (xhr.status === 401) location.href = "login.php";
    });
  }

  // Client-side validation
  function validate() {
    const name = $.trim($("#name").val()),
      email = $.trim($("#email").val()),
      phone = $.trim($("#phone").val()),
      course = $("#course").val();
    const file = $("#photo")[0].files[0];

    if (!/^[A-Za-z ]{2,50}$/.test(name)) return "Name must be 2-50 letters.";
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email))
      return "Enter a valid email.";
    if (!/^[0-9]{10}$/.test(phone)) return "Phone must be 10 digits.";
    if (course === "") return "Please select a course.";
    if (file && !["image/jpeg", "image/png"].includes(file.type))
      return "Photo must be JPG or PNG.";
    if (file && file.size > 2 * 1024 * 1024) return "Photo must be under 2MB.";
    return "";
  }

  function resetForm() {
    $("#studentForm")[0].reset();
    $("#id").val("");
    $("#formTitle").text("Add Student");
    $("#saveBtn").text("Save");
    $("#cancelBtn").hide();
  }

  // CREATE / UPDATE via AJAX (FormData supports file upload)
  $("#studentForm").on("submit", function (e) {
    e.preventDefault();
    const err = validate();
    if (err) return showMsg(err, false);

    const data = new FormData(this);
    data.append("action", $("#id").val() ? "update" : "add");

    $.ajax({
      url: "api.php",
      method: "POST",
      data: data,
      processData: false,
      contentType: false,
      dataType: "json",
      success: function (res) {
        showMsg(res.msg, res.ok);
        if (res.ok) {
          resetForm();
          loadStudents();
        }
      },
      error: function () {
        showMsg("Server error. Try again.", false);
      },
    });
  });

  // Fill form for editing
  $("#tableBody").on("click", ".edit", function () {
    const s = $(this).closest("tr").data("student");
    $("#id").val(s.id);
    $("#name").val(s.name);
    $("#email").val(s.email);
    $("#phone").val(s.phone);
    $("#course").val(s.course);
    $("#formTitle").text("Edit Student");
    $("#saveBtn").text("Update");
    $("#cancelBtn").show();
    $("html, body").animate({ scrollTop: 0 }, 300);
  });

  // DELETE via AJAX
  $("#tableBody").on("click", ".del", function () {
    const s = $(this).closest("tr").data("student");
    if (!confirm("Delete " + s.name + "?")) return;
    $.post(
      "api.php",
      { action: "delete", id: s.id },
      function (res) {
        showMsg(res.msg, res.ok);
        loadStudents();
      },
      "json",
    );
  });

  $("#cancelBtn").on("click", resetForm);
  $("#search").on("keyup", loadStudents);

  loadStudents();
});
