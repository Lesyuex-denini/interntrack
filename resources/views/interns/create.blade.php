@extends('layouts.app')

@section('title', 'Add Intern')

@section('content')
    <h1>Add Intern</h1>

    <form action="{{ route ('interns.store') }}" method="POST" >
        @csrf

        <div>
            <label>Name:</label><br>
            <input type="text" name="name">
        </div>
        <div>
            <label>Email:</label><br>
            <input type="email" name="email">
        </div>
        <div>
            <label>School:</label><br>
            <input type="school" name="school">
        </div>

        <button type="submit">Save</button>
</form>
@endsection