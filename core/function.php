<?php 

session_start();
require "../db.php";
require "../email.php";

// register new user 
if(isset($_POST['register'])) {
  $name = isset($_POST['username']) ? $_POST['username']  : "";
  $email = isset($_POST['email']) ? $_POST['email']  : "";
  $password = isset($_POST['password']) ? $_POST['password']  : "";
  $repassword = isset($_POST['repassword']) ? $_POST['repassword']  : "";
  
  // to be validate form data ...
    // if wrong validate return back to register with message error.
  
  $token = rand(100000, 999999);
  $sql = "INSERT INTO users (`username`, `email`, `password`, `token`) VALUES (:username, :email, :pass, :token)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([
        ':username' => $name, 
        ':email' => $email,
        ':pass' => $password,
        ':token' => $token
      ]);
  if(sendOTP($email,$token)){
      $_SESSION['email'] = $email;
      header("LOCATION: ../confirmation.php");
  }

}

// confirmation code verify
if(isset($_POST['confirmation'])){
  // validation if empty code 1-6 ?
  $code = $_POST["code-1"] . $_POST["code-2"] . $_POST["code-3"] . $_POST["code-4"] . $_POST["code-5"] . $_POST["code-6"];
  $email = $_POST["email"];
  // $email = "hengphilippe@hotmail.com";
  // echo $email;

  $sqldata = "SELECT * FROM users WHERE email= :email AND token = :code";
  try {
      $stmt = $pdo->prepare($sqldata);
      $stmt->execute([ 
            ':email' => $email,
            ':code' => $code
          ]);
      $user = $stmt->fetch();

      if($user) {
        // update status from 0 -> 1;
        $update = "UPDATE users SET token=NULL, status=1 WHERE id= :id";
        // echo $user->id;
        $stmt_update = $pdo->prepare($update);
        // print_r($stmt_update);
        $stmt_update->execute([ 
            ':id' => $user->id,
          ]);
        // redirect to dashboard 
        echo "we going to dashboard";
      }
  }catch (PDOException $e) {
      echo "❌ Query failed: " . $e->getMessage();
  }
  
}
