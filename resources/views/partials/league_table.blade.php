<div>
    <h5>League Table</h5>
    <div class="table-responsive rounded-4 shadow-sm mb-4">
        <table class="table brand-table table-hover align-middle mb-0">
            <thead class="bg-brand-primary text-white">
                <tr>
                    <th>Pos</th>
                    <th>Club</th>
                    <th>P</th>
                    <th>W</th>
                    <th>D</th>
                    <th>L</th>
                    <th class="d-none d-sm-table-cell">GF</th>
                    <th class="d-none d-sm-table-cell">GA</th>
                    <th>GD</th>
                    <th>Pts</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($standings as $i => $row)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <img
                                src="{{ $row['team']->logo_small ? asset('storage/' . $row['team']->logo_small) : 'https://via.placeholder.com/20' }}"
                                width="20"
                                class="me-2"
                                alt="{{ $row['team']->name }} logo"
                            >
                            {{ $row['team']->name }}
                        </td>
                        <td>{{ $row['played'] }}</td>
                        <td>{{ $row['won'] }}</td>
                        <td>{{ $row['drawn'] }}</td>
                        <td>{{ $row['lost'] }}</td>
                        <td class="d-none d-sm-table-cell">{{ $row['gf'] }}</td>
                        <td class="d-none d-sm-table-cell">{{ $row['ga'] }}</td>
                        <td>{{ $row['gd'] }}</td>
                        <td>{{ $row['points'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
