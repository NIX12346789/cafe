<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="../css/header-footer.css">
    <link rel="stylesheet" href="../css/landing-page/welcome-page.css">
    <link rel="stylesheet" href="../css/landing-page/cup-of-coffee-page.css">
    <link rel="stylesheet" href="../css/landing-page/fresh-coffee-banner.css">
    <link rel="stylesheet" href="../css/landing-page/testimonials-banner.css">
    <link rel="stylesheet" href="../css/landing-page/food-tea-coffee-card.css">
    <link rel="stylesheet" href="../css/landing-page/menu-snippet.css">
    <link rel="stylesheet" href="../css/landing-page/read-our-latest-news.css">
    <link rel="stylesheet" href="../css/landing-page/subscibe-to-newsletter.css">
    <link rel="stylesheet" href="../css/menu.css">
    <link rel="stylesheet" href="../css/about.css">
    <link rel="stylesheet" href="../css/our-locations.css">
    <link rel="stylesheet" href="../css/newsletter.css">
    <link rel="stylesheet" href="../css/under-maintenance.css">
    <link rel="stylesheet" href="../css/my_order.css"> <!-- Agregado un archivo de CSS específico para my_order -->
</head>
<body>

<?php
include_once("header.php");

// Verificar si el usuario está autenticado
if (isset($_SESSION["id"])) {
    // Conectar a la base de datos
    include_once('../connection.php');  // Sube un nivel fuera de 'html'

    $user_id = $_SESSION["id"];
    
    // Consulta para obtener todos los pedidos del usuario
    $query = "SELECT * FROM `order` WHERE `user_id` = '$user_id'";
    $result = mysqli_query($connection, $query);
    
    if (!$result) {
        die("Error en la consulta: " . mysqli_error($connection));
    }

    // Si el formulario de nueva orden es enviado
    if (isset($_POST['new_order'])) {
        $product = $_POST['product'];
        $quantity = $_POST['quantity'];

        // Generar un precio aleatorio (por ejemplo, entre $5 y $20)
        $total_price = rand(5, 20) * 1.0;  // Multiplicamos por 1.0 para asegurarnos que es decimal

        // Generar un estado de la orden aleatorio (puede ser 'pending', 'preparing', 'delivered', 'canceled')
        $status_options = ['pending', 'preparing', 'delivered', 'canceled'];
        $order_status = $status_options[array_rand($status_options)];

        // Generar una dirección de entrega aleatoria
        $delivery_address = "Address " . rand(1, 100) . ", Street " . rand(1, 50);

        // Insertar la nueva orden en la base de datos con la fecha y hora actuales
        $order_query = "INSERT INTO `order` (`user_id`, `product`, `quantity`, `total_price`, `order_status`, `delivery_address`, `order_date`) 
                        VALUES ('$user_id', '$product', '$quantity', '$total_price', '$order_status', '$delivery_address', NOW())";
        $order_result = mysqli_query($connection, $order_query);
        
        if ($order_result) {
            echo "<script>
                    window.alert('Your order has been created!');
                    window.location.href = 'my_order.php';
                  </script>";
        } else {
            echo "<script>alert('Failed to create order. Please try again.');</script>";
        }
    }
} else {
    // Si no está autenticado, redirigir al login
    echo "<a href='signin.php' class='heading-h1 primary-font'>Please login to view your orders.</a>";
    exit;
}
?>

<main>
    <div id="order-list" class="order-page-container OLC">
        <div class="background-image-container">
            <div class="order-list-heading-h1 primary-font">
                Your Orders
            </div>
        </div>

        <div class="order-list-container OLC">
            <div class="heading-h1 primary-font">
                Orders You Have Made
            </div>

            <?php
            // Verificar si el usuario tiene pedidos
            if (mysqli_num_rows($result) > 0) {
                echo "<center><table class='table'>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Total Price</th>
                                <th>Order Status</th>
                                <th>Delivery Address</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>";
                
                // Mostrar los pedidos en una tabla
                while ($row = mysqli_fetch_array($result)) {
                    $order_id = $row['id'];
                    $product = $row['product'];
                    $quantity = $row['quantity'];
                    $total_price = $row['total_price'];
                    $order_status = $row['order_status'];
                    $delivery_address = $row['delivery_address'];
                    
                    echo "<tr>
                            <td>$product</td>
                            <td>$quantity</td>
                            <td>$" . number_format($total_price, 2) . "</td>
                            <td>" . ucfirst($order_status) . "</td>
                            <td>$delivery_address</td>
                            <td><a href='my_order_update.php?id=$order_id' class='btn btn-warning'>Update</a></td>
                            <td><a href='my_order_list.php?id=$order_id' class='btn btn-danger'>Delete</a></td>
                          </tr>";
                }
                echo "</tbody></table></center>";
            } else {
                echo "<p>You have no orders yet.</p>";
            }
            ?>

            <!-- Formulario para hacer un nuevo pedido -->
            <div class="new-order-form">
                <h2>Place a New Order</h2>
                <form action="my_order.php" method="POST">
                    <div class="form-row">
                        <input type="text" name="product" placeholder="Product Name" required>
                        <input type="number" name="quantity" placeholder="Quantity" required>
                    </div>
                    <button type="submit" name="new_order" class="btn btn-warning">Place Order</button>
                </form>
            </div>

        </div>
    </div>

    <div class="subscribe-to-newsletter STN">
        <div class="heading-h1 primary-font">
            Subscribe To Our Newsletter
        </div>

        <form action="my_order.php" method="POST">
            <input type="text" placeholder="Email address" name="mail" required>
            <div class="input-button">
                <input type="submit" value="Subscribe" onclick="myFunction()">
            </div>
        </form>

        <script>
            function myFunction() {
                alert("Subscribed Successfully!");
            }
        </script>
    </div>
</main>

<footer>
    <div class="info-container">
        <div class="content-wrapper">
            <div class="heading-h1 primary-font">
                Contact
            </div>
            <div class="heading-h2">
                Phone: 011 6166 8990 <br>
                Email: enquiry@arabica.com <br>
                Address: KL, Jln Ampang 238
            </div>
        </div>

        <div class="content-wrapper">
            <div class="heading-h1 primary-font">
                Locations
            </div>
            <div>
                <a href="https://goo.gl/maps/rUd2truRkpYy3QeJA" class="heading-h2">KL, Bukit Bintang <br></a>
                <a href="https://goo.gl/maps/hKQanZWusZWKNaTj7" class="heading-h2">PJY, IOI City Mall <br></a>
                <a href="https://goo.gl/maps/y5SGERnjrDGjv6Z3A" class="heading-h2">SGR, Sunway Pyramid </a>
            </div>
        </div>

        <a href="../index.php#welcome-page"><img class="footer-logo" src="../images/main-logo-transparent-orange-circle-gray.png" alt=""></a>

        <div class="content-wrapper">
            <div class="heading-h1 primary-font">
                Information
            </div>
            <div>
                <a class="heading-h2" href="menu.php">Menu</a> <br>
                <a class="heading-h2" href="about.php">About</a> <br>
                <a class="heading-h2" href="reservation.php">Reservation</a> <br>
            </div>
        </div>

        <div class="content-wrapper">
            <div class="heading-h1 primary-font">
                Operating Hours
            </div>
            <div class="day-hour-outer-container">
                <div class="day-hour-inner-container">
                    <div class="week-day heading-h2">Mon - Fri</div>
                    <div class="icon-time-container">
                        <img src="../images/star-transparent.png" alt="">
                        <div class="heading-h2"> 09-22</div>
                    </div>
                </div>
                <div class="day-hour-inner-container">
                    <div class="week-day heading-h2">Saturday</div>
                    <div class="icon-time-container">
                        <img src="../images/star-transparent.png" alt="">
                        <div class="heading-h2"> 09-01</div>
                    </div>
                </div>
                <div class="day-hour-inner-container">
                    <div class="week-day heading-h2">Sunday</div>
                    <div class="icon-time-container">
                        <img src="../images/star-transparent.png" alt="">
                        <div class="heading-h2"> 09-23</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="copyright-container">
        <div class="copyright">
            © 2022 Gaýgysyz Myradov. All Rights Reserved
        </div>
    </div>
</footer>

</body>
</html>
