@extends('layout.admin')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="h3 py-4">Register Player</div>
            <hr class="mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ route('admin.players.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" id="first_name" name="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="middle_name" class="form-label">Middle Name</label>
                                <input type="text" id="middle_name" name="middle_name" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" id="last_name" name="last_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="team_id" class="form-label">Team</label>
                                <select id="team_id" name="team_id" class="form-control" required>
                                    @foreach($teams as $team)
                                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label for="position" class="form-label">Position</label>
                                <input type="text" id="position" name="position" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="age" class="form-label">Age</label>
                                <input type="number" id="age" name="age" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="number" class="form-label">Jersey Number</label>
                                <input type="number" id="number" name="number" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label for="photo_file" class="form-label">Profile Photo</label>
                                <input type="file" id="photo_file" name="photo_file" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="photo_url" class="form-label">Photo URL (optional)</label>
                                <input type="text" id="photo_url" name="photo_url" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label for="height" class="form-label">Height (cm)</label>
                                <input type="number" id="height" name="height" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="weight" class="form-label">Weight (kg)</label>
                                <input type="number" id="weight" name="weight" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="preferred_foot" class="form-label">Preferred Foot</label>
                                <select id="preferred_foot" name="preferred_foot" class="form-control">
                                    <option value="">Select</option>
                                    <option value="Right">Right</option>
                                    <option value="Left">Left</option>
                                    <option value="Both">Both</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label for="dob" class="form-label">Date of Birth</label>
                                <input type="date" id="dob" name="dob" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" id="country" name="country" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label for="joined_at" class="form-label">Joined On</label>
                                <input type="date" id="joined_at" name="joined_at" class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="contract_until" class="form-label">Contract Until</label>
                                <input type="date" id="contract_until" name="contract_until" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-2 mb-3">
                                <label for="appearances" class="form-label">Appearances</label>
                                <input type="number" id="appearances" name="appearances" class="form-control">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="goals" class="form-label">Goals</label>
                                <input type="number" id="goals" name="goals" class="form-control">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="assists" class="form-label">Assists</label>
                                <input type="number" id="assists" name="assists" class="form-control">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="yellow_cards" class="form-label">Yellow Cards</label>
                                <input type="number" id="yellow_cards" name="yellow_cards" class="form-control">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="red_cards" class="form-label">Red Cards</label>
                                <input type="number" id="red_cards" name="red_cards" class="form-control">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="clean_sheets" class="form-label">Clean Sheets</label>
                                <input type="number" id="clean_sheets" name="clean_sheets" class="form-control">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Register Player</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
