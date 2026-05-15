$(document).ready(function(){
	$("#email").on('input',function(){
		$("#loading").removeClass("d-none");
	})

	// end loading on email


	$("#email").on('change',function(){


		

		var email = $("#email").val();

		$.ajax({

			type : "POST",
			url : "php/email_authocation.php",
			data : {email: email},

			success:function(response)
			{
				if(response.trim() == "notfound")
				{
						$("#loading i")
					.removeClass("fa-spinner fa-spin")
					.addClass("fa-check-circle text-success");
					$("#send_otp").removeClass("d-none")


				}
				else
				{
					$("#loading i").removeClass("fa-spinner fa-spin")
					.addClass("fa-times-circle text-danger");
					$("#singup_btn").addClass("disabled btn-secondary");







				}


			}
		})

		// email authentication ../



			

	})

	// send otp btn 



			})

//otp check button 


// signup btn 

	$("#signup_frm").on('submit',function(e){
		e.preventDefault();
		var username = $("#username").val();
		var user_email = $("#email").val();
		var password = $("#password").val();


		$.ajax({
			type : "POST",
			url : "php/signup.php",
			data : {username:username, user_email:user_email, password:password},
			success:function(response)
			{
				alert(response);
			}
		})
	})







$("#login_btn").on('click',function(){
	const myModal = new bootstrap.Modal(document.getElementById('myModal'));
	myModal.show();

})


$("#login_user_btn").on('click',function(){
	var login_user = $("#login_user").val();
	var login_password = $("#login_password").val();

	$.ajax({
		type : "POST",
		url : "php/login.php",
		data : {login_user: login_user, login_password: login_password},

		success:function(response)
		{
			if(response.trim() == "success")
			{
				window.location.href = "profile/profile.php";
			}
		}
	})
	
	
})





	



