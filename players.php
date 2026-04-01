<?php 
$pageTitle = "Players";
include 'header.php'; 

$msg = '';

if(isset($_POST['add'])){
    if(empty($_POST['name']) || empty($_POST['team'])){
        $msg = '<div class="alert alert-danger">⚠️ Player name and team are required!</div>';
    } else {
        try {
            $pdo->prepare("INSERT INTO players (team_id, name, goals) VALUES (?,?,?)")
                ->execute([$_POST['team'], htmlspecialchars($_POST['name']), $_POST['goals'] ?: 0]);
            $msg = '<div class="alert alert-success">✅ Player added successfully!</div>';
        } catch(Exception $e){
            $msg = '<div class="alert alert-danger">❌ Error adding player!</div>';
        }
    }
}

if(isset($_GET['delete'])){
    try {
        $pdo->prepare("DELETE FROM players WHERE id=?")->execute([$_GET['delete']]);
        $msg = '<div class="alert alert-warning">🗑️ Player deleted!</div>';
    } catch(Exception $e){
        $msg = '<div class="alert alert-danger">❌ Error!</div>';
    }
}

$teams = $pdo->query("SELECT * FROM teams ORDER BY class_name ASC")->fetchAll();

$players = $pdo->query("
    SELECT p.*, t.class_name AS team_name, t.logo AS team_logo
    FROM players p
    JOIN teams t ON t.id = p.team_id
    ORDER BY p.goals DESC, p.name ASC
")->fetchAll();
?>

<div class="container py-4">

<?= $msg ?>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">➕ Add New Player</h5>
    </div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Team</label>
                <select name="team" class="form-select" required>
                    <option value="">Select Team...</option>
                    <?php foreach($teams as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['class_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Player Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter player name" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Goals</label>
                <input type="number" name="goals" class="form-control" min="0" value="0">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" name="add" class="btn btn-primary w-100">Add Player</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">⚽ Players List</h5>
        <span class="badge bg-light text-dark"><?= count($players) ?> Players</span>
    </div>
    <div class="card-body p-0">
        <?php if(empty($players)): ?>
        <div class="p-5 text-center text-muted">
            <i class="display-1">👥</i>
            <p class="mt-3">No players available yet. Add your first player!</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="60">#</th>
                        <th>Player</th>
                        <th class="text-center" width="150">Team</th>
                        <th class="text-center" width="100">Goals</th>
                        <th class="text-center" width="120">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($players as $i => $p): ?>
                    <tr>
                        <td class="text-center">
                            <span class="badge bg-secondary rounded-pill"><?= $i + 1 ?></span>
                        </td>
                        <td>
                            <strong class="fs-5"><?= htmlspecialchars($p['name']) ?></strong>
                        </td>
                        <td class="text-center">
                            <?php if(!empty($p['team_logo']) && file_exists("uploads/{$p['team_logo']}")): ?>
                                <img src="uploads/<?= htmlspecialchars($p['team_logo']) ?>" 
                                     style="max-height: 30px; width: auto;" 
                                     alt="<?= htmlspecialchars($p['team_name']) ?>">
                            <?php endif; ?>
                            <span class="ms-2"><?= htmlspecialchars($p['team_name']) ?></span>
                        </td>
                        <td class="text-center">
                            <span class="badge <?= $p['goals'] > 0 ? 'bg-success' : 'bg-secondary' ?> fs-6">
                                ⚽ <?= $p['goals'] ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="?delete=<?= $p['id'] ?>" 
                               class="btn btn-outline-danger btn-sm"
                               onclick="return confirm('Delete this player?')">
                               🗑️ Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

</div>

<?php include 'footer.php'; ?>