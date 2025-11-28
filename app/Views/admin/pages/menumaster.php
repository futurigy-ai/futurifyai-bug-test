<div class="main-container container-fluid">
   
      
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
               <button type="button" data-bs-target="#modelCreateMenu" data-bs-toggle="modal" class="btn btn-primary my-2 btn-icon-text"><i class="ti-plus me-2"></i> Create New</button>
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
                              <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100 dataTable no-footer" role="grid" aria-describedby="exportexample_info" style="width: 1307px;">
                                 <thead>
                                    <tr role="row ">
                                                                                          <th class="text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">S.No</th> <!-- Serial Number Column -->

                                       <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Name</th>
                                       <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Parent Name</th>
                                       <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Type</th>
                                       <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Created at</th>
                                       <!--<th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Active</th>-->
                                       <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Action</th>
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
                        <label class="form-label">Title:<span class="tx-danger">*</span></label>
                        <input class="form-control formfield" name="title" id="Title" placeholder="Enter Title" type="text" />
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                  <div class="col-lg-6 form-group">
                        <label class="form-label">Icon:</label>
                        <input class="form-control formfield" name="icon" id="icon" placeholder="Enter icon" type="text" />
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                 
                    
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Parent Menu: <span class="tx-danger">*</span></label>
                        <select class="form-control select select2" id="parent_menus" name="parent" aria-label="Default select example">
                          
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
        $(document).ready(function(){
         function getdata(){
         $.ajax({
    url: '<?= base_url('fetch-category'); ?>',
    method: 'post',
    dataType: 'json',
    data: {},
    success: function(resp) {
        var tablebody = '';
                                            var serialNumber = 0; // Initialize the serial number variable

        var selectbox = '<option selected value="0">Parent Itself</option>';
        if (resp.length > 0) {
            resp.forEach(function(catog) {
                if(catog.parentid == 0){
                    var type = 'Main-menu'
                }
                else{
                    var type = 'Sub-menu'
                }
                                               serialNumber++; 

                tablebody += `
                    <tr>
                                                                    <td class="sorting text-center">${serialNumber}</td>

                        <td class="sorting text-center">${catog.title}</td>
                        <td class="sorting text-center">${catog.parent_title}</td>
                        <td class="sorting text-center">${type}</td>
                        <td class="sorting text-center">${catog.created_at}</td>
                        
                        <td>
                            <div class="btn-icon-list d-flex justify-content-center">
                                <button data-id="${catog.id}" class="btn btn-ripple btn-danger deletebtn"><i class="fa fa-trash"></i></button>
                                <button data-id="${catog.id}" class="btn btn-ripple btn-success updatebtn"><i class="fa fa-edit"></i></button>
                            </div>
                        </td>
                    </tr>`;
                    if(catog.parentid==0){
        
                 selectbox +=`   <option value="${catog.id +':'+ catog.title}">${catog.title}</option>`;
}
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
        $('#parent_menus').html(selectbox);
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
      var selectbox = '<option value="0">Parent itself</option>';
        var tablebody = '';
        if (resp.length > 0) {
            resp.forEach(function(catog){
                if(catog.parentid == 0){
               selectbox +=`   <option value="${catog.id +':'+ catog.title}">${catog.title}</option>`;
                }
            });
             $("#"+id).html(selectbox);

        }
}
   });
}

            $("#savebtn").click(function(e){
               e.preventDefault();
               var formdata = new FormData($("#createform")[0]);
            
               $.ajax({
                    url:'<?= base_url('save-category'); ?>',
                    method:'post',
                    contentType:false,
                    processData:false,
                    dataType:'json',
                    data:formdata,
                    success:function(resp){
                       if(resp.status=='success'){
                        $("#modelCreateMenu").modal('hide');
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
                    url:'<?= base_url('delete-category'); ?>',
                    method:'post',
                    dataType:'json',
                    data:{id:id},
                    success:function(resp){
                     if(resp.status=='success'){
                        $("#modelCreateMenu").modal('hide');
                             swal.fire({
                              title:'Deleted',
                              icon:'success',
                              text:resp.message
                             });
                             getdata();
                       }
                       else{
                        $("#modelCreateMenu").modal('hide');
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
                    url:'<?= base_url('fetch-category'); ?>',
                    method:'post',
                    dataType:'json',
                    data:{id:id},
                    success:function(resp){
                     if(resp.length > 0){

                         var updateform = `
                         <form id="updatingform" enctype='multipart/form-data' >
                         <div class="row row-sm" id="">
                         <input type="hidden" name="id" value="${resp[0].id}">
                        <div class="col-lg-6 form-group">
                        <label class="form-label">Title:<span class="tx-danger">*</span></label>
                        <input class="form-control formfield" name="title" id="Title" placeholder="Enter Title" type="text" value="${resp[0].title}"/>
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                  <div class="col-lg-6 form-group">
                        <label class="form-label">Icon:</label>
                        <input class="form-control formfield" name="icon" id="icon" placeholder="Enter icon" type="text" value="${resp[0].icon}"/>
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                 
                    
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Parent Menu: <span class="tx-danger">*</span></label>
                        <select class="form-control select select2" id="category_update" name="parent" aria-label="Default select example">
                          
                        </select>
                        <span id="error_parent_menu" class="text-danger"></span>
                     </div>
                     </div>
                     </form>`;
                       $("#formupdatecontainer").html(updateform);
                       fetchcategory('category_update');
                       
                   setTimeout(function(){
                          
                     const selectcat = document.getElementById('category_update');
                        Array.from(selectcat.options).forEach(option => {
                         
                                 if (option.value === (resp[0].parentid+":"+resp[0].parent_title)) {
                                      option.selected = true;
                                  }
                             });
                   }, 1000);
                        
                           
                           $("#modelUpdateMenu").modal('show');
                        
                  }
                               
                    }
               });
           });

        $("#updatedata").click(function(e){
         e.preventDefault();
               var formdata = new FormData($("#updatingform")[0]);
            
            
               $.ajax({
                    url:'<?= base_url('update-category'); ?>',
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

 