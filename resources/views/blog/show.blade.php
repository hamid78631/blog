@extends('base')

@section('Title' , $post->Title)

@section('content')
    <article>
        <h2> {{$post->Title}} </h2>
        <p>
        {{$post->content}}
        </p>
    </article>

@endsection