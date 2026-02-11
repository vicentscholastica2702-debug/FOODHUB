<?php
session_start();
require "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../STRUCTURE/index.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];

/* Check if logged-in user is admin */
$role_check = $conn->prepare("SELECT role FROM users WHERE user_id = ?");
$role_check->bind_param("i", $current_user_id);
$role_check->execute();
$role_check->bind_result($role);
$role_check->fetch();
$role_check->close();

if ($role !== 'admin') {
    die("Access denied. Admins only.");
}


    //Handle Delete Request


if (isset($_GET['delete'])) {

    $delete_id = intval($_GET['delete']);

    // Prevent admin deleting himself
    if ($delete_id !== $current_user_id) {

        // Get profile image path first
        $img_stmt = $conn->prepare("SELECT profile_picture FROM users WHERE user_id = ?");
        $img_stmt->bind_param("i", $delete_id);
        $img_stmt->execute();
        $img_stmt->bind_result($profile_path);
        $img_stmt->fetch();
        $img_stmt->close();

        // Delete user
        $del_stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $del_stmt->bind_param("i", $delete_id);
        $del_stmt->execute();
        $del_stmt->close();

        // Delete profile image file (if exists)
        if (!empty($profile_path) && file_exists($profile_path)) {
            unlink($profile_path);
        }

        header("Location: adminDB.php");
        exit();
    }
}


   // Fetch All Users

$result = $conn->query("SELECT user_id, email, profile_picture, role FROM users ORDER BY user_id DESC");

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}


.header {
    background: linear-gradient(135deg, #ff6b35, #f7931e);
    color: white;
    padding: 15px 30px;
    font-size: 24px;   
    font-weight: bold;

    display: flex;                 
    justify-content: space-between;
    align-items: center;           
}

.logout-btn {
    text-decoration: none;
    padding: 8px 15px;
    background: crimson;
    color: white;
    border-radius: 5px;
    font-size: 16px;
}

    .logout-btn:hover {
        background: #c62828;
    }

.container {
    padding: 30px;
    
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

th {
    background: #ff6b35;
    color: white;
}

tr:hover {
    background: #f1f1f1;
}

.profile-img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}

.delete-btn {
    padding: 6px 10px;
    background: #e53935;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 13px;
}

.delete-btn:hover {
    background: #c62828;
}

.role-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
}

.admin {
    background: #2563eb;
    color: white;
}

.user {
    background: #6b7280;
    color: white;
}
footer {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background: #333;
    color: white;
    text-align: center;
    padding: 0px;
}

footer p {
    transition: color 0.3s;
}

footer p:hover {
    color: #ff6b35;
}

</style>

</head>
<body>

<div class="header">
    ScLr FoOD HuB Admin Dashboard
    <a href="logout.php" class="logout-btn">Logout</a>
</div>
<div class="container">

<table>
    <tr>
        <th>ID</th>
        <th>Profile</th>
        <th>Email</th>
        <th>Role</th>
        <th>Action</th>
    </tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>
    <td><?php echo $row['user_id']; ?></td>

    <td>
        <img src="<?php echo htmlspecialchars($row['profile_picture']); ?>" 
             class="profile-img">
    </td>

    <td><?php echo htmlspecialchars($row['email']); ?></td>

    <td>
        <span class="role-badge <?php echo $row['role']; ?>">
            <?php echo strtoupper($row['role']); ?>
        </span>
    </td>

    <td>
        <?php if($row['user_id'] != $current_user_id): ?>
            <a href="adminDB.php?delete=<?php echo $row['user_id']; ?>" 
               class="delete-btn"
               onclick="return confirm('Are you sure you want to delete this user?');">
               Delete
            </a>
        <?php else: ?>
            —
        <?php endif; ?>
    </td>
</tr>

<?php endwhile; ?>

</table>

</div>
 <footer>
        <div class="container">
            <p>ScLr FOoD HuB © 2026 All Rights Reserved</p>
        </div>
 </footer>

</body>
</html>
