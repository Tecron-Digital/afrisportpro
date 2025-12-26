<form method="POST" action="{{ route('teams.update', $team) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <!-- ...existing code... -->
    <div class="form-group">
        <label for="logo">Team Logo</label>
        <input type="file" name="logo" id="logo" class="form-control">
        @if($team->logo)
            <img src="{{ asset('storage/' . $team->logo) }}" alt="Team Logo" width="100">
        @endif
    </div>
    <!-- ...existing code... -->
</form>
