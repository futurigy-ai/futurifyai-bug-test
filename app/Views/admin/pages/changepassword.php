
<style>
               .alert p{margin-bottom: 2px;}
               #changeEmailBtn{
                margin-left:20px;
                cursor:pointer;
                color:green;
                
               }
</style><div class="main-container container-fluid">
   <div class="inner-body">
      <div class="page-header">
         <div>
            <h2 class="main-content-title tx-24 mg-b-5">
           
                  
            </h2>
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard');?>">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">
          
                     
               </li>
            </ol>
         </div>
         <div class="d-flex">
            <div class="justify-content-center">
               <button type="button" class="btn btn-white btn-icon-text my-2 me-2" id="backButton"><i class="ti-arrow-left me-2"></i> Back</button>
               <button type="button" class="btn btn-white btn-icon-text my-2 me-2" id="reloadButton"><i class="ti-reload me-2"></i> Reload</button>
            </div>
         </div>
      </div>
      <div class="row row-sm">
         <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
               <div class="card-body">
              
                  <form class="custom-wizard" id="changepassform">
                     <h4 class="mt-2"><b>Enter Your Detail</b></h4>
                     <?php if (session()->has('error')): ?>
    <div class="alert alert-danger mt-2" role="alert">
        <?= session('error') ?>
    </div>
<?php endif; ?>
<?php if (session()->has('success')): ?>
    <div class="alert alert-success mt-2" role="alert">
        <?= session('success') ?>
    </div>
<?php endif; ?>

<div class="">
<div class="row row-sm">
    <div class="col-lg-4 form-group">
        <label class="form-label">Current Email:  <span id="changeEmailBtn" onclick="toggleEmailFields()"><i class="fa-regular fa-pen-to-square"></i>Change Email</span> </label>
        <input class="form-control" name="oldemail" id="oldemail" value="<?= session()->get('sess_eml'); ?>" placeholder="Enter Old Email" type="email" readonly>
    </div>
  
</div>
<div id="newEmailFields" style="display: none;">
    <div class="row row-sm">
        <div class="col-lg-4 form-group">
            <label class="form-label">New Email: </label>
            <input class="form-control" name="newemail" id="newemail" placeholder="Enter New Email" type="email" minlength="6" maxlength="56">
        </div>
        <div class="col-lg-4 form-group">
            <label class="form-label">Confirm Email: </label>
            <input class="form-control" name="confirmemail" id="confirmemail" placeholder="Enter Confirm Email" type="email" minlength="6" maxlength="56">
        </div>
    </div>
</div>



    <div class="row row-sm">
        <div class="col-lg-4 form-group">
            <label class="form-label">Current Passsword: </label>
            <input class="form-control" name="oldpass" id="CurrentPassword" value="" placeholder="Enter Old Passsword" type="password">
        </div>
        <div class="col-lg-4 form-group">
            <label class="form-label">New Password: </label>
            <input class="form-control" name="newpass" id="NewPassword" value="" placeholder="Enter New Password" type="password" minlength="6" maxlength="16">
        </div>
        <div class="col-lg-4 form-group">
            <label class="form-label">Confirm Password: </label>
            <input class="form-control" name="confirmpass" id="ConfirmPassword" value="" placeholder="Enter Confirm Password" type="password" minlength="6" maxlength="16">
        </div>
    </div>
</div>


                     <div class="button-container">
                                    <button type="submit" class="next more btn ripple btn-success" >Change</button>
                           </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script>
    $("#changepassform").submit(function(e){
        e.preventDefault();
        var formdata = $(this).serialize();
        $.ajax({
            url:'/post-change-password',
            method:'post',
            data:formdata,
            success:function(resp){
                if(resp.status=='success'){
                    swal.fire({
                        title:'Success',
                        text:resp.message,
                        'icon':'success'
                    }).then((result) => {
    if (result.isConfirmed) {
       
        location.reload();
    }
});
                }
                else{
                    swal.fire   ({
                        title:'Error',
                        text:resp.message,
                        'icon':'error'
                    })
                }
            }
        })
    })
   $('#reloadButton').click(function () {
     location.reload();
   });
</script>
<script>
    function toggleEmailFields() {
        var newEmailFields = document.getElementById("newEmailFields");
        var btn = document.getElementById("changeEmailBtn");
        if (newEmailFields.style.display === "none") {
            newEmailFields.style.display = "block";
            btn.innerHTML = "<i class='fa-solid fa-xmark'></i>Cancel";
            btn.style.color='red';
        } else {
            newEmailFields.style.display = "none";
            btn.innerHTML = "<i class='fa-regular fa-pen-to-square'></i>Change Email";
            btn.style.color='green';
        }
    }
</script>