$(document).ready(function () {
    $("section").hover(
        function () {
            $(this).css("background", "#e3f2fd");
        },
        function () {
            $(this).css("background", "white");
        }
    );
});
