<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Tracking System</title>
    <meta name="description" content="The small framework with powerful features">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">

    <!-- STYLES -->

    <style {csp-style-nonce}>
        * {
            transition: background-color 300ms ease, color 300ms ease;
        }
        *:focus {
            background-color: rgba(221, 72, 20, .2);
            outline: none;
        }
        html, body {
            color: rgba(33, 37, 41, 1);
            font-family: 'Poppins', Arial, sans-serif;
            font-size: 16px;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            background-color: #f4f4f9;
        }
        header {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }
        .menu {
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 1rem;
        }
        header li {
            display: inline-block;
        }
        header li a {
            border-radius: 5px;
            color: rgba(0, 0, 0, .7);
            text-decoration: none;
            padding: 0.5rem 1rem;
            font-weight: 500;
        }
        header li a:hover,
        header li a:focus {
            background-color: rgba(221, 72, 20, .2);
            color: rgba(221, 72, 20, 1);
        }
        .hero {
            text-align: center;
            padding: 2rem 1.5rem;
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: white;
            border-radius: 8px;
            margin: 1rem auto;
            max-width: 900px;
        }
        .hero h1 {
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .hero h2 {
            font-size: 1.25rem;
            font-weight: 400;
        }
        section {
            margin: 2rem auto;
            max-width: 900px;
            padding: 2rem;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        section h2 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
        }
        section form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        section form label {
            font-weight: 500;
        }
        section form input {
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        section form button {
            background-color: #ff7e5f;
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }
        section form button:hover {
            background-color: #feb47b;
        }
        .about {
            margin: 2rem auto;
            max-width: 900px;
            padding: 2rem;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .about h1 {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        .about ul {
            padding-left: 1.5rem;
        }
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 1rem 0;
            margin-top: 2rem;
        }
        footer p {
            margin: 0;
            font-size: 0.875rem;
        }
        @media (max-width: 768px) {
            .menu {
                flex-direction: column;
                gap: 1rem;
            }
            .hero {
                padding: 1.5rem;
            }
            section {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

<!-- HEADER: MENU + HERO SECTION -->
<header>
    <div class="menu">
        <div class="logo">
            <h2>Smart Tracking</h2>
        </div>
        <ul>
            <li><a href="/login">Admin - Operator</a></li>
        </ul>
    </div>
    <div class="hero">
        <h1>SMART TRACKING ORDER</h1>
        <h2>Track your orders easily with smart tracking order system</h2>
    </div>
</header>

<!-- CONTENT -->
<section>
    <h2>Track Your Order</h2>
    <form method="post" action="/track">
        <label for="order_number">Order Number:</label>
        <input type="text" id="order_number" name="order_number" required>
        <button type="submit">Track Order</button>
    </form>
</section>

<div class="about">
    <h1>About Smart Tracking Order</h1>
    <p>Smart Tracking Order is a modern and efficient system designed to help users track their orders seamlessly. With a user-friendly interface and robust backend, it ensures that you can access real-time updates on your order status anytime, anywhere.</p>
    <h2>Features</h2>
    <ul>
        <li>Real-time order tracking</li>
        <li>Secure and reliable system</li>
        <li>Easy-to-use interface</li>
        <li>24/7 customer support</li>
    </ul>
    <h2>Our Mission</h2>
    <p>Our mission is to provide a hassle-free order tracking experience for our users, ensuring transparency and trust in every transaction.</p>
    <h2>Get Started</h2>
    <p>To start tracking your orders, simply enter your order number in the tracking form above and click "Track Order." Stay updated with the latest information about your orders in just a few clicks!</p>
</div>

<!-- FOOTER: DEBUG INFO + COPYRIGHTS -->
<footer>
    <p>&copy; <?= date('Y') ?> Kanara Foundation. CodeIgniter is open source project released under the MIT open source licence.</p>
</footer>

<!-- SCRIPTS -->
<script {csp-script-nonce}>
    document.getElementById("menuToggle")?.addEventListener('click', toggleMenu);
    function toggleMenu() {
        var menuItems = document.getElementsByClassName('menu-item');
        for (var i = 0; i < menuItems.length; i++) {
            var menuItem = menuItems[i];
            menuItem.classList.toggle("hidden");
        }
    }
</script>

</body>
</html>
