<!DOCTYPE html>
<
<!--[if (gte IE 9)|!(IE)]><!--><html lang="en"> <!--<![endif]-->
  


<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />


<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

<title>Futurify.Ai</title>


<script>
	if (!localStorage.frenify_skin) {
		localStorage.frenify_skin = 'dark';
	}
	if (!localStorage.frenify_panel) {
		localStorage.frenify_panel = '';
	}
	document.documentElement.setAttribute("data-techwave-skin", localStorage.frenify_skin);
	if(localStorage.frenify_panel !== ''){
		document.documentElement.classList.add(localStorage.frenify_panel);
	}
  	
</script>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com/">
<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@100;200;300;400;500;600;700;800;900&amp;family=Work+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
<!-- !Google Fonts -->

<!-- Styles -->
<link type="text/css" rel="stylesheet" href="public/assets/css/plugins8a54.css?ver=1.0.0" />
<link type="text/css" rel="stylesheet" href="public/assets/css/style8a54.css?ver=1.0.0" />
<!--[if lt IE 9]> <script type="text/javascript" src="js/modernizr.custom.js"></script> <![endif]-->
<!-- !Styles -->

</head>

<body>


<!-- Sign Up -->
<div class="techwave_fn_sign">
    <div class="sign__content">
        <!--<h1 class="logo">Designed by Frenify</h1>-->
        <div id="messageBox" style="display: block; background-color: white; border-radius: 5px; padding: 10px;">
            <?php if(isset($message)){echo "<h4 style='color:red;'>$message</h4>";} ?>
        </div>
        
        <!-- Sign In Form -->
        <form class="signup" id="signInForm" action="userlogin" method="post">
            <div class="form__content">
                <div class="form__title">Sign In</div>
                <div class="form__email">
                    <label for="email">Email</label>
                    <input type="text" class="input" id="email" name="email" placeholder="yourmail@example.com" required>
                </div>
                <div class="form__submit">
                    <label class="fn__submit">
                        <input type="submit" name="submit" value="Sign in">
                    </label>
                </div>
            </div>
        </form>
        
        <!-- Sign Up Form -->
        <form class="signup" id="signUpForm" style="display: none;">
            <div class="form__content">
                <div class="form__title">Sign Up</div>
                <div class="form__name">
                    <label for="name">Name</label>
                    <input type="text" class="input" id="name" name="name" placeholder="Your Name" required>
                </div>
                <div class="form__email">
                    <label for="email">Email</label>
                    <input type="text" class="input" id="email" name="email" placeholder="yourmail@example.com" required>
                </div>
                <div class="form__phone">
                    <label for="phone">Phone</label>
                    <input type="text" class="input" id="phone" name="phone" placeholder="Your Phone Number" required>
                </div>
                <div class="form__submit">
                    <label class="fn__submit">
                        <input type="submit" name="submit" value="Sign Up">
                    </label>
                </div>
            </div>
        </form>
        
        <div class="sign__desc">
            <p>Already have an account? <a href="#" id="showSignIn">Sign In</a></p>
        </div>
    </div>
</div>

<script>
    // Show Sign Up form when "Sign In" link is clicked
    document.getElementById('showSignIn').addEventListener('click', function(event) {
        event.preventDefault(); // Prevent default action of link
        document.getElementById('signInForm').style.display = 'none';
        document.getElementById('signUpForm').style.display = 'block';
    });
</script>



<!-- !Sign Up -->



<!-- Scripts -->
<script type="text/javascript" src="public/assets/js/jquery8a54.js?ver=1.0.0"></script>
<script type="text/javascript" src="public/assets/js/plugins8a54.js?ver=1.0.0"></script>
<!--[if lt IE 10]> <script type="text/javascript" src="js/ie8.js"></script> <![endif]-->
<script type="text/javascript" src="public/assets/js/init8a54.js?ver=1.0.0"></script>
<!-- !Scripts -->

</body>

<!-- Mirrored from frenify.com/work/envato/frenify/html/techwave/1/sign-up.php by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 13 Apr 2024 06:10:08 GMT -->
</html>