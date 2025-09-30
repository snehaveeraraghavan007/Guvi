$(document).ready(function () {
    // Load profile data from localStorage
    let user = JSON.parse(localStorage.getItem("user"));
    if (!user) {
        alert("⚠ Please login first!");
        window.location.href = "login.html";
    } else {
        $("#username").val(user.username);
        $("#email").val(user.email);

        // Load extra details from DB
        $.ajax({
            url: "php/profile.php",
            method: "POST",
            data: { action: "fetch", email: user.email },
            success: function (response) {
                let data = JSON.parse(response);
                if (data.success) {
                    $("#age").val(data.user.age);
                    $("#dob").val(data.user.dob);
                    $("#contact").val(data.user.contact);
                }
            }
        });
    }

    // Update profile via AJAX
    $("#profileForm").submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: "php/profile.php",
            method: "POST",
            data: {
                action: "update",
                email: $("#email").val(),
                age: $("#age").val(),
                dob: $("#dob").val(),
                contact: $("#contact").val()
            },
            success: function (response) {
                let data = JSON.parse(response);
                if (data.success) {
                    alert("✅ Profile updated successfully!");
                } else {
                    alert("❌ Update failed!");
                }
            }
        });
    });
});
