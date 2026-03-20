jQuery(function($){
    function load_directory(page = 1) {
        var keyword = $('#bdp-search').val();
        var category = $('.bdp-tab.active').data('category') || $('#bdp-category').val();

        $.ajax({
            url: bdp_ajax.ajaxurl,
            type: 'POST',
            data: {
                action: 'bdp_search',
                keyword: keyword,
                category: category,
                page: page
            },
            success: function(response) {
                $('#bdp-results').html(response);
            }
        });
    }

    $('#bdp-search').on('keyup', function() {
        load_directory();
    });

    // Handle Tabs
    $('.bdp-tab').on('click', function() {
        $('.bdp-tab').removeClass('active');
        $(this).addClass('active');
        // Sync mobile dropdown
        $('#bdp-category').val($(this).data('category'));
        load_directory();
    });

    // Handle Mobile Dropdown
    $('#bdp-category').on('change', function() {
        var val = $(this).val();
        $('.bdp-tab').removeClass('active');
        $('.bdp-tab[data-category="' + val + '"]').addClass('active');
        load_directory();
    });

    $(document).on('click', '.bdp-pagination a', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        if (href) {
            const pageMatch = href.match(/paged=(\d+)/);
            const page = pageMatch ? pageMatch[1] : 1;
            load_directory(page);
            $('html, body').animate({
                scrollTop: $('.bdp-directory').offset().top - 100
            }, 500);
        }
    });

    load_directory();
});
