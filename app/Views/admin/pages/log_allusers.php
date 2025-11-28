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
               <!-- <button type="button" class="btn btn-white btn-icon-text my-2 me-2" id="backButton"><i class="ti-arrow-left me-2"></i> Back</button>
               <button type="button" class="btn btn-white btn-icon-text my-2 me-2" id="reloadButton"><i class="ti-reload me-2"></i> Reload</button>
               <button type="button" data-bs-target="#modelCreateMenu" data-bs-toggle="modal" class="btn btn-primary my-2 btn-icon-text" id="createnew"><i class="ti-plus me-2"></i> Create New</button> -->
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
                                       <th class="text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Name</th>
                                       <th class="text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Email</th>
                                     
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
                        <label class="form-label">File:<span class="tx-danger">*</span></label>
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
                    
                     
                     <!-- <div class="col-lg-6 form-group">
                        <label class="form-label">Ad Type<span class="tx-danger">*</span></label>
                        <select class="form-control select select2" id="plan" name="ad_type" aria-label="Default select example">
                           <option selected value="banner">Banner</option>
                           <option value="popup">Popup</option>
                          
                        </select>
                        <span id="error_parent_menu" class="text-danger"></span>
                     </div> -->
                     
                     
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
            }else{
            $("#pricelabel").css('display','none');
            }
        });


      function getdata(){
         $.ajax({
                url: '<?= base_url('fetch-logallusers'); ?>',
                method: 'post',
                dataType: 'json',
                data: {},
                success: function(resp) {
                    var tablebody = '';
                    var serialNumber = 0; 
                    if (resp.length > 0) {
                        resp.forEach(function(tool) {
                            serialNumber++; 
                            tablebody += `
                                <tr>                    
                                    <td class="sorting text-center">${serialNumber}</td> 
                                    <td class="sorting text-center">${tool.name}</td>
                                    <td style="max-width: 15vw; overflow: hidden; text-overflow: ellipsis;" class="sorting text-center">${tool.email}</td>    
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
    

    });
          
     
   </script>

 