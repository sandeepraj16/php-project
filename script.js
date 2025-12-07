$(document).ready(function () {
    $("#regForm").submit(function (e) {
        
        let name = $("#name").val().trim();
        let email = $("#email").val().trim();
        let address = $("#address").val().trim();
        let course = $("#course").val().trim();
        let error = $("#error");

        if (name === "" || email === "" || address === "" || course === "") {
            error.text("All fields are required.");
            e.preventDefault();
            return false;
        }

        // Email format validation
        let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
        if (!email.match(emailPattern)) {
            error.text("Enter a valid email address.");
            e.preventDefault();
            return false;
        }

        error.text("");
        return true;
    });
});
