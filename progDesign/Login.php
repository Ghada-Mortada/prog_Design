<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;400;600;700&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
      integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <link rel="icon" href="imgs/logo.png">
    <title>ProgDesign</title>
</head>
<body>
    <section>
        <div class="log-right">
            <img src="imgs/photos/login.png" alt="">
        </div>
        <div class="log-left">
            <p>Create Accout</p>
            <form action="../admin-pure/functions/users/login_validation.php" method="post">
                <!-- Email input -->
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="email" id="form3Example3" class="form-control form-control-lg"
              placeholder="Enter a valid email address" name="email" />
          </div>

          <!-- Password input -->
          <div data-mdb-input-init class="form-outline mb-3">
            <input type="password" id="form3Example4" class="form-control form-control-lg"
              placeholder="Enter password" name="password" />
          </div>

          

            
                
                <button type="submit" style="color:white; font-size: 20px;">
                    Login
                </button>
                <!-- <h5 style=" font-size: 16px; margin-left:150px ;">Don't have an account?
                <a href="#!"style="color:#738FBD; text-decoration: none;"
                class="link-danger">Register</a> -->
            </h5>
                
            </form>
        </div>
    </section>
</body>
</html>