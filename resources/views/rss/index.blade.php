<?php
	if(!function_exists('dateToRssFormat')){
		function dateToRssFormat($date){
			$time = strtotime($date);
			return date('r', $time);
		};
	};
?>
<?php echo '<?xml version="1.0" encoding="UTF-8" ?>' ?>
<rss version="2.0" xmlns:content="http://purl.org/rss/1.0/modules/content/" xmlns:wfw="http://wellformedweb.org/CommentAPI/" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:sy="http://purl.org/rss/1.0/modules/syndication/" xmlns:media="http://search.yahoo.com/mrss/">

<channel>
	<title>@yield('title', Config::get("app.title"))</title>
	<link>{{url('/')}}</link>
	<description>@yield('description', Config::get("app.description"))</description>
	<generator>Reeywhaar Web Machine</generator>
	<language>en-us</language>
	<atom:link href="@yield('link', url('/rss'))" rel="self" type="application/rss+xml" />
	@foreach($posts as $post)
		<item>
			<title>{{$post['title']}}</title>
			<author>reeywhaar@gmail.com</author>
			<category>{{$post->category?->name ?? ""}}</category>
			<link>{{$post['link']}}</link>
			<guid isPermalink='true'>{{$post['link']}}</guid>
			<pubDate>{{dateToRssFormat($post['created_at'])}}</pubDate>
			<description>
				<![CDATA[
					@foreach($post['body'] as $part)
						@if($part['type'] === 'img')
							<h4>{{$part['title']}}</h4>
							<img src="{{$part->getURL()}}" alt="{{$part['alt'] or ''}}"/>
							@foreach($part['custom'] as $meta)
								@if(substr($meta['key'], 0, 1) !== "#")
									<p>{{$meta['key']}}: {{$meta['value']}}</p>
								@endif
							@endforeach
							<br/>
							<br/>
							<br/>
						@endif
						@if($part['type'] === 'text')
							<div>{!!$part->formatted()!!}</div>
							<br/>
							<br/>
							<br/>
						@endif
						@if($part['type'] === 'video')
							<a href="{{$part['src']}}">{{$part['src']}}</a>
							<iframe src="{{$part['src']}}" frameborder="0"></iframe>
							<br/>
							<br/>
							<br/>
						@endif
						@if($part['type'] === 'separator')
							<br/>
							<br/>
							<br/>
						@endif
					@endforeach
				]]>
			</description>
		</item>
	@endforeach
</channel>
</rss>
