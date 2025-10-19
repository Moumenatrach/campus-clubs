<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $club->name }} | CampusClubs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/clubs-show.css') }}" />
</head>

<body>
    <main>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}">CampusClubs</a>
                <div class="d-flex">
                    @if (Auth::check() && Auth::id() === $club->user_id)
                        <a href="{{ route('announcements.page', $club->id) }}" class="btn btn-light btn-sm me-2">
                            ➕ Add Announcement
                        </a>
                    @endif
                    <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm">Logout</a>
                </div>
            </div>
        </nav>

        <!-- Club Header -->
        <div class="club-header" style="background-image: url('{{ asset($club->img) }}');">
            <div class="club-overlay"></div>
            <div class="club-title">{{ $club->name }}</div>

            <div class="action-buttons">
                @if (Auth::check() && Auth::id() === $club->user_id)
                    <a href="{{ route('clubs.editClub', $club->id) }}" class="btn-edit">✏️ Edit</a>
                    <form action="{{ route('clubs.deleteClub', $club->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this club?')" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">🗑️ Delete</button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-pills justify-content-center my-4" id="clubTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="info-tab" data-bs-toggle="pill" data-bs-target="#info"
                    type="button" role="tab">Info</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="announcements-tab" data-bs-toggle="pill" data-bs-target="#announcements"
                    type="button" role="tab">Announcements</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="members-tab" data-bs-toggle="pill" data-bs-target="#members" type="button"
                    role="tab">Members</button>
            </li>
        </ul>

        <!-- Tabs Content -->
        <div class="tab-content" id="clubTabsContent">
            <!-- Info -->
            <div class="tab-pane fade show active" id="info" role="tabpanel">
                <div class="card p-4 shadow-sm border-0 rounded-4 mx-3 mb-4">
                    <h4 class="fw-bold mb-3 text-primary">About the Club</h4>
                    <p class="text-muted">{{ $club->description }}</p>
                </div>
            </div>

            <!-- Announcements -->
            <div class="tab-pane fade" id="announcements" role="tabpanel">
                <div class="row g-3 mx-2">
                    @forelse ($club->announcements as $announcement)
                        <div class="col-md-6">
                            <div class="card announcement-card p-3 shadow-sm border-0 rounded-4">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="fw-bold mb-1">🗞️ {{ $announcement->title }}</h5>
                                        <small class="text-muted">
                                            Posted on {{ $announcement->created_at->format('M d, Y') }}
                                        </small>
                                    </div>

                                    @if (Auth::check() && Auth::id() === $club->user_id)
                                        <form action="{{ route('announcements.destroy', $announcement->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this announcement?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger ms-2">🗑️</button>
                                        </form>
                                    @endif
                                </div>

                                <p class="mt-2 mb-0 text-secondary">{{ $announcement->body }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            📭 No announcements yet. Be the first to add one!
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Members -->
            <div class="tab-pane fade" id="members" role="tabpanel">
                <div class="card p-4 shadow-sm border-0 rounded-4 mx-3 mb-4">
                    <h5 class="fw-bold text-primary mb-3">
                        Club Members
                        <span class="badge text-light" style="background: linear-gradient(45deg, #6a11cb, #2575fc);">
                            {{ $club->members->count() }}
                        </span>
                    </h5>

                    @if ($club->members->isEmpty())
                        <div class="text-center py-4 text-muted">
                            🙋 No members have joined this club yet.
                        </div>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach ($club->members as $member)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        👤 <strong>{{ $member->name }}</strong>
                                        <small class="text-muted d-block">{{ $member->email }}</small>
                                    </div>
                                    @if (Auth::check() && Auth::id() === $club->user_id)
                                        <form action="{{ route('clubs.leave', $club->id) }}" method="POST"
                                            onsubmit="return confirm('Remove this member from the club?')">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $member->id }}">
                                            <button class="btn btn-sm btn-outline-danger">Remove</button>
                                        </form>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <footer>
        © {{ date('Y') }} CampusClubs — All rights reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
