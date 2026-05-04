<?php
// voter/index.php
require_once '../includes/voter_header.php';
require_once '../config/database.php';
date_default_timezone_set('Asia/Karachi'); // Sync with server/user local time

$database = new Database();
$db = $database->getConnection();
$voter_id = $_SESSION['user_id'];

// Fetch Active Elections
$query = "SELECT * FROM elections WHERE status = 'active' AND NOW() BETWEEN start_date AND end_date";
$elections = $db->query($query)->fetchAll();
?>

</div>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger shadow-sm rounded-3">
        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success shadow-sm rounded-3">
        <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<div class="row">
    <?php foreach ($elections as $elec): ?>
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4><?php echo htmlspecialchars($elec['title']); ?></h4>
                <small><?php echo $elec['description']; ?></small>
            </div>
            <div class="card-body">
                <?php
                // Check if user already voted in this election
                $checkVote = $db->prepare("SELECT id FROM votes WHERE election_id = :eid AND voter_id = :vid");
                $checkVote->execute([':eid'=>$elec['id'], ':vid'=>$voter_id]);
                $already_voted = $checkVote->rowCount() > 0;
                ?>

                <?php if($already_voted): ?>
                    <div class="alert alert-warning">You have already cast your vote for this election.</div>
                    <a href="view_result.php?election_id=<?php echo $elec['id']; ?>" class="btn btn-secondary">View Results</a>
                <?php else: ?>
                    <form action="../actions/vote_submit.php" method="POST">
                        <input type="hidden" name="election_id" value="<?php echo $elec['id']; ?>">
                        <h5>Select Candidate:</h5>
                        <div class="row">
                            <?php
                            $candQuery = $db->prepare("SELECT * FROM candidates WHERE election_id = :eid");
                            $candQuery->execute([':eid'=>$elec['id']]);
                            $candidates = $candQuery->fetchAll();
                            
                            foreach($candidates as $cand):
                            ?>
                            <div class="col-md-3 mb-3">
                                <div class="card h-100 text-center">
                                    <div class="card-body">
                                        <?php if($cand['photo_path']): ?>
                                            <img src="../<?php echo $cand['photo_path']; ?>" class="img-fluid mb-2" style="max-height:100px;">
                                        <?php endif; ?>
                                        <h5><?php echo htmlspecialchars($cand['name']); ?></h5>
                                        <p class="text-muted"><?php echo htmlspecialchars($cand['position']); ?></p>
                                        <input type="radio" name="candidate_id" value="<?php echo $cand['id']; ?>" required>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="submit" name="submit_vote" class="btn btn-success btn-lg mt-3">Submit Vote</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    
    <?php if(empty($elections)): ?>
        <div class="alert alert-info">No active elections at the moment.</div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>