<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Budget Tracker</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Budget Tracker</h4>
    </div>
    <div class="card-body">
      <form action="tracker.php" method="POST">
        <div class="mb-3">
          <label for="income" class="form-label">Total Income (₱)</label>
          <input type="number" step="0.01" class="form-control" id="income" name="income" required>
        </div>

        <h5 class="mt-4">Allocate Budget</h5>
        <div class="mb-3">
          <label for="savings" class="form-label">Savings (₱)</label>
          <input type="number" step="0.01" class="form-control" id="savings" name="savings" required>
        </div>
        <div class="mb-3">
          <label for="food" class="form-label">Food (₱)</label>
          <input type="number" step="0.01" class="form-control" id="food" name="food" required>
        </div>
        <div class="mb-3">
          <label for="transport" class="form-label">Transportation (₱)</label>
          <input type="number" step="0.01" class="form-control" id="transport" name="transport" required>
        </div>
        <div class="mb-3">
          <label for="others" class="form-label">Others (₱)</label>
          <input type="number" step="0.01" class="form-control" id="others" name="others" required>
        </div>

        <button type="submit" class="btn btn-primary">Calculate</button>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
