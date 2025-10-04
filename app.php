<?php

include 'db.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;  
$per_page = 25;
$total = 0; // 599;
$sql_get_total = "SELECT COUNT(*) as total FROM customer WHERE active=1";
try {
    $stmt_total = $pdo->query($sql_get_total);
    $total_row = $stmt_total->fetch();
    $total = $total_row->total;
    // echo "Total rows: " . $total;
} catch (PDOException $e) {
    echo "❌ Query failed get total: " . $e->getMessage();
}

$max_page = ceil($total / $per_page);
$start_row = ($page-1)*$per_page;
// page = 1 => start_row = 0
// page = 2 => start_row = 25
// page = 3 => start_row = 50
// page = n => start_row = (n-1)*25


// echo $start_row;
$keyword = (isset($_GET['search'])) ? '%' . $_GET['search'] . '%' : '%%' ;
$sql = "SELECT * FROM customer WHERE active=1";
// search
$sql .= " AND (first_name LIKE :search OR last_name LIKE :search) ";
// limit records per page
$sql .= " LIMIT :start_row,:per_page";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':search', $keyword);
    $stmt->bindValue(':search', $keyword);
    $stmt->bindValue(':start_row', (int)$start_row, PDO::PARAM_INT);
    $stmt->bindValue(':per_page', (int)$per_page, PDO::PARAM_INT);
    $stmt->execute();
    $customers = $stmt->fetchAll();
    
    // foreach ($customers as $customer) {
    //     echo "Customer ID: " . $customer->customer_id . ", Name: " . $customer->first_name . " " . $customer->last_name . "<br>";
    // }
} catch (PDOException $e) {
    echo "❌ Query failed get cutomers: " . $e->getMessage();
}
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PHP With DB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
      <div class="row">
        <div class="col-md-10">
          <h1>Customer List </h1>

          <!-- search form -->
          <form >
            <label>Search: 
              <input type="text" id="searchInput" 
                value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                name="search" />
              <button type="submit">search</button>
            </label>
            
          </form>

          <!-- end search form -->
          
          <ul>
            <?php foreach ($customers as $cus): ?>
              <li>
                <?= "$cus->customer_id - $cus->first_name $cus->last_name"; ?> 
                <a href=<?php echo "show.php?id=$cus->customer_id" ?> > detail</a>
                <a href=<?php echo "update.php?id=$cus->customer_id" ?>>update</a>
                <!-- <a href="delete.php">delete</a> -->
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="footer">
          <nav aria-label="...">
            <ul class="pagination pagination-sm">
              <?php for($i=1; $i<=$max_page; $i++): ?>
                <li class="page-item <?= ($i==$page) ? 'active' : '' ?>">
                  <a class="page-link" href="?page=<?=$i?>"><?= $i ?></a>
                </li>
              <?php endfor; ?>
              <!-- <li class="page-item active" aria-current="page">
                <span class="page-link">1</span>
              </li>
              <li class="page-item"><a class="page-link" href="??">2</a></li>
              <li class="page-item"><a class="page-link" href="??">3</a></li> -->
            </ul>
          </nav>
        </div>
      </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>
