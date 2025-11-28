<?php include('header.php');?>
		
    <style>.fn__title_holder {
    text-align: center;
}

.title {
    margin: 0; /* Remove default margin */
}

.model_item_container {
    max-height: 180px; /* Adjust the maximum height as needed */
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
.fn__model_item{
	min-height:150px;
	max-height:150px;
	width:400px;
	margin-bottom:70px;
}
.container {
 
    width: 100%; 
    max-width: 1200px;
    margin: 0 auto; 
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
@media screen and (max-width: 400px) {
    .container {
        margin-left: 10px; 
    }
	.fn__model_item{
	min-height:150px;
	max-height:150px;
	width:280px;
	margin-bottom:70px;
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

.fn__model_item a {
    text-decoration: none; /* Remove underline */
    color: inherit; /* Ensure text color matches inherited color */
}


</style>

<div class="techwave_fn_models_page container-fluid" >
			<!-- PAGE (all pages go inside this div) -->
    <div class="fn__title_holder">
		<div class="container" style="margin-top:10vh;">
			<h3>Top GPTs</h3>
		</div>
	</div
					
					
    <div class="container-fluid">
        <div class="models__content">
    		<div class="models__results">
    			<div class="fn__preloader">
    			    <div class="icon"></div>
    				<div class="text">Loading</div>
    			</div>
    			
    			
    			<div class="fn__tabs_content">
										<div id="tab1" class="tab__item active">
											<ul class="fn__model_items">
    <?php foreach($topgpts as $blog) { ?>
    <li class="fn__model_item">
        <div class="item">
            <a href="<?= $blog['hyperlink']; ?>">
                <div class="item__author">
                    <img src="uploads/<?= $blog['image']; ?>" alt="<?= $blog['title']; ?>" style="margin-right: 26px; width: 35px; height: 35px; display: block; border-radius: 100%; object-fit: cover;">
                    <h3 class="author_name"><?= $blog['title']; ?></h3>
                </div>
            </a>
            <div class="item__info">
                <a href="<?= $blog['hyperlink']; ?>">
                    <p class="desc"><?= $blog['content']; ?></p>
                </a>
            </div>
        </div>
    </li>
    <?php } ?>
</ul>

												<!-- !#1 model item -->
												
												
												
    									
    		
    			
<!--                   <div class="fn__tabs_content" style="min-height: 100%;">-->
<!--    <div id="tab1" class="tab__item active" style="margin-left:5vw; margin-right:5vw;">-->
<!--        <ul class="fn__model_items" style="display:flex; justify-content:space-between; flex-wrap:wrap; padding: 0;">-->
<!--            <?php foreach($topgpts as $blog){ ?> -->
<!--                <li class="fn__model_item" style="width:calc(33.33% - 10px); margin-bottom: 20px; margin-left: 5px; margin-right: 5px;">-->
<!--                    <div class="item model_item_container">-->
<!--                        <a target="_blank" href="<?= $blog['hyperlink'];?>">-->
<!--                            <div class="content" style="display: flex;">-->
<!--                                <div class="img" style="flex: 0 0 25%; max-width: 25%;">-->
<!--                                    <img src="uploads/<?= $blog['image'];?>" alt="<?= $blog['title'];?>" style="width: 100%; height: auto;">-->
<!--                                </div>-->
<!--                                <div class="text" style="flex: 1; padding-left: 10px;">-->
<!--                                    <div class="item__info">-->
<!--                                        <h3 class="title"><?= $blog['title'];?></h3>-->
<!--                                        <p class="desc cont"><?= $blog['content'];?></p>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </a>-->
<!--                    </div>-->
<!--                </li>-->
<!--            <?php } ?>-->
<!--        </ul>-->
<!--    </div>-->
<!--</div>-->





 




    			
    		</div>
    							
    	</div>
    	
    </div>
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
