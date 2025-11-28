<?php include('header.php');?>
		<!-- !LEFT PANEL -->
	<style>
	    p{
	        font-size:15px;
	    }
.follow-us-container {
    display: flex;
    align-items: center;
}

.social-icons-container {
    display: flex;
    align-items: center;
    margin-left: 10px; /* Adjust horizontal spacing between "Follow Us" text and icons */
}

.social-icons-container a {
    margin-right: 12px;/* Adjust horizontal spacing between icons */
}

.social-icons-container img {
    width: 36px;
    height: 36px;
    object-fit: contain;
    vertical-align: middle; /* Align icons vertically */
}
.follow-us-container{
    display:flex;
    justify-content:flext-start;
    flex-wrap:no-wrap;
    align-items:flex-start;
}


.custom-select{
    display:none;
}
.category-heading{
    display:none;
}
#categorySearch{
    display:none;
}
#categoryList{
display:none;
}
.favourite{
    display:none;
}

@media only screen and (min-width: 1100px) {
    .techwave_fn_leftpanel {
display:none;    }
}


	</style>	
		
		<!-- CONTENT -->
		<div class="container-fluid" style="">
		
			<!-- PAGE (all pages go inside this div) -->
			<div class="techwave_fn_page">
				
				<!-- FAQ Page -->
				<div class="techwave_fn_contact_page">
					
					<!-- Page Title -->
					<div class="techwave_fn_pagetitle">
						<h2 class="title">Contact Us</h2>
					</div>
					<!-- !Page Title -->
					
					<div class="contactpage">
						<div class="container small">
							
							<p>Welcome to our Futurify website! Stay up-to-date with the latest advancements in artificial intelligence by registering with us. As a registered member, you'll gain access to exclusive content, receive notifications about new developments, and be part of our thriving AI community.</p>
							<p>To register, simply fill out the form below with your contact information. Your privacy is important to us, and we assure you that your information will be kept confidential and never shared with third parties.</p>
							
							<div class="fn_contact_form">
								<form  id="contact_form" autocomplete="off">
									<div class="input_list">
										<ul>
											<li>
												<input id="name" name="name"type="text" placeholder="Full Name *" />
											</li>
											<li>
												<input id="email"name="email" type="text" placeholder="Email *" />
											</li>
											<li>
												<input id="tel" name="phone" type="text" placeholder="Phone" />
											</li>
											<li>
												<!-- <textarea id="message" placeholder="Your Message *"></textarea> -->
											</li>
											<li>
												<div>
													<a id="send_message" href="#" class="techwave_fn_button">
														<span style="z-index:0;">Register</span>
													</a>
												</div>
											</li>
										</ul>
									</div>
									<div class="returnmessage" data-success="Your message has been received, We will contact you soon."></div>
									<div class="empty_notice"><span>! Please Fill Required Fields !</span></div>
								</form>
							</div>
							<div class="fn__space__30"></div>
							
							<hr data-h="2">
							<div class="fn__space__10"></div>
							<p>In case you prefer to contact us through other means, you can also find our phone number and mailing address listed below. We strive to provide exceptional customer service and ensure that your experience with us is seamless.</p>
							<p>Thank you for choosing us as your trusted resource. We look forward to hearing from you!</p>
							<p>Contact Information:<br>
														Land-line: <span class="heading_color">011-4987348</span><br>

							Phone: <span class="heading_color">09873550688</span><br>
							Address: <span class="heading_color">66,2nd Floor, South Patel Nagar, New Delhi, Delhi 110008</span></p>
							<div class="follow-us-container">
								<div><h3>Follow Us:-</h3></div>
								<div class="social-icons-container">
								<?php foreach ($socialmedia as $social): ?>
									<?php if (!empty($social['hyperlink']) && !empty($social['image'])): ?>
										<a href="<?= $social['hyperlink'] ?>" target="_blank"><img src="<?= base_url('public/uploads/' . $social['image']) ?>" class="custom-icon"></a>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>

							</div>



						</div>
					</div>
					
					
				</div>
				<!-- !FAQ Page -->
				
			</div>
			<!-- !PAGE (all pages go inside this div) -->
			
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14003.98776381129!2d77.1653228689674!3d28.659810261695082!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d033a4ec412a1%3A0x1bd1225f88677618!2sAllegient%20Unified%20Technology%20Pvt.%20Ltd.!5e0!3m2!1sen!2sin!4v1714110630884!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			<!-- FOOTER (inside the content) -->
			
			<!-- !FOOTER (inside the content) -->
			
		</div>
		<!-- !CONTENT -->
		
		
	</div>
</div>
<!-- !MAIN WRAPPER -->



<!-- Scripts -->

<!-- !Scripts -->
<script>$("#send_message").click(function(e){
	var formdata = $("#contact_form").serialize();
	e.preventDefault();
	$.ajax({
		url:'<?= base_url('user-register');?>',
		method:'post',
		data:formdata,
		success:function(resp){
           if(resp.status=='success'){

			swal({
               title: "Successfull",
               text: "You registered successfully",
               icon: "success",
               button: "Ok!",
             });
		   }
		   else{
				swal({
				title: "Error",
               text: 'Please fill the valid details' ,
               icon: "error",
               button: "Ok!",
             });
		   }
		}
	})
})</script>
<script>
    $(document).ready(function() {
        // Toggle sidebar when clicking on the sideclick icon
        $("#sideclick").click(function(event) {
            event.stopPropagation();
            if ($(this).hasClass('fa-bars')) {
                $(".techwave_fn_leftpanel").css('left', '0px');
                $(this).removeClass('fa-bars').addClass('fa-times');
            } else if ($(this).hasClass('fa-times')) {
                $(".techwave_fn_leftpanel").css('left', '-300px');
                $(this).removeClass('fa-times').addClass('fa-bars');
            }
        });

        // Close sidebar when clicking outside the sidebar
        $(document).on("click", function(event) {
            if ($(window).width() < 700) { // Check window width
                if (!$(event.target).closest('.techwave_fn_leftpanel').length && !$(event.target).is('#sideclick')) {
                    $(".techwave_fn_leftpanel").css('left', '-300px');
                    $("#sideclick").removeClass('fa-times').addClass('fa-bars');
                }
            }
        });
    });
    
</script>
</body>

<!-- Mirrored from frenify.com/work/envato/frenify/html/techwave/1/contact.php by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 13 Apr 2024 06:10:07 GMT -->
</html>