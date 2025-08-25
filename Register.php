<?php
 
 include "inc/function.php";
require_once "Session.php";
$title = "Register";
 HTMLhead($title);           

displaynav();
$db = db_connect();
 

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_login']))
 {
    $email = $_POST['loginEmail'];
    $password = $_POST['loginPassword'];

    if(!isset($_SESSION['isLoggedIn']))  // check if index exists in session
    {
        $_SESSION['isLoggedIn'] = false; // set isLoggedIn to false
    }

    
    $stmt = $db->prepare("SELECT userId, userName, userPassword FROM users WHERE userEmail = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['userPassword'])) {
        $_SESSION['user'] = $user['userName']; 
        $_SESSION['userId'] = $user['userId']; 
        $_SESSION['isLoggedIn'] = true; // index isLoggedIn is used to check if user is logged in (or not)
        header("Location: index.php");
        exit();
    
    } else {
        $error = "Invalid email or password!";
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_register'])) 
 {
 
    //var_dump($_POST);
    //exit;
    $fullname = trim($_POST['userName']);
    $email = trim($_POST['userEmail']);
    $password = trim($_POST['userPassword']);
    $confirm_password = trim($_POST["confirm_password"]);
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
 
    if($query = $db->prepare("SELECT * FROM users WHERE userEmail = ?")) {
        
        $error = '';
        // Bind parameters (s = string, i = int, b = blob, etc), in our case the username is a string so we use "s"
    $query->bind_param('s', $email);
    $query->execute();
    // Store the result so we can check if the account exists in the database.
    $query->store_result();
        if ($query->num_rows > 0) {
            $error .= '<p class="error">The email address is already registered!</p>';
        } else {

            // die('line ' . __LINE__);

            // Validate password
            if (strlen($password ) < 6) {

                // die("boo");
                $error .= '<p class="error">Password must have at least 6 characters.</p>';
            }
 
            // Validate confirm password
            if (empty($confirm_password)) {
                $error .= '<p class="error">Please enter confirm password.</p>';
            } else {
                if (empty($error) && ($password != $confirm_password)) {
                    $error .= '<p class="error">Password did not match.</p>';
                }
            }
            if (empty($error) ) {
                $insertQuery = $db->prepare("INSERT INTO users (userName, userEmail, userPassword) VALUES (?, ?, ?);");
                $insertQuery->bind_param("sss", $fullname, $email, $password_hash);
                $result = $insertQuery->execute();
                if ($result) {
                    $error .= '<p class="success">Your registration was successful!</p>';
                } else {
                    $error .= '<p class="error">Something went wrong!</p>';
                }
            }
            if ($result) {
    $_SESSION['success_message'] = 'Your registration was successful!';
    header("Location: register.php"); 
    exit();
}

        }
    }
    // $query->close();
    // Close DB connection
    //mysqli_close($db);

    $db->close();
}
?>

    <body class="login-body">
    
  <div class="container">
    <div class="forms-container">
      <div class="signin-signup">
        <!-- Sign In Form -->
        <form action="" method="POST" class="sign-in-form">
          <h2 class="title">Sign in</h2>
          <div class="input-field">
            <i class="fas fa-user"></i>
            <input type="email" name="loginEmail" placeholder="Email" required />
          </div>
          <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" name="loginPassword" placeholder="Password" required />
          </div>
          <input type="submit" value="Login" class="btn solid" name="submit_login"/>
        </form>

        <!-- Sign Up Form -->
        <form action="" method="POST" class="sign-up-form">
          <h2 class="title">Sign up</h2>
          <div class="input-field">
            <i class="fas fa-user"></i>
            <input type="text" name="userName" placeholder="Your Name" required />
          </div>
          <div class="input-field">
            <i class="fas fa-envelope"></i>
            <input type="email" name="userEmail" placeholder="Email" required />
          </div>
          <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" name="userPassword" placeholder="Password" required />
          </div>
          <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required />
          </div>
          <input type="submit" class="btn" value="Sign up" name="submit_register" />
        </form>
      </div>
    </div>

    <div class="panels-container">
      <div class="panel left-panel">
        <div class="content">
          <h3>New here ?</h3>
          <p>Let's join us now to unlock lessons, quizzes for all free</p>
          <button class="btn transparent" id="sign-up-btn">Sign up</button>
        </div>
      </div>
      <div class="panel right-panel">
        <div class="content">
          <h3>One of us ?</h3>
          <p>Login to keep learning.</p>
          <button class="btn transparent" id="sign-in-btn">Sign in</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    const sign_in_btn = document.querySelector("#sign-in-btn");
    const sign_up_btn = document.querySelector("#sign-up-btn");
    const container = document.querySelector(".container");

    sign_up_btn.addEventListener("click", () => {
      container.classList.add("sign-up-mode");
    });

    sign_in_btn.addEventListener("click", () => {
      container.classList.remove("sign-up-mode");
    });
  </script>
</body>
</html>