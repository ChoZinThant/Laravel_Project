<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Index</title>

    <style>
        .wrap{
            width: 100%;
            max-width: 400px;
            margin: 40px auto;
        }
    </style>
</head>
<body class="text-center">
    <div class="wrap">
        <h1 class="h3 mb-3">Login Form</h1>


            <?php if(isset($_GET['registered'])):?>
                <div class="alert alert-success">
                    Account created. Please Login.
                </div>
            <?php endif ?>

            <?php if(isset($_GET['suspended'])):?>
                <div class="alert alert-danger">
                    Your accound is suspended.
                </div>
            <?php endif ?>
            <?php if(isset($_GET['incorrect'])) : ?>
                <div class="alert alert-warning">Incorrect Email or Password</div>
            <?php endif ?>
        
        <form action="_actions/login.php" method="post">
            <input 
                type="email" name="email" 
                class="mb-2 form-control"
                placeholder="Email" required
            >

            <input 
                type="password" name="password"
                class="mb-2 form-control"
                placeholder="Password" required
            >

            <button class="w-100 btn btn-lg bg-primary">Login</button>
            <br><a href="register.php">Register Here</a>
        </form>
    </div>
</body>
</html>