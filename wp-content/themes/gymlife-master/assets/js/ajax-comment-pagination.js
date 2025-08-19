jQuery(document).ready(function ($) {
  $(document).on("click", "#load-more-comments", function (e) {
    e.preventDefault();

    const button = $(this);
    const postId = button.data("post-id");
    const offset = parseInt(button.data("offset"));

    $.ajax({
      url: ajaxpagination.ajaxurl,
      type: "POST",
      data: {
        action: "load_more_comments",
        post_id: postId,
        offset: offset,
      },
      success: function (response) {
        console.log("Response:", response);
        $(".comment-list").append(response);
        button.data("offset", offset + 2);
        if ($.trim(response) === "") {
          button.hide();
        }
      },
    });
  });
});
