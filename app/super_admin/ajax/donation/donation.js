function removeValidationDesign() {
  // Remove is-invalid class from all form inputs
  document.querySelectorAll(".is-invalid").forEach((element) => {
    element.classList.remove("is-invalid");
  });

  // Clear all error messages
  document.querySelectorAll(".text-danger").forEach((element) => {
    element.textContent = "";
  });
}



function clearFormFields() {
  $(".modalTitleDynamic").text("Donor Entry");
  $("#donation_id").val("");
  $("#action_type").val("add");
  $("#donationStore")[0].reset();
  $("#donor_id_for_donation").val("").trigger("change");
  $("#donation_purpose_id").val("").trigger("change");
  removeValidationDesign();
}

$(document).ready(function () {
  // Initialize Select2 for donor_id and donation_purpose_id
  $("#donor_id_for_donation").select2({
    placeholder: "Select Donor Name",
    dropdownParent: $(".donation_entry_modal"),
  });

  $("#donation_purpose_id").select2({
    placeholder: "Select Donation Purpose",
    dropdownParent: $(".donation_entry_modal"),
  });

  // Setup form validation
  $("#donationStore").validate({
    errorClass: "is-invalid", // Use Bootstrap's is-invalid class for error styling
    errorElement: "div", // Error elements should be styled as divs
    rules: {
      donor_id_for_donation: {
        required: true,
      },
      donation_purpose_id: {
        required: true,
      },
      reference_no: {
        required: true,
      },
      receipt_no: {
        required: true,
      },
      donation_date: {
        required: true,
      },
      payment_method: {
        required: true,
      },
      amount: {
        required: true,
      }
    },
    messages: {
      donor_id_for_donation: {
        required:
          "<span class='text-danger'>Select a donor is required.</span>",
      },
      donation_purpose_id: {
        required:
          "<span class='text-danger'>Select a donation purpose is required.</span>",
      },
      receipt_no: {
        required: "<span class='text-danger'>Receipt No is required.</span>",
      },
      donation_date: {
        required:
          "<span class='text-danger'>Select a donation date is required.</span>",
      },
      payment_method: {
        required:
          "<span class='text-danger'>Select a payment method is required.</span>",
      },
      amount: {
        required: "<span class='text-danger'>Amount is required.</span>",
      }
    },
    errorPlacement: function (error, element) {
      if (element.hasClass("select2-hidden-accessible")) {
        error.insertAfter(element.next(".select2-container"));
      } else {
        error.insertAfter(element);
      }
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass(errorClass).removeClass(validClass);
      if ($(element).hasClass("select2-hidden-accessible")) {
        $(element).next(".select2-container").addClass(errorClass);
      }
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass(errorClass).addClass(validClass);
      if ($(element).hasClass("select2-hidden-accessible")) {
        $(element).next(".select2-container").removeClass(errorClass);
      }
    },
    submitHandler: function (form) {
      // Disable the submit button and show loading state
      $("#DonationEntryBtn").prop("disabled", true);
      $("#DonationEntryText").addClass("d-none");
      $("#DonationEntryLoader").removeClass("d-none");
      // Create a FormData object from the form
      var formData = new FormData(form);

      $.ajax({
        type: "POST",
        url: "actions/donation/add_donation.php",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
          var jsonResponse = JSON.parse(response);
          // Enable the submit button and hide loading state
          $("#DonationEntryBtn").prop("disabled", false);
          $("#DonationEntryLoader").addClass("d-none");
          $("#DonationEntryText").removeClass("d-none");

          if (jsonResponse.status === "success") {
            $("#donationStore")[0].reset();
            Swal.fire({
              icon: "success",
              title: "Success!",
              text: jsonResponse.message,
            });
            setTimeout(() => {
              location.reload();
            }, 1000);
          } else {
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
          $("#DonationEntryBtn").prop("disabled", false);
          $("#DonationEntryLoader").addClass("d-none");
          $("#DonationEntryText").removeClass("d-none");

          Swal.fire({
            icon: "error",
            title: "Error!",
            text: "An error occurred while saving the donation.",
          });
        },
      });
    },
  });

  // Handle form submission
  $("body").on("click", "#DonationEntryBtn", function (e) {
    e.preventDefault(); // Prevent default button action
    $("#donationStore").submit(); // Manually trigger form submission with validation
  });
});

$("body").on("click", ".editDonation", function (e) {
  var donationId = $(this).data("id_for_donation_edit");
    console.log('donationId', donationId);
    
  
  // Fetch the existing data for the selected donation
  $.ajax({
    type: "POST",
    url: "actions/donation/get_donation.php", // Adjust the path to your PHP file
    data: {
      id: donationId,
    },
    dataType: "json",
    success: function (response) {
      if (response.status === "success") {
        var donation = response.data;
        console.log("donation", donation);
        // Format the date for the input field
        var formattedDate = new Date(donation.DonDate);
        var year = formattedDate.getFullYear();
        var month = ("0" + (formattedDate.getMonth() + 1)).slice(-2); // Adding 1 because getMonth() returns 0-based index
        var day = ("0" + formattedDate.getDate()).slice(-2);
        var formattedDateString = `${year}-${month}-${day}`;
        console.log("formattedDateString", formattedDateString);
       // Set the selected donor
       $("#donor_id_for_donation").val(donation.DID);

       // Set the selected donation purpose
       $("#donation_purpose_id").val(donation.DonPur);

        $("#donation_id").val(donation.TranID);
        $("#receipt_no").val(donation.RecNo);
        $("#donation_date").val(formattedDateString); // Set formatted date
        $("#payment_method").val(donation.PayMode);
        $("#amount").val(donation.Amo);
        $("#remark").val(donation.Rem);
        $("#total_donated_amount_for_display").val(donation.ToAmt);
        $("#total_donated_amount").val(donation.ToAmt);
        $("#DCN1").val(donation.DCN1);
        $("#action_type").val("edit");

        // Change modal title to Edit Donation
        $(".modalTitleDynamic").text("Edit Donor");

        // Show the modal

        $("#DonationPurposeModal").modal("show");
           // Force a re-render of the select element to reflect changes
           $("#donor_id_for_donation").trigger('change');
           $("#donation_purpose_id").trigger('change');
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
$("body").on("click", ".deleteDonation", function (e) {

    
  var donationId = $(this).data("id_for_donation_delete");
   
  
    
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
        url: "actions/donation/delete_donation.php", // Adjust the path to your PHP file
        data: {
          id: donationId,
        },
        dataType: "json",
        success: function (response) {
          if (response.status === "success") {
            Swal.fire("Deleted!", "Donation has been deleted.", "success");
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

$(document).ready(function () {

  $("#donor_id_for_donation").change(function () {
      // Remove the 'is-invalid' class from the parent div
      $("#donor_id_for_donation-error").removeClass("is-invalid");
    
      // Clear the content of the span tag inside the div
      $("#donor_id_for_donation-error span.text-danger").text("");
    var donorId = $(this).val();
    console.log('donorId', donorId);
    
    if (donorId) {
      $.ajax({
        type: "POST",
        url: "actions/donors/get_donor_details.php",
        data: { id: donorId },
        dataType: "json",
        success: function (response) {
          if (response.status === "success") {
            var data = response.data;
            $("#total_donated_amount_for_display").val(getDisplayValue(data.DonatedAmt));
            $("#total_donated_amount").val(getDisplayValue(data.DonatedAmt));
            $("#DCN1").val(getDisplayValue(data.DCN1));
          } else {
            alert("Failed to fetch donor details");
          }
        },
        error: function (xhr, status, error) {
          console.error("AJAX Error:", error);
          alert("AJAX Error: Failed to fetch donor details");
        },
      });
    } else {
      // Clear the fields if no donor is selected
      $("#total_donated_amount").val("");
      $("#DCN1").val("");
    }
  });

  // Utility function to handle undefined or null values
  function getDisplayValue(value) {
    return value !== undefined && value !== null && value.trim() !== ""
      ? value
      : "N/A";
  }

  $('#donation_purpose_id').change(function (e) { 
    e.preventDefault();
      // Remove the 'is-invalid' class from the parent div
      $("#donation_purpose_id-error").removeClass("is-invalid");
    
      // Clear the content of the span tag inside the div
      $("#donation_purpose_id-error span.text-danger").text("");
  });


});
