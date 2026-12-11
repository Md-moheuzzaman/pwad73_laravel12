<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Entry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css" />
</head>
<body>
    <h2>Student Registration</h2>

    <form action="{{url('/students/create')}}" method ="POST">
        @csrf 
        <label for="">name</label>
        <input type="text" name="name" id="">
        <br><br>
        <label for="">Email</label>
        <input type="email" name="email" id="">
        <br><br>
        <label for="">Phone</label>
        <input type="text" name="phone" id="">
        <br><br>
        <button type="submit">SUBMIT</button>

    </form>
    @include("notifications")
</body>
</html>