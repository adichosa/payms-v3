<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>PayMS Beta 1.0 | Login Page</title>

    <!--begin::Accessibility Meta Tags-->

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <!-- <meta name="title" content="AdminLTE 4 | Login Page v2" />
    <meta name="author" content="ColorlibHQ" /> -->
    <!-- <meta
      name="description"
      content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS. Fully accessible with WCAG 2.1 AA compliance."
    /> -->
    <!-- <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel, WCAG compliant"
    /> -->
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="<?=base_url('public/css/adminlte.css')?>" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
      <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media='all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="<?=base_url('public/css/adminlte.css')?>" />
    <!--end::Required Plugin(AdminLTE)-->
    <link href="<?=base_url('public/css/styles.css')?>" as="style" />

    <style>
      .login-box {
        width: 560px !important;
    }

    @media (max-width: 576px) {
      .login-box {
          width: 360px !important;
      }
    }


      </style>
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="login-page bg-body-secondary">
    <div class=" ">
      <div class="container-fluid login-box login-adj">
        <div class="card card-outline card-primary">
          <div class="card-header">
            <!-- <a
              href="#"
              class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover"
            > -->
              <h1 class=" link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover mb-0"
              style="color:#0d6efd !important;"
              ><b></b>PayMS Beta 1.0</h1>
            <!-- </a> -->
            <!-- <h4 class="text-center">JVC Tough Core </h4>
            <p class="text-center">CONSTRUCTION AND BUILDERS CORP.</p> -->
            <div class="text-center">
              <img src="<?=base_url('public/images/jvc-logo.png')?>" />
            </div>
          </div>
          <div class="card-body login-card-body">
            <p class="login-box-msg">Sign in to start your session</p>
            <p><?php //dd(session()->get())?></p>
            <p class="text-center">
            <a class="btn btn-md btn-primary w-25" href="<?= str_replace( 'payms','pms', base_url())?>">Login</a>
  </p>
            <form  id="loginForm">
              <!-- <div class="input-group mb-1">
                <div class="form-floating">
                  
                  <select id="loginWarehouse" name="warehouse" class="form-select">
                      <option value="1">WH-01</option>
                      <option value="2">WH-02</option>
                      <option value="3">WH-03</option>
                  </select>
                  <label for="loginWarehouse">Warehouse</label>
                </div>
                <div class="input-group-text">
                  <span class="bi bi-houses"></span>
                </div>
              </div> -->

              <!-- <div class="input-group mb-1">
                <div class="form-floating">
                  <input id="loginEmail" name="email" type="email" class="form-control" value="" placeholder="" />
                  <label for="loginEmail">Email</label>
                </div>
                <div class="input-group-text">
                  <span class="bi bi-envelope"></span>
                </div>
              </div> -->

              <!-- <div class="input-group mb-1">
                <div class="form-floating">
                  <input id="loginPassword" name="password" type="password" class="form-control" placeholder="" />
                  <label for="loginPassword">Password</label>
                </div>
                <div class="input-group-text">
                  <span class="bi bi-lock-fill"></span>
                </div>
              </div> -->

              <!--begin::Row-->
              <div class="row">
                <!-- <div class="col-8 d-inline-flex align-items-center">
                  <div class="form-check">
                  
                  </div>
                </div> -->
                <!-- /.col -->
                <!-- <div class="col-4">
                  
                  <div class="d-grid gap-2">
                    <button type="submit" id="sign_in" class="btn btn-primary">Sign In</button>
                  </div>
                </div> -->
                <!-- /.col -->
              </div>
              <!--end::Row-->
            </form>


            <!-- <div id="message" class="alert-danger"></div>
            
            <div id="loader" style="display:none; margin-top:10px;" class="text-center">
              <div class="spinner-border text-dark" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
              <span> Logging you in...</span>
            </div> -->

            <!-- <div class="social-auth-links text-center mb-3 d-grid gap-2">
              <p>- OR -</p>
              <a href="#" class="btn btn-primary">
                <i class="bi bi-facebook me-2"></i> Sign in using Facebook
              </a>
              <a href="#" class="btn btn-danger">
                <i class="bi bi-google me-2"></i> Sign in using Google+
              </a>
            </div> -->
            <!-- /.social-auth-links -->

            <!-- <p class="mb-1">
              <a href="forgot-password.html">I forgot my password</a>
            </p>
            <p class="mb-0">
              <a href="register.html" class="text-center"> Register a new membership </a>
            </p> -->
          </div>
          <!-- /.login-card-body -->
        </div>
      </div>
    </div>
    <!-- /.login-box -->
 
    <script src="<?=base_url('public/js/jquery/jquery-3.7.1.min.js')?>"></script>

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="<?=base_url('public/js/overlayscrollbars@2.11.0/overlayscrollbars.browser.es6.min.js')?>"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="<?=base_url('public/js/@popperjs/core@2.11.8/popper.min.js')?>"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="<?=base_url('public/js/bootstrap@5.3.7/bootstrap.min.js')?>"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="<?=base_url('public/js/adminlte.js')?>"></script>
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



        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();

                $('#loader').show();
                $('#sign_in').prop('disabled', true);

                $.ajax({
                    url: '<?=base_url("login/auth") ?>', // make sure this matches your route
                    type: 'POST',
                    dataType: 'json',
                    data: $(this).serialize(),
                    success: function(response) {
                      $('#loader').hide();
                      if (response.status === 'success') {
                        console.log (response);  

                        window.location.href = '<?= base_url("./") ?>';
                      } else {
                          $('#message').html('<p style="color:red;">' + response.message + '</p>');
                          $('#sign_in').prop('disabled', false);
                      }
                    },
                    error: function() {
                        $('#message').html('<p style="color:red;">An unexpected error occurred.</p>');
                        $('#loader').hide();
                        $('#sign_in').prop('disabled', false);
                    }
                });
            });
        });

      
    </script>
    
    <!--end::OverlayScrollbars Configure-->
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
