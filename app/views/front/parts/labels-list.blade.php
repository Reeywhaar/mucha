<ul class="labels-list {{implode(@$classes ?? [], ' ')}}">
	@foreach($items as $item)
		<li class="labels-list__item"><a class="labels-list__link" href="{{$item->link}}">{{$item->name}}</a></li>
	@endforeach
</ul>
