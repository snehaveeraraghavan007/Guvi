$(document).ready(function(){
    $("#registerForm").submit(function(e){
        e.preventDefault(); // prevent default form submission
        $.ajax({
            url: "php/register.php",
            type: "POST",
            data: $(this).serialize(),
            success: function(response){
                alert(response);
                if(response === "Registration Successful"){
                    window.location = "login.html";
                }
            }
        });
    });
});
