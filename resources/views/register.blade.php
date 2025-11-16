@include('admin.admin_header')

<body class="bg-light">
    <div class="wrapper">

        @include('admin.admin_sidebar')

        <div class="main">
            @include('admin.admin_navbar')

            <div class="container d-flex justify-content-center align-items-center vh-100">
                <div class="card shadow p-4" style="width: 400px;">


                    <!-- Register Form start-->
                    <form class="auth-form" id="registerForm" method="POST" action="{{ route('register.post') }}">

                        @csrf

                        <h2 class="text-center mb-4">Register</h2>

                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                        </div>


                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>

                        <div class="mb-3">
                            <select name="role" class="form-control" required>
                                <option value="" disabled selected>Select Role</option>
                                <option value="admin">Admin</option>
                                <option value="member">Member</option>
                                <option value="viewer">Viewer</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>

                        <div class="mb-3">
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Confirm Password" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Create Account</button>

                    </form>
                    <!-- Register Form end-->

                </div>
            </div>

        </div>
    </div>

    <!-- Scripts -->
    @include('admin.admin_script')
</body>
