<?php 
$pageTitle = "Matches";
include 'header.php'; 

$matches = $pdo->query("
    SELECT m.*, t1.class_name AS t1n, t2.class_name AS t2n
    FROM matches m
    JOIN teams t1 ON t1.id = m.team1_id
    JOIN teams t2 ON t2.id = m.team2_id
    ORDER BY m.match_date ASC
")->fetchAll();

$schedule = [];

foreach($matches as $m){
    $hasGoals = ($m['team1_goals'] !== null && $m['team2_goals'] !== null);
    $isFuture = ($m['match_date'] && strtotime($m['match_date']) > time());
    
    if(!$hasGoals || $isFuture){
        $schedule[] = $m;
    }
}
?>

<div class="card border-primary">
    <div class="card-header bg-primary text-white">
        <h3 class="mb-0">📅 Upcoming Schedule</h3>
    </div>
    <div class="card-body">
        <?php if(empty($schedule)): ?>
            <div class="alert alert-info mb-0">No upcoming matches scheduled.</div>
        <?php else: ?>
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Match</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($schedule as $m): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($m['t1n']) ?></strong> vs <strong><?= htmlspecialchars($m['t2n']) ?></strong></td>
                    <td><?= $m['match_date'] ? date('Y-m-d H:i', strtotime($m['match_date'])) : '<span class="text-muted">TBD</span>' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>