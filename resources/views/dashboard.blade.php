<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | EasyCanteen</title>
</head>
<body>

    <h1>Welcome to EasyCanteen, {{ auth()->user()->name }}!</h1>

    <p>Your student account is ready.</p>

    <form action="{{ url('/logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>