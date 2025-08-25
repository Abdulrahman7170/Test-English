<?php
$title = "Contact";
session_start();
include("inc/function.php");

HTMLhead($title);
displaynav();

?>

<body class="contactbg">

    <div>
      

            <h1>Contact Us</h1>
            <?php
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $firstname = htmlspecialchars($_POST['firstname']);
                $lastname = htmlspecialchars($_POST['lastname']);
                $email_phone = htmlspecialchars($_POST['email_phone']);
                $message = htmlspecialchars($_POST['message']);
            
                
                $stmt = $dbConnection->prepare("INSERT INTO contact_messages (firstname, lastname, email_phone, message) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $firstname, $lastname, $email_phone, $message);
                
                if ($stmt->execute()) {
                    echo "<p>Thank you <span class='name'>$firstname $lastname</span> for your contact.</p>";
                } else {
                    echo "<p>Sorry, there was a problem saving your message.</p>";
                }
            
                $stmt->close();
            }
            
            ?>

            <form method="POST" class="container-login">
                <div class="form-group">
                <label for="firstname">First Name <span style="color: red;">*</span></label>
                <input type="text" class="form-control" name="firstname" placeholder="Enter your first name" required>
                </div>
                <div class="form-group">
                <label for="lastname">Last Name <span style="color: red;">*</span></label>
                <input type="text" class="form-control" name="lastname" placeholder="Enter your last name" required>
                </div>
                <div class="form-group">
                <label for="email_phone">Email or Phone</label>
                <input type="text" class="form-control" name="email_phone" placeholder="Enter your email or phone">
                </div>
                <div class="form-group">
                <label for="message">Your Message</label>
                <textarea class="form-control" name="message" placeholder="Write your message"  required></textarea>
                </div>
                <div class="form-group">
                <div class="button-group">
                    <button class="btn btn-primary" type="submit">Send Message</button>
                   </div>
                </div>
            </form>
        </div>
    </div>

    
  

<?php HTMLfooter(); ?>
</body>
</html>
