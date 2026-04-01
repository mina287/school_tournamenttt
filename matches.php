<?php 
$pageTitle = "Matches";
include 'header.php'; 

function updateStats($pdo, $id, $gf, $ga, $reverse = false){
    $points = ($gf > $ga) ? 3 : (($gf == $ga) ? 1 : 0);
    $op = $reverse ? '-' : '+';
    $pdo->prepare("UPDATE teams SET points = points {$op} ?, goals_scored = goals_scored {$op} ?, goals_conceded = goals_conceded {$op} ? WHERE id = ?")
        ->execute([$points, $gf, $ga, $id]);
}

if(isset($_POST['add']) && $_POST['t1'] != $_POST['t2']){
    try {
        $pdo->beginTransaction();
        $g1 = $_POST['g1'] !== '' ? $_POST['g1'] : null;
        $g2 = $_POST['g2'] !== '' ? $_POST['g2'] : null;
        
        $pdo->prepare("INSERT INTO matches (team1_id, team2_id, team1_goals, team2_goals, match_date) VALUES (?,?,?,?,?)")
            ->execute([$_POST['t1'], $_POST['t2'], $g1, $g2, $_POST['date'] ?: null]);
        
        if($g1 !== null && $g2 !== null){
            updateStats($pdo, $_POST['t1'], $g1, $g2);
            updateStats($pdo, $_POST['t2'], $g2, $g1);
        }
        $pdo->commit();
        $msg = '<div class="alert alert-success">✅ Saved!</div>';
    } catch(Exception $e) {
        $pdo->rollBack();
        $msg = '<div class="alert alert-danger">❌ Error!</div>';
    }
}

if(isset($_POST['delete'])){
    try {
        $pdo->beginTransaction();
        $m = $pdo->prepare("SELECT * FROM matches WHERE id = ?");
        $m->execute([$_POST['match_id']]);
        $match = $m->fetch();
        
        if($match && $match['team1_goals'] !== null){
            updateStats($pdo, $match['team1_id'], $match['team1_goals'], $match['team2_goals'], true);
            updateStats($pdo, $match['team2_id'], $match['team2_goals'], $match['team1_goals'], true);
        }
        $pdo->prepare("DELETE FROM matches WHERE id = ?")->execute([$_POST['match_id']]);
        $pdo->commit();
        $msg = '<div class="alert alert-success">✅ Deleted!</div>';
    } catch(Exception $e) {
        $pdo->rollBack();
        $msg = '<div class="alert alert-danger">❌ Error!</div>';
    }
}

$teams = $pdo->query("SELECT * FROM teams")->fetchAll();

$matches = $pdo->query("
    SELECT m.*, t1.class_name AS t1n, t2.class_name AS t2n
    FROM matches m
    JOIN teams t1 ON t1.id = m.team1_id
    JOIN teams t2 ON t2.id = m.team2_id
    WHERE m.team1_goals IS NOT NULL AND m.team2_goals IS NOT NULL
    ORDER BY m.match_date DESC
")->fetchAll();
?>

<div class="container py-4">

<?= $msg ?? '' ?>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">➕ Add Match</h5>
    </div>
    <div class="card-body">
        <form method="post" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Team 1</label>
                <select name="t1" class="form-select" required>
                    <option value="">Select...</option>
                    <?php foreach($teams as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['class_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Score</label>
                <div class="input-group">
                    <input type="number" name="g1" class="form-control" min="0" placeholder="-">
                    <span class="input-group-text">-</span>
                    <input type="number" name="g2" class="form-control" min="0" placeholder="-">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Team 2</label>
                <select name="t2" class="form-select" required>
                    <option value="">Select...</option>
                    <?php foreach($teams as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['class_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Date</label>
                <input type="datetime-local" name="date" class="form-control">
            </div>
            <div class="col-md-2">
                <button name="add" class="btn btn-primary w-100">Save</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">⚽ Completed Matches (<?= count($matches) ?>)</h5>
    </div>
    <div class="card-body p-0">
        <?php if(empty($matches)): ?>
        <div class="p-4 text-center text-muted">No completed matches yet</div>
        <?php else: ?>
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Match</th>
                    <th class="text-center">Score</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($matches as $m): ?>
                <tr>
                    <td class="text-muted small">
                        <?= $m['match_date'] ? date('M d, Y', strtotime($m['match_date'])) : '-' ?>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($m['t1n']) ?></strong>
                        <span class="text-muted mx-2">vs</span>
                        <strong><?= htmlspecialchars($m['t2n']) ?></strong>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-success fs-6">
                            <?= $m['team1_goals'] ?> - <?= $m['team2_goals'] ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <form method="post" class="d-inline" onsubmit="return confirm('Delete?')">
                            <input type="hidden" name="match_id" value="<?= $m['id'] ?>">
                            <button name="delete" class="btn btn-outline-danger btn-sm">🗑️</button>
                        </form>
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