jQuery(document).ready(function ($) {
  $(document).on("click", "#submit-comment", function (e) {
    e.preventDefault();
    let formData = $("#custom-comment-form").serialize();
    $.ajax({
      url: ajaxpagination.ajaxurl,
      type: "POST",
      data: formData + "&action=handle_custom_comment_form_submission",

      success: function (response) {
        let res = JSON.parse(response);
        if (res.status === "error") {
          toastr.error(res.message, "error");
        } else if (res.status === "success") {
          toastr.success(res.message, "success");
        }
      },
    });
  });
});
