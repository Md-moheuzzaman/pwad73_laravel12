<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Student</title>
    <link rel="stylesheet" href="{{ asset('css/student-create.css') }}">
</head>

<body>
    <main class="page">
        <section class="form-card" aria-labelledby="student-form-title">
            <header class="form-header">
                <p class="eyebrow">Student directory</p>
                <h1 id="student-form-title">Student Edit</h1>
                <p class="description">Enter the details below to edit a student.</p>
            </header>

            <form class="student-form" action="{{ url('students/update', $data['id']) }}" method="post">
                @csrf
                <div class="form-field">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" placeholder="Enter student name" value="{{$data['name']}}">
                </div>

                <div class="form-field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" placeholder="name@example.com" value="{{$data['email']}}">
                </div>

                <fieldset class="form-field gender-field">
                    <legend>Gender</legend>
                    <label class="radio-option">
                        <input type="radio" name="gender" value="male" {{ $data->gender == 'male' ? 'checked' : '' }}>
                        <span>Male</span>
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="gender" value="female"
                            {{ $data->gender == 'female' ? 'checked' : '' }}>
                        <span>Female</span>
                    </label>
                </fieldset>

                <button class="submit-button" type="submit">Update Student</button>
            </form>
        </section>
    </main>
</body>

</html>