<?php include "./includes/header.php" ?>

<h1 class="bg-primary text-white p-3 rounded">Tournament Standings</h1>

<table class="table table-hover table-bordered my-2 text-center">
    <tr>
        <th>#</th>
        <th>Team</th>
        <th>P</th>
        <th>W</th>
        <th>D</th>
        <th>L</th>
        <th>GF</th>
        <th>GA</th>
        <th>GD</th>
        <th class="text-primary">Pts</th>
    </tr>
    <tbody>
        <?php
        $teams = $pdo->query("SELECT  teams.id,teams.class_name, COUNT(matches.id) AS Matches_Played ,
SUM(
(matches.team1_goals>matches.team2_goals) AND (matches.team1_id=teams.id) OR
(matches.team2_goals>matches.team1_goals) AND (matches.team2_id=teams.id) 
) AS wins ,
SUM(
(matches.team1_goals<matches.team2_goals) AND (matches.team1_id=teams.id) OR
(matches.team2_goals<matches.team1_goals) AND (matches.team2_id=teams.id) 
) AS loses ,
SUM(
(matches.team1_goals=matches.team2_goals) AND (matches.team1_id=teams.id) OR
(matches.team2_goals=matches.team1_goals) AND (matches.team2_id=teams.id) 
) AS Draw ,
teams.goals_scored AS Goal_Scored,teams.goals_aginest AS Goal_Against ,
teams.points,
(teams.goals_scored-teams.goals_aginest) AS Goal_Difference
FROM teams 
LEFT JOIN matches 
ON teams.id = matches.team1_id OR teams.id = matches.team2_id 
GROUP BY teams.class_name, teams.goals_scored, teams.goals_aginest 
ORDER BY teams.points DESC
");
        foreach ($teams as $team) { ?>
            <tr>
                <td><?= $team['id'] ?></td>
                <td><?= $team['class_name'] ?></td>
                <td><?= $team['Matches_Played'] ?></td>
                <td><?= $team['wins'] ?></td>
                <td><?= $team['Draw'] ?></td>
                <td><?= $team['loses'] ?></td>
                <td><?= $team['Goal_Scored'] ?></td>
                <td><?= $team['Goal_Against'] ?></td>
                <td><?= $team['Goal_Difference'] ?></td>
                <td class="text-primary"><?= $team['points'] ?></td>
            </tr>
        <?php }
        ?>
    </tbody>
</table>

<h5 class="fw-bold">Legend:</h5>
<ul class="">
    <li class=""><b>P:</b> Matches
        Played</li>
    <li class=""><b>W:</b> Wins</li>
    <li class=""><b>D:</b> Draws</li>
    <li class=""><b>L:</b> Losses</li>
    <li class=""><b>GF:</b> Goals For</li>
    <li class=""><b>GA:</b> Goals Against</li>
    <li class=""><b>GD:</b> Goal Difference</li>
    <li class=""><b>Pts:</b> Points</li>
</ul>

<?php include "./includes/footer.php" ?>