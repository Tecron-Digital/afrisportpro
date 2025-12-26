@extends('layout.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="h3 py-4">Certificates</div>
            <hr class="mb-4">

            <!-- Create Certificate Form -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="card-title">Create Certificate</h5>
                    <form action="{{ route('admin.certificates.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="academy_name" class="form-label">Academy Name</label>
                            <input type="text" id="academy_name" name="academy_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="certificate_id" class="form-label">Certificate ID</label>
                            <input type="text" id="certificate_id" name="certificate_id" class="form-control bg-light" readonly required value="{{ old('certificate_id') }}">
                            <div class="form-text">This will be generated automatically in the format: <code>ASP-STATE-INITIALS-NUM-YEAR</code> (e.g., ASP-KD-CCA-01-2025).</div>
                        </div>
                        <div class="mb-3">
                            <label for="state" class="form-label">State</label>
                            <input type="text" id="state" name="state" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="contact_person" class="form-label">Contact Person</label>
                            <input type="text" id="contact_person" name="contact_person" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="plan" class="form-label">Plan</label>
                            <input type="text" id="plan" name="plan" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="issue_date" class="form-label">Issue Date</label>
                            <input type="date" id="issue_date" name="issue_date" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Create Certificate</button>
                    </form>
                </div>
            </div>

            <!-- Certificates Table -->
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title">Certificates List</h5>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Academy Name</th>
                                <th>Certificate ID</th>
                                <th>State</th>
                                <th>Issue Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($certificates as $certificate)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $certificate->academy_name }}</td>
                                <td>{{ $certificate->certificate_id }}</td>
                                <td>{{ $certificate->state }}</td>
                                <td>{{ $certificate->issue_date }}</td>
                                <td>
                                    <a href="{{ route('admin.certificates.download', $certificate->id) }}" class="btn btn-sm btn-primary">Download</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function padNumber(num, size) {
    let s = String(num);
    while (s.length < size) s = "0" + s;
    return s;
}
function getInitials(str) {
    return str.split(/\s+/).map(w => w[0] ? w[0].toUpperCase() : '').join('');
}
function generateCertificateId() {
    const academy = document.getElementById('academy_name').value.trim();
    const state = document.getElementById('state').value.trim();
    const year = new Date().getFullYear();
    let initials = getInitials(academy) || 'XXX';
    let stateCode = state.length > 1 ? state.substring(0,2).toUpperCase() : state.toUpperCase() || 'XX';
    // For demo: use a random number (in production, fetch next available from backend)
    let number = padNumber(Math.floor(Math.random()*99)+1, 2);
    document.getElementById('certificate_id').value = `ASP-${stateCode}-${initials}-${number}-${year}`;
}
document.getElementById('academy_name').addEventListener('input', generateCertificateId);
document.getElementById('state').addEventListener('input', generateCertificateId);
window.addEventListener('DOMContentLoaded', generateCertificateId);
</script>
@endsection
