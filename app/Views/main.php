<?php
// echo "<pre>";
// $ar = unserialize(session()->get('access_rights'));
// var_dump($ar);
// echo "</pre>";


?>


<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>PayMS Beta 1.0 | <?=$page_name?></title>


    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS. Fully accessible with WCAG 2.1 AA compliance."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel, WCAG compliant"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="<?=base_url('public/css/adminlte.css')?>" as="style" />
    <!--end::Accessibility Features-->


    <style>
    #fab-bottom, #btnPay1 {
        position: fixed !important;
        right: 24px !important;
        bottom: 24px !important;

        width: 56px;
        height: 56px;
        border-radius: 50%;

        background: var(--bs-success-bg-subtle) !important;
        color: #fff;
        font-size: 24px;
        border: none;
        cursor: pointer;

        z-index: 999999; /* higher than sidebar, modals, tables */
        display: flex;
        align-items: center;
        justify-content: center;

        color: #000;
    }

    #btnPay1 {
      right: 85px !important;
    }

    #fab-bottom.dtr-scroll-fab {
      top: auto !important;
      bottom: 24px !important;
      right: 1.5rem !important;
      width: 56px;
      height: 56px;
      font-size: 24px;
    }

    #timesheetTable tr.dtr-invalid-time > td {
      background-color: #f8d7da !important;
      color: #842029 !important;
    }

    #timesheetTable tr.dtr-missing-punch > td {
      background-color: #fff3cd !important;
      color: #664d03 !important;
    }


    </style>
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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
     -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker.min.css" rel="stylesheet">

    <!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> -->
    <link href="<?=base_url('public/css/select2.min.css')?>" rel="stylesheet" />

    <!--end::Required Plugin(AdminLTE)-->



    <link rel="stylesheet" href="<?=base_url('public/css/styles.css')?>" />


    <!-- apexcharts -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />

    <!-- jsvectormap -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
      integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4="
      crossorigin="anonymous"
    />

    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <?= $this->renderSection('styles') ?>

    <style>
    .card-title {
      margin-bottom: 0 !important;
    }


    html, body {
        transform: none !important;
    }

    .app-wrapper,
    .app-main {
        transform: none !important;
    }
    </style>
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    
    <!--begin::App Wrapper-->
    <?php
    $data['page_name']= $page_name;

    ?>
    <div class="app-wrapper">
      <?=view('navbar',[])?>
      <?=view('sidebar',[])?>
      <?=view('header',[$data])?>
      <!--begin::Footer-->
      

      <?=view('footer',[])?>

