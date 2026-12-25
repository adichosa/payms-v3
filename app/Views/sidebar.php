<style>
#ca-count {
    min-width: 20px;
    height: 20px;
    line-height: 20px;
    border-radius: 50%;
    padding: 0;
    font-size: 12px;
    text-align: center;
}

.badge-danger {
    background-color: #dc3545 !important; /* Bootstrap danger red */
}
</style>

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
                <li class="nav-item <?=GotAccess('Employees')?>">
                  <a href="<?=base_url('employee/')?>" class="nav-link <?=($page_name=='Employee')?'active':''?>">
                    <i class="bi bi-person"></i></i><p>Employees</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Companies')?>">
                  <a href="<?=base_url('companies/')?>" class="nav-link <?=($page_name=='Companies')?'active':''?>">
                    <i class="bi bi-building"></i><p>Companies</p> 
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Departments')?>">
                  <a href="<?=base_url('departments/')?>" class="nav-link <?=($page_name=='Departments')?'active':''?>">
                    <i class="bi bi-diagram-3"></i><p>Departments</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Positions')?>">
                  <a href="<?=base_url('positions/')?>" class="nav-link <?=($page_name=='Positions')?'active':''?>">
                    <i class="bi bi-person-badge"></i><p>Positions</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Holidays')?>">
                  <a href="<?=base_url('holidays/')?>" class="nav-link <?=($page_name=='Holidays')?'active':''?>">
                    <i class="bi bi-airplane"></i><p>Holidays</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Contributions')?>">
                  <a href="<?=base_url('contributions/')?>" class="nav-link <?=($page_name=='Contributions')?'active':''?>">
                    <i class="bi bi-card-list"></i><p>Contributions</p>
                  </a>               
                </li> 

                <!-- Users   -->
                <li class="nav-item <?=GotAccess('Manage Users')?>">
                <a href="<?=base_url('users/')?>" class="nav-link <?=($page_name=='User')?'active':''?>">                  
                  <i class="bi bi-people"></i><p>Manage Users</p>
                </a>               
                </li>

            <li class="nav-header">TRANSACTIONS</li>
                <li class="nav-item <?=GotAccess('Leave')?>">
                  <a href="<?=base_url('leaves/')?>" class="nav-link <?=($page_name=='Leave')?'active':''?>">
                    <i class="bi bi-calendar"></i></i><p id="n-leaves-count">Leave 
                      <span class="badge badge-danger right n_leaves d-none 
                      <?=(isAdminUser())?'':'d-none' ?>"
                      id="ca-count"><?=session()->get('n_leaves');?></span></p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('OT')?>">
                  <a href="<?=base_url('ot/')?>" class="nav-link <?=($page_name=='OT')?'active':''?>">
                    <i class="bi bi-clock"></i><p>Overtime 
                      <span class="badge badge-danger right n_ot d-none 
                      <?=(isAdminUser())?'':'d-none' ?>"
                      id="ca-count"><?=session()->get('n_ot')?></span></p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Field Assignment')?>">
                  <a href="<?=base_url('fs/')?>" class="nav-link <?=($page_name=='Field Assignment')?'active':''?>">
                    <i class="bi bi-geo-alt"></i><p>Field Assignment 
                      <span class="badge badge-danger right n_fs d-none
                      <?=(isAdminUser())?'':'d-none' ?>"
                      id="ca-count"><?=session()->get('n_fs')?></span></p>
                  </a>               
                </li>





                <li class="nav-item <?=GotAccess('Presence Check/ Selfie')?>">
                  <a href="<?=base_url('selfies/')?>" class="nav-link <?=($page_name=='Presence Check/ Selfie')?'active':''?>">
                   <i class="bi bi-person-circle"></i><p>Selfies</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('CA')?>">
                  <a href="<?=base_url('ca/')?>" class="nav-link <?=($page_name=='CA')?'active':''?>">
                   <i class="bi bi-cash-stack"></i><p>Cash Advance</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('DTR')?>">
                  <a href="<?=base_url('dtr/')?>" class="nav-link <?=($page_name=='DTR')?'active':''?>">
                    <i class="bi bi-stopwatch"></i><p>Biometric Logs</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Payroll')?>">
                  <a href="<?=base_url('payroll/')?>" class="nav-link <?=($page_name=='Payroll')?'active':''?>">
                    <i class="bi bi-cash"></i><p>Payroll</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Payroll')?>">
                  <a href="<?=base_url('payroll/loans')?>" class="nav-link <?=($page_name=='Government Loans')?'active':''?>">
                    <i class="bi bi-journal-text"></i><p>HDMF / SSS Loans</p>
                  </a>
                </li>
                <li class="nav-item <?=GotAccess('Payroll')?>">
                  <a href="<?=base_url('payroll/retro')?>" class="nav-link <?=($page_name=='Retro Earnings')?'active':''?>">
                    <i class="bi bi-arrow-counterclockwise"></i><p>Retro Earnings</p>
                  </a>
                </li>
                  
                  
                  
             
               
                


              <li class="nav-header">MISC</li>
                <li class="nav-item <?=GotAccess('Trainings')?>">
                  <a href="<?=base_url('trainings/')?>" class="nav-link <?=($page_name=='Trainings')?'active':''?>">
                    <i class="bi bi-book"></i><p>Trainings</p>
                  </a>               
                </li>
                <li class="nav-item <?=GotAccess('Performance Eval')?>">
                  <a href="<?=base_url('performance_eval/')?>" class="nav-link <?=($page_name=='Performance Eval')?'active':''?>">
                    <i class="bi bi-card-checklist"></i><p>Performance Eval</p>
                  </a>               
                </li>

                <li class="nav-item <?=GotAccess('Presence Check/ Selfie')?>">
                  <a href="<?=base_url('files/')?>" class="nav-link <?=($page_name=='Download')?'active':''?>">
                    <i class="bi bi-camera"></i><p>Selfie Grabber</p>
                  </a>               
                </li>
                <?php if (isAdminUser()): ?>
                <li class="nav-item">
                  <a href="<?=base_url('admin/data-maintenance')?>" class="nav-link <?=($page_name=='Data Maintenance')?'active':''?>">
                    <i class="bi bi-trash"></i><p>Data Maintenance</p>
                  </a>
                </li>
                <?php endif ?>
                
               
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->

<?= $this->section('scripts') ?>
<script>

</script>
<?= $this->endSection() ?>
