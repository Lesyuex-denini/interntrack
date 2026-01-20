@extends('layouts.app')

@section('title', $title)

@section('content')
    <h1>]{{$title}}</h1>
    <p>{{$description}}</p>

    <a href="{{route('home')}}"> Back to HOME </a>
@endsection