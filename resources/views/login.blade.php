<!-- header start -->
@include('admin.admin_header')
<!-- header end -->

<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg rounded-3 p-5" style="width: 420px; max-width: 95%;">
            <div class="text-center mb-4">
                {{-- <img src="{{ asset('img/login-logo.jpg') }}" alt="Logo" class="mb-3 rounded" style="width: 150px;"> --}}

                <h2 class="fw-bold">Project Management System</h2>
                <p class="text-muted">Sign in to your account</p>
            </div>


            <!--login form start-->
            <form class="auth-form" id="loginForm" method="POST" action="{{ route('login.post') }}">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger text-center">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control form-control-lg"
                        placeholder="Enter your email" required>
                </div>


                <div class="mb-3 position-relative">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control form-control-lg"
                        placeholder="Enter your password" required>

                    <span id="togglePassword"
                        style="position: absolute; top: 75%; right: 15px; transform: translateY(-50%); cursor: pointer;">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember" class="form-label">Remember Me</label>
                    </div>
                  <a href="{{ route('password.request') }}" class="small">Forgot Password?</a>


                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">Login</button>

                {{-- <div class="text-center">
                    <span class="text-muted">New here?</span>
                    <a href="javascript:void(0)" onclick="showForm('registerForm')">Create an account</a>
                </div> --}}
            </form>
            <!--login form End-->



        </div>
    </div>



    <!-- script start -->
    @include('admin.admin_script')
    <!-- script end -->


</body>
