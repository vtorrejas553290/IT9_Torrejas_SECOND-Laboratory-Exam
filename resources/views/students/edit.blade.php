<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<div class="container">
    <h1>Edit Student</h1>
    <hr>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $student->name }}" required>
    <input type="email" name="email" value="{{ $student->email }}" required>
    <input type="number" name="age" value="{{ $student->age }}" required>
    <input type="text" name="program" value="{{ $student->program }}" required>

    <button type="submit">Update</button>
    </form>

    <br>
    <a href="{{ route('students.index') }}">Back</a>
</div>