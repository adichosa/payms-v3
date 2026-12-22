<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>PayMS Beta 1.0 | Login Page</title>

    <!--begin::Accessibility Meta Tags-->

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light" />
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
    <link rel="stylesheet" href="<?=base_url('public/css/styles.css')?>" />

    <style>
      body.login-page {
        min-height: 100vh;
        padding: 1.5rem;
        background:
          radial-gradient(ellipse at 15% 15%, rgba(70, 150, 226, .22), transparent 36%),
          linear-gradient(135deg, #edf4fb 0%, #f7f9fc 55%, #e9f0f7 100%);
      }
      .login-shell {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(360px, .82fr);
        width: min(100%, 940px);
        min-height: 560px;
        margin: auto;
        overflow: hidden;
        background: #fff;
        border: 1px solid rgba(215, 225, 236, .9);
        border-radius: 1rem;
        box-shadow: 0 1.25rem 3.5rem rgba(28, 53, 78, .14);
      }
      .login-brand-panel {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: clamp(2rem, 5vw, 3.5rem);
        color: #fff;
        background: linear-gradient(145deg, #123e69 0%, #1769aa 58%, #3288c8 100%);
      }
      .login-brand-mark { display: flex; align-items: center; gap: .85rem; }
      .login-brand-mark img { width: 76px; max-height: 76px; object-fit: contain; padding: .4rem; background: #fff; border-radius: .8rem; }
      .login-brand-name { font-size: 1.15rem; font-weight: 700; letter-spacing: .02em; }
      .login-brand-copy { max-width: 390px; margin-top: 3rem; }
      .login-brand-copy h1 { margin-bottom: .85rem; font-size: clamp(2rem, 4vw, 3rem); font-weight: 700; line-height: 1.1; }
      .login-brand-copy p { margin: 0; color: rgba(255,255,255,.82); font-size: 1rem; line-height: 1.65; }
      .login-brand-foot { margin-top: 2rem; color: rgba(255,255,255,.68); font-size: .85rem; }
      .login-form-panel { display: flex; align-items: center; padding: clamp(1.5rem, 4vw, 3rem); }
      .login-form-content { width: 100%; max-width: 390px; margin: auto; }
      .login-form-content h2 { margin: 0; color: #263544; font-size: 1.65rem; font-weight: 700; }
      .login-form-subtitle { margin: .45rem 0 1.75rem; color: #718092; }
      .login-field { margin-bottom: 1rem !important; }
      .login-field .form-floating { min-width: 0; }
      .login-field .form-control { min-height: 3.25rem; border-color: #d8e0e8; }
      .login-field .form-control:focus { border-color: #72a8df; box-shadow: 0 0 0 .2rem rgba(23, 105, 170, .12); }
      .login-field .input-group-text { min-width: 3rem; justify-content: center; color: #657587; background: #f7f9fb; border-color: #d8e0e8; }
      .login-submit { width: 100%; min-height: 3rem; margin-top: .4rem; font-weight: 650; }
      .login-message { margin: 1rem 0 0; }
      .login-message:empty { display: none; }
      #loader { margin-top: 1rem !important; color: #5d6c7b; }
      @media (max-width: 767.98px) {
        body.login-page { padding: 1rem; }
        .login-shell { grid-template-columns: 1fr; width: min(100%, 520px); min-height: 0; }
        .login-brand-panel { gap: 1.25rem; padding: 1.5rem; }
        .login-brand-mark img { width: 58px; max-height: 58px; }
        .login-brand-copy { margin-top: .5rem; }
        .login-brand-copy h1 { font-size: 1.8rem; }
        .login-brand-foot { display: none; }
        .login-form-panel { padding: 1.5rem; }
      }
      @media (max-width: 380px) {
        body.login-page { padding: .5rem; }
        .login-brand-panel, .login-form-panel { padding: 1.15rem; }
      }
      @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; } }
    </style>
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="login-page">
    <main class="login-shell">
      <section class="login-brand-panel" aria-label="PayMS">
        <div class="login-brand-mark">
          <img src="<?=base_url('public/images/jvc-logo.png')?>" alt="JVC Tough Core logo" />
          <span class="login-brand-name">PayMS</span>
        </div>
        <div class="login-brand-copy">
          <h1>People and payroll, in one place.</h1>
          <p>Manage employee information and access the tools you need for your work.</p>
        </div>
        <div class="login-brand-foot">JVC Tough Core</div>
      </section>
      <section class="login-form-panel" aria-labelledby="loginTitle">
        <div class="login-form-content">
          <h2 id="loginTitle">Welcome back</h2>
          <p class="login-form-subtitle">Sign in to continue to your account.</p>
          <form id="loginForm">
            <div class="input-group login-field">
              <div class="form-floating">
                <input id="loginEmail" name="email" type="email" class="form-control" value="" placeholder="Email" autocomplete="username" aria-label="Email" />
                <label for="loginEmail">Email</label>
              </div>
              <span class="input-group-text" aria-hidden="true"><i class="bi bi-envelope"></i></span>
            </div>
            <div class="input-group login-field">
              <div class="form-floating">
                <input id="loginPassword" name="password" type="password" class="form-control" placeholder="Password" autocomplete="current-password" aria-label="Password" />
                <label for="loginPassword">Password</label>
              </div>
              <span class="input-group-text" aria-hidden="true"><i class="bi bi-lock-fill"></i></span>
            </div>
            <button type="submit" id="sign_in" class="btn btn-primary login-submit">Sign In</button>
          </form>
          <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success login-message" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
          <?php endif; ?>
          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger login-message" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
          <?php endif; ?>
          <div id="message" class="alert alert-danger login-message" role="alert" aria-live="polite"></div>
          <div id="loader" style="display:none;" class="text-center" role="status" aria-live="polite">
            <span class="spinner-border spinner-border-sm text-primary" aria-hidden="true"></span>
            <span class="ms-2">Logging you in...</span>
          </div>
        </div>
      </section>
    </main>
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
