<?php

require 'db.php';

$id = $_GET['id'] ?? null;
if($id) {
  $sql = "SELECT * FROM customer WHERE customer_id = :id";
  try {
      $stmt = $pdo->prepare($sql);
      $stmt->execute([':id' => $id]);
      $customer = $stmt->fetch(); 
  }catch (PDOException $e) {
      echo "❌ Query failed: " . $e->getMessage();
  }

}else {
  echo "No customer ID provided.";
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
        <div class="col-md-10">
            <?php if($customer): ?>
              <h3><?php echo "$customer->first_name $customer->last_name" ?></h3>
              <p>Customer ID: <?= $customer->customer_id ?></p>
              <p>Email: <?= $customer->email ?></p>
              <p>Address (to be got name ): <?= $customer->address_id ?></p>
              <p>Created : <?= $customer->create_date ?></p>
              
              
              <form method="post" action="delete.php">
                <input type="hidden" name="delete_id" value="<?= $customer->customer_id ?>" />
                <a href="app.php" class="btn btn-primary">Back to List</a>
                <button class="btn btn-danger">Delete</button>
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
