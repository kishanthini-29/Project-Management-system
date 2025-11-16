<!-- header start -->
@include('admin.admin_header')
<!-- header end -->

<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg rounded-3 p-5" style="width: 420px; max-width: 95%;">
            <div class="text-center mb-4">
                {{-- <img src="{{ asset('img/login-logo.jpg') }}" alt="Logo" class="mb-3 rounded" style="width: 150px;"> --}}

                <h2 class="fw-bold">Forget Password</h2>
                <p class="text-muted"></p>
            </div>

            <!-- forgot password function- demo password sedn to email-->
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger text-center">{{ $errors->first() }}</div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success text-center">{{ session('status') }}</div>
                @endif

                <div class="mb-3">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Send Demo Password</button>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="small">Back to Login</a>
                </div>
            </form>

            <!-- forgot password function- demo password sedn to email-->
        </div>
    </div>



    <!-- script start -->
    @include('admin.admin_script')
    <!-- script end -->


</body>
