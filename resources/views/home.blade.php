<x-layout>
    <style>
        body {
            background: linear-gradient(180deg, #f9f9ff, #f5f7fa);
            font-family: 'Poppins', sans-serif;
        }

        h2 {
            background: linear-gradient(45deg, #6a11cb, #2575fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        /* Wrapper */
        .clubs-wrapper {
            max-width: 1150px;
            margin: 0 auto;
            padding: 3rem 1rem 4rem;
        }

        /* Card */
        .club-card {
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid #eaeaea;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            transition: all 0.35s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .club-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
        }

        .club-card img {
            height: 180px;
            object-fit: cover;
            width: 100%;
        }

        .club-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-grow: 1;
        }

        .club-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 0.4rem;
            transition: color 0.3s;
        }

        .club-title:hover {
            color: #2575fc;
        }

        .club-desc {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            min-height: 42px;
        }

        .member-count {
            display: inline-block;
            background: linear-gradient(45deg, #e9e3ff, #e1edff);
            color: #5a2ecf;
            font-weight: 600;
            font-size: 0.78rem;
            border-radius: 8px;
            padding: 2px 8px;
            margin-left: 6px;
        }

        /* Buttons */
        .btn-action {
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.2px;
            padding: 7px 20px;
            transition: all 0.3s ease;
        }

        .btn-join {
            background: linear-gradient(45deg, #6a11cb, #2575fc);
            color: #fff;
            border: none;
        }

        .btn-join:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(37, 117, 252, 0.25);
        }

        .btn-leave {
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            color: #fff;
            border: none;
        }

        .btn-leave:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(255, 65, 108, 0.3);
        }

        .view-btn {
            background: #fff;
            border: 2px solid #6a11cb;
            color: #6a11cb;
        }

        .view-btn:hover {
            background: linear-gradient(45deg, #6a11cb, #2575fc);
            color: #fff;
            border: none;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .club-card img {
                height: 160px;
            }
        }

        @media (max-width: 576px) {
            .clubs-wrapper {
                padding: 2rem 1rem;
            }

            .btn-action {
                width: 100%;
            }
        }
    </style>

    <div class="clubs-wrapper">
        <h2 class="text-center mb-5">🌟 Discover Student Clubs</h2>

        <div class="row g-4">
            @foreach ($clubs as $club)
                <div class="col-md-4 col-sm-6">
                    <div class="club-card">
                        <img src="{{ asset($club->img) }}" alt="{{ $club->name }}">

                        <div class="club-body text-center">
                            <div>
                                <h5 class="club-title">{{ $club->name }}
                                    <span class="member-count">{{ $club->members->count() }} members</span>
                                </h5>
                                <p class="club-desc">{{ Str::limit($club->description, 80) }}</p>
                            </div>

                            <div class="d-flex justify-content-center gap-2 mt-3">
                                @auth
                                    @php
                                        $isOwner = Auth::id() === $club->user_id;
                                        $joined = $club->members->contains(Auth::id());
                                    @endphp

                                    @if (!$isOwner)
                                        @if ($joined)
                                            <form action="{{ route('clubs.leave', $club->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn-action btn-leave">Leave</button>
                                            </form>
                                        @else
                                            <form action="{{ route('clubs.join', $club->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn-action btn-join">Join</button>
                                            </form>
                                        @endif
                                    @endif
                                @endauth

                                <a href="{{ route('clubs.show', $club->id) }}" class="btn-action view-btn">View Club</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            @if ($clubs->isEmpty())
                <div class="text-center text-muted mt-5">
                    <p>No clubs available. Create one to start!</p>
                </div>
            @endif
        </div>
    </div>
</x-layout>
