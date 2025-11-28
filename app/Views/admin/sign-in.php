<!DOCTYPE html>
<html lang="en"> 
  


<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<meta name="description" content="Futurify">
<meta name="author" content="Futurify">

<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<link rel="icon" href="public\include\img\logo000.png" type="image/x-icon">
<title>Sign In - Futurify</title>




<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com/">
<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@100;200;300;400;500;600;700;800;900&amp;family=Work+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
<!-- !Google Fonts -->

<!-- Styles -->
<link type="text/css" rel="stylesheet" href="<?php echo base_url('');?>public/assets/css/plugins8a54.css?ver=1.0.0" />
<link type="text/css" rel="stylesheet" href="<?php echo base_url('');?>public/assets/css/style8a54.css?ver=1.0.0" />
<!--[if lt IE 9]> <script type="text/javascript" src="js/modernizr.custom.js"></script> <![endif]-->
<!-- !Styles -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

</head>

<body>


<!-- Sign In -->
<div class="techwave_fn_sign">
	
	<div class="sign__content">
		<!--<h1 >Designed by Futurify</h1>-->
		<form id="loginform">
			<div class="form__content">
				<div class="form__title">Sign In</div>
				<div class="form__username">
					<label for="user_login">Email</label>
					<input type="text" class="input" id="user_login" name="email" autocapitalize="off" autocomplete="username" aria-describedby="login-message">
				</div>
				<div class="form__pass">
					<div class="pass_lab">
						<label for="user_password">Password</label>
						<a href="#">Forget Password?</a>
					</div>
					<input type="password" id="user_password" name="password" autocomplete="current-password" spellcheck="false">
				</div>
				<div class="form__submit">
                    <label class="fn__submit">
                        <button  name="submit" id="submitbtn" style="width:100%; border:none; background:none; height:4%; cursor:pointer;">Sign In</button>
                          </label>
                        </div>

				<div class="form__alternative">
					<div class="fn__lined_text">
						<div class="line"></div>
						<!-- <div class="text">Or</div> -->
						<div class="line"></div>
					</div>
					<!-- <a href="#" class="techwave_fn_button"><span>Sign in with Google</span></a> -->
				</div>
			</div>
		</form>
		<div class="sign__desc">
			<p>Not a member? <a href="sign-up.php">Sign Up</a></p>
		</div>
	</div>
	
</div>
<!-- !Sign In -->



<!-- Scripts -->
<script type="text/javascript" src="public/assets/js/jquery8a54.js?ver=1.0.0"></script>
<script type="text/javascript" src="public/assets/js/plugins8a54.js?ver=1.0.0"></script>
<!--[if lt IE 10]> <script type="text/javascript" src="js/ie8.js"></script> <![endif]-->
<script type="text/javascript" src="public/assets/js/init8a54.js?ver=1.0.0"></script>
<!-- !Scripts -->
<script>
           $("#submitbtn").click(function(e){
			e.preventDefault();
			var formdata = $("#loginform").serialize();
			$.ajax({
				url:'<?php echo base_url('userauth');?>',
				data:formdata,
				method:'post',
				success:function(resp){
				
                    if(resp=='success'){
						
						location.href='<?php echo base_url('dashboard');?>';
					}
					else{
						alert('Something went wrong');
					}
				}
			})

		   })
	</script>


</body>


</html>