function removeValidationDesign_For_Purpose() {
  $("#purpose_name").removeClass("is-invalid");
  $("#purpose_name_error").text("");
  $("#remark").removeClass("is-invalid");
  $("#remark_error").text("");
}

function clearFormFieldsForPurpose() {
  // Change modal title to Edit Donation Purpose
  $(".modalTitleDynamic").text("Add Donation Purpose");
  $("#purpose_id").val("");
  $("#action_type_for_purpose").val("add");
  $("#DonationPurpose")[0].reset();
  removeValidationDesign_For_Purpose();
}

$(document).ready(function () {
  // Define the fields to validate
  var fieldsToValidate = [
    {
      selector: "#purpose_name",
      errorSpan: "#purpose_name_error",
      message: "Donation Purpose Name is required.",
    }
  ];

  // Attach input event listener to each field to remove validation class and error message
  fieldsToValidate.forEach(function (field) {
    $(field.selector).on("input", function () {
      $(this).removeClass("is-invalid");
      $(field.errorSpan).text("");
    });
  });

  $("#StoreDonationPurposeBtn").click(function (e) {
    e.preventDefault(); // Prevent default form submission behavior

    // Reset previous validation
    $(".is-invalid").removeClass("is-invalid");
    fieldsToValidate.forEach(function (field) {
      $(field.errorSpan).text("");
    });

    // Perform validation for each field
    var isValid = true;
    fieldsToValidate.forEach(function (field) {
      var value = $(field.selector).val().trim();
      if (!value) {
        $(field.selector).addClass("is-invalid");
        $(field.errorSpan).text(field.message);
        isValid = false;
      }
    });

    if (!isValid) {
      return; // Stop the form submission if validation fails
    }

    // Disable the submit button and show loading state
    $("#StoreDonationPurposeBtn").prop("disabled", true);
    $("#StoreDonationPurposeText").addClass("d-none");
    $("#StoreDonationPurposeLoader").removeClass("d-none");

    // Create a FormData object from the form
    var formData = new FormData($("#DonationPurpose")[0]);

    $.ajax({
      type: "POST",
      url: "actions/donation_purpose/add_donation_purpose.php", // Adjust the path to your PHP file
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        // Parse the JSON response
        var jsonResponse = JSON.parse(response);

        // Enable the submit button and hide loading state
        $("#StoreDonationPurposeBtn").prop("disabled", false);
        $("#StoreDonationPurposeLoader").addClass("d-none");
        $("#StoreDonationPurposeText").removeClass("d-none");

        if (jsonResponse.status === "success") {
          // Reset the form
          $("#DonationPurpose")[0].reset();

          Swal.fire({
            icon: "success",
            title: "Success!",
            text: jsonResponse.message,
          });

          setTimeout(() => {
            window.location.href = "donation_purpose.php";
          }, 500);
        } else {
          // Show error alert
          Swal.fire({
            icon: "error",
            title: "Error!",
            text: jsonResponse.message,
          });
        }
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.error("AJAX Error: " + textStatus, errorThrown);

        // Enable the submit button and hide loading state
        $("#StoreDonationPurposeBtn").prop("disabled", false);
        $("#StoreDonationPurposeLoader").addClass("d-none");
        $("#StoreDonationPurposeText").removeClass("d-none");

        // Show error alert
        Swal.fire({
          icon: "error",
          title: "Error!",
          text: "An error occurred while adding the member.",
        });
      },
    });
  });

  $("body").on("click", ".editPurpose", function (e) {
    var purposeId = $(this).data("id_for_edit_purpose");

    // Fetch the existing data for the selected purpose (use AJAX or other methods)
    $.ajax({
      type: "POST",
      url: "actions/donation_purpose/get_donation_purpose.php", // Adjust the path to your PHP file
      data: {
        id: purposeId,
      },
      dataType: "json",
      success: function (response) {
        if (response.status === "success") {
          var purpose = response.data;
          $("#purpose_id").val(purpose.PurID);
          $("#purpose_name").val(purpose.PurName);
          $(".remark_for_purpose").val(purpose.Rem);
          $("#action_type_for_purpose").val("edit");
          // Change modal title to Edit Donation Purpose
          $(".modalTitleDynamic").text("Edit Donation Purpose");
          // Show the modal
          $("#DonationPurposeModal").modal("show");
          removeValidationDesign_For_Purpose();
        } else {
          // Show error alert
          Swal.fire({
            icon: "error",
            title: "Error!",
            text: response.message,
          });
        }
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.error("AJAX Error: " + textStatus, errorThrown);

        // Show error alert
        Swal.fire({
          icon: "error",
          title: "Error!",
          text: "An error occurred while fetching the data.",
        });
      },
    });
  });


});


$("body").on("change", ".status-dropdown_new", function (e) {
  var id = $(this).data("id_for_update_purpose_status");

  
  
  var newStatus = $(this).val();
  $.ajax({
    type: "POST",
    url: "actions/donation_purpose/update_donation_purpose_status.php",
    data: {
      id: id,
      status: newStatus,
    },
    dataType: "json",
    success: function (response) {
      if (response.status === "success") {
        Swal.fire({
          icon: "success",
          title: "Success!",
          text: response.message,
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Error!",
          text: response.message,
        });
      }
    },
    error: function () {
      Swal.fire({
        icon: "error",
        title: "Error!",
        text: "An error occurred while updating the status.",
      });
    },
  });
});


$("body").on("click", ".deletePurpose", function (e) {
  var purposeId = $(this).data("id_for_delete_purpose");

  // Show confirmation dialog using SweetAlert
  Swal.fire({
    title: "Are you sure?",
    text: "You won't be able to revert this!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes, delete it!",
  }).then((result) => {
    if (result.isConfirmed) {
      // Proceed with the deletion
      $.ajax({
        type: "POST",
        url: "actions/donation_purpose/delete_donation_purpose.php", // Adjust the path to your PHP file
        data: {
          id: purposeId,
        },
        dataType: "json",
        success: function (response) {
          if (response.status === "success") {
            Swal.fire(
              "Deleted!",
              "Donation Purpose has been deleted.",
              "success"
            );
            // Optionally refresh the page or remove the row from the table
            setTimeout(() => {
              location.reload(); // Refreshes the page
            }, 1000);
          } else {
            Swal.fire({
              icon: "error",
              title: "Error!",
              text: response.message,
            });
          }
        },
        error: function (jqXHR, textStatus, errorThrown) {
          console.error("AJAX Error: " + textStatus, errorThrown);
          Swal.fire({
            icon: "error",
            title: "Error!",
            text: "An error occurred while deleting the donation purpose.",
          });
        },
      });
    }
  });
});
