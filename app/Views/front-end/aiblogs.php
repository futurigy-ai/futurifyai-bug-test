<?php include('header.php');?>
		
		<!-- CONTENT -->

        <div class="techwave_fn_models_page container-fluid" >
			<!-- PAGE (all pages go inside this div) -->
			
				
            <div class="fn__title_holder">
						<div class="container-fluid" style="margin-top:10vh;">
							<h3>Ai Blogs</h3>
						</div>
					</div>
<style>.fn__title_holder {
    text-align: center;
}

.title {
    margin: 0; /* Remove default margin */
}

.model_item_container {
    max-height: 1220px; /* Adjust the maximum height as needed */
    overflow: hidden;
}

.model_item_container .img, .model_item_container .text {
    overflow-y: auto;
    max-height: 100%;
}

.model_item_container .img img {
    height: 180px;
    width: 100%;
}

.model_item_container .text {
    padding: 0 10px; /* Add padding as needed */
}
.fn__model_item {
    width: 520px;
    margin-bottom: 70px;
    height: auto; /* Height ko auto set karein */
    overflow: auto; /* Content overflow ko handle karne ke liye */
}

.container {
 
    width: 100%; 
    max-width: 1200px;
    margin: 0 0; 
}


@media screen and (max-width: 1600px) {
    .container {
        margin-left: 10px; 
    }
}
@media screen and (max-width: 1200px) {
    .container {
        margin-left: 10px; 
    }
}
@media(max-width:400px) {
    .container {
        margin: 0px !important; 
        padding:0px !important;
    }
    .fn__model_item{

	width:360px !important;
	min-width:340px;
	margin-left:-20px !important;
	max-height:auto !important;
	
}
.content .img{
    height:80px !important;
    
}

	
}
.item{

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
						
<div class="container-fluid" style="">
    <div class="models__content">
		<div class="models__results">
			<div class="fn__preloader">
			    <div class="icon"></div>
				<div class="text">Loading</div>
			</div>
									
			<div class="fn__tabs_content">
				<div id="tab1" class="tab__item active " style="margin-left:10vw; margin-right:10vw;">
					<?php  foreach($ai_blogsdate as $blogdate){ 
						$timestamp = strtotime($blogdate['created_at']);
                        $formatted_date = date("j F Y", $timestamp);?>
						<p><?=$formatted_date;?></p>
						<hr>
    						<ul class="fn__model_items" style="display:flex; justify-content:flex-start; flex-wrap:no-wrap;">
                                <?php  foreach($ai_blogs as $blog){ if($blog['created_at']==$blogdate['created_at']){?>									
                                <li class="fn__model_item">
                                    <div class="item model_item_container">										
                                        <div class="item">
                                                            <!--<a href="#" class="fn__bookmark has__bookmark">-->
                                                                <!--<img src="<?php echo base_url(''); ?>assets/svg/bookmark.svg" alt="" class="fn__svg hasntbook">-->
                                                                <!--<img src="<?php echo base_url(''); ?>assets/svg/bookmarked.svg" alt="" class="fn__svg hasbook">-->
                                                            <!--</a>-->
                                                    		
                                            <div class="content">
                                                <div class="img" style="float: left; width: 25%;">
                                                    <img src="public/uploads/<?= $blog['image'];?>" alt="" style="height: 100%; width: auto;">
                                                </div>
                                                <div class="text" style="float: right; width: 75%;">
                                                    <div class="item__info">
                                                        <h3 class="title"><?= $blog['title'];?></h3>
                                                        <p class="desc cont"><?= $blog['content'];?></p>
                                                                        <!--<a href="javascript:void(0)" onclick="myFunction()" id="myBtn">Read more</a>-->
                                                    </div>
                                                    <div class="item__author">
                                                        <!--<img src="public/uploads/<?= $blog['image'];?>" alt="">-->
                                                        <h3 class="author_name readmorebtn" style="cursor:pointer;">Read more</h3>&nbsp;
                                                        <i class="fa fa-chevron-down rdicon"style="cursor:pointer; font-size:10px;"></i>
                                                    
                                                    </div>
                                                </div>
                                                                
                                            </div>
                                        </div>
                                    </div>
                                                    	
                                </li>
                                <?php }}?>
                            </ul>
                    <?php } ?>
                </div>

											
			</div>
		</div>
							
	</div>
							<!-- !models content -->
</div>
						
			
		<script>
		window.addEventListener('scroll', function() {
        var leftPanel = document.querySelector('.techwave_fn_leftpanel');
        
        // Check if the page has been scrolled
        if (window.pageYOffset > 0) {
            leftPanel.style.overflowY = 'auto'; // Enable vertical scrollbar for left panel
        } else {
            leftPanel.style.overflowY = 'hidden'; // Disable vertical scrollbar for left panel
        }
    });

       var rdmore = document.querySelectorAll('.readmorebtn');
       var cont = document.querySelectorAll('.cont');
       var rdicon = document.querySelectorAll('.rdicon');
       Array.from(rdmore).forEach((e)=>{
           e.onclick=()=>{
              
               var index = Array.from(rdmore).indexOf(e);
               var indexcont = Array.from(cont)[index];
               var indexicon = Array.from(rdicon)[index];
              if(indexcont.classList.contains('desc')){
                   indexcont.classList.remove('desc');
               indexicon.classList.remove('fa-chevron-down');
               indexicon.classList.add('fa-chevron-up');
               e.innerHTML='Read less';
              }
              else{
                  indexcont.classList.add('desc');
               indexicon.classList.remove('fa-chevron-up');
               indexicon.classList.add('fa-chevron-down');
               e.innerHTML='Read more';
              }
              
           }
       })

		</script>	
		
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
		<!--<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>-->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
