@extends('frontend.master')

@section('title')
Terms Condition
@endsection

@section('content')
<section class="policy-section">
	<div class="container">
		<div class="policy-content-outer">
			<h2 class="policy-content-title">
				Terms Condition
			</h2>
			<hr/>
			<div class="policy-content-inner">
				{!! $termConditions->content ?? 'NA' !!}
			</div>
		</div>
	</div>
</section>
@endsection