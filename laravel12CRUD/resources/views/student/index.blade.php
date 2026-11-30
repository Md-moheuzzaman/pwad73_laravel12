<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>
    <main class="page">
        <section class="student-card" aria-labelledby="student-list-title">
            <header class="card-header">
                <div>
                    <p class="eyebrow">Directory</p>
                    <h1 id="student-list-title">Student List</h1>
                </div>
                <a class="button" href="{{ route('studentnew') }}">New Student</a>
            </header>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Gender</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($Students as $Student)
                        <tr>
                            <td>{{$Student->id}}</td>
                            <td>{{$Student->name}}</td>
                            <td>{{$Student->email}}</td>
                            <td>{{$Student->gender}}</td>
                            <td>
                               <a href="{{route('students.edit',$Student->id )}}">Edit</a> 
                             | 
                                
                            <form method="post" action="{{route('students.delete', $Student->id)}}">
                                @csrf
                                <button type="submit">Delete</button>
                            
                        </form>
                        </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>