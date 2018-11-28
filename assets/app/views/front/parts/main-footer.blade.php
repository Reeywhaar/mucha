<footer class="main-footer {{implode(@$classes ?? [], ' ')}}">
	<form class="search-form main-footer__search" method="get" action="/search">
		<input class="search-form__input" type="search" name="q" value="">
		<input class="search-form__submit-button" type="submit" value="Search">
	</form>
	<div class="credits main-footer__credits">
		<span>{{date('Y')}}. Mucha</span>
	</div>
</footer>
