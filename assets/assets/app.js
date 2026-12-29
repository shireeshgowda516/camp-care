$(document).ready(function () {
  // Subtle fade-in animation
  $(".card-shell").hide().fadeIn(450);

  // Toggle "Other" input field with slide animation
  $("#chk_other").on("change", function () {
    if ($(this).is(":checked")) {
      $("#otherConcernWrap").slideDown(220);
    } else {
      $("#otherConcernWrap").slideUp(220);
      $("#other_concern").val("").removeClass("is-invalid-field");
      $("#err_other_concern").hide();
    }
  });

  // Live character counter
  $("#medical_notes").on("input", function () {
    $("#charCount").text($(this).val().length);
  });

  // Dropzone browse button
  $("#browseBtn, #dropzone").on("click", function (e) {
    if (e.target.id !== "medical_doc") {
      $("#medical_doc").trigger("click");
    }
  });

  $("#medical_doc").on("change", function () {
    validateFile(this.files[0]);
  });

  // Drag & drop support
  $("#dropzone")
    .on("dragover dragenter", function (e) {
      e.preventDefault();
      $(this).addClass("dragover");
    })
    .on("dragleave drop", function (e) {
      e.preventDefault();
      $(this).removeClass("dragover");
    })
    .on("drop", function (e) {
      const files = e.originalEvent.dataTransfer.files;
      if (files.length > 0) {
        $("#medical_doc")[0].files = files;
        validateFile(files[0]);
      }
    });

  function validateFile(file) {
    $("#err_doc").hide();
    if (!file) {
      $("#fileStatus").text("PDF, JPG, or PNG (max 2 MB)");
      return true;
    }
    const allowed = ["application/pdf", "image/jpeg", "image/png"];
    const maxSize = 2 * 1024 * 1024;
    if (!allowed.includes(file.type) || file.size > maxSize) {
      $("#err_doc").slideDown(180);
      $("#fileStatus").text("Invalid file selected.");
      return false;
    }
    const sizeKB = (file.size / 1024).toFixed(1);
    $("#fileStatus").html("<strong>" + file.name + "</strong> (" + sizeKB + " KB) ready");
    return true;
  }

  // Form validation on submit
  $("#campForm").on("submit", function (e) {
    let valid = true;
    $(".error-msg").hide();
    $(".form-control, .form-select").removeClass("is-invalid-field");

    if ($("#full_name").val().trim() === "") {
      $("#full_name").addClass("is-invalid-field");
      $("#err_full_name").slideDown(160);
      valid = false;
    }

    const age = parseInt($("#age").val(), 10);
    if (isNaN(age) || age < 1 || age > 120) {
      $("#age").addClass("is-invalid-field");
      $("#err_age").slideDown(160);
      valid = false;
    }

    if ($("#gender").val() === "") {
      $("#gender").addClass("is-invalid-field");
      $("#err_gender").slideDown(160);
      valid = false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test($("#email").val().trim())) {
      $("#email").addClass("is-invalid-field");
      $("#err_email").slideDown(160);
      valid = false;
    }

    const phoneRegex = /^[0-9]{10}$/;
    if (!phoneRegex.test($("#phone").val().replace(/\D/g, ""))) {
      $("#phone").addClass("is-invalid-field");
      $("#err_phone").slideDown(160);
      valid = false;
    }

    if ($("#blood_group").val() === "") {
      $("#blood_group").addClass("is-invalid-field");
      $("#err_blood_group").slideDown(160);
      valid = false;
    }

    if ($("#camp_slot").val() === "") {
      $("#camp_slot").addClass("is-invalid-field");
      $("#err_camp_slot").slideDown(160);
      valid = false;
    }

    if ($("#city").val().trim() === "") {
      $("#city").addClass("is-invalid-field");
      $("#err_city").slideDown(160);
      valid = false;
    }

    if ($("input[name='screenings[]']:checked").length === 0) {
      $("#err_screenings").slideDown(160);
      valid = false;
    }

    if ($("#chk_other").is(":checked") && $("#other_concern").val().trim() === "") {
      $("#other_concern").addClass("is-invalid-field");
      $("#err_other_concern").slideDown(160);
      valid = false;
    }

    const fileInput = $("#medical_doc")[0].files[0];
    if (fileInput && !validateFile(fileInput)) {
      valid = false;
    }

    if (!$("#consent").is(":checked")) {
      $("#err_consent").slideDown(160);
      valid = false;
    }

    if (!valid) {
      e.preventDefault();
      $("html, body").animate(
        { scrollTop: $(".error-msg:visible").first().offset().top - 120 },
        300
      );
    }
  });
});
