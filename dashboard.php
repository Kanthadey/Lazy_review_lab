<?php
require('../includes/db.php');
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$path_prefix = '../';
include($path_prefix . 'includes/header.php');
$show_right_sidebar = false;

$message = "";
if(isset($_GET['msg'])){
    $message = "<div class='alert alert-success bg-success bg-opacity-10 border-success text-success rounded-4 mb-4'>" . htmlspecialchars($_GET['msg']) . "</div>";
}

// Handle Add Admin Form
if (isset($_POST['add_admin'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Check if user exists
    $check = $conn->query("SELECT * FROM users WHERE username = '$username' OR email = '$email'");
    if ($check->num_rows > 0) {
        $message = "<div class='alert alert-danger bg-danger bg-opacity-10 border-danger text-danger rounded-4 mb-4'>Username or Email already exists.</div>";
    } else {
        $query = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', 'admin')";
        if ($conn->query($query)) {
            $message = "<div class='alert alert-success bg-success bg-opacity-10 border-success text-success rounded-4 mb-4'>New Administrator added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger bg-danger bg-opacity-10 border-danger text-danger rounded-4 mb-4'>Error adding administrator: " . $conn->error . "</div>";
        }
    }
}
?>

<div class="px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="text-white fw-800 mb-1">Admin Control Panel</h2>
            <p class="text-muted small mb-0">Manage your community, content, and reviews.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="../index.php" class="btn-hero-outline py-2 px-3 text-decoration-none">
                <i class="fas fa-external-link-alt me-1"></i> View Site
            </a>
            <a href="../logout.php" class="btn-hero py-2 px-3 text-decoration-none" style="box-shadow: none;">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>

    <?= $message; ?>
        
        <!-- Manage Users -->
        <div class="glass-card p-4 rounded-4 mb-5 border-0 shadow-sm" style="background: rgba(255,255,255,0.03); backdrop-filter: blur(10px);">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center">
                    <div class="avatar-circle-sm me-3" style="background: rgba(255,5,88,0.1); color: var(--primary-accent);">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4 class="mb-0 text-white">Manage Users</h4>
                </div>
                <button class="btn btn-hero py-2 px-3 border-0 rounded-3 shadow-none" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                    <i class="fas fa-user-plus me-1"></i> Add Admin
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle border-0">
                        <thead class="text-muted small">
                            <tr>
                                <th class="border-0">ID</th>
                                <th class="border-0">Avatar</th>
                                <th class="border-0">Username</th>
                                <th class="border-0">Email</th>
                                <th class="border-0">Role</th>
                                <th class="border-0 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $users = $conn->query("SELECT * FROM users");
                            while($user = $users->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?php echo $user['user_id']; ?></td>
                                <td><img src="../assets/uploads/users/<?php echo $user['profile_image']; ?>" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;"></td>
                                <td><?php echo $user['username']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td>
                                    <?php if($user['role'] === 'admin'): ?>
                                        <span class="badge bg-warning text-dark">Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">User</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if($user['role'] !== 'admin'): ?>
                                        <a href="delete_user.php?id=<?php echo $user['user_id']; ?>" class="btn btn-sm btn-danger rounded-3" onclick="return confirm('Delete this user? This will also delete their movies and reviews.')">Delete</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Manage Movies -->
        <div class="glass-card p-4 rounded-4 mb-5 border-0 shadow-sm" style="background: rgba(255,255,255,0.03); backdrop-filter: blur(10px);">
            <div class="d-flex align-items-center mb-4">
                <div class="avatar-circle-sm me-3" style="background: rgba(255,5,88,0.1); color: var(--primary-accent);">
                    <i class="fas fa-film"></i>
                </div>
                <h4 class="mb-0 text-white">Manage Movies</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive-modern">
                    <table class="table table-dark table-hover mb-0 align-middle border-0">
                        <thead class="text-muted small">
                            <tr>
                                <th class="border-0">ID</th>
                                <th class="border-0">Poster</th>
                                <th class="border-0">Title</th>
                                <th class="border-0">Uploader</th>
                                <th class="border-0 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $movies = $conn->query("SELECT m.*, u.username FROM movies m LEFT JOIN users u ON m.uploaded_by = u.user_id ORDER BY m.created_at DESC");
                            while($movie = $movies->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?php echo $movie['movie_id']; ?></td>
                                <td><img src="../assets/uploads/movies/<?php echo $movie['poster']; ?>" style="width: 40px; height: 60px; object-fit: cover;"></td>
                                <td><?php echo $movie['title']; ?></td>
                                <td><?php echo $movie['username']; ?></td>
                                <td class="text-end">
                                    <a href="delete_movie.php?id=<?php echo $movie['movie_id']; ?>" class="btn btn-sm btn-danger rounded-3" onclick="return confirm('Delete this movie?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Manage Reviews -->
        <div class="glass-card p-4 rounded-4 mb-5 border-0 shadow-sm" style="background: rgba(255,255,255,0.03); backdrop-filter: blur(10px);">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <div class="avatar-circle-sm me-3" style="background: rgba(255,5,88,0.1); color: var(--primary-accent);">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h4 class="mb-0 text-white">Recent Reviews</h4>
                </div>
                <a href="../add_review.php" class="btn-review-minimal px-3 py-2 text-decoration-none">
                    <i class="fas fa-plus me-1"></i> Add Review
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive-modern">
                    <table class="table table-dark table-hover mb-0 align-middle border-0">
                        <thead class="text-muted small">
                            <tr>
                                <th class="border-0">Date</th>
                                <th class="border-0">User</th>
                                <th class="border-0">Movie</th>
                                <th class="border-0">Review</th>
                                <th class="border-0 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $reviews = $conn->query("SELECT r.*, u.username, m.title FROM reviews r JOIN users u ON r.user_id = u.user_id JOIN movies m ON r.movie_id = m.movie_id ORDER BY r.created_at DESC LIMIT 50");
                            while($review = $reviews->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?php echo date('M d', strtotime($review['created_at'])); ?></td>
                                <td><?php echo $review['username']; ?></td>
                                <td><?php echo $review['title']; ?></td>
                                <td><?php echo substr($review['review_text'], 0, 60) . '...'; ?></td>
                                <td class="text-end">
                                    <a href="delete_review.php?id=<?php echo $review['review_id']; ?>" class="btn btn-sm btn-danger rounded-3" onclick="return confirm('Delete this review?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Add Admin Modal -->
<div class="modal fade" id="addAdminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden" style="background: #161617; border: 1px solid rgba(255,5,88,0.2) !important;">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-800 text-white">Add New Administrator</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <p class="text-muted small mb-4">Create a new administrative account for LAZY-REVIEW dashboard.</p>
                    
                    <div class="mb-3">
                        <label class="auth-label small text-muted mb-2">Username</label>
                        <input type="text" name="username" class="auth-input-modern" placeholder="Enter username" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="auth-label small text-muted mb-2">Email Address</label>
                        <input type="email" name="email" class="auth-input-modern" placeholder="admin@example.com" required>
                    </div>
                    
                    <div class="mb-0">
                        <label class="auth-label small text-muted mb-2">Password</label>
                        <input type="password" name="password" class="auth-input-modern" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn-hero-outline py-2 px-4 rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_admin" class="btn-hero py-2 px-4 rounded-3 border-0">
                        <i class="fas fa-save me-1"></i> Create Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include($path_prefix . 'includes/footer.php'); ?>
