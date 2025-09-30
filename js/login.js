$(document).ready(function(){
    $("#loginForm").submit(function(e){
        e.preventDefault(); // prevent form submission
        $.ajax({
            url: "php/login.php",
            type: "POST",
            data: $(this).serialize(),
            success: function(response){
                let res = JSON.parse(response);
                if(res.status === "success"){
                    // save user session in localStorage
                    localStorage.setItem("user_id", res.user_id);
                    window.location = "profile.html";
                } else {
                    alert(res.message);
                }
            }
        });
    });
});
