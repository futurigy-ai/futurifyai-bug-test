<div class="main-container container-fluid">
 <script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js"></script>
      
   <div class="inner-body">
      <div class="page-header">
         <div>
            <h2 class="main-content-title tx-24 mg-b-5">
              
            </h2>
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">
               
               </li>
            </ol>
         </div>
         <div class="d-flex">
            <div class="justify-content-center">
               <button type="button" class="btn btn-white btn-icon-text my-2 me-2" id="backButton"><i class="ti-arrow-left me-2"></i> Back</button>
               <button type="button" class="btn btn-white btn-icon-text my-2 me-2" id="reloadButton"><i class="ti-reload me-2"></i> Reload</button>
               <button type="button" data-bs-target="#modelCreateMenu" data-bs-toggle="modal" class="btn btn-primary my-2 btn-icon-text" id="createnew"><i class="ti-plus me-2"></i> Create New</button>
            </div>
         </div>
      </div>
      <div class="row row-sm">
         <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
               <div class="card-body">
                  <div class="table-responsive">
                     <div id="exportexample_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                        <div class="row">
                           <div class="col-sm-12">
                              <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100  no-footer" role="grid" aria-describedby="exportexample_info" style="width: 1307px;">
                                 <thead>
                                    <tr role="row ">
                                                    <th class="text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">S.No</th> <!-- Serial Number Column -->

                                       <th class=" text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Image</th>
                                       <th class=" text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Title</th>
                                       <th class=" text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Category</th>
                                       <th class=" text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Content</th>
                                       <th class=" text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Created at</th>
                                       <!--<th class=" text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Active</th>-->
                                       <th class=" text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Action</th>
                                    </tr>
                                 </thead>
                                 <tbody id="tablebody">
                                    
                                 </tbody>
                              </table>
                              <div class="table-loader text-center">

                                 <div class="loader-content">
                                    <!-- <div class="loader"></div> -->
                                    <!-- <div class="loader-text">Loading...</div> -->
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- add model -->
<div class="modal fade" id="modelCreateMenu">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content modal-content-demo">
         <div class="modal-header">
            <h6 class="modal-title">Create New Menu</h6>
            <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
         </div>
         <div class="modal-body">
            <form id="createform"  enctype='multipart/form-data'>
               <div class="">
                  <div class="row row-sm">
                     <div class="col-lg-6 form-group">
                        <label class="form-label">File: <span class="tx-danger"> (Max file size 100 KB & Type jpg | png | jpeg ) *</span></label>
                        <input required class="form-control formfield" name="file" id="file" placeholder="Choose File" type="file" />
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Title:<span class="tx-danger">*</span></label>
                        <input required class="form-control formfield" name="title" id="Title" placeholder="Enter Title" type="text" />
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Hyper link</label>
                        <input class="form-control formfield" name="hyperlink" id="hyperlink" placeholder="Enter Title" type="text" />
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Description:<span class="tx-danger">*</span></label>
                        <textarea required class="form-control formfield" name="description" id="description" placeholder="Enter Description Max-limit 500 characters"></textarea>
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                     
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Plan<span class="tx-danger">*</span></label>
                        <select class="form-control select select2" id="plan" name="plan_type" aria-label="Default select example">
                           <option selected value="free">Free</option>
                           <option value="paid">Paid</option>
                           <option value="partialpaid">Partially Paid</option>
                        </select>
                        <span id="error_parent_menu" class="text-danger"></span>
                     </div>
                     <div class="col-lg-6 form-group" id="pricelabel" style="display:none;">
                        <label class="form-label">Price:</label>
                        <input class="form-control formfield" name="price" id="price" placeholder="Enter Price" type="text" />
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Category: <span class="tx-danger">*</span></label>
                        <select required class="form-control select select2 formfield" id="categorybox" name="parent_menu" aria-label="Default select example">
                           
                        </select>
                        <span id="error_parent_menu" class="text-danger"></span>
                     </div>
                  </div>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button class="btn ripple btn-primary" type="button" id="savebtn">Save changes</button>
            <button class="btn ripple btn-danger" data-bs-dismiss="modal" type="button">Close</button>
         </div>
      </div>
   </div>
</div>

<!-- update model -->
<div class="modal fade" id="modelUpdateMenu">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content modal-content-demo">
         <div class="modal-header">
            <h6 class="modal-title">Update Menu</h6>
            <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
         </div>
         <div class="modal-body" id="formupdatecontainer">
          
         </div>
         <div class="modal-footer">
            <button class="btn ripple btn-primary" type="button" id="updatedata">Update Menu</button>
            <button class="btn ripple btn-danger" data-bs-dismiss="modal" type="button">Close</button>
         </div>
      </div>
   </div>
</div>
<!-- view model -->
<div class="modal fade" id="modelViewMenu">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content modal-content-demo">
         <div class="modal-header">
            <h6 class="modal-title">View Menu</h6>
            <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
         </div>
         <div class="modal-body">
            <form action="#" data-parsley-validate="" novalidate="">
               <div class="">
                  <div class="row row-sm">
                     <input type="hidden" id="menu_id" name="menu_id" />
                     
                     <div class="col-lg-6 form-group">
                        <label class="form-label"><b>Page URL:</b> <span id="page_url_view"></span></label>
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label"><b>Menu Position:</b> <span id="menu_position_view"></span></label>
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label"><b>Parent Menu:</b> <span id="parent_menu_view"></span></label>
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label"><b>Menu Status:</b> <span id="status_menu_view"></span></label>
                     </div>
                  </div>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button class="btn ripple btn-danger" data-bs-dismiss="modal" type="button">Close</button>
         </div>
      </div>
   </div>
</div>
    

<script>

</script>
<script>


        $(document).ready(function(){



         $("#plan").change(function(){
           var selectedPlan = $(this).val();
   
        if(selectedPlan == "paid" || selectedPlan == "partialpaid") {
            $("#pricelabel").css('display','block');
        }
        else{
          $("#pricelabel").css('display','none');
        }
});




      function getdata(){
         $.ajax({
    url: '<?= base_url('fetch-ainews'); ?>',
    method: 'post',
    dataType: 'json',
    data: {},
    success: function(resp) {
        var tablebody = '';
                    var serialNumber = 0; // Initialize the serial number variable
        if (resp.length > 0) {
            resp.forEach(function(tool) {
                serialNumber++; 
                tablebody += `
                    <tr>
                                               
                     <td class="sorting text-center">${serialNumber}</td>
                        <td class="sorting text-center">
                            <img width="80" class="img-fluid" src="<?= base_url('public/uploads/'); ?>${tool.image}">
                        </td>
                        
                        <td class="sorting text-center">${tool.title}</td>
                        <td class="sorting text-center">${tool.category_name}</td>
                       <td style="max-width: 15vw; overflow: hidden; text-overflow: ellipsis;" class="sorting text-center">${tool.content}</td>

                        <td class="sorting text-center">${tool.created_at}</td>
                      
                        <td>
                            <div class="btn-icon-list d-flex justify-content-center">
                                <button data-id="${tool.id}" class="btn btn-ripple btn-danger deletebtn"><i class="fa fa-trash"></i></button>
                                <button data-id="${tool.id}" class="btn btn-ripple btn-success updatebtn"><i class="fa fa-edit"></i></button>
                            </div>
                        </td>
                    </tr>`;
            });
        } else {
            // If no data found, display a message
            tablebody = `
                <tr>
                    <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="6">No Data Found</th>
                </tr>`;
        }
        // Append the constructed table body to the table
        $('#tablebody').html(tablebody);
        
    $('#exportexample').DataTable();

    }
});
         }
         getdata();


function fetchcategory(id){
   $.ajax({
    url: '<?= base_url('fetch-category'); ?>',
    method: 'post',
    dataType: 'json',
    data: {},
    success: function(resp) {
      var selectbox = '';
        var tablebody = '';
        if (resp.length > 0) {
            resp.forEach(function(catog){
                if(catog.parentid != 0){
               selectbox +=`   <option value="${catog.title}">${catog.title}</option>`;
                }
            });
             $("#"+id).html(selectbox);

        }
}
   });
}
         
$("#createnew").click(function(){
    
   fetchcategory('categorybox');
})




            $("#savebtn").click(function(e){
               e.preventDefault();
               var formdata = new FormData($("#createform")[0]);
            $.LoadingOverlay("show");
 


   

            
               $.ajax({
                    url:'<?= base_url('save-ainews'); ?>',
                    method:'post',
                    contentType:false,
                    processData:false,
                    dataType:'json',
                    data:formdata,
                    success:function(resp){
                       if(resp.status=='success'){
                        $("#modelCreateMenu").modal('hide');
                         $.LoadingOverlay("hide");
                        $(".formfield").val('');
                             swal.fire({
                              title:'Success',
                              icon:'success',
                              text:resp.message
                             })
                             getdata();
                       }
                       else{
                         
                        $("#modelCreateMenu").modal('hide');
                          $.LoadingOverlay("hide");
                             swal.fire({
                              title:'Failed',
                              icon:'error',
                              text:resp.message
                             })
                       }
                        
                    }
               })
            });





            $(document).on('click', '.deletebtn', function() {
              var id = $(this).data('id');
              $.ajax({
                    url:'<?= base_url('delete-ainews'); ?>',
                    method:'post',
                    dataType:'json',
                    data:{id:id},
                    success:function(resp){
                     if(resp.status=='success'){
               
                             swal.fire({
                              title:'Deleted',
                              icon:'success',
                              text:resp.message
                             });
                             getdata();
                       }
                       else{
                   
                             swal.fire({
                              title:'Failed',
                              icon:'error',
                              text:resp.message
                             });

                       }
                        
                    }
               });
           });

 

           $(document).on('click', '.updatebtn', function() {
              var id = $(this).data('id');
              var updateform=``;
              $.ajax({
                    url:'<?= base_url('fetch-ainews'); ?>',
                    method:'post',
                    dataType:'json',
                    data:{id:id},
                    success:function(resp){
                     if(resp.length > 0){

                         var updateform = `
                         <form id="updatingform" enctype='multipart/form-data' >
                         <div class="">
                         <input type="hidden" value='${resp[0].id}' name='id'>
                  <div class="row row-sm" id=""><div class="col-lg-6 form-group">
                        <label class="form-label">File: (Max file size 100 kb & type jpg | png | jpeg ) </label>
                        <input class="form-control" name="file" id="file" placeholder="Choose File" type="file" />
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Title:</label>
                        <input class="form-control" name="title" id="Title" placeholder="Enter Title" type="text" value="${resp[0].title}"/>
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Hyper link</label>
                        <input class="form-control" name="hyperlink" id="hyperlink" placeholder="Enter Title" type="text" value="${resp[0].hyperlink}" />
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Description:</label>
                        <textarea class="form-control" name="description" id="description" placeholder="Enter Description">${resp[0].content}</textarea>
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                     
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Plan<span class="tx-danger">*</span></label>
                        <select class="form-control select select2" id="planupdate" name="plan_type" aria-label="Default select example">
                           <option value="free">Free</option>
                           <option value="paid">Paid</option>
                             <option value="partialpaid">Partially Paid</option>
                           
                        </select>
                          
                        <span id="error_parent_menu" class="text-danger"></span>
                     </div>`;
                


                     updateform += `<div class="col-lg-6 form-group">
                        <label class="form-label">Price:</label>
                        <input class="form-control" name="price" id="price" placeholder="Enter Price" type="text"  value="${resp[0].price}"/>
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Category: <span class="tx-danger">*</span></label>
                        <select required class="form-control select select2" id="category_update" name="parent_menu" aria-label="Default select example">
                       
                          
                        </select>
                        <span id="error_parent_menu" class="text-danger"></span>
                     </div>
                     </div>
                     </div>
                     </form>`;
                       $("#formupdatecontainer").html(updateform);
                       fetchcategory('category_update');
                       
                       const selectElement = document.getElementById('planupdate');
                               let selectedValue;
                               
                               if (resp[0].plan === 'free') {
                                   selectedValue = 'free';
                               }
                               else if(resp[0].plan === 'partialpaid'){
                                   selectedValue = 'partialpaid';
                               }else {
                                   selectedValue = 'paid';
                               }
                        
                              Array.from(selectElement.options).forEach(option => {
                                   if (option.value === selectedValue) {
                                       option.selected = true;
                                   }
                               });
                        
                     
                   setTimeout(function(){
                          
                     const selectcat = document.getElementById('category_update');
                        Array.from(selectcat.options).forEach(option => {
                                 if (option.value === resp[0].category_name) {
                                      option.selected = true;
                                  }
                             });
                   }, 500);
                        
                           
                           $("#modelUpdateMenu").modal('show');
                        
                  }
                               
                    }
               });
           });

        $("#updatedata").click(function(e){
         e.preventDefault();
               var formdata = new FormData($("#updatingform")[0]);
            
            
               $.ajax({
                    url:'<?= base_url('update-ainews'); ?>',
                    method:'post',
                    contentType:false,
                    processData:false,
                    dataType:'json',
                    data:formdata,
                    success:function(resp){
                       if(resp.status=='success'){
                        $("#modelUpdateMenu").modal('hide');
                             swal.fire({
                              title:'Success',
                              icon:'success',
                              text:resp.message
                             })
                             getdata();
                       }
                       else{
                         
                        $("#modelUpdateMenu").modal('hide');
                             swal.fire({
                              title:'Failed',
                              icon:'error',
                              text:resp.message
                             })
                       }
                        
                    }
               })
        })

            });
          

        
   </script>

 