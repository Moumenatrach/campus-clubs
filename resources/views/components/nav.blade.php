<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">CampusClubs</a>
        <div class="d-flex">

            @guest
                <a href="{{ route('login.page') }}" class="btn btn-light btn-sm me-2">Login</a>
                <a href="{{ route('register.page') }}" class="btn btn-outline-light btn-sm">Register</a>
            @endguest
            @auth
                <a href="{{ route('clubs.createPage') }}" class="btn btn-light btn-sm">create Club</a>
                <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm" style="margin-left:10px">logout</a>
            @endauth
        </div>
    </div>
</nav>
