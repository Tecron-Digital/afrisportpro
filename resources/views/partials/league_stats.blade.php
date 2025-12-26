<div>
    <h5>Top Stats</h5>
    <ul class="list-group">
        <li class="list-group-item">Top Scorer: {{ $topScorer ? $topScorer->name . ' (' . $topScorer->goals . ')' : 'N/A' }}</li>
        <li class="list-group-item">Top Assist: {{ $topAssist ? $topAssist->name . ' (' . $topAssist->assists . ')' : 'N/A' }}</li>
        <li class="list-group-item">Top Passer: {{ $topPasser ? $topPasser->name . ' (' . $topPasser->passes . ')' : 'N/A' }}</li>
        <li class="list-group-item">Top Clean Sheets: {{ $topCleanSheet ? $topCleanSheet->name . ' (' . $topCleanSheet->clean_sheets . ')' : 'N/A' }}</li>
        <li class="list-group-item">Top Tackler: {{ $topTackler ? $topTackler->name . ' (' . $topTackler->tackles . ')' : 'N/A' }}</li>
        <li class="list-group-item">Top Dribbler: {{ $topDribbler ? $topDribbler->name : 'N/A' }}</li>
        <li class="list-group-item">Top Rating: {{ $topRating ? $topRating->name : 'N/A' }}</li>
    </ul>
</div>
