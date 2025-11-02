<?php
session_start();
include 'db.php';

if (!isset($_SESSION['User_ID'])) {
    header("Location: index.php");
    exit;
}

// ==== COUNT TOTALS ====
function getCount($conn, $table) {
    $query = "SELECT COUNT(*) AS total FROM $table";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

$totalVoters = getCount($conn, 'voters');
$totalCandidates = getCount($conn, 'candidate');
$totalParty = getCount($conn, 'party');
$totalElection = getCount($conn, 'election');
$totalVote = getCount($conn, 'vote');

// ==== COUNT VOTERS WHO HAVE VOTED ====
$votedQuery = "SELECT COUNT(DISTINCT Voter_ID) AS total FROM vote";
$votedResult = mysqli_query($conn, $votedQuery);
$votedRow = mysqli_fetch_assoc($votedResult);
$totalVoted = $votedRow['total'];

// ==== TOTAL NO VOTES ====
$totalNoVote = $totalVoters - $totalVoted;

// ==== VOTES PER CANDIDATE ====
$candidateVotes = [];
$sqlCandidates = "
    SELECT 
        CONCAT(c.Candidate_FName, ' ', c.Candidate_LName) AS name, 
        c.Candidate_Position AS position,
        COUNT(v.Vote_ID) AS total
    FROM vote v
    LEFT JOIN candidate c ON v.Candidate_ID = c.Candidate_ID
    GROUP BY c.Candidate_ID
";
$result1 = mysqli_query($conn, $sqlCandidates);
while ($row = mysqli_fetch_assoc($result1)) {
    $candidateVotes[] = $row;
}

// ==== VOTES PER PARTY ====
$partyVotes = [];
$sqlParties = "
    SELECT 
        p.Party_Name AS name, 
        COUNT(v.Vote_ID) AS total
    FROM vote v
    LEFT JOIN party p ON v.Party_ID = p.Party_ID
    GROUP BY p.Party_ID
";
$result2 = mysqli_query($conn, $sqlParties);
while ($row = mysqli_fetch_assoc($result2)) {
    $partyVotes[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Voters Management</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 30px;
        }
        .chart-box {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            max-width: 800px;
            width: 100%;
            text-align: center;
        }
        .chart-box h2 {
            color: #0b57d0;
            font-size: 20px;
            text-align: center;
            margin-bottom: 12px;
        }
        canvas {
            width: 100% !important;
            max-height: 320px;
        }
    </style>
</head>
<body>
    <!-- ===== Sidebar ===== -->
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

    <!-- ===== Main Section ===== -->
    <div class="main">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['User_Role']); ?>!</h1>

        <!-- Totals -->
        <div class="cards">
            <div class="card"><h3>Total Voters</h3><p><?php echo $totalVoters; ?></p></div>
            <div class="card"><h3>Total Voted</h3><p><?php echo $totalVoted; ?></p></div>
            <div class="card"><h3>Total No Votes</h3><p><?php echo $totalNoVote; ?></p></div>
            <div class="card"><h3>Total Candidates</h3><p><?php echo $totalCandidates; ?></p></div>
            <div class="card"><h3>Total Parties</h3><p><?php echo $totalParty; ?></p></div>
            <div class="card"><h3>Total Elections</h3><p><?php echo $totalElection; ?></p></div>
            <div class="card"><h3>Total Votes</h3><p><?php echo $totalVote; ?></p></div>
        </div>

        <!-- Charts (centered and larger) -->
        <div class="chart-container">
            <div class="chart-box">
                <h2>📊 Votes per Candidate</h2>
                <canvas id="candidateChart"></canvas>
            </div>

            <div class="chart-box">
                <h2>🏛️ Votes per Party</h2>
                <canvas id="partyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- ===== Chart Scripts ===== -->
    <script>
        // --- Candidate Chart ---
        const candidateNames = <?php echo json_encode(array_column($candidateVotes, 'name')); ?>;
        const candidateTotals = <?php echo json_encode(array_column($candidateVotes, 'total')); ?>;
        const candidatePositions = <?php echo json_encode(array_column($candidateVotes, 'position')); ?>;

        new Chart(document.getElementById('candidateChart'), {
            type: 'bar',
            data: {
                labels: candidateNames,
                datasets: [{
                    label: 'Votes',
                    data: candidateTotals,
                    backgroundColor: 'rgba(11, 87, 208, 0.6)',
                    borderColor: 'rgba(11, 87, 208, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const position = candidatePositions[context.dataIndex] || 'No position';
                                const votes = context.formattedValue;
                                return `${context.label} (${position}): ${votes} votes`;
                            }
                        }
                    }
                },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });

        // --- Party Chart ---
        const partyNames = <?php echo json_encode(array_column($partyVotes, 'name')); ?>;
        const partyTotals = <?php echo json_encode(array_column($partyVotes, 'total')); ?>;

        new Chart(document.getElementById('partyChart'), {
            type: 'pie',
            data: {
                labels: partyNames,
                datasets: [{
                    data: partyTotals,
                    backgroundColor: [
                        'rgba(11, 87, 208, 0.6)',
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)'
                    ]
                }]
            },
            options: {
                plugins: {
                    tooltip: { 
                        callbacks: { 
                            label: ctx => `${ctx.label}: ${ctx.formattedValue} votes` 
                        } 
                    },
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
</body>
</html>
