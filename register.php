<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Register</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            
            <div
                class="container w-50 my-3 p-4 border rounded shadow"
            >
            <h4 class="text-center">Register With Us</h4>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Full Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="full_name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="emailHelpId"
                            placeholder="abc@mail.com"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Phone Number</label>
                        <input
                            type="text"
                            class="form-control"
                            name="phone_number"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            name="pass"
                            id=""
                            placeholder=""
                        />
                    </div>
                    <div
                        class="container text-center"
                    >
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Submit
                        </button>
                        
                    </div>
                    
                    
                </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $full_name =$_POST['full_name'];
    $email =$_POST['email'];
    $phone_number = $_POST['phone_number'];
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    if(empty($full_name) || empty($email) || empty($phone_number) || empty($pass)){
        echo '<script>alert("Fields cannot be empty")</script>';
    }else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo '<script>alert("Invalid Email Format")</script>';
    } else{
        $sql = $conn->prepare('insert into users(full_name, email, phone, password_hash) values (?,?,?,?)');
        $sql->bind_param('ssss', $full_name, $email, $phone_number, $pass);
        if($sql->execute()){
        header('Location:login.php');
    }
    }

    
}
?>
