@extends('frontend.master')

@section('title')
Privacy Policy
@endsection

@section('content')
<section class="policy-section">
	<div class="container">
		<div class="policy-content-outer">
			<h2 class="policy-content-title">
				Privacy Policy
			</h2>
			<hr/>
			<div class="policy-content-inner">
				{!! $privacyPolicy->content ?? 'NA' !!}
			</div>
		</div>
	</div>
</section>
@endsection