<?php 
$pageTitle = "Home";
include 'header.php'; 

$stats = [
    'teams' => $pdo->query("SELECT COUNT(*) FROM teams")->fetchColumn(),
    'players' => $pdo->query("SELECT COUNT(*) FROM players")->fetchColumn(),
    'matches' => $pdo->query("SELECT COUNT(*) FROM matches WHERE team1_goals IS NOT NULL")->fetchColumn(),
    'upcoming' => $pdo->query("SELECT COUNT(*) FROM matches WHERE team1_goals IS NULL")->fetchColumn(),
];

$recentMatches = $pdo->query("
    SELECT m.*, t1.class_name AS t1n, t2.class_name AS t2n
    FROM matches m
    JOIN teams t1 ON t1.id = m.team1_id
    JOIN teams t2 ON t2.id = m.team2_id
    WHERE m.team1_goals IS NOT NULL
    ORDER BY m.match_date DESC
    LIMIT 5
")->fetchAll();

$topTeams = $pdo->query("
    SELECT *, (goals_scored - goals_conceded) AS gd
    FROM teams
    ORDER BY points DESC, gd DESC
    LIMIT 3
")->fetchAll();

$topScorers = $pdo->query("
    SELECT p.*, t.class_name AS team_name
    FROM players p
    JOIN teams t ON t.id = p.team_id
    ORDER BY p.goals DESC
    LIMIT 5
")->fetchAll();
?>

<div class="container-fluid bg-primary py-5 mb-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-4 fw-bold mb-3 text-white">🏆 We School Tournament</h1>
                <p class="lead text-white mb-4">Welcome to the official We School tournament management system. Track matches, standings, and player statistics.</p>
                <a href="matches.php" class="btn btn-light btn-lg me-2">⚽ Matches</a>
                <a href="standings.php" class="btn btn-outline-light btn-lg">📊 Standings</a>
            </div>
            <div class="col-md-4 text-center d-none d-md-block">
                <span class="display-1">🏆</span>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm h-100 border-primary">
            <div class="card-body text-center">
                <h1 class="display-4 text-primary mb-2">👥</h1>
                <h2 class="mb-0 text-dark"><?= $stats['teams'] ?></h2>
                <p class="text-muted mb-0">Teams</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100 border-success">
            <div class="card-body text-center">
                <h1 class="display-4 text-success mb-2">⚽</h1>
                <h2 class="mb-0 text-dark"><?= $stats['players'] ?></h2>
                <p class="text-muted mb-0">Players</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100 border-info">
            <div class="card-body text-center">
                <h1 class="display-4 text-info mb-2">📅</h1>
                <h2 class="mb-0 text-dark"><?= $stats['matches'] ?></h2>
                <p class="text-muted mb-0">Completed</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm h-100 border-warning">
            <div class="card-body text-center">
                <h1 class="display-4 text-warning mb-2">⏰</h1>
                <h2 class="mb-0 text-dark"><?= $stats['upcoming'] ?></h2>
                <p class="text-muted mb-0">Upcoming</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <h2 class="mb-3">📊</h2>
                <h4 class="text-dark">Standings</h4>
                <p class="text-muted">View league table and rankings</p>
                <a href="standings.php" class="btn btn-primary">View Table</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <h2 class="mb-3">⚽</h2>
                <h4 class="text-dark">Matches</h4>
                <p class="text-muted">Manage and view all matches</p>
                <a href="matches.php" class="btn btn-success">View Matches</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <h2 class="mb-3">👥</h2>
                <h4 class="text-dark">Teams</h4>
                <p class="text-muted">Manage teams and players</p>
                <a href="teams.php" class="btn btn-info">Manage</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- آخر المباريات -->
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">⚽ Recent Matches</h5>
            </div>
            <div class="card-body p-0">
                <?php if(empty($recentMatches)): ?>
                <div class="p-4 text-center text-muted">No matches yet</div>
                <?php else: ?>
                <table class="table table-hover mb-0">
                    <tbody>
                        <?php foreach($recentMatches as $m): ?>
                        <tr>
                            <td>
                                <small class="text-muted"><?= date('M d', strtotime($m['match_date'])) ?></small><br>
                                <strong class="text-dark"><?= htmlspecialchars($m['t1n']) ?></strong>
                                <span class="text-muted mx-2">vs</span>
                                <strong class="text-dark"><?= htmlspecialchars($m['t2n']) ?></strong>
                            </td>
                            <td class="text-end">
                                <span class="badge bg-success"><?= $m['team1_goals'] ?> - <?= $m['team2_goals'] ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-light">
                <a href="matches.php" class="btn btn-sm btn-outline-primary w-100">View All</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">🏆 Top 3 Teams</h5>
            </div>
            <div class="card-body p-0">
                <?php if(empty($topTeams)): ?>
                <div class="p-4 text-center text-muted">No teams yet</div>
                <?php else: ?>
                <table class="table table-hover mb-0">
                    <tbody>
                        <?php foreach($topTeams as $i => $t): ?>
                        <tr>
                            <td class="text-center" width="50">
                                <?php if($i == 0): ?>🥇<?php elseif($i == 1): ?>🥈<?php else: ?>🥉<?php endif; ?>
                            </td>
                            <td><strong class="text-dark"><?= htmlspecialchars($t['class_name']) ?></strong></td>
                            <td class="text-end">
                                <span class="badge bg-primary"><?= $t['points'] ?> Pts</span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-light">
                <a href="standings.php" class="btn btn-sm btn-outline-primary w-100">View All</a>
            </div>
        </div>
    </div>
</div>

<?php if(!empty($topScorers)): ?>
<div class="card shadow-sm mt-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">⚽ Top Scorers</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-dark">#</th>
                    <th class="text-dark">Player</th>
                    <th class="text-dark">Team</th>
                    <th class="text-center text-dark">Goals</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($topScorers as $i => $s): ?>
                <tr>
                    <td class="text-dark"><?= $i + 1 ?></td>
                    <td><strong class="text-dark"><?= htmlspecialchars($s['name']) ?></strong></td>
                    <td class="text-dark"><?= htmlspecialchars($s['team_name']) ?></td>
                    <td class="text-center">
                        <span class="badge bg-success">⚽ <?= $s['goals'] ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

</div>

<?php include 'footer.php'; ?>