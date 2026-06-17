  <footer class="app-footer">
        
      <!--begin::To the end-->
      <div class="float-end d-none d-sm-inline">Payroll Management System Beta 1.0</div>
      <!--end::To the end-->
      <!--begin::Copyright-->
      <strong>
          Powered by:&nbsp;
          <a href="#" class="text-decoration-none">JC</a>
      </strong>

      <!--end::Copyright-->
  </footer>
      <!--end::Footer-->

      <div id="cellMenu" class="dropdown-menu shadow" style="display:none; position:absolute;">
       
        <button class="dropdown-item" data-action="am-in">
            <i class="bi bi-alarm"></i> AM-IN
        </button>
        <button class="dropdown-item" data-action="am-out">
            <i class="bi bi-alarm"></i> AM-OUT
        </button>
        <!-- <div class="dropdown-divider"></div> -->
        <button class="dropdown-item" data-action="pm-in">
            <i class="bi bi-alarm-fill"></i> PM-IN
        </button>
        <button class="dropdown-item" data-action="pm-out">
            <i class="bi bi-alarm-fill"></i> PM-OUT
        </button>
      </div>


       <div id="autoFill" class="dropdown-menu shadow" style="display:none; position:absolute;">       
        <button class="dropdown-item" data-action="auto-fill">
            <i class="bi bi-alarm"></i> Auto-fill
        </button>
        
      </div>

  </div>
 
  <!--end::App Wrapper-->

  <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
     <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->

    <!-- <script type="text/javascript" src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.js"></script> -->
     <script src="<?=base_url('public/js/jquery/jquery-3.7.1.min.js')?>"></script>
    <script src="<?=base_url('public/js/adminlte.js')?>"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"></script> -->


   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    

    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
    
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->
    <script src="<?=base_url('public/js/select2.min.js')?>"></script>

    <?= $this->renderSection('scripts') ?>

    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!-- OPTIONAL SCRIPTS -->

   
      
      <script
        src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
        crossorigin="anonymous"
      ></script>

   


      <script
        src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
        integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
        crossorigin="anonymous"
      ></script>

      <script src="<?=base_url('public/js/custom.js')?>"></script>
      <script>
        function runTask() {
            
            $.ajax({
                url: "<?= base_url('login/notif'); ?>",
                method: "POST",
                contentType: "application/json",
                // data: '',
                success: function(res) {
                    // console.log("From JSON response: ", res);
                    // console.log("From session: ","<?=session()->get('n_fs')?> - <?=session()->get('n_ot')?> - <?=session()->get('n_leaves')?>");
                    
                    let n_employees = res.message?.n_employees ?? 0;
                    let n_fs = res.message?.n_fs ?? 0;
                    let n_ot = res.message?.n_ot ?? 0;
                    let n_leaves = res.message?.n_leaves ?? 0;
                    
                    $(".n_employees").html(n_employees);
                    $(".n_fs").html(n_fs);
                    $(".n_ot").html(n_ot);
                    $(".n_leaves").html(n_leaves);

                    if (n_fs == 0) {
                        $(".n_fs").addClass('d-none');
                    } else {
                        $(".n_fs").text(res.message.n_fs)
                          .removeClass('d-none')
                          .fadeOut(100)
                          .fadeIn(200);
                    }
                    
                    if (n_ot == 0) {
                        $(".n_ot").addClass('d-none');
                    } else {
                        $(".n_ot").text(res.message.n_ot)
                          .removeClass('d-none')
                          .fadeOut(100)
                          .fadeIn(200);
                    }

                    if (n_leaves == 0) {
                        $(".n_leaves").addClass('d-none');
                    } else {
                        $(".n_leaves").text(res.message.n_leaves)
                          .removeClass('d-none')
                          .fadeOut(100)
                          .fadeIn(200);
                    }
                }
            });
        }

        // Run every 30 seconds to check for updates
        setInterval(runTask, 10000);
      </script>
      <?= $this->renderSection('scripts') ?>
  </body>
  <!--end::Body-->
</html>
