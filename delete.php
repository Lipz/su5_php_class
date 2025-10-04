<?php 
require("db.php");

if(isset($_POST['delete_id'])) {
  // going to delete customer from db
  // $sql = "DELETE FROM customer WHERE customer_id=:id";
  $sql = "UPDATE customer set active=0 WHERE customer_id=:id";
    try {
      $stmt = $pdo->prepare($sql);
      $stmt->execute([':id' => $_POST['delete_id']]);
      header("Location: app.php");
  }catch (PDOException $e) {
      echo "❌ Query failed: " . $e->getMessage();
  }
}
