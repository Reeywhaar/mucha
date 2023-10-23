@if ($part['type'] === 'img')
@if(property_exists($part['custom'], 'anchor'))
<div class="image-part post-part post__part" id="{{$part['custom']->get('#anchor')}}">
  @else
  <div class="image-part post-part post__part">
    @endif
    <figure class="image-part__image-container">
      <img src="{{$part->getURL()}}" alt="{{$part['alt'] or ''}}" title="{{$part['alt'] or ''}}" class="image-part__image post__image">
      @if(property_exists($part, 'title') && !empty($part["title"]))
      <figcaption class="image-part__title">{{$part['title']}}</figcaption>
      @endif
    </figure>
  </div>
  @endif

  @if ($part['type'] === 'text')
  @if(property_exists($part, 'text'))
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
  @if(property_exists($part, 'src'))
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