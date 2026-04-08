<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<div class="container">
    <h1>Add Student</h1>
    <hr>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="number" name="age" placeholder="Enter Age" required>
        <input type="text" name="program" placeholder="Enter Program (e.g. BSIT)" required>

        <button type="submit">Save</button>
    </form>

    <br>
    <a href="{{ route('students.index') }}">Back</a>
</div>