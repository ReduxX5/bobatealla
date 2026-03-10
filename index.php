<?php
  session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome</title>
  <link rel="stylesheet" href="../bobatealla/mycss.css">
  <script src="https://kit.fontawesome.com/fe24babdaf.js" crossorigin="anonymous"></script>
  <script src="../myjs.js"></script>
  <script src="https://unpkg.com/scrollreveal"></script>
</head>
<body>
  <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "mp2";

    $conn = new mysqli($servername, $username, $password);
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    $sql = "CREATE DATABASE IF NOT EXISTS mp2";

    $conn = new mysqli($servername, $username, $password, $dbname);

    $sql = "CREATE TABLE IF NOT EXISTS 0rder (
      ID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      USER VARCHAR(255) NOT NULL,
      PROD_SERVICE VARCHAR(255) NOT NULL,
      QUANTITY INT
    )";

    $conn->query($sql); 

    $USERErr = "";
    $USER = $PROD_SERV = $QUANTITY = "";
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      if (empty($_POST["USER"])) {
        $USERErr = "Name is required";
      } else {
        $_SESSION["USER"] = test_input($_POST["USER"]);
      }
    }

    $Welcome = 'Welcome, ' . $_SESSION["USER"] . '!';
    
    function test_input($data) {
      $data = trim($data);
      $data = stripslashes($data);
      $data = htmlspecialchars($data);
      return $data;
    }
  ?>

  <section class="section1" id="home">
    <div class="color"></div>
    <div class="color"></div>
    <div class="color"></div>
    <div class="box">
      <div class="square" style="--i:0;"></div>
      <div class="square" style="--i:1;"></div>
      <div class="square" style="--i:2;"></div>
      <div class="square" style="--i:3;"></div>
      <div class="square" style="--i:4;"></div>
      <div class="container">
        <div class="form">
          <h1 id="hey">Hi! What's your name?</h1>
          <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" >
            <div class="inputBox">
              <input type="text" placeholder="Username" id="USER" name="USER" value="<?php echo $_SESSION["USER"]; ?>">
              <span class="error">* <?php echo $USERErr;?></span>
            </div>
            <div class="inputBox">
              <input type="submit" value="LogIn" id="SUBMIT">
            </div>
            <h1> <?php echo $Welcome; ?></h1>
          </form>
        </div>
      </div>
    </div>
  </section>

  
  <section class="section4">
    <div class="navbar">
      <ul>
        <li value="0"><a value="0" href="#home"><i class="fa-solid fa-house"></i></a></li>
        <li value="1"><a value="1" href="#about"><i class="fa-solid fa-address-card"></i></a></li>
        <li value="2"><a value="2" href="#menu"><i class="fa-solid fa-plus"></i></a></li>
        <li value="3"><a value="3" href="#cart"><i class="fa-solid fa-cart-shopping"></i></a></li>
        <li value="4"><a value="4" href="#contact"><i class="fa-solid fa-circle-question"></i></a></li>
        <div id="circle"><i class="fa-solid fa-house"></i></div>
      </ul>
    </div>
  </section>


  <section class="section5" id="about">
    <div class="color"></div>
    <div class="color"></div>
    <div class="color"></div>
    <div class="aboutt">
      <h1>About the Business</h1>
      <h2>BobaTealla is a BOBA tea business made by Rance Bobadilla. Rance got the idea from his family name, and after seeing how successful milk/boba tea businesses these days, he decided to open his very own! Chewy, soft "bubbles" to go with your creamy, cold and refreshing drink, how 'bout that? </h2>
      <img src="../bobatealla/img/logo.png">
    </div>
  </section>


  <section class="section2" id="menu">
    <div class="color"></div>
    <div class="color"></div>
    <div class="color"></div>
    <div class="color"></div>
    <div class="menu">
      <h1>Menu</h1>
    </div>
    <div class="box">
      <div class="container2">
        <div class="card">
          <div class="imgBx">
            <img src="../bobatealla/img/bobatealla1_1.png" alt="">
            <h2>Sugarcane Milk Tea</h2>
          </div>
          <div class="content">
            <div class="size">
              <h3>Size:</h3>
              <span>Php 80</span>
              <span>Php 100</span>
            </div>
            <form method="post">
            <input type="submit" name="button1" value="Buy now!">
            </form>
          </div>
        </div>
        <div class="card">
          <div class="imgBx">
            <img src="../bobatealla/img/bobatealla2_1.png" alt="">
            <h2 class="strawberry">Strawberry Yogurt Milk Tea</h2>
          </div>
          <div class="content">
            <div class="size">
              <h3>Size:</h3>
              <span>Php 80</span>
              <span>Php 100</span>
            </div>
            <form method="post">
            <input type="submit" name="button2" value="Buy now!">
            </form>
          </div>
        </div>
        <div class="card">
          <div class="imgBx">
            <img src="../bobatealla/img/bobatealla3_1.png" alt="">
            <h2 class="matcha">Matcha Milk Tea</h2>
          </div>
          <div class="content">
            <div class="size">
              <h3>Size:</h3>
              <span>Php 80</span>
              <span>Php 100</span>
            </div>
            <form method="post">
            <input type="submit" name="button3" value="Buy now!">
            </form>
          </div>
        </div>
        <div class="card">
          <div class="imgBx">
            <img src="../bobatealla/img/bobatealla4_1.png" alt="">
            <h2 class="oreo">Oreo Milk Tea</h2>
          </div>
          <div class="content">
            <div class="size">
              <h3>Size:</h3>
              <span>Php 80</span>
              <span>Php 100</span>
            </div>
            <form method="post">
            <input type="submit" name="button4" value="Buy now!">
            </form>
          </div>
        </div><div class="card">
          <div class="imgBx">
            <img src="../bobatealla/img/bobatealla5_1.png" alt="">
            <h2 class="honey">Honey Lemon Milk Tea</h2>
          </div>
          <div class="content">
            <div class="size">
              <h3>Size:</h3>
              <span>Php 80</span>
              <span>Php 100</span>
            </div>
            <form method="post">
            <input type="submit" name="button5" value="Buy now!">
            </form>
          </div>
        </div>
        <div class="card">
          <div class="imgBx">
            <img src="../bobatealla/img/bobatealla6_1.png" alt="">
            <h2 class="original">Original Milk Tea</h2>
          </div>
          <div class="content">
            <div class="size">
              <h3>Size:</h3>
              <span>Php 80</span>
              <span>Php 100</span>
            </div>
            <form method="post">
            <input type="submit" name="button6" value="Buy now!">
            </form>
          </div>
        </div>
        <div class="card">
          <div class="imgBx">
            <img src="../bobatealla/img/bobatealla7_1.png" alt="">
            <h2 class="milo">Milo Choco Milk Tea</h2>
          </div>
          <div class="content">
            <div class="size">
              <h3>Size:</h3>
              <span>Php 80</span>
              <span>Php 100</span>
            </div>
            <form method="post">
            <input type="submit" name="button7" value="Buy now!">
            </form>
          </div>
        </div>
        <div class="card">
          <div class="imgBx">
            <img src="../bobatealla/img/bobatealla8_1.png" alt="">
            <h2 class="ube">Ube Cheese Milk Tea</h2>
          </div>
          <div class="content">
            <div class="size">
              <h3>Size:</h3>
              <span>Php 80</span>
              <span>Php 100</span>
            </div>
            <form method="post">
            <input type="submit" name="button8" value="Buy now!">
            </form>
          </div>
        </div>
        <div class="card">
          <div class="imgBx">
            <img src="../bobatealla/img/bobatealla9_1.png" alt="">
            <h2 class="avocado">Avocado Milk Tea</h2>
          </div>
          <div class="content">
            <div class="size">
              <h3>Size:</h3>
              <span>Php 80</span>
              <span>Php 100</span>
            </div>
            <form method="post">
            <input type="submit" name="button9" value="Buy now!">
            </form>
          </div>
        </div>
        <div class="card">
          <div class="imgBx">
            <img src="../bobatealla/img/bobatealla10_1.png" alt="">
            <h2 class="lemon">Lemon Boba Tea</h2>
          </div>
          <div class="content">
            <div class="size">
              <h3>Size:</h3>
              <span>Php 80</span>
              <span>Php 100</span>
            </div>
            <form method="post">
            <input type="submit" name="button10" value="Buy now!">
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php
    $USER = $_SESSION["USER"];

    if(isset($_POST['button1'])) {
      $buy = "Sugarcane Milk Tea";

      $sql = "SELECT USER, PROD_SERVICE, QUANTITY FROM 0rder WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $conn->query("UPDATE 0rder SET QUANTITY=QUANTITY+1 WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'");
          echo '<script> alert("Thank you very much for purchasing!") </script>';
        }
      }
      else {
        $insert = "INSERT INTO 0rder(USER, PROD_SERVICE, QUANTITY)
        VALUES ('$USER', '$buy', 1)";

        if ($conn->query($insert) === TRUE) { 
          echo '<script> alert("Thank you very much for purchasing!") </script>'; 
        } else {
          echo "Error: " . $insert . "<br>" . $conn->error;
        }
      }
    }
    if(isset($_POST['button2'])) {
      $buy = "Strawberry Yogurt Milk Tea";
      
      $sql = "SELECT USER, PROD_SERVICE, QUANTITY FROM 0rder WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $conn->query("UPDATE 0rder SET QUANTITY=QUANTITY+1 WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'");
          echo '<script> alert("Thank you very much for purchasing!") </script>';
        }
      }
      else {
        $insert = "INSERT INTO 0rder(USER, PROD_SERVICE, QUANTITY)
        VALUES ('$USER', '$buy', 1)";

        if ($conn->query($insert) === TRUE) { 
          echo '<script> alert("Thank you very much for purchasing!") </script>'; 
        } else {
          echo "Error: " . $insert . "<br>" . $conn->error;
        }
      }
    }
    if(isset($_POST['button3'])) {
      $buy = "Matcha Milk Tea";
      
      $sql = "SELECT USER, PROD_SERVICE, QUANTITY FROM 0rder WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $conn->query("UPDATE 0rder SET QUANTITY=QUANTITY+1 WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'");
          echo '<script> alert("Thank you very much for purchasing!") </script>';
        }
      }
      else {
        $insert = "INSERT INTO 0rder(USER, PROD_SERVICE, QUANTITY)
        VALUES ('$USER', '$buy', 1)";

        if ($conn->query($insert) === TRUE) { 
          echo '<script> alert("Thank you very much for purchasing!") </script>'; 
        } else {
          echo "Error: " . $insert . "<br>" . $conn->error;
        }
      }
    }
    if(isset($_POST['button4'])) {
      $buy = "Oreo Milk Tea";
      
      $sql = "SELECT USER, PROD_SERVICE, QUANTITY FROM 0rder WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $conn->query("UPDATE 0rder SET QUANTITY=QUANTITY+1 WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'");
          echo '<script> alert("Thank you very much for purchasing!") </script>';
        }
      }
      else {
        $insert = "INSERT INTO 0rder(USER, PROD_SERVICE, QUANTITY)
        VALUES ('$USER', '$buy', 1)";

        if ($conn->query($insert) === TRUE) { 
          echo '<script> alert("Thank you very much for purchasing!") </script>'; 
        } else {
          echo "Error: " . $insert . "<br>" . $conn->error;
        }
      }
    }
    if(isset($_POST['button5'])) {
      $buy = "Honey Lemon Milk Tea";
      
      $sql = "SELECT USER, PROD_SERVICE, QUANTITY FROM 0rder WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $conn->query("UPDATE 0rder SET QUANTITY=QUANTITY+1 WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'");
          echo '<script> alert("Thank you very much for purchasing!") </script>';
        }
      }
      else {
        $insert = "INSERT INTO 0rder(USER, PROD_SERVICE, QUANTITY)
        VALUES ('$USER', '$buy', 1)";

        if ($conn->query($insert) === TRUE) { 
          echo '<script> alert("Thank you very much for purchasing!") </script>'; 
        } else {
          echo "Error: " . $insert . "<br>" . $conn->error;
        }
      }
    }
    if(isset($_POST['button6'])) {
      $buy = "Original Milk Tea";
      
      $sql = "SELECT USER, PROD_SERVICE, QUANTITY FROM 0rder WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $conn->query("UPDATE 0rder SET QUANTITY=QUANTITY+1 WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'");
          echo '<script> alert("Thank you very much for purchasing!") </script>';
        }
      }
      else {
        $insert = "INSERT INTO 0rder(USER, PROD_SERVICE, QUANTITY)
        VALUES ('$USER', '$buy', 1)";

        if ($conn->query($insert) === TRUE) { 
          echo '<script> alert("Thank you very much for purchasing!") </script>'; 
        } else {
          echo "Error: " . $insert . "<br>" . $conn->error;
        }
      }
    }
    if(isset($_POST['button7'])) {
      $buy = "Milo Choco Milk Tea";
      
      $sql = "SELECT USER, PROD_SERVICE, QUANTITY FROM 0rder WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $conn->query("UPDATE 0rder SET QUANTITY=QUANTITY+1 WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'");
          echo '<script> alert("Thank you very much for purchasing!") </script>';
        }
      }
      else {
        $insert = "INSERT INTO 0rder(USER, PROD_SERVICE, QUANTITY)
        VALUES ('$USER', '$buy', 1)";

        if ($conn->query($insert) === TRUE) { 
          echo '<script> alert("Thank you very much for purchasing!") </script>'; 
        } else {
          echo "Error: " . $insert . "<br>" . $conn->error;
        }
      }
    }
    if(isset($_POST['button8'])) {
      $buy = "Ube Cheese Milk Tea";
      
      $sql = "SELECT USER, PROD_SERVICE, QUANTITY FROM 0rder WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $conn->query("UPDATE 0rder SET QUANTITY=QUANTITY+1 WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'");
          echo '<script> alert("Thank you very much for purchasing!") </script>';
        }
      }
      else {
        $insert = "INSERT INTO 0rder(USER, PROD_SERVICE, QUANTITY)
        VALUES ('$USER', '$buy', 1)";

        if ($conn->query($insert) === TRUE) { 
          echo '<script> alert("Thank you very much for purchasing!") </script>'; 
        } else {
          echo "Error: " . $insert . "<br>" . $conn->error;
        }
      }
    }
    if(isset($_POST['button9'])) {
      $buy = "Avocado Milk Tea";
      
      $sql = "SELECT USER, PROD_SERVICE, QUANTITY FROM 0rder WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $conn->query("UPDATE 0rder SET QUANTITY=QUANTITY+1 WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'");
          echo '<script> alert("Thank you very much for purchasing!") </script>';
        }
      }
      else {
        $insert = "INSERT INTO 0rder(USER, PROD_SERVICE, QUANTITY)
        VALUES ('$USER', '$buy', 1)";

        if ($conn->query($insert) === TRUE) { 
          echo '<script> alert("Thank you very much for purchasing!") </script>'; 
        } else {
          echo "Error: " . $insert . "<br>" . $conn->error;
        }
      }
    }
    if(isset($_POST['button10'])) {
      $buy = "Lemon Boba Tea";
      
      $sql = "SELECT USER, PROD_SERVICE, QUANTITY FROM 0rder WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          $conn->query("UPDATE 0rder SET QUANTITY=QUANTITY+1 WHERE USER LIKE '$USER' AND PROD_SERVICE LIKE '$buy'");
          echo '<script> alert("Thank you very much for purchasing!") </script>';
        }
      }
      else {
        $insert = "INSERT INTO 0rder(USER, PROD_SERVICE, QUANTITY)
        VALUES ('$USER', '$buy', 1)";

        if ($conn->query($insert) === TRUE) { 
          echo '<script> alert("Thank you very much for purchasing!") </script>'; 
        } else {
          echo "Error: " . $insert . "<br>" . $conn->error;
        }
      }
    }
  ?>

  <section class="section3" id="cart">
    <div class="color"></div>
    <div class="color"></div>
    <div class="color"></div>
    <div class="cart">
      <h1>Orders</h1>
    </div>
    <div class="box">
      <div class="container2">
        <div class="card">
          <div class="imgBx">
            <?php
              $USER = $_SESSION["USER"];
              $sql = "SELECT USER, PROD_SERVICE, QUANTITY FROM 0rder WHERE USER='$USER'";
              $result = mysqli_query($conn, $sql);

              if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                  ?> <h2> <?php echo "Name: " . $row["USER"]. " | Product/Service: " . $row["PROD_SERVICE"]. " | Quantity: " . $row["QUANTITY"]. "<br>"; ?> </h2> <?php
                }
              } else {
                ?> <h2> <?php echo "0 orders"; ?> </h2> <?php
              }
            ?>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section class="section6" id="contact">
    <div class="color"></div>
    <div class="color"></div>
    <div class="color"></div>
    <div class="contact">
      <ul>
        <li><a href="https://www.facebook.com/profile.php?id=100088670868724"><i class="fa-brands fa-facebook"></i></a></li>
        <li><a href="https://twitter.com/BobaTealla"><i class="fa-brands fa-twitter"></i></a></li>
        <li><a href="https://www.instagram.com/bobateallabubble/"><i class="fa-brands fa-instagram"></i></a></li>
        <li><a href="https://www.youtube.com/channel/UCbcfWYDhcCzekDpREbAQ_Ew"><i class="fa-brands fa-youtube"></i></a></li>
        <li><a href=""><i class="fa-solid fa-phone"></i></a></li>
      </ul>
    </div>
  </section>


  <script>
    ScrollReveal({
      reset: true,
      distance: '100px',
      duration: 2500,
      delay: 400
    });

    ScrollReveal().reveal('.section5 .aboutt h1, .section5 .aboutt h2, .section2 .menu h1', {delay: 500, origin: 'left'});
    ScrollReveal().reveal('.section1 .box', {delay: 500, origin: 'bottom'});
    ScrollReveal().reveal('.section5 .aboutt img, .block', {delay: 600, origin: 'right'});
    ScrollReveal().reveal('.block .subtext', {delay: 500, origin: 'right', interval: 200});
    ScrollReveal().reveal('.section6 .contact ul li, .section2 .box .card', {delay: 500, origin: 'bottom', interval: 200});
    ScrollReveal().reveal('.sec-02 .image, .sec-03 .image, .gallery .header, .aboutcontainer .header', {delay: 500, origin: 'top'});
    ScrollReveal().reveal('.media-info li', {delay: 500, origin: 'left', interval: 200});
  </script>
</body>
</html>
