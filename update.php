<?php

require 'db.php';

$id = $_GET['id'] ?? null;
if($id) {
  $sql = "SELECT * FROM customer WHERE customer_id = :id";
  try {
      $stmt = $pdo->prepare($sql);
      $stmt->execute([':id' => $id]);
      $customer = $stmt->fetch(); 
      // print_r($customer);
  }catch (PDOException $e) {
      echo "❌ Query failed: " . $e->getMessage();
  }

}else {
  echo "No customer ID provided.";
}

if(isset($_POST['update_id'])) {
  // going to update customer in db
  $sql = "UPDATE customer SET first_name = :firstname, last_name = :lastname WHERE customer_id = :id";
  try {
      $stmt = $pdo->prepare($sql);
      $stmt->execute([
          ':firstname' => $_POST['firstname'],
          ':lastname' => $_POST['lastname'],
          ':id' => $_POST['update_id']
      ]);
      header("Location: app.php");
  } catch (PDOException $e) {
      echo "❌ Update failed: " . $e->getMessage();
  }
}


?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Datail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
      <div class="row">
        <div class="col-md-6">
            <?php if($customer): ?>
              <h3>Customer ID : <?= $customer->customer_id; ?></h3>
              <form method="post">
                <input type="hidden" name="update_id" value="<?= $customer->customer_id ?>" />
                <div class="mb-3">
                  <label for="firstname" class="form-label">FirstName</label>
                  <input type="text" class="form-control" name="firstname" value="<?= $customer->first_name ?>">
                </div>
                <div class="mb-3">
                  <label for="firstname" class="form-label">LastName</label>
                  <input type="text" class="form-control" name="lastname" value="<?= $customer->last_name ?>">
                </div>
                <div class="mb-3">
                  <label for="firstname" class="form-label">Email</label>
                  <input type="email" class="form-control" name="email" readonly value="<?= $customer->email ?>">
                </div>
                <a class="btn btn-warning" href="app.php" >Cancel</a>
                <button class="btn btn-danger">Save Change</button>
              </form>
             
            <?php else:?>
              <h1>Customer Not Found</h1>
            <?php endif ?>
        </div>
      </div>
    </div>
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>
