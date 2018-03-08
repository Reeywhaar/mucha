@if ($part['type'] === 'img')
	@if(array_key_exists('anchor', $part['custom']))
	<div class="image-part post-part post__part" id="{{$part['custom']->get('#anchor')}}">
	@else
	<div class="image-part post-part post__part">
	@endif
		<figure class="image-part__image-container">
			<img src="{{$part->getURL()}}" alt="{{$part['alt'] or ''}}" title="{{$part['alt'] or ''}}" class="image-part__image post__image">
			@if(array_key_exists('title', $part) && !empty($part["title"]))
				<figcaption class="image-part__title">{{$part['title']}}</figcaption>
			@endif
		</figure>
	</div>
@endif

@if ($part['type'] === 'text')
	@if(array_key_exists('text', $part))
		<div class="text-part post-part post__part">
			<div class="text-part__content-container">
				<div class="text-part__content">
					{!!$part->formatted()!!}
				</div>
			</div>
		</div>
	@endif
@endif

@if ($part['type'] === 'embed')
	@if(array_key_exists('src', $part))
		<div class="embed-part post-part post__part">
			<div class="embed-part__content-container">
				<iframe src="{{$part['src']}}" frameborder="0" class="embed-part__frame"></iframe>
			</div>
		</div>
	@endif
@endif

@if ($part['type'] === 'separator')
	<div class="separator-part post-part post__part"></div>
@endif
