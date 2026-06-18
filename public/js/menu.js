$(document).ready(function() {
    $('.bars').click(function(e) {
        e.preventDefault();
        $('body').toggleClass('sidebar-open');
    });

    $(document).click(function(e) {
        if ($('body').hasClass('sidebar-open')) {
            if (!$(e.target).closest('.sidebar').length && !$(e.target).closest('.bars').length) {
                $('body').removeClass('sidebar-open');
            }
        }
    });

    $('#btnSalir').click(function(e) {
        e.preventDefault();
        App.api('auth', { action: 'logout' }, function(resp) {
            window.location.href = resp.url;
        });
    });
});
