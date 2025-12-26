<form method="POST" action="{{ route('teams.store') }}" enctype="multipart/form-data">
    @csrf
    <!-- ...existing code... -->
    <div class="form-group">
        <label for="logo">Team Logo</label>
        <input type="file" name="logo" id="logo" class="form-control">
    </div>
    <!-- ...existing code... -->
</form>
