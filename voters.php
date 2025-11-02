<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['User_ID'])) {
    header('Location: index.php');
    exit;
}

$res = mysqli_query($conn, "SELECT * FROM voters ORDER BY Voter_ID ASC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Voters - Voters Management</title>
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
    <h1>Voters List</h1>

    <!-- Voter Records Table -->
    <table>
      <thead>
        <tr>
          <th>Voter_ID</th>
          <th>First Name</th>
          <th>Last Name</th>
          <th>Birth_Date</th>
          <th>Gender</th>
          <th>Contact</th>
          <th>Barangay</th>
          <th>Municipality</th>
          <th>Province</th>
          <th>Precinct_No</th>
          <th>Registration_Date</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($res)): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['Voter_ID']); ?></td>
            <td><?php echo htmlspecialchars($row['Voter_FName']); ?></td>
            <td><?php echo htmlspecialchars($row['Voter_LName']); ?></td>
            <td><?php echo htmlspecialchars($row['Birth_Date']); ?></td>
            <td><?php echo htmlspecialchars($row['Gender']); ?></td>
            <td><?php echo htmlspecialchars($row['Voter_ContactNum']); ?></td>
            <td><?php echo htmlspecialchars($row['Barangay']); ?></td>
            <td><?php echo htmlspecialchars($row['Municipality']); ?></td>
            <td><?php echo htmlspecialchars($row['Province']); ?></td>
            <td><?php echo htmlspecialchars($row['Precinct_No']); ?></td>
            <td><?php echo htmlspecialchars($row['Registration_Date']); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
