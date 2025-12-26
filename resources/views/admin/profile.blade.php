@extends("layout.admin")
@section("content")

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="h3 py-4">
                Profile
            </div>

            <hr class="mb-4">

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <!-- Profile Picture -->
                    <div class="text-center mb-4">
                        <img src="{{ auth()->user()->profile_picture_url ?? 'https://via.placeholder.com/150' }}"
                             alt="{{ auth()->user()->name }}"
                             class="rounded-circle border border-3 border-primary shadow"
                             style="width: 150px; height: 150px; object-fit: cover;">
                        <form action="{{ route('admin.profile.update-picture') }}" method="POST" enctype="multipart/form-data" class="mt-3">
                            @csrf
                            <input type="file" name="profile_picture" class="form-control mb-2" required>
                            <button type="submit" class="btn btn-primary btn-sm">Change Picture</button>
                        </form>
                    </div>

                    <!-- Update Info Form -->
                    <form action="{{ route('admin.profile.update-info') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ auth()->user()->email }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Info</button>
                    </form>

                    <hr class="my-4">

                    <!-- Change Password Form -->
                    <form action="{{ route('admin.profile.change-password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="old_password" class="form-label">Old Password</label>
                            <input type="password" id="old_password" name="old_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" id="new_password" name="new_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
