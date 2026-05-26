<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
</head>
<body>
    <h1>Students</h1>

    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        <div>
            <label for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required>
            @if ($errors->first('name'))
                <div>{{ $errors->first('name') }}</div>
            @endif
        </div>
        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            @if ($errors->first('email'))
                <div>{{ $errors->first('email') }}</div>
            @endif
        </div>
        <div>
            <label for="age">Age</label>
            <input id="age" name="age" type="number" min="1" value="{{ old('age') }}" required>
            @if ($errors->first('age'))
                <div>{{ $errors->first('age') }}</div>
            @endif
        </div>
        <button type="submit">Save</button>
    </form>

    <h2>All Students</h2>
    <ul>
        @forelse ($students as $student)
            <li>{{ $student->name }} - {{ $student->email }} - {{ $student->age }}</li>
        @empty
            <li>No students found.</li>
        @endforelse
    </ul>
</body>
</html>
