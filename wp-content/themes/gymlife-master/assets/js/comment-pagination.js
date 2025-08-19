jQuery(document).ready(function ($) {
  // Handle "Load More Comments" button click
  $(document).on("click", "#load-more-comments", function (e) {
    e.preventDefault();

    const button = $(this);
    const postId = button.data("post-id");
    const offset = parseInt(button.data("offset"));

    // Send AJAX request
    $.ajax({
      url: ajaxpagination.ajaxurl, // Use the localized AJAX URL
      type: "POST",
      data: {
        action: "load_more_comments", // Action name in PHP
        post_id: postId,
        offset: offset,
      },
      success: function (response) {
        console.log("Response:", response);
      
        // Append the new comments to the comment list
        $(".comment-list").append(response);
         // Log updated comments
        // Update the offset
        button.data("offset", offset + 2);
        // Hide the button if no more comments are available
        if ($.trim(response) === "") {
          button.hide();
        }
      },
    });
  });
});
