<?php
// actions/vote_submit.php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_vote'])) {
    
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.php"); exit;
    }

    $voter_id = $_SESSION['user_id'];
    $election_id = $_POST['election_id'];
    $candidate_id = $_POST['candidate_id'];

    $database = new Database();
    $db = $database->getConnection();

    // 1. Check if Election is Active
    $elecCheck = $db->prepare("SELECT status, end_date, start_date FROM elections WHERE id = :eid");
    $elecCheck->execute([':eid'=>$election_id]);
    $election = $elecCheck->fetch();

    if (!$election) {
        $_SESSION['error'] = "Invalid election.";
        header("Location: ../voter/index.php"); exit;
    }

    $now = date('Y-m-d H:i:s');
    if ($election['status'] !== 'active' || $now < $election['start_date'] || $now > $election['end_date']) {
        $_SESSION['error'] = "This election is not active.";
        header("Location: ../voter/index.php"); exit;
    }

    // 2. Check if Already Voted
    $voteCheck = $db->prepare("SELECT id FROM votes WHERE election_id = :eid AND voter_id = :vid");
    $voteCheck->execute([':eid'=>$election_id, ':vid'=>$voter_id]);
    
    if ($voteCheck->rowCount() > 0) {
        $_SESSION['error'] = "You have already voted in this election.";
        header("Location: ../voter/index.php"); exit;
    }

    // 3. Check Voter Status
    $voterCheck = $db->prepare("SELECT status FROM users WHERE id = :vid");
    $voterCheck->execute([':vid'=>$voter_id]);
    $voter = $voterCheck->fetch();
    
    if ($voter['status'] !== 'active') {
        $_SESSION['error'] = "Your account is suspended. Contact admin.";
        header("Location: ../voter/index.php"); exit;
    }

    // 4. Check Candidate is Approved
    $candCheck = $db->prepare("SELECT status FROM candidates WHERE id = :cid");
    $candCheck->execute([':cid'=>$candidate_id]);
    $candidate = $candCheck->fetch();
    
    if ($candidate['status'] !== 'approved') {
        $_SESSION['error'] = "Invalid candidate.";
        header("Location: ../voter/index.php"); exit;
    }

    // 5. Generate Vote Reference ID
    $vote_ref = "VOTE-" . strtoupper(uniqid()) . "-" . time();

    // 6. Insert Vote
    try {
        $insert = $db->prepare("INSERT INTO votes (election_id, voter_id, candidate_id, vote_ref) VALUES (:eid, :vid, :cid, :ref)");
        $insert->execute([':eid'=>$election_id, ':vid'=>$voter_id, ':cid'=>$candidate_id, ':ref'=>$vote_ref]);
        
        // Log Action
        log_action($db, $voter_id, "Cast vote in Election ID: $election_id, Ref: $vote_ref");
        
        $_SESSION['vote_receipt'] = $vote_ref;
        $_SESSION['success'] = "Vote cast successfully!";
        header("Location: ../voter/vote_receipt.php");
    } catch (PDOException $e) {
        $_SESSION['error'] = "Failed to cast vote. You may have already voted.";
        header("Location: ../voter/index.php");
    }
    exit;
} else {
    header("Location: ../index.php");
    exit;
}
?>