@extends('layouts.app')
@section('title', 'Edit Intern')

@section('content')
    <h1>Edit Intern</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('interns.update', $intern) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Name:</label><br>
            <input type="text" name="name" value="{{ old('name', $intern->name) }}">
        </div>
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email', $intern->email) }}">
        </div>
        <div>
            <label>School:</label><br>
            <input type="school" name="school" value="{{ old('school', $intern->school) }}">
        </div>

        <br>

        <button type="submit">Update</button>
    </form>
@endsection