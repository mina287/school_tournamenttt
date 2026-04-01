<?php 
$pageTitle = "Team Details";
include 'header.php'; 

if(!isset($_GET['id']) || empty($_GET['id'])){
    echo '<div class="alert alert-danger">❌ Invalid team ID!</div>';
    include 'includes/footer.php';
    exit;
}

$id = $_GET['id'];

$team = $pdo->prepare("SELECT * FROM teams WHERE id = ?");
$team->execute([$id]);
$team = $team->fetch();

if(!$team){
    echo '<div class="alert alert-warning">⚠️ Team not found!</div>';
    echo '<a href="teams.php" class="btn btn-primary">← Back to Teams</a>';
    include 'includes/footer.php';
    exit;
}

$players = $pdo->prepare("SELECT * FROM players WHERE team_id = ? ORDER BY goals DESC, name ASC");
$players->execute([$id]);
$players = $players->fetchAll();

$stats = $pdo->prepare("
    SELECT 
        COUNT(*) as played,
        SUM(CASE WHEN (team1_id = ? AND team1_goals > team2_goals) OR (team2_id = ? AND team2_goals > team1_goals) THEN 1 ELSE 0 END) as won,
        SUM(CASE WHEN (team1_id = ? AND team1_goals = team2_goals) OR (team2_id = ? AND team2_goals = team1_goals) THEN 1 ELSE 0 END) as drawn,
        SUM(CASE WHEN (team1_id = ? AND team1_goals < team2_goals) OR (team2_id = ? AND team2_goals < team1_goals) THEN 1 ELSE 0 END) as lost,
        SUM(CASE WHEN team1_id = ? THEN team1_goals WHEN team2_id = ? THEN team2_goals ELSE 0 END) as goals_for,
        SUM(CASE WHEN team1_id = ? THEN team2_goals WHEN team2_id = ? THEN team1_goals ELSE 0 END) as goals_against,
        SUM(CASE WHEN team1_id = ? OR team2_id = ? THEN 1 ELSE 0 END) as total_matches
    FROM matches
    WHERE team1_goals IS NOT NULL AND (team1_id = ? OR team2_id = ?)
");
$stats->execute([$id, $id, $id, $id, $id, $id, $id, $id, $id, $id, $id, $id, $id, $id]);
$stats = $stats->fetch();

$points = ($stats['won'] * 3) + ($stats['drawn'] * 1);
$gd = $stats['goals_for'] - $stats['goals_against'];
?>

<div class="container py-4">

<a href="teams.php" class="btn btn-outline-secondary mb-3">← Back to Teams</a>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">📋 Team Information</h4>
    </div>
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-3 text-center">
                <?php if(!empty($team['logo']) && file_exists("uploads/{$team['logo']}")): ?>
                    <img src="uploads/<?= htmlspecialchars($team['logo']) ?>" 
                         class="img-fluid" 
                         style="max-height: 150px; width: auto;" 
                         alt="<?= htmlspecialchars($team['class_name']) ?>">
                <?php else: ?>
                    <div class="bg-secondary text-white rounded d-inline-flex align-items-center justify-content-center" 
                         style="min-width: 150px; height: 100px; font-weight: bold; font-size: 2rem;">
                        <?= strtoupper(substr($team['class_name'], 0, 2)) ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-9">
                <h2 class="text-primary mb-3"><?= htmlspecialchars($team['class_name']) ?></h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-muted mb-1">Points</h5>
                                <h3 class="text-primary mb-0"><?= $points ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-muted mb-1">Goal Difference</h5>
                                <h3 class="<?= $gd >= 0 ? 'text-success' : 'text-danger' ?> mb-0">
                                    <?= $gd > 0 ? '+' : '' ?><?= $gd ?>
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-muted mb-1">Players</h5>
                                <h3 class="text-info mb-0"><?= count($players) ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">📊 Match Statistics</h5>
    </div>
    <div class="card-body">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-2">
                <div class="p-3 bg-light rounded">
                    <h6 class="text-muted mb-1">Played</h6>
                    <h4 class="text-dark mb-0"><?= $stats['total_matches'] ?? 0 ?></h4>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-3 bg-success bg-opacity-10 rounded">
                    <h6 class="text-success mb-1">Won</h6>
                    <h4 class="text-success mb-0"><?= $stats['won'] ?? 0 ?></h4>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-3 bg-warning bg-opacity-10 rounded">
                    <h6 class="text-warning mb-1">Drawn</h6>
                    <h4 class="text-warning mb-0"><?= $stats['drawn'] ?? 0 ?></h4>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-3 bg-danger bg-opacity-10 rounded">
                    <h6 class="text-danger mb-1">Lost</h6>
                    <h4 class="text-danger mb-0"><?= $stats['lost'] ?? 0 ?></h4>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-3 bg-primary bg-opacity-10 rounded">
                    <h6 class="text-primary mb-1">Goals For</h6>
                    <h4 class="text-primary mb-0"><?= $stats['goals_for'] ?? 0 ?></h4>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="p-3 bg-danger bg-opacity-10 rounded">
                    <h6 class="text-danger mb-1">Goals Against</h6>
                    <h4 class="text-danger mb-0"><?= $stats['goals_against'] ?? 0 ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">⚽ Players (<?= count($players) ?>)</h5>
        <a href="players.php" class="btn btn-sm btn-light">Manage Players</a>
    </div>
    <div class="card-body p-0">
        <?php if(empty($players)): ?>
        <div class="p-5 text-center text-muted">
            <span class="display-4">👥</span>
            <p class="mt-3 mb-0">No players in this team yet.</p>
        </div>
        <?php else: ?>
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center" width="60">#</th>
                    <th>Player Name</th>
                    <th class="text-center" width="150">Goals</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($players as $i => $p): ?>
                <tr>
                    <td class="text-center">
                        <span class="badge bg-secondary rounded-pill"><?= $i + 1 ?></span>
                    </td>
                    <td>
                        <strong class="text-dark"><?= htmlspecialchars($p['name']) ?></strong>
                    </td>
                    <td class="text-center">
                        <?php if($p['goals'] > 0): ?>
                            <span class="badge bg-success">⚽ <?= $p['goals'] ?></span>
                        <?php else: ?>
                            <span class="badge bg-secondary">0</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

</div>

<?php include 'footer.php'; ?>