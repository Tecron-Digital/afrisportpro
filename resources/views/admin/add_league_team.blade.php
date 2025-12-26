@extends('layout.admin')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">Add New League</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.leagues.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Add League</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">Add New Team</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.teams.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>League</label>
                            <select name="league_id" class="form-control" required>
                                <option value="">Select League</option>
                                @foreach($leagues as $league)
                                    <option value="{{ $league->id }}">{{ $league->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Coach</label>
                            <input type="text" name="coach" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Home Ground</label>
                            <input type="text" name="home_ground" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-success">Add Team</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
