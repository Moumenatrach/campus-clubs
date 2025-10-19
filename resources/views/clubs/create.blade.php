<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ isset($club) ? 'Edit Club' : 'Create Club' }} | CampusClubs</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- External CSS -->
    <link rel="stylesheet" href="{{ asset('css/clubs-form.css') }}">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">CampusClubs</a>
            <div class="d-flex">
                <a href="{{ route('home') }}" class="btn btn-light btn-sm me-2">Back</a>
                <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Form -->
    <div class="container">
        <div class="form-container">
            <h3>{{ isset($club) ? '✏️ Edit Club' : '🏫 Create Club' }}</h3>

            <form action="{{ isset($club) ? route('clubs.updateClub', $club->id) : route('clubs.createAction') }}"
                method="POST" enctype="multipart/form-data">

                @csrf
                @if (isset($club))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label">Club Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter club name"
                        value="{{ old('name', $club->name ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Describe your club" required>{{ old('description', $club->description ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Club Logo / Image</label>
                    <input type="file" class="form-control" accept="image/*" id="imageInput" name="img">
                </div>

                <div class="image-preview mb-3" id="previewBox">
                    @if (isset($club) && $club->img)
                        <img src="{{ asset($club->img) }}" alt="Club Image">
                    @else
                        <span class="text-muted">No image selected</span>
                    @endif
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-5">
                        {{ isset($club) ? 'Update Club' : 'Save Club' }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        © {{ date('Y') }} CampusClubs — All rights reserved.
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Image preview
        const input = document.getElementById("imageInput");
        const previewBox = document.getElementById("previewBox");

        input.addEventListener("change", () => {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewBox.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            } else {
                previewBox.innerHTML = `<span class="text-muted">No image selected</span>`;
            }
        });
    </script>
</body>

</html>
