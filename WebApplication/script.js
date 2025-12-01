$(document).ready(function () {

    $("#appForm").on("submit", function () {
        let valid = true;

        $("#appForm input, #appForm select, #appForm textarea").each(function () {
            if ($(this).val().trim() === "") {
                $(this).css("border", "1px solid red");
                valid = false;
            } else {
                $(this).css("border", "1px solid #aaa");
            }
        });

        return valid; // allow or block form submission
    });

});
