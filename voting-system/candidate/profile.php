<?php
// candidate/profile.php
require_once '../includes/candidate_header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

// Fetch the most recent candidate profile
$candStmt = $db->prepare("SELECT * FROM candidates WHERE user_id = :uid ORDER BY id DESC LIMIT 1");
$candStmt->execute([':uid' => $user_id]);
$candidate = $candStmt->fetch();

// Fix: Handle case where no candidate record exists yet
if (!$candidate) {
    $candidate = [
        'name' => $_SESSION['username'],
        'party' => '',
        'bio' => '',
        'education' => '',
        'video_url' => '',
        'photo_path' => ''
    ];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $name = sanitize_input($_POST['name']);
        $party = sanitize_input($_POST['party']);
        $bio = sanitize_input($_POST['bio']);
        $education = sanitize_input($_POST['education']);
        $video_url = sanitize_input($_POST['video_url']);
        
        $photo_path = $candidate['photo_path'];
        if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
            $target_dir = "../uploads/candidates/";
            $ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
            $new_name = "photo_" . time() . "_" . mt_rand(100,999) . "." . $ext;
            if(move_uploaded_file($_FILES["photo"]["tmp_name"], $target_dir . $new_name)) {
                $photo_path = "uploads/candidates/" . $new_name;
            }
        }

        $updateQuery = "UPDATE candidates SET name = :name, party = :party, bio = :bio, education = :edu, video_url = :vid, photo_path = :photo WHERE user_id = :uid";
        $updateStmt = $db->prepare($updateQuery);
        if ($updateStmt->execute([
            ':name' => $name, ':party' => $party, ':bio' => $bio, 
            ':edu' => $education, ':vid' => $video_url, ':photo' => $photo_path,
            ':uid' => $user_id
        ])) {
            $message = "Profile updated successfully!";
            $message_type = "success";
            // Refresh candidate data
            $candStmt->execute([':uid' => $user_id]);
            $candidate = $candStmt->fetch();
        } else {
            $message = "Failed to update profile.";
            $message_type = "danger";
        }
    }
}
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Candidate Profile</h2>
        <p class="text-muted">Manage your public appearance and campaign information.</p>
    </div>
</div>

<?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> shadow-sm rounded-3"><?php echo $message; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="pro-card card border-0 p-4 text-center">
            <div class="position-relative d-inline-block mx-auto mb-4">
                <img src="../<?php echo $candidate['photo_path'] ?: 'assets/img/default-user.png'; ?>" class="rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover; border: 5px solid #fff;">
                <div class="position-absolute bottom-0 end-0 bg-primary rounded-circle p-2 text-white shadow" style="width: 40px; height: 40px; background: #7c3aed !important;">
                    <i class="fas fa-camera"></i>
                </div>
            </div>
            <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($candidate['name']); ?></h4>
            <p class="text-muted mb-3"><?php echo htmlspecialchars($candidate['party']); ?></p>
            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Active Candidate</span>
            <hr class="my-4">
            <div class="text-start">
                <h6 class="fw-bold small text-uppercase text-muted">Education</h6>
                <p class="mb-3"><?php echo htmlspecialchars($candidate['education']) ?: 'Not specified'; ?></p>
                <h6 class="fw-bold small text-uppercase text-muted">Campaign Video</h6>
                <p class="mb-0 text-truncate"><a href="<?php echo $candidate['video_url']; ?>" target="_blank"><?php echo $candidate['video_url'] ?: 'No video link'; ?></a></p>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="pro-card card border-0 p-4">
            <h5 class="fw-bold mb-4">Edit Profile Information</h5>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Display Name</label>
                        <input type="text" name="name" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" value="<?php echo htmlspecialchars($candidate['name']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Political Party</label>
                        <input type="text" name="party" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" value="<?php echo htmlspecialchars($candidate['party']); ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Highest Education</label>
                    <input type="text" name="education" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" value="<?php echo htmlspecialchars($candidate['education']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Campaign Video URL</label>
                    <input type="url" name="video_url" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" value="<?php echo htmlspecialchars($candidate['video_url']); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Campaign Manifesto / Bio</label>
                    <textarea name="bio" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" rows="6"><?php echo htmlspecialchars($candidate['bio']); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small">Update Profile Photo</label>
                    <input type="file" name="photo" class="form-control bg-light border-0 p-2" style="border-radius: 12px;" accept="image/*">
                </div>

                <button type="submit" name="update_profile" class="btn btn-primary rounded-pill px-5 py-3 fw-bold" style="background: #7c3aed; border-color: #7c3aed;">
                    Save Changes <i class="fas fa-check-circle ms-2"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
