<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register | CampusClubs</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}" />


</head>

<body>
    <div class="register-card">
        <h4>Create Your Account</h4>

        <form action="{{ route('register.action') }}" method="POST">
            @csrf

            <div class="mb-3">
                <input type="text" class="form-control" name="name" placeholder="Full Name" required>
            </div>

            <div class="mb-3">
                <input type="email" class="form-control" name="email" placeholder="Email" required>
            </div>

            <div class="mb-3">
                <input type="password" class="form-control" name="password" placeholder="Password" required>
            </div>

            <button class="btn btn-primary w-100" type="submit">Register</button>
        </form>

        <div class="login-link">
            <p>Already have an account?
                <a href="{{ route('login.page') }}">Login</a>
            </p>
        </div>
    </div>
</body>

</html>
