@extends('layouts.app')

@section('title', 'Add Intern')

@section('content')
    <h1>Add Intern</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route ('interns.store') }}" method="POST" >
        @csrf

        <div>
            <label>Name:</label><br>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>
        <div>
            <label>School:</label><br>
            <input type="school" name="school" value="{{ old('school') }}">
        </div>

        <button type="submit">Save</button>
</form>
@endsection