

    @extends("layout.admin",[
        'hideLayout' => true,
        'pageTitle' => 'Admin Login',
    ]),

    @section('content')
    <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
        <div class="login-wrapper shadow-sm p-4 rounded bg-white" style="max-width: 400px; width: 100%;">
            <!-- Logo -->
            <img src="{{ asset('logo.png') }}" alt="Logo" class="logo d-block mx-auto mb-4" style="width: 100px;">

            <h4 class="text-center mb-4">Admin Login</h4>
            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>

@endsection
