@extends('frontend.master')

@section('title')
Refund Policy
@endsection

@section('content')
<section class="policy-section">
	<div class="container">
		<div class="policy-content-outer">
			<h2 class="policy-content-title">
				Refund Policy
			</h2>
			<hr/>
			<div class="policy-content-inner">
				{!! $refundPolicy->content ?? 'NA' !!}
			</div>
		</div>
	</div>
</section>
@endsection