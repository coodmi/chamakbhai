<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Elitepross | @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
	<link rel="shortcut icon" href="{{ asset('frontend/assets/images/logo.png') }}" type="image/x-icon">
	<!-- Pavicon ICon -->
	@toastifyCss

	<!-- Scripts -->
	@vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('style')

        <!-- Meta Pixel Code -->
<script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '2707042079484206');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=2707042079484206&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->

    @if(config('analytics.ga4.enabled') && config('analytics.ga4.gtm_container_id'))
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','{{ config('analytics.ga4.gtm_container_id') }}');</script>
        <!-- End Google Tag Manager -->
    @endif


</head>
<body>

    @if(config('analytics.ga4.enabled') && config('analytics.ga4.gtm_container_id'))
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('analytics.ga4.gtm_container_id') }}"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
    @endif
<!-- Header -->
@include('frontend.includes.header')
<!-- /Header -->

<main>
	@yield('content')
</main>

<!-- Footer -->
@include('frontend.includes.footer')

<!-- /Footer -->

<!-- Floating Chat Widget -->
@include('components.floating-chat-widget')

@include('frontend.includes.script')

@stack('script')

<script>
	document.addEventListener("DOMContentLoaded", function() {
        @if (session('success'))
            Toastify({
                text: "{{ session('success') }}",
                duration: 3000,
                gravity: "top",
                position: "right",
                style: {
                    background: "linear-gradient(to right, #00b09b, #96c93d)"
                }
            }).showToast();
        @endif

        @if (session('error'))
            Toastify({
                text: "{{ session('error') }}",
                duration: 3000,
                gravity: "top",
                position: "right",
                style: {
                    background: "linear-gradient(to right, #FF512F, #DD2476, #FF512F)"
                }
            }).showToast();
        @endif
    });
</script>

@toastifyJs
</body>
</html>
