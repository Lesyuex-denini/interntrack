@extends('layouts.app')

@section('title', 'Intern List')

@section('content')
    <h1>Interns</h1>
    
    <a href="{{ route('interns.create') }}">Add Intern</a>

    <ul>
        @foreach ($interns as $intern)
        <li>
            {{ $intern->name}}-{{$intern->email}}({{$intern->school}})
        </li>
        @endforeach
    </ul>
@endsection