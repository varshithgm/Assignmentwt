$(document).ready(function () {
    $('#current-year').text(new Date().getFullYear());

    $('.menu-toggle').on('click', function () {
        $('.main-nav').toggleClass('open');
    });

    $('#print-page').on('click', function () {
        window.print();
    });
});