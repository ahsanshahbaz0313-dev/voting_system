<?php
// actions/delete_election.php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_election'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $_SESSION['error'] = "Invalid security token.";
        header("Location: ../admin/manage_elections.php");
        exit;
    }

    $election_id = $_POST['election_id'];
    $database = new Database();
    $db = $database->getConnection();

    // Check if there are votes in this election
    $voteCheck = $db->prepare("SELECT COUNT(*) as count FROM votes WHERE election_id = :eid");
    $voteCheck->execute([':eid' => $election_id]);
    $vote_count = $voteCheck->fetch()['count'];

    if ($vote_count > 0) {
        $_SESSION['error'] = "Cannot delete election with existing votes. Please close it instead.";
        header("Location: ../admin/manage_elections.php");
        exit;
    }

    // Delete Election
    $stmt = $db->prepare("DELETE FROM elections WHERE id = :id");
    if ($stmt->execute([':id' => $election_id])) {
        $_SESSION['success'] = "Election deleted successfully.";
    } else {
        $_SESSION['error'] = "Failed to delete election.";
    }
}

header("Location: ../admin/manage_elections.php");
exit;
?>