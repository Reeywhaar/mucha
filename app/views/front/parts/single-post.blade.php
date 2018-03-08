@php
	$siblings = [];
	if(method_exists($post, "next") && method_exists($post, "previous")){
		$siblings = collect([
			[
				"title" => "←",
				"item" => $post->next(),
			],
			[
				"title" => "→",
				"item" => $post->previous(),
			],
		])
		->filter(function($item){
			return $item["item"] !== null;
		})
		->map(function($item){
			return [
				"title" => $item["title"],
				"link" => $item["item"]->link,
			];
		});
	}
@endphp

@section('title', $post['title']. " | ". Config::get("app.title"))
@section('main-header-title')
	<h4>
		{{$post['title']}}
	</h4>
@stop

@section("bottom-scripts")
	@parent
	<script>
		(function(){
		{!!$post['script']!!}
		})();
	</script>
@stop

<div class="post content__post">
	@each('front/parts/post-part', $post['body'], 'part')
	@if(!empty($post->tags) && count($post->tags) > 0)
		<div class="post__tags">
			<span>Tags:</span>
			@include("front/parts/labels-list", [
				"classes" => ["post__tags-list"],
				"items" => $post->tags,
			])
		</div>
	@endif
	@if(!empty($post->categories) && count($post->categories) > 0)
		<div class="post__categories">
			<span>Categories:</span>
			@include("front/parts/labels-list", [
				"classes" => ["post__categories-list"],
				"items" => $post->categories,
			])
		</div>
	@endif
	@if(!empty($siblings))
	<div class="post-continuation post__post-continuation">
		@foreach($siblings as $item)
			<a href="{{$item["link"]}}" class="post-continuation__item">{{$item["title"]}}</a>
		@endforeach
	</div>
	@endif
</div>
