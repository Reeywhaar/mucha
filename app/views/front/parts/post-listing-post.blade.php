<article class="post {{implode(@$classes ?? ['main-footer'], ' ')}}" data-href='{{$post->link}}'>
	<h2 class="post__title">
		<a class="post__link" href="{{$post->link}}">
			<span>{{$post['title']}}</span>
			@if($post['status'] !== 'published')
				<span>({{$post->status}})</span>
			@endif
		</a>
	</h2>
	@foreach($post->body as $part)
		@include('front/parts/post-part', ['part' => $part])
	@endforeach
  <div class="post__labelling">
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
  </div>
</article>
