<?php include_once __DIR__ . '/common/admin-header.php'; ?>
<div class="page">
   <!-- Main Header-->
   <?php include_once __DIR__ . '/common/top-navbar.php'; ?>
   <!-- Sidemenu -->
   <?php include_once __DIR__ . '/common/leftside-bar.php'; ?>
   <!-- End Sidemenu -->
   <!-- Main Content-->
<?php  echo $page; ?>
   <div class="main-content side-content pt-0">
   <?php include_once __DIR__ . "/pages/{$page}.php"; ?>

   </div>
   <!-- End Main Content-->
   <!-- Main Footer-->
   <div class="main-footer text-center">
      <div class="container">
         <div class="row row-sm">
            <div class="col-md-12">
               <span class="fw-bold">Copyright © <?php echo date('Y');?> All rights reserved.</span>
            </div>
         </div>
      </div>
   </div>
   <div class="sidebar-right1"></div>
   <div id="global-loader"></div>
   <!--End Footer-->
</div>
<?php include_once __DIR__ . '/common/admin-footer.php'; ?>