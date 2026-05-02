<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="Modern admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities with bitcoin dashboard.">
    <meta name="keywords" content="admin template, modern admin template, dashboard template, flat admin template, responsive admin template, web app, crypto dashboard, bitcoin dashboard">
    <meta name="author" content="PIXINVENT">
    <title>
        @yield('title')
    </title>

    {{-- Styles --}}
    @include('frontend.userPanel.includes.style')

    <style>
        .ck-editor__editable[role="textbox"] {
            min-height: 200px;
        }
        .ck-content .image {
            max-width: 80%;
            margin: 20px auto;
        }
    </style>

    @stack('userStyle')

</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">

    <!-- Header -->
    @include('frontend.userPanel.recruiter.recruiterHeader')
    <!-- /Header -->

    <!-- BEGIN: Main Menu-->
    @include('frontend.userPanel.recruiter.recruiterSidebar')
    <!-- END: Main Menu-->

    <!-- BEGIN: Content-->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
            <div class="content-body">
                @yield('userContent')
            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <!-- BEGIN: Footer-->
    @include('frontend.userPanel.includes.footer')
    <!-- END: Footer-->

    {{-- Script --}}
    @include('frontend.userPanel.includes.script')
    

    @stack('userScript')
</body>
<!-- END: Body-->

</html>