<?php include "./includes/header.php"; ?>

<div class="container mt-4">
    <div class="row mb-4 text-center">
        <h1 class="text-center fw-bold ">Home Page</h1><hr>
        <div class="col-4 border-end">
            <p class="text-muted ">Teams</p>
            <h3><?= $pdo->query("SELECT COUNT(id) FROM teams")->fetchColumn() ?></h3>
        </div>
        <div class="col-4 border-end">
            <p class="text-muted ">Matches</p>
            <h3><?= $pdo->query("SELECT COUNT(id) FROM matches WHERE team1_goals ")->fetchColumn() ?></h3>
        </div>
        <div class="col-4">
            <p class="text-muted ">Goals</p>
            <h3 class="text-success"><?= $pdo->query("SELECT SUM(team1_goals + team2_goals) FROM matches")->fetchColumn() ?></h3>
        </div>
    </div>

    <div class="row">
        <div class="col-md-7">
            <h5 class="fw-bold mb-3">LEAGUE TABLE</h5>
            <table class="table table-bordered text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-start">Team</th>
                        <th>GD</th>
                        <th>Pts</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                   
                    $teams = $pdo->query("SELECT class_name, points, (goals_scored - goals_aginest) as gd FROM teams ORDER BY points DESC LIMIT 3");
                    foreach ($teams as $team): ?>
                        <tr>
                            <td class="text-start fw-bold text-primary"><?= $team['class_name'] ?></td>
                            <td><?= $team['gd'] ?></td>
                            <td class="fw-bold"><?= $team['points'] ?></td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
                <a href="standings.php" class="btn btn-outline-dark">Standings Details</a>

        </div>

        <div class="col-md-5">
            <h5 class="fw-bold mb-3">LAST RESULTS</h5>
            <?php
            $results = $pdo->query("SELECT m.*, t1.class_name as team1, t2.class_name as team2 
                                    FROM matches m 
                                    JOIN teams t1 ON m.team1_id = t1.id 
                                    JOIN teams t2 ON m.team2_id = t2.id 
                                    WHERE m.team1_goals  
                                    ORDER BY m.match_date DESC LIMIT 3");

            foreach ($results as $res):
                $g1 = $res['team1_goals'];
                $g2 = $res['team2_goals'];
            ?>
                <div class="card mb-3 ">
                    <div class="card-body p-2 border rounded">
                        <div class="row align-items-center text-center g-0">
                            <div class="col-4 text-primary fw-bold"><?= $res['team1'] ?></div>
                            <div class="col-4 h5 mb-0"><?= $g1 ?> - <?= $g2 ?></div>
                            <div class="col-4 text-danger fw-bold"><?= $res['team2'] ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <a href="matches.php" class="btn btn-outline-primary">Matches Details</a>
        </div>
    </div>
</div>

<?php include "./includes/footer.php"; ?>