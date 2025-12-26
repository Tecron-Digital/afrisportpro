@extends("layout.admin")
@section("content")

<div class="container-fluid">
    <div class="row">

        <div class="h3 py-4">
          Players
        </div>

        <hr>

        <div class="mb-3">
            <a href="{{ route('admin.players.create') }}" class="btn btn-success">
                <i class="bx bx-plus"></i> Register Player
            </a>
        </div>

        <div class="card px-0">
            <div class="card-body px-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th class="fw-bold">Name</th>
                                <th class="text-primary">Position</th>
                                <th class="text-success">Age</th>
                                <th class="fw-bold">Team</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($players as $player)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-bold">{{ $player->first_name }}{{ $player->middle_name ? ' ' . $player->middle_name : '' }} {{ $player->last_name }}</td>
                                    <td class="text-primary">{{ $player->position }}</td>
                                    <td class="text-success">{{ $player->age }}</td>
                                    <td class="fw-bold">{{ $player->team->name }}</td>
                                    <td>
                                        <a href="{{ route('admin.players.show', $player->id) }}" class="btn btn-primary btn-sm">
                                            <i class="bx bx-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $players->links() }}
            </div>
        </div>
    </br>

    </div>
</div>

@endsection
