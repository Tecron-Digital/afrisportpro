<table>
    <thead>
        <tr>
            <!-- ...existing code... -->
            <th>Logo</th>
            <!-- ...existing code... -->
        </tr>
    </thead>
    <tbody>
        @foreach ($teams as $team)
        <tr>
            <!-- ...existing code... -->
            <td>
                @if ($team->logo_small)
                    <img src="{{ asset('storage/' . $team->logo_small) }}" alt="Team Logo" width="50">
                @elseif ($team->logo)
                    <img src="{{ asset('storage/' . $team->logo) }}" alt="Team Logo" width="50">
                @else
                    N/A
                @endif
            </td>
            <!-- ...existing code... -->
        </tr>
        @endforeach
    </tbody>
</table>
