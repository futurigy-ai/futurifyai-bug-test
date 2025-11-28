<div class="main-container container-fluid">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>



      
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
            <!--<div class="justify-content-center">-->
            <!--   <button type="button" class="btn btn-white btn-icon-text my-2 me-2" id="backButton"><i class="ti-arrow-left me-2"></i> Back</button>-->
               <button type="button"  class="btn btn-primary my-2 btn-icon-text" id="export"><i class="ti-download me-2"></i> Export to excel</button>
               <button type="button" data-bs-target="#modelCreateMenu" data-bs-toggle="modal" class="btn btn-primary my-2 btn-icon-text mx-2" id="createnew"><i class="ti-plus me-2"></i> Create New</button>
            <!--</div>-->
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
                                       <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Email</th>
                                       <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Phone</th>
                                       
                                       <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="1">Created at</th>
                                       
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
            <h6 class="modal-title">Create New User</h6>
            <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
         </div>
         <div class="modal-body">
            <form id="createform"  enctype='multipart/form-data'>
               <div class="">
                  <div class="row row-sm">
                   
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Name:<span class="tx-danger">*</span></label>
                        <input required class="form-control formfield" name="name" id="Title" placeholder="Enter Title" type="text" />
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Email</label>
                        <input class="form-control formfield" name="email" id="email" placeholder="Enter Title" type="email" />
                        <!-- Add any validation error message or additional styling here if needed -->
                     </div>
                     <div class="col-lg-6 form-group">
                        <label class="form-label">Phone no.</label>
                        <input class="form-control formfield" name="phone" id="phone" placeholder="Enter Title" type="text" maxlength="10" />

                        <!-- Add any validation error message or additional styling here if needed -->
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
<!--<div class="modal fade" id="modelUpdateMenu">-->
<!--   <div class="modal-dialog modal-lg" role="document">-->
<!--      <div class="modal-content modal-content-demo">-->
<!--         <div class="modal-header">-->
<!--            <h6 class="modal-title">Update Menu</h6>-->
<!--            <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>-->
<!--         </div>-->
<!--         <div class="modal-body" id="formupdatecontainer">-->
          
<!--         </div>-->
<!--         <div class="modal-footer">-->
<!--            <button class="btn ripple btn-primary" type="button" id="updatedata">Update Menu</button>-->
<!--            <button class="btn ripple btn-danger" data-bs-dismiss="modal" type="button">Close</button>-->
<!--         </div>-->
<!--      </div>-->
<!--   </div>-->
<!--</div>-->
<!-- view model -->
<!--<div class="modal fade" id="modelViewMenu">-->
<!--   <div class="modal-dialog modal-lg" role="document">-->
<!--      <div class="modal-content modal-content-demo">-->
<!--         <div class="modal-header">-->
<!--            <h6 class="modal-title">View Menu</h6>-->
<!--            <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>-->
<!--         </div>-->
<!--         <div class="modal-body">-->
<!--            <form action="#" data-parsley-validate="" novalidate="">-->
<!--               <div class="">-->
<!--                  <div class="row row-sm">-->
<!--                     <input type="hidden" id="menu_id" name="menu_id" />-->
                     
<!--                     <div class="col-lg-6 form-group">-->
<!--                        <label class="form-label"><b>Page URL:</b> <span id="page_url_view"></span></label>-->
<!--                     </div>-->
<!--                     <div class="col-lg-6 form-group">-->
<!--                        <label class="form-label"><b>Menu Position:</b> <span id="menu_position_view"></span></label>-->
<!--                     </div>-->
<!--                     <div class="col-lg-6 form-group">-->
<!--                        <label class="form-label"><b>Parent Menu:</b> <span id="parent_menu_view"></span></label>-->
<!--                     </div>-->
<!--                     <div class="col-lg-6 form-group">-->
<!--                        <label class="form-label"><b>Menu Status:</b> <span id="status_menu_view"></span></label>-->
<!--                     </div>-->
<!--                  </div>-->
<!--               </div>-->
<!--            </form>-->
<!--         </div>-->
<!--         <div class="modal-footer">-->
<!--            <button class="btn ripple btn-danger" data-bs-dismiss="modal" type="button">Close</button>-->
<!--         </div>-->
<!--      </div>-->
<!--   </div>-->
<!--</div>-->
<script>


$(document).ready(function(){


     $("#export").click(function(){
       function ExportToExcel(type, fn, dl) {
            var elt = document.getElementById('exportexample');
            var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
            return dl ?
              XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }):
              XLSX.writeFile(wb, fn || ('Users.' + (type || 'xlsx')));
         }
         ExportToExcel();
     });
     

      function getdata(){
               $.ajax({
                  url: '<?= base_url('fetch-users'); ?>',
                  method: 'post',
                  dataType: 'json',
                  data: {},
                  success: function(resp) {
                               var tablebody = '';
                               var serialNumber = 0; // Initialize the serial number variable
      
                              if (resp.length > 0) {
                                  resp.forEach(function(user) {
                                      serialNumber++; 
                                      tablebody += `
                                          <tr>
                                              <td class="sorting text-center">${serialNumber}</td>
                                              <td class="sorting text-center">${user.name}</td>
                                              <td class="sorting text-center">${user.email}</td>
                                              <td class="sorting text-center">${user.phone_no}</td>
                                              <td class="sorting text-center">${user.created_at}</td>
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

      
         $("#savebtn").click(function(e){
                     e.preventDefault();
                     var formdata = new FormData($("#createform")[0]);
                
       
                     $.ajax({
                          url:'<?= base_url('save-user'); ?>',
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
      
      
 });
          

        
</script>

 