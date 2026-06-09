<?= $this->extend('main') ?>
<?= $this->section('content') ?>
 
  <?php  

  // if(session()->get('role_id')==4){ 
    // dd(session()->get());
  // }
  ?>
            <!--begin::Row-->
          <div class="row"> 
            <div class="row">
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3><?=session()->get('n_employees')?></h3>
                    <p>Employees</p>
                  </div>

                  <!-- Employee SVG Icon -->
                  <svg class="small-box-icon"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-hidden="true">
                    <path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4z"/>
                    <path d="M4 20a6 6 0 0 1 12 0v1H4z"/>
                    <path d="M17.5 11a3 3 0 1 0-2.5-5 3.5 3.5 0 0 1 0 5z"/>
                    <path d="M18 20v-1a5 5 0 0 0-2-4 4.5 4.5 0 0 1 6 4v1z"/>
                  </svg>

                  <a href="employees/" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
              </div>
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 2-->
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <h3 class="n_fs"><?=session()->get('n_fs')?></h3>

                    <p>Field Assignments</p>
                  </div>
                  <svg class="small-box-icon"
                      xmlns="http://www.w3.org/2000/svg"
                      viewBox="0 0 24 24"
                      fill="none"
                      aria-hidden="true">
                    <rect x="4" y="3" width="16" height="18" rx="2"
                          stroke="currentColor" stroke-width="1.5"/>
                    <path d="M7 8h10M7 12h10M7 16h10"
                          stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M5.5 8l1 1 2-2" stroke="currentColor" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                  </svg>

                  <a
                    href="<?=base_url('fs/')?>"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 2-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 3-->
                <div class="small-box text-bg-warning">
                  <div class="inner">
                    <h3 class="n_ot"><?=session()->get('n_ot')?></h3>

                    <p>Overtime</p>
                  </div>
                   <svg class="small-box-icon"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="currentColor"
                        aria-hidden="true">
                      <!-- Clock circle -->
                      <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"/>
                      <!-- Clock hands -->
                      <line x1="12" y1="12" x2="12" y2="7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                      <line x1="12" y1="12" x2="16" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                      <!-- Plus sign for overtime -->
                      <line x1="18" y1="6" x2="22" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                      <line x1="20" y1="4" x2="20" y2="8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>

                  <a
                    href="<?=base_url('ot/')?>"
                    class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 3-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 4-->
                <div class="small-box text-bg-danger">
                  <div class="inner">
                    <h3 class="n_leaves"><?=session()->get('n_leaves');?></h3>

                    <p>Leaves</p>
                  </div>
                  <svg class="small-box-icon"
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    aria-hidden="true">
                  <rect x="3" y="4" width="18" height="16"
                        rx="2"
                        stroke="currentColor"
                        stroke-width="1.5"/>
                  <path d="M3 9h18"
                        stroke="currentColor"
                        stroke-width="1.5"/>
                  <path d="M7 2v4M17 2v4"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"/>
                </svg>

                  <a
                    href="<?=base_url('leaves/')?>"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 4-->
              </div>
              <!--end::Col-->
              </div>
            </div>
            <!--end::Row-->

            

            
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>

</script>
<?= $this->endSection() ?>
