<!DOCTYPE html>
<html>
<head>
    <title>Account Confirmation</title>
</head>
<body>
<h1>Hello, {{ $name }}</h1>
<p>Your account has been successfully created.</p>
<p>Your account credentials are following: </p>
<p>Email: {{ $email }}</p>
<p>Password: {{ $password }}</p>
<p>You can log in using the following link:</p>
<a href="{{ $loginLink }}">Login</a>
</body>
</html>
