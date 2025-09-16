  <aside class="main-sidebar sidebar-light-primary elevation-4">
    <div class="dropdown ">
   	<a href="javascript:void(0)" class="brand-link dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
        <span class="brand-image img-circle elevation-3 d-flex justify-content-center align-items-center bg-primary text-white font-weight-500" style="width: 38px;height:50px"><?php echo strtoupper(substr($_SESSION['login_firstname'], 0,1).substr($_SESSION['login_lastname'], 0,1)) ?></span>
        <span class="brand-text font-weight-light"><?php echo ucwords($_SESSION['login_firstname'].' '.$_SESSION['login_lastname']) ?></span>

      </a>
      
      <div class="dropdown-menu" style="">
 
      <a class="dropdown-item manage_user" href="javascript:void(0)" data-id="<?php echo $_SESSION['login_id'] ?>"><i class="nav-icon fas fa-cogs">Manage Account</a></i>

        <div class="dropdown-divider"></div>
      
        <a class="dropdown-item" href="ajax.php?action=logout">
        <i class="nav-icon fas fa-power-off">Logout</i>
        </a>
      
      </div>
    </div>
    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
          
        <!-- DASHBOARD -->
        <li class="nav-item dropdown">
          <a href="./" class="nav-link nav-home">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
          </a>
        </li>  

        <!-- USER -->
        <?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2): ?>
          <li class="nav-item">
                <a href="./index.php?page=user_list" class="nav-link nav-user_list nav-new_user tree-item">
                  <i class="nav-icon fas fa-users"></i>
                  <p>User</p>
                </a>
          </li>
        <?php endif; ?>
          
        <!-- ADD -->
        <?php if($_SESSION['login_type'] == 1 ): ?>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-first-aid"></i>
              <p>
                ADD
                <i class="right fas fa-caret-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="./index.php?page=branch_list" class="nav-link nav-branch_list tree-item">
                  <i class="fas fa-warehouse nav-icon"></i>
                  <p>BRANCHES</p>
                </a>
              </li>
			        <li class="nav-item">
                <a href="./index.php?page=department_list" class="nav-link nav-department_list tree-item">
                  <i class=" 	fas fa-laptop-house nav-icon"></i>
                  <p>DEPARTMENT</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./index.php?page=location_list" class="nav-link nav-location_list tree-item">
                  <i class="fas fa-map-marker-alt nav-icon"></i>
                  <p>LOCATION</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./index.php?page=position_list" class="nav-link nav-position_list tree-item">
                  <i class="fab fa-creative-commons-by nav-icon"></i>
                  <p>POSITION</p>
                </a>
              </li>
            </ul>
          </li> 
        <?php endif; ?>

        <!-- INVENTORY -->
        <?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2): ?>
          <li class="nav-item">
                <a href="./index.php?page=inventory_list" class="nav-link nav-inventory_list nav-new_device tree-item">
                  <i class="nav-icon fas fa-database"></i>
                  <p>Inventory</p>
                </a>
          </li>
        <?php endif; ?> 
          
        <!-- PR -->
        <?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2 || $_SESSION['login_type'] == 4): ?>
          <li class="nav-item">
                <a href="./index.php?page=purchase_list" class="nav-link nav-purchase_list nav-new_purchase tree-item">
                  <i class="nav-icon fa fa-shopping-cart"></i>
                  <p>Purchase Request</p>
                </a>
          </li>
        <?php endif; ?> 

        <!-- Pullout-->
        <?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2 || $_SESSION['login_type'] == 3): ?>
          <li class="nav-item">
                <a href="./index.php?page=pullout_list" class="nav-link nav-pullout_list nav-new_pullout tree-item">
                  <i class="nav-icon fas fa-truck-loading"></i>
                  <p>Pull-Out</p>
                </a>
          </li>
          <?php endif; ?> 

        <!-- Ticket -->
        <?php if($_SESSION['login_type'] == 1 || $_SESSION['login_type'] == 2 || $_SESSION['login_type'] == 3): ?>
          <li class="nav-item">
                <a href="./index.php?page=ticket_list" class="nav-link nav-ticket_list nav-new_ticket tree-item">
                  <i class="nav-icon fas fa-ticket-alt"></i>
                  <p>Ticket</p>
                </a>
          </li>
        <?php endif; ?> 
         
			       
          </p>
          </a>  
          </li>

      </nav>
			<image src="wlfoods.png" size="300px" height="350"width="240">
    
    <strong>Please Contact Jason N. Zurbito Lead Technician for Additional Features.</strong>
    All rights reserved 2023.
    <div class="float-right d-none d-sm-inline-block">
      <b>Technical | Support System</b>
      <b>Phone: 0923-744-8071</b>
    </div>
 
</div>
    </div>
    
  </aside>
  
  <script>
  	$(document).ready(function(){
  		var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
  		if($('.nav-link.nav-'+page).length > 0){
  			$('.nav-link.nav-'+page).addClass('active')
          console.log($('.nav-link.nav-'+page).hasClass('tree-item'))
  			if($('.nav-link.nav-'+page).hasClass('tree-item') == true){
          $('.nav-link.nav-'+page).closest('.nav-treeview').siblings('a').addClass('active')
  				$('.nav-link.nav-'+page).closest('.nav-treeview').parent().addClass('menu-open')
  			}
  		}
      $('.manage_user').click(function(){
        uni_modal('Manage Account','manage_user.php?id='+$(this).attr('data-id'))
      })
  	})
  </script>