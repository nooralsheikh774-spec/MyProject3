<?php
// بيانات الطلاب
$students = [
    [ 'stdNo'=> '20003', 'stdName' => 'Ahmed Ali', 'stdEmail' => 'ahmed@gmail.com',  'stdGAP'=> 88.7],
    ['stdNo' => '30304', 'stdName'  => 'Mona Sami', 'stdEmail' => 'mona@gmail.com', 'stdGAP'=> 78.5],
    [ 'stdNo' => '10062',  'stdName'=> 'Bilal Hamza', 'stdEmail' => 'bilal@gmail.com', 'stdGAP'=> 98.7],
    [ 'stdNo' => '10005',  'stdName' => 'Said Ali', 'stdEmail' => 'said@gmail.com',  'stdGAP' => 98.7],
    [ 'stdNo' => '10007',   'stdName' => 'Gad Omar','stdEmail'=> 'jad@gmail.com','stdGAP'=> 98.7], 
];

$total = count($students);
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title>Student schedule </title>
<!--استدعاء البوتستراب -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<!-- شكل الجدول -->
<body class="bg-light p-4">

<div class="container">
  <h1 class="mb-4"><i class="bi bi-people-fill"></i> Students Data:</h1>

  <table class="table table-striped  table-hover">
    <thead>
      <tr>
        <th> Students Number</th>
        <th>Name</th>
        <th> Email</th>
        <th>GPA</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($students as $st): ?>
        <tr>
          <td><?=  htmlspecialchars($st['stdNo']) ?></td>
          <td><?= htmlspecialchars ($st['stdName']) ?></td>
          <td><?= htmlspecialchars ($st['stdEmail']) ?></td>
          <td><?= number_format($st['stdGAP'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="alert alert-info ">
    Number of Students: <?= $total ?>
  </div>
</div>

</body>
</html>
