@csrf

@include('admin.admin_header')

<div class="wrapper">

    @include('admin.admin_sidebar')

    <div class="main">

        @include('admin.admin_navbar')

        <main class="content">
            <div class="container-fluid p-0">
                <div class="mb-3">
                    <h1 class="h3 d-inline align-middle">Profile</h1>
                </div>
                <div class="row">
                    <!-- Left Column: Profile Details -->
                    <div class="col-md-4 col-xl-3">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Profile Details</h5>
                            </div>
                            <div class="card-body text-center">
                                <img src="{{ Auth::user()->avatar ?? 'img/user.jpg' }}" alt="{{ Auth::user()->name }}"
                                    class="img-fluid rounded-circle mb-2" width="128" height="128" />
                                <h5 class="card-title mb-0">{{ Auth::user()->name }}</h5>
                                <div class="text-muted mb-2">{{ Auth::user()->role ?? 'User' }}</div>
                                <div class="text-muted mb-2">{{ Auth::user()->email ?? 'User' }}</div>
                                {{-- <div>
                                    <a class="btn btn-primary btn-sm" href="#">Follow</a>
                                    <a class="btn btn-primary btn-sm" href="#"><span
                                            data-feather="message-square"></span> Message</a>
                                </div> --}}
                            </div>
                            <hr class="my-0" />

                            <hr class="my-0" />
                            <div class="card-body">
                                <h5 class="h6 card-title">About</h5>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-1"><span data-feather="home" class="feather-sm me-1"></span> Lives
                                        in <a href="#">{{ Auth::user()->city ?? 'N/A' }}</a></li>
                                    <li class="mb-1"><span data-feather="briefcase" class="feather-sm me-1"></span>
                                        Works at <a href="#">{{ Auth::user()->company ?? 'N/A' }}</a></li>
                                    <li class="mb-1"><span data-feather="map-pin" class="feather-sm me-1"></span> From
                                        <a href="#">{{ Auth::user()->country ?? 'N/A' }}</a>
                                    </li>
                                </ul>
                            </div>
                            <hr class="my-0" />
                            <div class="card-body">
                                <h5 class="h6 card-title">Elsewhere</h5>
                                <ul class="list-unstyled mb-0">
                                    @if (Auth::user()->website)
                                        <li class="mb-1"><a
                                                href="{{ Auth::user()->website }}">{{ Auth::user()->website }}</a></li>
                                    @endif
                                    @if (Auth::user()->twitter)
                                        <li class="mb-1"><a href="{{ Auth::user()->twitter }}">Twitter</a></li>
                                    @endif
                                    @if (Auth::user()->facebook)
                                        <li class="mb-1"><a href="{{ Auth::user()->facebook }}">Facebook</a></li>
                                    @endif
                                    @if (Auth::user()->instagram)
                                        <li class="mb-1"><a href="{{ Auth::user()->instagram }}">Instagram</a></li>
                                    @endif
                                    @if (Auth::user()->linkedin)
                                        <li class="mb-1"><a href="{{ Auth::user()->linkedin }}">LinkedIn</a></li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Reset Password -->
                    <div class="col-md-8 col-xl-9">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Reset Password</h5>
                            </div>
                            <div class="card-body">
                                @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif
                                <form action="{{ route('user.password.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label class="form-label">Current Password</label>
                                        <input type="password"
                                            class="form-control @error('current_password') is-invalid @enderror"
                                            name="current_password" required>
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">New Password</label>
                                        <input type="password"
                                            class="form-control @error('new_password') is-invalid @enderror"
                                            name="new_password" required>
                                        @error('new_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Confirm New Password</label>
                                        <input type="password" class="form-control" name="new_password_confirmation"
                                            required>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Update Password</button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </main>

        @include('admin.admin_footer')
    </div>
</div>

@include('admin.admin_script')
