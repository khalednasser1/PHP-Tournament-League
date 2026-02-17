<?php include "./includes/header.php" ?>
<div class="container">
    <h1 class="bg-primary text-white p-3 rounded">Matches Schedule</h1>
    <div class="row">
        <div class="col-6">
            <h5 class="bg-secondary text-white p-1 rounded">Past Matches <i class="fas fa-history"></i></h5>
            <?php
            $past_matches = $pdo->query("
                    SELECT 
    matches.id,
    matches.match_date,
    t1.class_name AS team1_name,
    t2.class_name AS team2_name,
    matches.team1_goals,
    matches.team2_goals
FROM matches
JOIN teams AS t1 ON matches.team1_id = t1.id
JOIN teams AS t2 ON matches.team2_id = t2.id
WHERE matches.match_date <= NOW()
ORDER BY matches.match_date desc;
                    ");
            foreach ($past_matches as $past_match) {
            ?>
                <div class="card p-3 m-2">
                    <div class="row">
                        <div class="col-3">
                            <p class="fw-bold text-primary"><?= $past_match['team1_name'] ?></p>
                        </div>
                        <div class="col-3">
                            <p class="m-1"><?= $past_match['team1_goals'] ?> - <?= $past_match['team2_goals'] ?></p>
                        </div>
                        <div class="col-3">
                            <p class="fw-bold text-danger"><?= $past_match['team2_name'] ?></p>
                        </div>
                        <div class="col-3">
                            <p class="bg-primary text-light  rounded"><i class="fas fa-calendar"></i><?= $past_match['match_date'] ?></p>
                        </div>
                        <span class="badge  <?php
                            $g1 = (int)$past_match['team1_goals'];
                            $g2 = (int)$past_match['team2_goals'];
                            if ($g1 > $g2) echo 'bg-success';
                            elseif ($g1 < $g2) echo 'bg-success'; 
                            else echo 'bg-secondary';
                            ?>">
                            <?php
                            if ($g1 > $g2) {
                                echo $past_match['team1_name'] . " Won!";
                            } elseif ($g1 < $g2) {
                                echo $past_match['team2_name'] . " Won!";
                            } else {
                                echo "Draw!";
                            }
                            ?>
                           
                        </span>
                    </div>
                </div>
            <?php } ?>
        </div>
        <div class="col-6">
            <h5 class="bg-success text-white p-1 rounded">Upcoming Matches <i class="fas fa-calendar-plus"></i></h5>
            <?php
            $upcoming_matches = $pdo->query("
                    SELECT 
    matches.id,
    matches.match_date,
    t1.class_name AS team1_name,
    t2.class_name AS team2_name,
    matches.team1_goals,
    matches.team2_goals
FROM matches
JOIN teams AS t1 ON matches.team1_id = t1.id
JOIN teams AS t2 ON matches.team2_id = t2.id
WHERE matches.match_date > NOW()
ORDER BY matches.match_date ASC;
                    ");
            foreach ($upcoming_matches as $upcoming_match) {
            ?>
                <div class="card p-3 m-2">
                    <div class="row">
                        <div class="col-3">
                            <p class="fw-bold text-primary"><?= $upcoming_match['team1_name'] ?></p>
                        </div>
                        <div class="col-3">
                            <p class="m-1 ">Vs</p>
                        </div>
                        <div class="col-3">
                            <p class="fw-bold text-danger"><?= $upcoming_match['team2_name'] ?></p>
                        </div>
                        <div class="col-3">
                            <p class="bg-primary text-light  rounded"><i class="fas fa-calendar"></i><?= $upcoming_match['match_date'] ?></p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<?php include "./includes/footer.php" ?>