<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title><?= $pageTitle ?? 'Tournament' ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand" href="index.php">🏆 We School Tournament</a>

<a href="teams.php" class="text-white">Teams</a>
<a href="matches.php" class="text-white ms-3">Matches</a>
<a href="players.php" class="text-white ms-3">Players</a>
<a href="standings.php" class="text-white ms-3">Standings</a>
<a href="schedule.php" class="text-white ms-3">Schedule</a>
</nav>

<div class="container mt-4">