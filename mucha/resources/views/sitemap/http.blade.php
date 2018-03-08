@extends('front.layout')
@section('content')
	@foreach($links as $link)
		<a href="{{$link}}">{{$link}}</a><br/>
	@endforeach
@stop
