<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Thank you</title>
	<link href='https://fonts.googleapis.com/css?family=Lato:300,400|Montserrat:700' rel='stylesheet' type='text/css'>
	<style>
		@import url(//cdnjs.cloudflare.com/ajax/libs/normalize/3.0.1/normalize.min.css);
		@import url(//maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css);
	</style>
	<link rel="stylesheet" href="https://2-22-4-dot-lead-pages.appspot.com/static/lp918/min/default_thank_you.css">
	<script src="https://2-22-4-dot-lead-pages.appspot.com/static/lp918/min/jquery-1.9.1.min.js"></script>
	<script src="https://2-22-4-dot-lead-pages.appspot.com/static/lp918/min/html5shiv.js"></script>

	<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-K99PD24P');</script>
	<!-- End Google Tag Manager -->
</head>
<body>
	<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-K99PD24P"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
	<header class="site-header" id="header">
		<h1 class="site-header__title" data-lead-id="site-header-title">THANK YOU!</h1>
	</header>

	<div class="main-content">
          <i class="fa fa-check main-content__checkmark" id="checkmark"></i>
          <p class="main-content__body" data-lead-id="main-content-body">
              Thank you for purchasing the course! 🎉 Your transaction was successful, and you now have access to your course materials.  
              We’re excited to have you on board, and we hope you enjoy learning.  
              Visit your dashboard to start your journey.  
              Happy learning! 🚀
          </p>
          <a href="/" class="btn btn-primary" style="display: inline-block; margin-top: 15px; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px;">
              Back to Home
          </a>
      </div>
      

	<footer class="site-footer" id="footer">
		<p class="site-footer__fineprint" id="fineprint">Copyright ©{{ date('Y') }} | All Rights Reserved</p>
	</footer>

	<script>
		window.dataLayer = window.dataLayer || [];
		dataLayer.push({ ecommerce: null }); // Clear the previous ecommerce object.
		dataLayer.push({
		    event: "purchase",
		    ecommerce: {
			   transaction_id: "{{ $order->transaction_id ?? 0 }}", // Generate a unique transaction ID
			   value: {{ round($order->amount ?? 0) }},
			   tax: 0, // Assuming no tax calculation
			   shipping: 0, // Assuming no shipping cost for digital courses
			   currency: "BDT",
			   coupon: "{{ $order->amount ? 'DISCOUNT_APPLIED' : 'NO_COUPON' }}",
			   items: [
				  {
					 item_id: "{{ $order->id ?? 0 }}",
					 item_name: "{{ $order->course?->title ?? 'NA' }}",
					 affiliation: "E-Learning Platform",
					 coupon: "{{ $order->course?->discount_price ? 'DISCOUNT_APPLIED' : 'NO_COUPON' }}",
					 discount: {{ $order->course?->discount_price ? round(($order->course?->price * $order->course?->discount_price) / 100) : 0 }},
					 index: 0,
					 item_brand: "Course Provider",
					 item_category: "Online Courses",
					 price: {{ $order->course?->discount_price ? round($order->course?->price - ($order->course?->price * $order->course?->discount_price / 100)) : round($order->amount ?? 0) }},
					 quantity: 1
				  }
			   ]
		    },
		    customer: {
			   id: {{ $order->id ?? 0 }},
			   billing: {
				  name: "{{ $order->name ?? 'NA' }}",
				  company: "Elitepross",
				  address_1: "{{ $order->address ?? 'NA' }}",
				  address_2: "",
				  city: "{{ $order->city ?? 'NA' }}",
				  state: "{{ $order->state ?? 'NA' }}",
				  postcode: "{{ $order->zip_code ?? 'NA' }}",
				  country: "BD",
				  email: "{{ $order->email ?? 'NA' }}",
				  phone: "{{ $order->phone ?? 'NA' }}"
			   }
		    }
		});
	</script>
	
</body>
</html>