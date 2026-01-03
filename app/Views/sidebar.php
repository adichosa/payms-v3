<!--begin::Sidebar-->
      <aside class="app-sidebar bg-success-subtle" data-bs-theme="light">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="#" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="<?=base_url('public/images/jvc-logo.png')?>"
              alt="JVC Tough Core"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">PayMS Beta 1.0</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >



            <li class="nav-header">FILE MAINTENANCE</li>
              
                <!-- Users   -->
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('employee/')?>" class="nav-link <?=($page_name=='Employee')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>Employees</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('employee/')?>" class="nav-link <?=($page_name=='Companies')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>Companies</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('employee/')?>" class="nav-link <?=($page_name=='Departments')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>Departments</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('employee/')?>" class="nav-link <?=($page_name=='Positions')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>Positions</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('users/')?>" class="nav-link <?=($page_name=='SSS')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>SSS, Pag-ibig, Phil-Health</p>
                  </a>               
                </li>

            <li class="nav-header">TRANSACTIONS</li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('users/')?>" class="nav-link <?=($page_name=='SSS')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>Leave</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('users/')?>" class="nav-link <?=($page_name=='SSS')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>OT</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('users/')?>" class="nav-link <?=($page_name=='SSS')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>Field Assignment</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('users/')?>" class="nav-link <?=($page_name=='SSS')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>Presence Check/ Selfie</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('users/')?>" class="nav-link <?=($page_name=='DTR')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>DTR</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('users/')?>" class="nav-link <?=($page_name=='SSS')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>Payroll</p>
                  </a>               
                </li>
                  
                  
                  
             
               
                


              <li class="nav-header">MISC</li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('users/')?>" class="nav-link <?=($page_name=='SSS')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>Trainings</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                  <a href="<?=base_url('users/')?>" class="nav-link <?=($page_name=='SSS')?'active':''?>">
                    <i class="bi nav-icon bi-people"></i><p>Performance Eval</p>
                  </a>               
                </li>
                
               
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->