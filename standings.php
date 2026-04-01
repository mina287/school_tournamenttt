<?php 
$pageTitle = "Standings";
include 'header.php';

$teams = $pdo->query("
    SELECT 
        t.*,
        (t.goals_scored - t.goals_conceded) AS gd,
        (
            SELECT COUNT(*) FROM matches 
            WHERE (team1_id = t.id OR team2_id = t.id) 
            AND team1_goals IS NOT NULL AND team2_goals IS NOT NULL
        ) AS played,
        (
            SELECT COUNT(*) FROM matches 
            WHERE team1_id = t.id AND team1_goals > team2_goals 
               OR team2_id = t.id AND team2_goals > team1_goals
        ) AS won,
        (
            SELECT COUNT(*) FROM matches 
            WHERE team1_id = t.id AND team1_goals = team2_goals 
               OR team2_id = t.id AND team2_goals = team1_goals
        ) AS drawn,
        (
            SELECT COUNT(*) FROM matches 
            WHERE team1_id = t.id AND team1_goals < team2_goals 
               OR team2_id = t.id AND team2_goals < team1_goals
        ) AS lost
    FROM teams t
    ORDER BY t.points DESC, gd DESC, t.goals_scored DESC
")->fetchAll();
?>

<div class="container py-4">
    <div class="card border-0 shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="50">#</th>
                            <th>Team</th>
                            <th class="text-center" width="60">MP</th>
                            <th class="text-center" width="60">W</th>
                            <th class="text-center" width="60">D</th>
                            <th class="text-center" width="60">L</th>
                            <th class="text-center" width="60">GF</th>
                            <th class="text-center" width="60">GA</th>
                            <th class="text-center" width="60">GD</th>
                            <th class="text-center" width="70"><strong>Pts</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach ($teams as $i => $t): 
                        ?>
                        <tr>
                            <td class="text-center">
                                <span class="badge bg-secondary rounded-pill"><?= $i + 1 ?></span>
                            </td>
                            <td>
                                <strong class="fs-5"><?= htmlspecialchars($t['class_name']) ?></strong>
                            </td>
                            <td class="text-center text-muted"><?= $t['played'] ?></td>
                            <td class="text-center"><?= $t['won'] ?></td>
                            <td class="text-center"><?= $t['drawn'] ?></td>
                            <td class="text-center"><?= $t['lost'] ?></td>
                            <td class="text-center text-primary"><?= $t['goals_scored'] ?></td>
                            <td class="text-center text-danger"><?= $t['goals_conceded'] ?></td>
                            <td class="text-center">
                                <span class="<?= $t['gd'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $t['gd'] > 0 ? '+' : '' ?><?= $t['gd'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary fs-6"><?= $t['points'] ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($teams)): ?>
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">
                                No teams available yet.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>