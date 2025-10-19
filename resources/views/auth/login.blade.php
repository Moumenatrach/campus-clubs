<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | CampusClubs</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}" />
</head>

<body>
    <div class="login-card">
        <h4>Login to CampusClubs</h4>

        <form action="{{ route('login.action') }}" method="POST">
            @csrf

            <div class="mb-3">
                <input type="email" class="form-control" name="email" placeholder="Email" required>
            </div>

            <div class="mb-3">
                <input type="password" class="form-control" name="password" placeholder="Password" required>
            </div>

            <button class="btn btn-primary w-100" type="submit">Login</button>
        </form>

        <div class="register-link">
            <p>Don't have an account?
                <a href="{{ route('register.page') }}">Register</a>
            </p>
        </div>
    </div>
</body>

</html>
