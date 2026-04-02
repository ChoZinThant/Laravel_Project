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
        <h1 class="h3 mb-3">Register Form</h1>
            <?php if(isset($_GET['error'])) : ?>
                <div class="alert alert-warning">Cannot create account.Try again!</div>
            <?php endif ?>
        
        <form action="_actions/create.php" method="post">
            <input 
                type="text" name="name" 
                class="mb-2 form-control"
                placeholder="Name" required
            >
            <input 
                type="email" name="email" 
                class="mb-2 form-control"
                placeholder="Email" required
            >

            <input 
                type="phone" name="phone" 
                class="mb-2 form-control"
                placeholder="Phone" required
            >

            <input 
                type="address" name="address" 
                class="mb-2 form-control"
                placeholder="Address" required
            >

            <input 
                type="password" name="password"
                class="mb-2 form-control"
                placeholder="Password" required
            >

            <button type="submit" class="w-100 btn btn-lg bg-primary">Register</button>
        </form>
        <br>

        <a href="index.php">Login</a>
    </div>
</body>
</html>