<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: loginform.php");
    exit;
}

require_once("connection.php");

$sql = "SELECT * FROM products";

$result = mysqli_query($conn, $sql);



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet" href="dashboard.css">
</head>

<body>

    <div class="dashboard">
        <aside class="sidebar">

            <div class="logo">
                Admin Dashboard
            </div>

            <nav>
                <a href="#" class="active">Products</a>
            </nav>

            <a href="logout.php"
                class="logout"
                onclick="return confirm('Are you sure you want to logout?');">
                    Logout
            </a>

        </aside>

        <main class="main-content">

            <header class="topbar">

                <div>
                    <h1>Products</h1>
                    <p>Manage your products</p>
                </div>

                

            </header>


            <section class="products-section">

                <div class="section-header">

                    <h2>All Products</h2>

                    <span>
                        <?php echo mysqli_num_rows($result); ?> Products
                    </span>

                </div>


                <div class="table-container">

                    <table>

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                
                            </tr>

                        </thead>


                        <tbody>

                            <?php while ($product = mysqli_fetch_assoc($result)): ?>

                                <tr>

                                    <td>
                                        <?php echo $product["id"]; ?>
                                    </td>

                                    <td class="product-name">
                                        <?php echo htmlspecialchars($product["name"]); ?>
                                    </td>

                                    <td class="description">
                                        <?php echo htmlspecialchars($product["description"]); ?>
                                    </td>

                                    <td class="price">
                                        $<?php echo number_format($product["price"], 2); ?>
                                    </td>


                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </section>

        </main>

    </div>

</body>

</html>