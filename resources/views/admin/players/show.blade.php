@extends("layout.admin")
@section("content")

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="h3 py-4 ">
             Player Profile
            </div>

            <hr class="mb-4">

            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <!-- Profile Picture -->
                    <div class="mb-4">
                        <img id="profilePreview" src="{{ asset('storage/'.$player->photo_url) ?? 'https://campussafetyconference.com/wp-content/uploads/2020/08/iStock-476085198.jpg' }}"
                             alt="{{ $player->name }}"
                             class="rounded-circle border border-3 border-primary shadow"
                             style="width: 150px; height: 150px; object-fit: cover;">
                    </div>

                    <!-- Edit Form -->
                    <div class="mt-5">
                        <h5 class="text-secondary mb-3">Player Details</h5>
                        <form action="{{ route('admin.players.update', $player->id) }}" method="POST" class="text-start" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3 d-none">
                                <label for="photo_url" class="form-label">Photo URL (or upload below)</label>
                                <input type="text" id="photo_url" name="photo_url" class="form-control" value="{{ $player->photo_url }}" oninput="updateProfilePreview(this.value)">
                            </div>
                            <div class="mb-3">
                                <label for="photo_file" class="form-label">Upload Photo</label>
                                <input type="file" id="photo_file" name="photo_file" class="form-control" accept="image/*" onchange="previewPhotoFile(event)">
                            </div>
                            <script>
                                function updateProfilePreview(url) {
                                    document.getElementById('profilePreview').src = url || 'https://campussafetyconference.com/wp-content/uploads/2020/08/iStock-476085198.jpg';
                                }
                                function previewPhotoFile(event) {
                                    const [file] = event.target.files;
                                    if (file) {
                                        document.getElementById('profilePreview').src = URL.createObjectURL(file);
                                    }
                                }
                            </script>
                            <div class="row mb-3">
                                <div class="col-md-4 mb-3">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" id="first_name" name="first_name" class="form-control" value="{{ $player->first_name }}" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="middle_name" class="form-label">Middle Name</label>
                                    <input type="text" id="middle_name" name="middle_name" class="form-control" value="{{ $player->middle_name }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" id="last_name" name="last_name" class="form-control" value="{{ $player->last_name }}" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="team_id" class="form-label">Team</label>
                                    <select id="team_id" name="team_id" class="form-control" required>
                                        @foreach($teams as $team)
                                            <option value="{{ $team->id }}" {{ $player->team_id == $team->id ? 'selected' : '' }}>
                                                {{ $team->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="age" class="form-label">Age</label>
                                    <input type="number" id="age" name="age" class="form-control" value="{{ $player->age }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="position" class="form-label">Position</label>
                                    <input type="text" id="position" name="position" class="form-control" value="{{ $player->position }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="height" class="form-label">Height (cm)</label>
                                    <input type="number" id="height" name="height" class="form-control" value="{{ $player->height }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="weight" class="form-label">Weight (kg)</label>
                                    <input type="number" id="weight" name="weight" class="form-control" value="{{ $player->weight }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="preferred_foot" class="form-label">Preferred Foot</label>
                                    <select id="preferred_foot" name="preferred_foot" class="form-control">
                                        <option value="" {{ $player->preferred_foot == null ? 'selected' : '' }}>Select</option>
                                        <option value="Right" {{ $player->preferred_foot == 'Right' ? 'selected' : '' }}>Right</option>
                                        <option value="Left" {{ $player->preferred_foot == 'Left' ? 'selected' : '' }}>Left</option>
                                        <option value="Both" {{ $player->preferred_foot == 'Both' ? 'selected' : '' }}>Both</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="country" class="form-label">Country</label>
                                    <input type="text" id="country" name="country" class="form-control" value="{{ $player->country }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="dob" class="form-label">Date of Birth</label>
                                    <input type="date" id="dob" name="dob" class="form-control" value="{{ $player->dob }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="number" class="form-label">Squad Number</label>
                                    <input type="number" id="number" name="number" class="form-control" value="{{ $player->number }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="joined_at" class="form-label">Joined Team</label>
                                    <input type="date" id="joined_at" name="joined_at" class="form-control" value="{{ $player->joined_at }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="contract_until" class="form-label">Contract Until</label>
                                    <input type="date" id="contract_until" name="contract_until" class="form-control" value="{{ $player->contract_until }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="appearances" class="form-label">Appearances</label>
                                    <input type="number" id="appearances" name="appearances" class="form-control" value="{{ $player->appearances }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="goals" class="form-label">Goals</label>
                                    <input type="number" id="goals" name="goals" class="form-control" value="{{ $player->goals }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="assists" class="form-label">Assists</label>
                                    <input type="number" id="assists" name="assists" class="form-control" value="{{ $player->assists }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="yellow_cards" class="form-label">Yellow Cards</label>
                                    <input type="number" id="yellow_cards" name="yellow_cards" class="form-control" value="{{ $player->yellow_cards }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="red_cards" class="form-label">Red Cards</label>
                                    <input type="number" id="red_cards" name="red_cards" class="form-control" value="{{ $player->red_cards }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="clean_sheets" class="form-label">Clean Sheets</label>
                                    <input type="number" id="clean_sheets" name="clean_sheets" class="form-control" value="{{ $player->clean_sheets }}">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="joined_on" class="form-label">Joined On</label>
                                <input type="text" id="joined_on" class="form-control" value="{{ $player->created_at->format('F d, Y') }}" disabled>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                        </form>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-5">
                        <form action="{{ route('admin.players.destroy', $player->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
