$(function () {
    $("#student-form").on("submit", function (event) {
        let valid = true;

        $(".has-error").removeClass("has-error");

        const phone = $("#phone").val().trim();

        if (!/^[0-9]{10}$/.test(phone)) {
            $("#phone").addClass("has-error");
            valid = false;
        }

        for (let i = 1; i <= 6; i++) {
            const input = $("#subject" + i);
            const value = input.val();
            const mark = Number(value);

            if (value === "" || mark < 0 || mark > 100) {
                input.addClass("has-error");
                valid = false;
            }
        }

        const semester = Number($("#semester").val());

        if (semester < 1 || semester > 8) {
            $("#semester").addClass("has-error");
            valid = false;
        }

        if (!valid) {
            event.preventDefault();
            $(".has-error").first().trigger("focus");
        }
    });
});
