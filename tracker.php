<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Budget Result</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $income     = $_POST['income'];
    $savings    = $_POST['savings'];
    $food       = $_POST['food'];
    $transport  = $_POST['transport'];
    $others     = $_POST['others'];

    $total_expenses = $savings + $food + $transport + $others;
    $balance = $income - $total_expenses;
} else {
    echo "<div class='alert alert-danger'>Please input data to continue.</div>";
    exit;
}
?>
<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-success text-white">
      <h4 class="mb-0">Budget Summary</h4>
    </div>
    <div class="card-body">
      <ul class="list-group">
        <li class="list-group-item"><strong>Total Income:</strong> ₱<?php echo number_format($income, 2); ?></li>
        <li class="list-group-item"><strong>Savings:</strong> ₱<?php echo number_format($savings, 2); ?></li>
        <li class="list-group-item"><strong>Food:</strong> ₱<?php echo number_format($food, 2); ?></li>
        <li class="list-group-item"><strong>Transportation:</strong> ₱<?php echo number_format($transport, 2); ?></li>
        <li class="list-group-item"><strong>Others:</strong> ₱<?php echo number_format($others, 2); ?></li>
        <hr>
        <li class="list-group-item"><strong>Total Expenses:</strong> ₱<?php echo number_format($total_expenses, 2); ?></li>
        <li class="list-group-item"><strong>Remaining Balance:</strong> 
          <?php 
          if ($balance >= 0) {
              echo "<span style='color:green; font-weight:bold;'>₱" . number_format($balance, 2) . "</span>";
          } else {
              echo "<span style='color:red; font-weight:bold;'>₱" . number_format($balance, 2) . "</span>";
          }
          ?>
        </li>
      </ul>

      <div class="mt-4">
        <a href="budget_tracker.php" class="btn btn-primary">Back</a>
        <button onclick="window.print()" class="btn btn-success">Print Report</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
