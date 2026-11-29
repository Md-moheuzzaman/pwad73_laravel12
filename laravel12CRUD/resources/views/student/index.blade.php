<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
</head>
<body>
    <a href="{{route('studentnew')}}">New Student</a>
    <!-- {{$Students}} -->
    <h1>Student List</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Gender</th>
        </tr>
        @foreach($Students as $Student)
        <tr>
            <td>{{$Student->id}}</td>
            <td>{{$Student->name}}</td>
            <td>{{$Student->email}}</td>
            <td>{{$Student->gender}}</td>
        </tr>
        @endforeach
    </table>


</body>
</html>