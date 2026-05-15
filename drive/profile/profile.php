	<?php

		require("../php/db.php");
		session_start();

		if(!empty($_SESSION['users']))

		{	


				$email = $_SESSION['users'];
					$fetch_data = $db->query("SELECT * FROM users WHERE email = '$email'");

					$aa = $fetch_data->fetch_assoc();
					$user_id = $aa['id'];

					$username = $aa['name'];
					$user_idd = $aa['id'];

					$userId = "users_".$user_id;

					$total_storage = $aa['total_storage'];






					




				

		}
		else
		{
			header("Location: ../index.php");
		}

	?>

	<!DOCTYPE html>
	<html>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

		<link rel="stylesheet" type="text/css" href="profile.CSS">

		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />


		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />


		<title>profile</title>

		<style>
			.thumb 
	{
		width:75px;
		height:75px;

	}
		</style>
	</head>
	<body>

		

		<div class="container-fluid border">
			
			<div class="row">
				<nav class="navbar navbar-expand-lg bg-body-tertiary shadow">
	  <div class="container-fluid">
	    <a class="navbar-brand" href="#">DRIVE</a>
	    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
	      <span class="navbar-toggler-icon"></span>
	    </button>
	    <div class="collapse navbar-collapse" id="navbarSupportedContent">
	      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
	        
	       
	        
	      </ul>
	      <form class="d-flex" role="search">
	        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
	        <a href="../index.php"><button class="btn btn-danger logout" type="submit">Logout</button></a>
	      </form>
	    </div>
	  </div>
	</nav>
			</div>


			<div class="row mt-2">
				

				<div class="col-md-3 border left">

						<div class="profile_box mt-4">

							<div class="profile">
							<form id="profileForm" enctype="multipart/form-data">
	    <input type="file" name="profile_pic" class="profile_pic">
	</form>
									<i class="fa fa-user" aria-hidden="true"></i>
									<img src="../profile_pics/<?php echo $profiledata_pic; ?>" style="width:170px; height:170px; border-radius:50%; object-fit:cover; margin-top:-20px;">
										
							</div>


							</div>
							<h1 class="ms-5"><?php  echo $username?></h1>
							
							<form class="p-0" id="upload_files_form">

								<div class="btn btn-primary p-0 m-0 w-80"> 
										<input type="file" name="upload_files" style="opacity:" class="upload__files">
								</div>


									<ul class="my_menu">
										<li class="menu" p_link="files">my files </li>
										<li class="menu" p_link="plans">Plans</li>


										
									</ul>
								
							</form>

										<?php
											$size_data = $db->query("SELECT * FROM $userId");
												
																$total_size = 0;
														while($aa_size = $size_data->fetch_assoc())	
														{
															$aa_size_data = $aa_size['file_size'];
															
															 $total_size += $aa_size_data;

		   													 // Total size add
		    												
														}	

														

										?>




												<?php 
												
													$used_size = round(($total_size/$total_storage)*100, 2);
													

												?>			

							<div class="btn btn-primary mt-4 p-0">
								<div class="used_strge rounded" style="width:<?php echo $used_size; ?>%;
		background-color: red;
		margin: 0;">

	Storage
			</div>
			
							</div>

							<p class="storage_info text-center"><?php echo $total_size;?>Mb / <?php echo $total_storage?>Mb </p>

				</div>
				<div class="col-md-9 border right">
						

						<p class="mt-4 content">

								

						</p>	

				</div>
			</div>


		</div>



	<script>
		
		$(document).ready(function(){
	    $(".profile_pic").on('change', function(){

	        var formData = new FormData($("#profileForm")[0]);

	        $.ajax({
	            type: "POST",
	            url : "../php/profile_upload.php",
	            data : formData,
	            contentType : false,
	            processData : false,

	            success:function(response)
	            {
	                alert(response);
	            } 
	        });
	    });



	    $(".upload__files").on('change',function(){
	    	var form_data = new FormData($("#upload_files_form")[0]);

	    	$.ajax({
	    		type: "POST",
	    		url : "../php/upload_files.php",
	    		data : form_data,
	    		contentType : false,
	    		processData : false,

	    		success:function(response){
	    				alert(response);

	    		}
	    		
	    	})
	    })


	    $(".logout").on('click',function(e){
	    	e.preventDefault();
	    	$.ajax({
	    		type : "POST",
	    		url :"../php/logout.php",
	    		success:function(response)
	    		{
	    			if(response.trim() == "success")
	    			{
	    				window.location.replace("../index.php");
	    			}
	    		}
	    	})
	    })

	    $(".menu").each(function(){
	    	$(this).click(function(){
	    		var  a = $(this).attr("p_link");
	    		$.ajax({
	    			type:"POST",
	    			url:"../php/pages/"+a+".php",


	    			success:function(response)
	    			{
	    				$(".content").html(response);
	    			}
	    		})
	    	})
	    })

	});
	</script>

	</body>
	</html>




	 