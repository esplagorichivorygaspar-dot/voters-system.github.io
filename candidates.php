<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['User_ID'])) { 
    header('Location: index.php'); 
    exit; 
}

$res = mysqli_query($conn, "SELECT * FROM candidate ORDER BY Candidate_ID ASC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Candidates - Voters Management</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <?php $page = basename($_SERVER['PHP_SELF']); ?>
  <div class="sidebar">
    <h2>VOTERS MANAGEMENT SYSTEM</h2>
    <a href="dashboard.php" class="<?= $page == 'dashboard.php' ? 'active' : '' ?>">📈Dashboard</a>
    <a href="voters.php" class="<?= $page == 'voters.php' ? 'active' : '' ?>">👥Voters</a>
    <a href="candidates.php" class="<?= $page == 'candidates.php' ? 'active' : '' ?>">🧑‍💼Candidates</a>
    <a href="partylist.php" class="<?= $page == 'partylist.php' ? 'active' : '' ?>">🏛️Party</a>
    <a href="election.php" class="<?= $page == 'election.php' ? 'active' : '' ?>">🗓️Election</a>
    <a href="vote.php" class="<?= $page == 'vote.php' ? 'active' : '' ?>">☑️Vote</a>
    <a href="logout.php" class="logout">Logout</a>
  </div>

  <div class="main">
    <h1>Candidates List</h1>
    <table>
      <thead>
        <tr>
          <th>Candidate_ID</th>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Candidate_Position</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($res)): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['Candidate_ID']); ?></td>
            <td><?php echo htmlspecialchars($row['Candidate_FName']); ?></td>
            <td><?php echo htmlspecialchars($row['Candidate_LName']); ?></td>
            <td><?php echo htmlspecialchars($row['Candidate_Position']); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
