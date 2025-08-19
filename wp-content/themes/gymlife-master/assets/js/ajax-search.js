jQuery(document).ready(function ($) {
  $("#live-search-input").on("keyup", function () {
    let searchQuery = $(this).val();
    if (searchQuery.length > 2) {
      $.ajax({
        url: ajaxpagination.ajaxurl,
        type: "POST",
        data: {
          action: "live_search",
          query: searchQuery,
        },
        success: function (response) {
          $("#live-search-results").html(response).fadeIn();
        },
        error: function () {
          $("#live-search-results").html("<p>No results found.</p>").fadeIn();
        },
      });
    } else {
      $("#live-search-results").fadeOut();
    }
  });

  // Hide results when clicking outside
  $(document).on("click", function (e) {
    if (!$(e.target).closest("#live-search-form").length) {
      $("#live-search-results").fadeOut();
    }
  });
});
