<?php include('header.php');?>
		<!--<script src="https://apis.google.com/js/platform.js" async defer></script>-->
		<!--<meta name="google-signin-client_id" content="831803713328-t9j0e1ljs08bp1u0lk194606nfni2qu0.apps.googleusercontent.com">-->
		<!-- CONTENT -->
		<style>
		    .carouselimg{
		        position:absolute;
		        top:50%;
		        left:50%;
		      transform: translate(-50%, -50%);
		      width:100%;

		    }
		    
		    .fn__model_items {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    padding: 0;
    margin: 0;
    list-style: none;
}


 
/* Each card takes 20% of the row minus spacing */
.fn__model_item {
    flex: 1 1 calc(20% - 20px); /* 5 cards per row */
    box-sizing: border-box;
}
 
/* Responsive: 3 cards per row on tablets */
@media (max-width: 992px) {
    .fn__model_item {
        flex: 1 1 calc(33.33% - 20px);
    }
}
 
/* 2 cards per row on smaller tablets */
@media (max-width: 768px) {
    .fn__model_item {
        flex: 1 1 calc(50% - 20px);
    }
}
 
/* 1 card per row on mobile */
@media (max-width: 500px) {
    .fn__model_item {
        flex: 1 1 100%;
    }
}
		    
		</style>
		
		
		
		<div class="techwave_fn_content" >
		
			<!-- PAGE (all pages go inside this div) -->
			<div class="techwave_fn_page" >
				
				<!-- Models Page -->
				<div class="techwave_fn_models_page">
				    <?php if(!empty($ads)) {  ?>

						<div class="container">
                            <div class="row justify-content-center">
                              <div class="col-lg-8">
                                <div id="carouselExampleAutoplaying" class="carousel slide" data-ride="carousel" > <!-- Set autoplay interval to 3 seconds -->
                                     <div class="carousel-inner">
                                        
                                       <?php  foreach($ads as $ad){ 
                                            if($ad == $ads[0] && $ad['ad_type']=='banner'){
                                          ?>
                                        <div class="carousel-item active" style="height:18vh;">
                                         <a class="carouselimg" href="<?=$ad['hyperlink'];?>"><img src="<?=base_url('');?>uploads/<?=$ad['image'];?>" style="" alt="Image" title="image" ></a>
                                        </div>
                                        <?php } else{
                                          if($ad['ad_type']=='popup'){
                                        ?>
                                        <div class="carousel-item" style="height:18vh;">
                                            <a class="carouselimg" href="<?=$ad['hyperlink'];?>"><img src="<?=base_url('');?>uploads/<?=$ad['image'];?>" style="" alt="Image" title="image"></a>
                                        </div>
                                        <?php }}} ?>
                                    
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <?php } ?>
				<div class="fn__title_holder">
				<div class="fn__title_holder">
				    <?php $count = 0; $date= date('y-m-d'); foreach($ai_tools as $tool){ if($tool['created_at']==$date){$count++;}} ?>
                    <div class="container" >
                        <?php $getparam = $_GET;
                        if($getparam){
                            if(isset($_GET['favourites'])){
                            $filters="<i class='fas fa-filter'></i>&nbsp;Favouritess";
                        } else{
                            $filters="<i class='fas fa-filter'></i>&nbsp;";
                            foreach($getparam as $key=>$value){
                                  $filters.= ucwords($value)." | ";
                          }
                        }
                        }
                      
                        else{
                            $filters="Explore and Contrast the Potential of AI Toolss";
                        }
                          
                          
                        ?>
        
        <h1 style="padding:22px;"><span><span id="mainheadline"><?= substr($filters, 0, -1);?></h1>
 
        <p style="padding-bottom:18px;">Uncover the finest free AI tools through our extensive AI toolkit. Unveil leading-edge artificial intelligence resources, AI applications, and AI platforms to enrich your digital journey. Unlock potent AI solutions online, free of charge, and advance your technological expedition with the forefront of AI advancements.</p>
        <a onclick="filterdata('sort_by','today');"><button class="btn btn1">
            <i class="fa-solid fa-screwdriver-wrench"></i>
           Launch Today &nbsp;&nbsp;
           
            <?php if($count > 0){ ?>
             <i class="fas fa-bell fa-shake"></i>
            <?php } ?>
        </button></a>
        
    
        <a href="/aiblogs"><button class="btn btn2"><i class="fa-solid fa-newspaper"></i>&nbsp;Blogs Today</button></a>
        <!--<div class="g-signin2" data-onsuccess="onSignIn"></div>-->
        <button class="btn btn3"id="openPopup"><i class="fa-solid fa-bell"></i> &nbsp;Register for Regular Updates</button>
    </div>
</div>


<!-- Models -->
					

						<div class="container-fluid"  >
							
							<!-- models content -->
							<div class="models__content" style="padding-top:16px;" >
								<!-- LEFT PANEL -->
		
								<div class="models__results">
									<div class="fn__preloader">
										<div class="icon"></div>
										<div class="text">Loading</div>
									</div>
									<div class="fn__tabs_content">
										<div id="tab1" class="tab__item active">
											<ul class="fn__model_items" id="fn__model_items" style ="padding:5rem;">
											    	<!--<ul class="fn__model_items" id="fn__model_items">-->
                                                <?php 
                                                $i = 1;
                                                if (empty($ai_tools)) {
                                                    if (isset($_GET['favourites'])) {
                                                        if(session()->has('useremail')){
                                                            echo "<div class='container'><div width='100vw'><h1>You have not selected any favorite item yet</h1></div></div>";
                                                        }
                                                        else{
                                                            echo "<div class='container'><div width='100vw'><h1>Signin to view your favourites</h1></div></div>";
                                                        }
                                                       
                                                    } else {
                                                        echo "<img  width='500' src='public/assets/img/nodatafound13.webp'>";
                                                    }
                                                } else {
                                                  print_r($cards);
                                                  
                                                  
                                                  
                                                } ?>


												<!-- !#1 model item -->

												<!-- #2 model item -->
											
											</ul>
										</div>
										
											
								</div>
							
							</div>
							<!-- !models content -->
						</div>
						
						

					</div>
					<!-- !Models -->
						
				</div>
				<!-- !Models Page -->
				
			</div>
			<!-- !PAGE (all pages go inside this div) -->


        	<div id="popupBackground">
                    <div id="popup">
                        <span class="close" id="closePopup">&times;</span>
                		<!--<img src="<?php echo base_url(''); ?>assets/img/models/OIP.jpg">-->
                		<h2>Subscribe</h2>
                        <h3>For,Daily Updates</h3>
                        <form id="registrationForm">
                            <div class="form-group">
                                <label for="name">Name:</label>
                                <input type="text" id="name" name="name">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone No:</label>
                                <input type="text" id="phone" name="phone" >
                            </div>
                            <div class="form-group">
                                <label for="email">Email:</label>
                                <input type="email" id="email" name="email">
                            </div>
                            <input type="submit" value="Submit">
                        </form>
                    </div>
            </div>
	
                <?php if(!empty($ads)){
                      foreach($ads as $ad){
                          if($ad['ad_type']=='popup'){ ?>
                    <div id="custom-popup-container" class="custom-popup-container">
                        <div class="custom-popup-content">
                          <img src="https://via.placeholder.com/400" alt="Popup Image">
                        </div>
                     </div>
        
          
                    <div class="custom-backdrop" id="custom-backdrop">
                        
                    </div>
                <?php break; }} }?>
      



    <script>
        function toggleSubcategories(element) {
            const subcategories = element.nextElementSibling;
            subcategories.style.display = subcategories.style.display === "none" ? "block" : "none";
        }
        
        document.addEventListener("DOMContentLoaded", () => {
            let selectedSubcategory = null;
            const categoryItems = document.querySelectorAll(".transparent-box > ul > li");
        
            // Function to toggle subcategories
           
        
            categoryItems.forEach(item => {
                item.addEventListener("click", event => {
                    const subCategories = event.currentTarget.querySelector("ul");
                    toggleSubcategories(subCategories); // Toggle subcategories
                });
            });
        
            // Event listener for search input
            document.getElementById("categorySearch").addEventListener("input", () => {
                const filter = document.getElementById('categorySearch').value.toUpperCase();
                const categoryList = document.getElementById("categoryList");
                const categories = categoryList.getElementsByTagName('li');
                const subcategories = document.querySelectorAll(".transparent-box ul ul");
        
                subcategories.forEach(subcategory => subcategory.style.display = "none");
        
                if (filter === "") {
                    Array.from(categories).forEach(category => category.style.display = "");
                    return;
                }
        
                Array.from(categories).forEach(category => {
                    const subcategories = category.querySelectorAll("ul li a");
                    const categoryMatch = Array.from(subcategories).some(subcategory => {
                        const txtValue = subcategory.textContent || subcategory.innerText;
                        return txtValue.toUpperCase().includes(filter);
                    });
                    category.style.display = categoryMatch ? "" : "none";
                    if (categoryMatch) {
                        const parentCategory = category.closest("ul").parentNode;
                        parentCategory.style.display = "";
                        parentCategory.querySelector("ul").style.display = "block";
                    }
                });
            });
        });
        
    </script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
          setTimeout(function() {
            document.getElementById('custom-popup-container').style.display = 'block';
            document.body.classList.add('popup-open');
          }, 7000);
    
          document.getElementById('custom-popup-container').addEventListener('click', function(e) {
            e.stopPropagation(); // Prevent closing when clicking inside the popup
          });
    
          document.getElementById('custom-backdrop').addEventListener('click', function() {
            document.getElementById('custom-popup-container').style.display = 'none';
            document.body.classList.remove('popup-open');
          });
        });
        
        
        
      
        $(document).ready(function(){
            setTimeout(function(){
                $("#registration-popup").fadeIn(500);
            }, 3000);
        });
    
        // jQuery code for closing the popup
        function closePopup() {
            $("#registration-popup").fadeOut(500);
        }
    
        function toggleAccordion(event, panelId) {
          var panel = document.getElementById(panelId);
          if (panel.style.maxHeight) {
            panel.style.maxHeight = null;
          } else {
            panel.style.maxHeight = panel.scrollHeight + "px";
          }
        }
    </script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
// function onSignIn(googleUser) {
//   var profile = googleUser.getBasicProfile();
//   console.log('ID: ' + profile.getId()); // Do not send to your backend! Use an ID token instead.
//   console.log('Name: ' + profile.getName());
//   console.log('Image URL: ' + profile.getImageUrl());
//   console.log('Email: ' + profile.getEmail()); // This is null if the 'email' scope is not present.
// }
// </script>

<script>
    
   var filters={};
      function removeFilter(keyToRemove) {
           delete filters[keyToRemove];
           filterdata(keyToRemove,filters[keyToRemove]);
    
    }
        function filterdata(filterkey,filterval){
            filters[filterkey]=filterval;
              <?php  if(session()->has('useremail')){
           
                  $userEmail = session()->get('useremail');
                 
                 }
                 else{
                    $userEmail='';
                 } 
                 ?>
            $.ajax({
                 url: '/filterd',
                 data:filters,
                 type: 'GET',
                 dataType:'json',
                 success: function(resp) {
   
                     var aitools = resp.ai_tools;
                     var html = '';
            $.each(aitools, function(index, tool) {
         
                html += `
                    <li class="fn__model_item" style="flex: 1 1 calc(15% - 20px);width: calc(15% - 20px);box-sizing: border-box;">
                        <div class="item"style="background: rgba(40, 40, 55, 0.5); width:300px; height: 380px; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid #5c5656; padding: 10px; border-radius: 8px; overflow: hidden;">
                            <div class="">
                                <a href="${tool.hyperlink}?ref=futurifyai.in" target ="_blank"><img src="uploads/${tool.image}" alt="tool" width="100%" style="height:100px;"></a>
                                <div class="free-badge">${tool.price === 'free' ? 'Free' : tool.price}</div>
                            </div>
                            <div class="item__info" style="height:200px;">
                               <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <a href="${tool.hyperlink}?ref=futurifyai.in" target ="_blank" style="text-decoration:none;color:inherit;" target="_blank">
                                        <h6 style="color:rgb(50,120,255);">${index + 1}. ${tool.title}</h6>
                                    </a>
                                </div>

                                <p class="desc" style ="font-size: 13px; overflow: hidden; text-overflow: ellipsis; color: #d1c2c2;">${tool.content}</p>
                              
                                    <div class="author_name_box" style="margin-top:35px; height:30px;" onclick="filterdata('${tool.category_name}')">
                                        <p class="author_name" style="font-size:13px !important; cursor:pointer !important;">${tool.category_name}</p>
                                    </div>
                                
                            </div>
                            <div class="item__icons" style="margin-top:15px; margin-bottom:6px;">
                                <div class="icon_box">
                                    <div class="heart_icon" style = "background: #9da9a9;">
                                    ${tool.tool_id ? `<i class='fa-solid fa-heart fa-lg heart' data-id='${tool.id}' style='color:#49398f;cursor:pointer;'></i>` : `<i class='fa-regular fa-heart fa-lg heart' data-id='${tool.id}' style='color:#49398f;cursor:pointer;'></i>`}
                                    </div> 
                                    
                                    <div class="share_icon" style = "background: #9da9a9;">
                                        <a href="${tool.hyperlink}?ref=futurifyai.in" target="_blank">
                                        <i class="fa-solid fa-up-right-from-square" style="color:#49398f;"></i>
                                        </a> 
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </li>
                `;
            });
   
         if(html==''){
             html = `<img  width="500"src='public/assets/img/nodatafound13.webp'>`;
         }
 
      
         var fby="<i class='fas fa-filter'></i>&nbsp;";
            for (var key in filters) {
                if (filters.hasOwnProperty(key)) {
                    // Check if filters[key] exists and has a value before accessing its properties
                    if (filters[key] && filters[key].length > 0) {
                        fby += '<span style="border-radius:15px; background:black; margin:4px 4px;font-size:17px; padding:6px; 10px;">' +
                        filters[key][0].toUpperCase() + filters[key].slice(1) +
                        '<span style="color:white; cursor:pointer;margin:4px;" onclick="removeFilter(\'' + key + '\')"><i class="fas fa-times"></i></span></span>';
            
                    } else {
                        // Handle the case where filters[key] doesn't exist or is empty
                        console.error('filters[' + key + '] is undefined or empty.');
                    }
                }
            }

        $("#mainheadline").html(fby);
        $('#fn__model_items').html(html);
        favourite();
       
        // console.log(html);
    },
    error: function(xhr, status, error) {
        // Handle error
    }
    

});
 
   

        }
    
    
        var searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('keypress', function(event) {
            if (event.keyCode === 13) {
                searchFunction();
            }
        });

        // Define your search function
        function searchFunction() {
            // Retrieve the search query from the input field
            var searchQuery = searchInput.value.trim();
            location.href="http://futurifyai.in?q="+searchQuery;
          
        }
    
    $("#registrationForm").submit(function(e){
    	var formdata = $(this).serialize();
    	e.preventDefault();
    	$.ajax({
    		url:'<?= base_url('user-register');?>',
    		method:'post',
    		dataType:'json',
    		data:formdata,
    		success:function(resp){
    	
               if(resp.status=='success'){
    
    			swal({
                   title: "Successfull",
                   text: "You registered successfully",
                   icon: "success",
                   button: "Ok!",
                 });
                 closePopup();
    		   }
    		   else{
    		       if(resp.message == "The Mail field must contain a unique value."){
    		           resp.message = "This Email is already registered";
    		       }
    			swal({
    				title: "Error",
                   text: resp.message,
                   icon: "error",
                   button: "Ok!",
                 });
    		   }
    		}
    	})
    })
    // Function to open the popup
    function openPopup() {
        // Check if the current URL is https://futurify.team365.io/
            document.getElementById("popupBackground").style.display = "block";
    }



    // Function to close the popup
    function closePopup() {
        document.getElementById("popupBackground").style.display = "none";
    }
    
    document.getElementById("openPopup").onclick = openPopup;
    
    // Close the popup when the close button is clicked
    document.getElementById("closePopup").onclick = closePopup;
    
    // Close the popup when clicking outside the popup
    window.onclick = function(event) {
        if (event.target === document.getElementById("popupBackground")) {
            closePopup();
        }
    };


	</script>
	
	<!-- jQuery CDN link -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>

    $(document).ready(function() {
        var page = 2; 
        var startIndex = 9;
 
        function fetchData(page) {
            $.ajax({
                url: '/autoscrolling',
                type: 'GET',
                data: { page: page }, 
                dataType: 'json',
                success: function(data) {
                //    alert(data)
                    console.log(data); 
                    appendData(data); 
                },
                error: function(xhr, status, error) {
                    // Handle errors
                    console.error(error);
                }
            });
        }

        function appendData(data) {
            var html = '';
            $.each(data, function(index, tool) {
                html += `
                    <li class="fn__model_item" style="flex: 1 1 calc(15% - 20px); max-width: calc(15% - 20px); box-sizing: border-box;">
                    <div class="item" style="height:340px; display:flex; flex-direction:column; justify-content:space-between; padding:10px; border: 1px solid #5c5656; border-radius:8px;">
                    <!-- Image section (height increased to 120px) -->
                    <div style="height:120px; overflow:hidden; border-radius:4px;">
                    <a href="${tool.hyperlink}?ref=futurifyai.in" target="_blank">

                    <img src="uploads/${tool.image}" alt="tool" width="100%" height="auto" style="object-fit:cover;">
                    </a>
                    <div class="free-badge" style="top: 5px;">${tool.price === 'free' ? 'Free' : tool.price}</div>
                    </div>
                     
                            <!-- Info section -->
                    <div class="item__info" style="height:auto; flex-grow:1; margin-top:5px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                    <h6 style="color:rgb(50,120,255); font-size:13px; margin: 0;">
                                            ${startIndex + index + 1}. 
                    <a href="${tool.hyperlink}?ref=futurifyai.in" style="text-decoration:none;color:inherit;">
                                                ${tool.title}
                    </a>
                    </h6>
                    </div>
                    </div>
                    <p class="desc" style="font-size:12px; margin: 5px 0 0; line-height: 1.3; color: #d1c2c2; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                    ${tool.content}
                    </p>
                     
                                <div class="author_name_box" style="margin-top:10px; height:22px;" onclick="filterdata('${tool.category_name}')">
                    <p class="author_name" style="font-size:11px !important; cursor:pointer !important;">${tool.category_name}</p>
                    </div>
                    </div>
                     
                            <!-- Icons section -->
                    <div class="item__icons" style="margin-top:8px; margin-bottom:4px;">
                    <div class="icon_box" style="display:flex; justify-content:space-between;">
                    <div class="heart_icon" style = "background: #9da9a9;">
                                        ${tool.tool_id 
                                            ? `<i class='fa-solid fa-heart fa-lg heart' data-id='${tool.id}' style='color:#49398f;cursor:pointer;'></i>` 
                                            : `<i class='fa-regular fa-heart fa-lg heart' data-id='${tool.id}' style='color:#49398f;cursor:pointer;'></i>`
                                        }
                    </div>
                    <div class="share_icon" style = "background: #9da9a9;">
                    <a href="${tool.hyperlink}?ref=futurifyai.in" target="_blank">
                    <i class="fa-solid fa-up-right-from-square" style="color:#49398f;"></i>
                    </a>
                    </div>
                    </div>
                    </div>
                    </div>
                    </li>
                `;
            });
            $('#fn__model_items').append(html); 
            startIndex += data.length;
        
        }

        // Event listener for scrolling
        $(window).scroll(function() {
            if ($(window).scrollTop() + $(window).height() >= $(document).height()) {
                page++; // Increment page number
                fetchData(page); // Fetch data for the next page
            }
        });

        // Initial data fetch
        fetchData(page); // Fetch data for the first page
    });
    
</script>
    

<script>
function linkto(link){
    location.href=link;
}
// JavaScript
document.addEventListener('DOMContentLoaded', function() {
  var selectSelected = document.getElementById('select-selected');
  var selectItems = document.getElementById('select-items');
  var customSelect = document.querySelector('.custom-select');

  // Function to toggle the display of selectItems
  function toggleDropdown() {
    selectItems.style.display = (selectItems.style.display === 'none' || selectItems.style.display === '') ? 'block' : 'none';
  }

  // Hover event listener for the select-selected element
  selectSelected.addEventListener('mouseenter', function() {
    
    toggleDropdown();
  });
  selectItems.addEventListener('mouseleave', function() {
    
    toggleDropdown();
  });

  // Click event listener for the select-selected element
  selectSelected.addEventListener('click', function(event) {
    // Check if the click target is the select-selected element or its child (the icon)
    if (event.target.matches('.select-selected') || event.target.closest('.icon')) {
      toggleDropdown();
    }
  });

  // Function to handle button click
  selectItems.querySelectorAll('button').forEach(function(button) {
    button.addEventListener('click', function() {
      selectSelected.textContent = this.textContent;
      selectItems.style.display = 'none';
    });
  });

  // Function to close the dropdown when clicking outside the custom-select
  document.addEventListener('click', function(event) {
    if (!event.target.matches('.custom-select') && !event.target.closest('.custom-select')) {
      selectItems.style.display = 'none';
    }
  });

  // Close the dropdown when mouse leaves the custom-select area
  customSelect.addEventListener('mouseleave', function() {
    selectItems.style.display = 'none';
  });
});


</script>

<script>
function favourite(){
document.addEventListener("DOMContentLoaded", function() {
    setTimeout(function(){
    const heartIcons = document.querySelectorAll(".heart");
 
 Array.from(heartIcons).forEach((heartIcon)=>{
      heartIcon.addEventListener("click", function() {
          
          var cardid = this.getAttribute('data-id');
         <?php  if(session()->has('useremail')){ ?>
            if (this.classList.contains('fa-solid')) {
                var action = 'delete';
          heartIcon.classList.toggle("fa-regular");
         heartIcon.classList.toggle("fa-solid");
     
         }
    else if(this.classList.contains('fa-regular')){
        var action = 'save';
        heartIcon.classList.toggle("fa-regular");
        heartIcon.classList.toggle("fa-solid");
     
    }
            $.ajax({
            url:'<?= base_url('/liked'); ?>',
            method:'post',
            data:{tool_id:cardid},
            success:function(resp){
                 
            }
           })
         <?php } ?>
         
         
});
 })
 
},700);
   
   
});
}
favourite();
 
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
