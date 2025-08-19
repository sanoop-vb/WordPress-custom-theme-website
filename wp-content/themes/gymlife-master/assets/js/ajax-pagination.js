$(document).ready(function ($) {

  function loadBlogPage(page, searchQuery) {
    let postContainer = $("#post-container");
    let taxonomy = postContainer.data("taxonomy");
    let term = postContainer.data("term");
    $.ajax({
      url: ajaxpagination.ajaxurl,
      type: "POST",
      data: {
        action: "load_blog_posts_by_ajax",
        page: page,
        taxonomy: taxonomy,
        term: term,
        postPerPage: 2,
        s: searchQuery,
      },
      success: function (response) {
        $("#post-container").html(response);
        $("html, body").animate(
          { scrollTop: $("#post-container").offset().top },
          300
        );
      },
    });
  }

  $(document).on("click", ".page-numbers", function (e) {
    e.preventDefault();

    let page = $(this).text();
    let parentDivElement = $(this).parent();
    let currentPage = parentDivElement.data("paged");
    if ($(this).hasClass("next")) {
      page = currentPage + 1;
    }
    if ($(this).hasClass("prev")) {
      page = currentPage - 1;
    }

    let searchQuery = $('#post-container').data('search-query');
    let search = searchQuery ? '&s=' + encodeURIComponent(searchQuery) : '';
    let newUrl = '?paged=' + page + search;

    loadBlogPage(page, searchQuery);

    // Update the URL for browser history, including search query if present
    history.pushState({page: page, search: searchQuery}, '', newUrl);
  });

  // Handle browser back/forward buttons
  window.addEventListener('popstate', function(event) {
    let page = 1;
    let searchQuery = '';
    if (event.state && event.state.page) {
      page = event.state.page;
      searchQuery = event.state.search || '';
    } else {
      let match = window.location.search.match(/paged=(\d+)/);
      if (match) page = parseInt(match[1]);
      let searchMatch = window.location.search.match(/s=([^&]+)/);
      if (searchMatch) searchQuery = decodeURIComponent(searchMatch[1]);
    }
    loadBlogPage(page, searchQuery);
  });

});