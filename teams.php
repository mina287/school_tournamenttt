<?php 
$pageTitle = "Teams";
include 'header.php'; 

$msg = '';

if(isset($_POST['add'])){
    if(empty($_POST['name'])){
        $msg = '<div class="alert alert-danger">⚠️ Team name is required!</div>';
    } else {
        try {
            $logo = '';
            if(!empty($_FILES['logo']['name'])){
                $allowed = ['jpg','jpeg','png','gif'];
                $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
                
                if(in_array($ext, $allowed)){
                    $logo = time() . '_' . $_FILES['logo']['name'];
                    move_uploaded_file($_FILES['logo']['tmp_name'], "uploads/$logo");
                }
            }

            $pdo->prepare("INSERT INTO teams (class_name, logo) VALUES (?,?)")
                ->execute([htmlspecialchars($_POST['name']), $logo]);

            $msg = '<div class="alert alert-success">✅ Team added successfully!</div>';
        } catch(Exception $e){
            $msg = '<div class="alert alert-danger">❌ Error adding team!</div>';
        }
    }
}

if(isset($_GET['delete'])){
    try {
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM matches WHERE team1_id=? OR team2_id=?")
            ->execute([$_GET['delete'], $_GET['delete']]);
        $pdo->prepare("DELETE FROM teams WHERE id=?")
            ->execute([$_GET['delete']]);
        $pdo->commit();
        $msg = '<div class="alert alert-warning">🗑️ Team deleted successfully!</div>';
    } catch(Exception $e){
        $pdo->rollBack();
        $msg = '<div class="alert alert-danger">❌ Error deleting team!</div>';
    }
}

$teams = $pdo->query("SELECT * FROM teams ORDER BY class_name ASC")->fetchAll();
?>

<div class="container py-4">

<?= $msg ?>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">➕ Add New Team</h5>
    </div>
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Team Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter team name" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Team Logo</label>
                <input type="file" name="logo" class="form-control" accept="image/*">
                <small class="text-muted">JPG, PNG, GIF (Optional)</small>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" name="add" class="btn btn-primary w-100">Add Team</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">⚽ Teams List</h5>
        <span class="badge bg-light text-dark"><?= count($teams) ?> Teams</span>
    </div>
    <div class="card-body p-0">
        <?php if(empty($teams)): ?>
        <div class="p-5 text-center text-muted">
            <i class="display-1">📋</i>
            <p class="mt-3">No teams available yet. Add your first team!</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="120">Logo</th>
                        <th>Team Name</th>
                        <th class="text-center" width="200">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($teams as $t): ?>
                    <tr>
                        <td class="text-center">
                            <?php if(!empty($t['logo']) && file_exists("uploads/{$t['logo']}")): ?>
                                <img src="uploads/<?= htmlspecialchars($t['logo']) ?>" 
                                     class="img-fluid" 
                                     style="max-height: 80px; width: auto;" 
                                     alt="<?= htmlspecialchars($t['class_name']) ?>">
                            <?php else: ?>
                                <div class="bg-secondary text-white rounded d-inline-flex align-items-center justify-content-center" 
                                     style="min-width: 80px; height: 50px; font-weight: bold;">
                                    <?= strtoupper(substr($t['class_name'], 0, 2)) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong class="fs-5"><?= htmlspecialchars($t['class_name']) ?></strong>
                        </td>
                        <td class="text-center">
                            <a href="team_details.php?id=<?= $t['id'] ?>" 
                               class="btn btn-outline-primary btn-sm me-1">
                               📊 Details
                            </a>
                            <a href="?delete=<?= $t['id'] ?>" 
                               class="btn btn-outline-danger btn-sm"
                               onclick="return confirm('⚠️ This will delete all matches for this team. Continue?')">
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