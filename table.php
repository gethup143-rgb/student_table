<?php
$students = [
    [
        'stdNo' => '20003',
        'stdName' => 'Ahmed Ali',
        'stdEmail' => 'ahmed@gmail.com',
        'stdGAP' => 88.7,
    ],
    [
        'stdNo' => '30304',
        'stdName' => 'Mona Khalid',
        'stdEmail' => 'mona@gmail.com',
        'stdGAP' => 78.5,
    ],
    [
        'stdNo' => '10002',
        'stdName' => 'Bilal Hmaza',
        'stdEmail' => 'bilal@gmail.com',
        'stdGAP' => 98.7,
    ],
    [
        'stdNo' => '10005',
        'stdName' => 'Said Ali',
        'stdEmail' => 'said@gmail.com',
        'stdGAP' => 98.7,
    ],
    [
        'stdNo' => '10007',
        'stdName' => 'Mohammed Ahmed',
        'stdEmail' => 'mohamed@gmail.com',
        'stdGAP' => 98.7,
    ]
];
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bootstrap Table</title>
  <!-- Link Bootstrap -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body>

  <div class="container">
    <h2 class="text-center">Students Table</h2>

    <table class="table table-striped">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">Student No</th>
          <th scope="col">Name</th>
          <th scope="col">Email</th>
          <th scope="col">GAP</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <th scope="row">1</th>
          <td>20003</td>
          <td>Ahmed Ali</td>
          <td>ahmed@gmail.com</td>
          <td>88.7</td>
        </tr>
        <tr>
          <th scope="row">2</th>
          <td>230304</td>
          <td>Mone Khalid</td>
          <td>mona@gmail.com</td>
          <td>78.5</td>
        </tr>
        <tr>
          <th scope="row">3</th>
          <td>10002</td>
          <td>Bilal Hmaza</td>
          <td>bilal@gmail.com</td>
          <td>98.7</td>
        </tr>
        <tr>
          <th scope="row">4</th>
          <td>10005</td>
          <td>Said Ali</td>
          <td>said@gmail.com</td>
          <td>98.7</td>
        </tr>
        <tr>
          <th scope="row">5</th>
          <td>10007</td>
          <td>Mohammed Ahmed</td>
          <td>mohamed@gmail.com</td>
          <td>98.7</td>
        </tr>
      </tbody>
    </table>
        <h6 class="text-center">Student Number : 5 </h6>
  </div>

</body>
</html>

