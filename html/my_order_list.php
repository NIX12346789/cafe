<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order List Page</title>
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
    <link rel="stylesheet" href="../css/my_order.css"> 
</head>
<body>

<?php
include_once("header.php");

// Eliminar pedido
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM `order` WHERE `id` = '$id' AND `user_id` = '$_SESSION[id]'";
    $result = mysqli_query($connection, $query);

    if ($result) {
        echo "
        <script>
            window.alert('Order has been successfully canceled!');
            window.location.href = 'my_order_list.php';
        </script>
        ";
    }
}

?>

<main>
    <div id="order-list" class="order-page-container OLC">
        <div class="background-image-container">
            <div class="order-list-heading-h1 primary-font">
                Your Order List
            </div>
        </div>

        <div class="order-list-container OLC">
            <div class="heading-h1 primary-font">
                <!-- Your Orders -->
            </div>

            <?php
            // Obtener los pedidos del usuario
            $user_id = $_SESSION["id"];
            $query = "SELECT * FROM `order` WHERE `user_id` = '$user_id'";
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
                    </thead>";

            $result = mysqli_query($connection, $query);
            echo "<tbody>";
            while ($row = mysqli_fetch_array($result)) {
                $order_id = $row['id'];
                $product = $row['product'];
                $quantity = $row['quantity'];
                $total_price = $row['total_price'];
                $order_status = $row['order_status'];
                $delivery_address = $row['delivery_address'];

                echo "
                <tr>
                    <td>$product</td>
                    <td>$quantity</td>
                    <td>$total_price</td>
                    <td>$order_status</td>
                    <td>$delivery_address</td>
                    <td><a href='my_order_update.php?id=$order_id' class='btn btn-warning'>Update</a></td>
                    <td><a href='my_order_list.php?id=$order_id' class='btn btn-danger'>Delete</a></td>
                </tr>";
            }
            echo "</tbody>";
            echo "</table></center>";
            ?>

        </div>
    </div>

    <div class="subscribe-to-newsletter STN">
        <div class="heading-h1 primary-font">
            Subscribe To Our Newsletter
        </div>

        <form action="my_order_list.php" method="POST">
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
