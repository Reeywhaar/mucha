<div class="pagination {{implode(@$classes ?? [], ' ')}}">
	<ul class="pagination__list">
		@foreach($pagination['list'] as $page)
			@if($page['current'])
				<li class='pagination__item pagination__item-current'>
					{{$page['name']}}
				</li>
			@else
				<li class='pagination__item'>
					<a class='pagination__link' href="{{$page['link']}}">{{$page['name']}}</a>
				</li>
			@endif
		@endforeach
	</ul>
</div>
