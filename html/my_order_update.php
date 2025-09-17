<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Update Page</title>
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
    <link rel="stylesheet" href="../css/my_order.css"> <!-- Añadí un archivo CSS específico para la página de actualización de pedidos -->
</head>
<body>

<?php
include_once("header.php");

if (isset($_POST['order_update'])) {
    $id = $_POST['order_id'];
    $user_id = $_SESSION["id"];
    $product = $_POST['product'];
    $quantity = $_POST['quantity'];
    $total_price = $_POST['total_price'];
    $order_status = $_POST['order_status'];
    $delivery_address = $_POST['delivery_address'];

    // Actualización de la orden en la base de datos
    $query = "UPDATE `order` SET `product` = '$product', `quantity` = '$quantity', `total_price` = '$total_price', `order_status` = '$order_status', `delivery_address` = '$delivery_address' WHERE `id` = '$id' AND `user_id` = '$user_id'";
    $result = mysqli_query($connection, $query);

    if ($result) {
        echo "
        <script>
            window.alert('Order has been successfully updated!');
            window.location.href = 'my_orders.php';  // Redirige a la lista de pedidos después de la actualización
        </script>
        ";
    } else {
        echo "<script>alert('Error updating order. Please try again.');</script>";
    }
}

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
    $query = "SELECT * FROM `order` WHERE `id` = '$order_id'";
    $view = mysqli_query($connection, $query);
    $order_details = mysqli_fetch_array($view);

    if (!$order_details) {
        echo "<script>alert('Order not found.'); window.location.href = 'my_orders.php';</script>";
    }
}

?>

<main>
    <div id="newsletter" class="order-update-page-container OUP">
        <div class="background-image-container">
            <div class="update-order-heading-h1 primary-font">
                Order Update Page
            </div>
        </div>

        <div class="update-order-container UOC">
            <div class="heading-h1 primary-font">
                Update Order Details
            </div>

            <form action="my_order_update.php" method="POST">
                <div class="form-row-1">
                    <input type="hidden" name="order_id" value="<?php echo $order_details['id']; ?>" required>
                    
                    <div>
                        <input type="text" name="product" value="<?php echo $order_details['product']; ?>" placeholder="Product Name" required>
                    </div>
                    <div>
                        <input type="number" name="quantity" value="<?php echo $order_details['quantity']; ?>" placeholder="Quantity" required>
                    </div>
                </div>

                <div class="form-row-1">
                    <div>
                        <input type="number" name="total_price" value="<?php echo $order_details['total_price']; ?>" placeholder="Total Price" required>
                    </div>
                    <div>
                        <select name="order_status" required>
                            <option value="pending" <?php echo ($order_details['order_status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="preparing" <?php echo ($order_details['order_status'] == 'preparing') ? 'selected' : ''; ?>>Preparing</option>
                            <option value="delivered" <?php echo ($order_details['order_status'] == 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                            <option value="canceled" <?php echo ($order_details['order_status'] == 'canceled') ? 'selected' : ''; ?>>Canceled</option>
                        </select>
                    </div>
                </div>

                <div class="form-row-1">
                    <div>
                        <input type="text" name="delivery_address" value="<?php echo $order_details['delivery_address']; ?>" placeholder="Delivery Address" required>
                    </div>
                </div>

                <div class="input-button">
                    <input type="submit" value="Update Order" name="order_update">
                </div>
            </form>
        </div>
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
