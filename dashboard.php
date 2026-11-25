<?php
include 'db.php';
session_start();
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Home</title>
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
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <a class="navbar-brand" href="#">Hello <?php echo $_SESSION['name'];?></a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" aria-current="page"
                                    >Dashboard
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="insert.php">Insert Book</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="update.php">Update Book</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="delete.php">Delete Book</a>
                            </li>
                        </ul>
                        <form class="d-flex my-2 my-lg-0" action="logout.php">
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            <?php
            include 'db.php';
            $result = $conn->query('select * from books');
            ?>
            <div
                class="container"
            >
            <table class="table table-bordered table-stripped table-primary">
        <tr>
            <th>Book Title</th>
            <th>Author</th>
            <th>Price</th>
            <th>Category</th>
            <th>Quantity</th>
        </tr>
        <?php
        while ($row = $result->fetch_assoc()){
        ?>
        <tr>
            <td><?php echo $row['book_title']?></td>
            <td><?php echo $row['author']?></td>
            <td><?php echo $row['price']?></td>
            <td><?php echo $row['category']?></td>
            <td><?php echo $row['quantity']?></td>

        </tr>
        <?php } ?>
    </table>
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

