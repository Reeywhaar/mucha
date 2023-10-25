@extends('front/layout')

@section('title', "404 | ".Config::get("app.title"))

@section('content')
<div class="error">
  <h1 class="error__title">{{ $exception->getStatusCode() }}</h1>
  <p class="error__description">Nothing is lost, but nothing was found</p>
</div>
@stop