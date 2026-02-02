<?= $this->extend('main') ?>
<?= $this->section('content') ?>
 
  <?php  
  //dd(session()->get())
  
  ?>
            <!--begin::Row-->
            <div class="row">
              <div class="row">
                <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3>0</h3>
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

                  <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
              </div>
            </div>
            <!--end::Row-->


           

            
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>

</script>
<?= $this->endSection() ?>
