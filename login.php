<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
include('./db_connect.php');
?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Login | WLFOODS  SYSTEM</title>
 	

<?php include('./header.php'); ?>
<?php 
if(isset($_SESSION['login_id']))
header("location:index.php?page=home");

?>

</head>
<style>
	
		
	
	body{
		width: 100%;
	    height: calc(100%);
	    position: fixed;
	    top:0;
	    left: 0
	
	}
	main#main{
		width:100%;
		height: calc(100%);
		display: flex;
	}
	img{
		width:40%;
		height:40%;
		object-fit: cover;
	}

</style>

<body class style="background-image: url('image/login_bg.jpg');
background-repeat:no-repeat;

background-size:cover;">


<div class="p-3 mb-2 text-white center-screen" 
	style=" width:500px;  background-color: rgba(0, 0, 0, 0.4); border-radius: 25px;
  		-webkit-backdrop-filter: blur(5px);
 		backdrop-filter: blur(5px);
  		padding: 50px;   
		position: absolute;
      	top: 50%;
      	left: 50%;
      	margin-right: -50%;
      	transform: translate(-50%, -50%);
		  min-height: 100px;
		overflow: hidden;">

		<image src="logo.png" style="display: block;
			margin-left: auto;
			margin-right: auto;
			width: 70%;">
			
		<form id="login-form" >
			<div class="form-group">
				<label for="username" class="control-label text-light">Username</label>
				<input type="text" id="username" name="username" class="form-control form-control-sm">
			</div>
			<div class="form-group">
				<label for="password" class="control-label text-light">Password</label>
				<input type="password" id="password" name="password" class="form-control form-control-sm">
			</div>
		  	<div class="form-group">
  				<label for="password" class="control-label text-light">Type</label>
  				<select class="custom-select custom-select-sm" name="type">
				  	
					<option value="3">USER</option>
					<option value="4">PURCHASING</option>
  					<option value="2">ADMIN</option>
  					<option value="1">SUPER ADMIN</option>
  								
  				</select>
  			</div>
				<center><button class="btn-sm btn-block btn-wave col-md-4 btn-primary">Login</button></center>
  			</form>
	</div>


</body>
<script>
	$('#login-form').submit(function(e){
		e.preventDefault()
		$('#login-form button[type="button"]').attr('disabled',true).html('Logging in...');
		if($(this).find('.alert-danger').length > 0 )
			$(this).find('.alert-danger').remove();
		$.ajax({
			url:'ajax.php?action=login',
			method:'POST',
			data:$(this).serialize(),
			error:err=>{
				console.log(err)
		$('#login-form button[type="button"]').removeAttr('disabled').html('Login');

			},
			success:function(resp){
				if(resp == 1){
					location.href ='index.php?page=home';
				}else{
					$('#login-form').prepend('<div class="alert alert-danger">Username or password is incorrect.</div>')
					$('#login-form button[type="button"]').removeAttr('disabled').html('Login');
					
				}
			}
		})
	})
	$('.number').on('input',function(){
        var val = $(this).val()
        val = val.replace(/[^0-9 \,]/, '');
        $(this).val(val)
    })
</script>	
</html>