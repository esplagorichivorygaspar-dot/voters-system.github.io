<?php
include("db.php");
session_start();

// Redirect if not logged in
if (!isset($_SESSION['User_ID'])) {
    header("Location: index.php");
    exit;
}

// Fetch all vote records with proper relationships (removed position)
$query = "
SELECT 
    v.Vote_ID,
    CONCAT(vt.Voter_FName, ' ', vt.Voter_LName) AS Voter_Name,
    CONCAT(c.Candidate_FName, ' ', c.Candidate_LName) AS Candidate_Name,
    p.Party_Name,
    e.Election_Name,
    u.Username AS User_Name
FROM vote v
LEFT JOIN voters vt ON v.Voter_ID = vt.Voter_ID
LEFT JOIN candidate c ON v.Candidate_ID = c.Candidate_ID
LEFT JOIN party p ON v.Party_ID = p.Party_ID
LEFT JOIN election e ON v.Election_ID = e.Election_ID
LEFT JOIN users u ON v.User_ID = u.User_ID
ORDER BY v.Vote_ID ASC
";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// ==== Voting Summary ====
$total_voters_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM voters");
$total_voters_row = mysqli_fetch_assoc($total_voters_query);
$total_voters = $total_voters_row['total'];

$total_voted_query = mysqli_query($conn, "SELECT COUNT(DISTINCT Voter_ID) AS total FROM vote");
$total_voted_row = mysqli_fetch_assoc($total_voted_query);
$total_voted = $total_voted_row['total'];

$total_no_vote = $total_voters - $total_voted;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Vote Records</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <?php $page = basename($_SERVER['PHP_SELF']); ?>

  <!-- ===== Sidebar ===== -->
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

  <!-- ===== Main Content ===== -->
  <div class="main">
    <h1>Vote Records</h1>

    <!-- Vote Records Table -->
    <table>
      <thead>
        <tr>
          <th>Vote ID</th>
          <th>Voter Name</th>
          <th>Candidate Name</th>
          <th>Party</th>
          <th>Election</th>
          <th>User</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?= htmlspecialchars($row['Vote_ID']); ?></td>
            <td><?= htmlspecialchars($row['Voter_Name']); ?></td>
            <td><?= htmlspecialchars($row['Candidate_Name']); ?></td>
            <td><?= htmlspecialchars($row['Party_Name']); ?></td>
            <td><?= htmlspecialchars($row['Election_Name']); ?></td>
            <td><?= htmlspecialchars($row['User_Name']); ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

</body>
</html>
