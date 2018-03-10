@if(!empty($title))
	@section('title', $title . " | " . Config::get("app.title") )
@endif

@section('main-header-title')
	<h4>
		{{ $title }}
		@if(!empty($description))
			{!! $description !!}
		@endif
	</h4>
@stop


<div class="post-listing content__post-listing">
	@foreach ($posts as $post)
		@include('front/parts/post-listing-post', [
			'classes' => ["post-listing__post"],
		])
	@endforeach
</div>

@if(isset($pagination) && array_key_exists('list', $pagination))
	@include('front/parts/pagination', [
		'classes' => ["post-listing__pagination"],
		'pagination' => $pagination,
	])
@endif
