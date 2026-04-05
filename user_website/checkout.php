<?php 
session_start();
include '../admin_panel/includes/config.php';

// ইউজার লগইন চেক
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_msg = "";

// অর্ডার প্লেস করার লজিক
if(isset($_POST['place_order'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $cart_items = $_POST['cart_json']; 
    $total_amount = mysqli_real_escape_string($conn, $_POST['total_price']);

    $delivery_address = json_encode([
        'name' => $full_name,
        'phone' => $phone,
        'address' => $address
    ], JSON_UNESCAPED_UNICODE);

    $order_token = uniqid('order_');

    $stmt = $conn->prepare("INSERT INTO orders (token, email, order_item, delivery_address, total_amount, payment_status, order_status) VALUES (?, ?, ?, ?, ?, 'pending', 'pending')");
    $stmt->bind_param("ssssd", $order_token, $email, $cart_items, $delivery_address, $total_amount);

    if($stmt->execute()){
        $success_msg = "OrderPlaced";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>চেকআউট | ময়মনসিংহ শপঘর</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">

<style>

:root {
    --primary: #ff7800;
    --secondary: #130f40;
    --white: #fff;
    --bg: #f8f9fa;
    --shadow: rgba(0,0,0,0.1);
    --success: #2ecc71;
    --danger: #ff4757;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Hind Siliguri", sans-serif;
    text-decoration: none;
    outline: none;
    border: none;
}

html {
    font-size: 62.5%;
    overflow-x: hidden;
    scroll-behavior: smooth;
}

body {
      
 background: #000;
   display: flex;
    flex-direction: column;
    min-height: 100vh; /* পুরো স্ক্রিনের উচ্চতা নিবে */
    margin: 0;
    padding-top: 70px; 
}




/* --- HEADER --- */
.header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem 7%;
    background: #ff7800;
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    transition: var(--transition);
}

.header.scrolled {
    padding: 1rem 7%;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.header .logo {
    font-size: 2.4rem;
    font-weight: 800;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 10px;
}

.header .logo i {
    color: #fff;
}

.header .navbar a {
    font-size: 1.7rem;
    margin: 0 1.2rem;
    color: #fff;
    font-weight: 600;
    position: relative;
    padding-bottom: 5px;
}

.header .navbar a:hover {
    color: #000;
}

.header .navbar a::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--primary);
    transition: var(--transition);
}

.header .navbar a:hover::after {
    width: 100%;
}

/* --- ICONS & PROFILE ICON FIX --- */
.header .icons {
    display: flex;
    align-items: center;
    color: #fff;
}

.header .icons a,
.header .icons div {
    height: 4.5rem;
    width: 4.5rem;
    line-height: 4.5rem;
    font-size: 2rem;
    background: #000;
    color: #fff;
    border-radius: 50%;
    margin-left: .8rem;
    cursor: pointer;
    text-align: center;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    justify-content: center;
}


.header .icons div,
.header .icons a div {
    height: 4.5rem;
    width: 4.5rem;
    line-height: 4.5rem;
    font-size: 2rem;
    background: #000;
    color: #fff;
    border-radius: 50%;
    margin-left: .8rem;
    cursor: pointer;
    text-align: center;
    transition: var(--transition);
    display: inline-block;
}

.header .icons div:hover,
.header .icons a div:hover {
    background: var(--primary);
    color: var(--white);
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(255, 120, 0, 0.3);
}

/* Cart Badge */
#cart-btn {
    position: relative;
}

.cart-count {
    position: absolute;
    top: -0.5rem;
    right: -0.5rem;
    background: #ff4757;
    color: #fff;
    font-size: 1.1rem;
    height: 2rem;
    width: 2rem;
    line-height: 1.7rem;
    border-radius: 50%;
    font-weight: bold;
    border: 2px solid #fff;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* --- SEARCH FORM --- */
.header .search-form {
    position: absolute;
    top: -120%;
    left: 50%;
    transform: translateX(-50%);
    width: 60%;
    background: var(--white);
    height: 6rem;
    display: flex;
    align-items: center;
    padding: 0 2rem;
    border-radius: 5rem;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.header .search-form.active {
    top: 110%;
}

.header .search-form input {
    width: 100%;
    font-size: 1.6rem;
    color: var(--dark);
    padding: 1rem;
    background: transparent;
}

/* --- Desktop Default (ডেক্সটপে মেনু আইকন হাইড থাকবে) --- */
#menu-btn {
    display: none;
    /* ডেক্সটপে মেনু বাটন দেখা যাবে না */
}

/* --- Mobile & Tablet Responsive (৭৬৮ পিক্সেল বা তার নিচে) --- */
@media (max-width: 768px) {

    html {
        font-size: 50%;
    }

    /* ফন্ট সাইজ আরও একটু ছোট করা হয়েছে */

    .header {
        padding: 1.5rem 2rem;
    }

    /* মোবাইল লোগো ছোট করা */
    .header .logo {
        font-size: 2.3rem;
        /* ডেক্সটপের চেয়ে ছোট */
        gap: 5px;
    }

    /* মোবাইলে মেনু বাটন শো করা */
    #menu-btn {
        display: inline-block;
    }

    /* নেভিগেশন বার মোবাইল ভার্সন */
    .header .navbar {
        position: fixed;
        top: 0;
        right: -110%;
        /* শুরুতে স্ক্রিনের বাইরে থাকবে */
        width: 28rem;
        height: 100vh;
        background: var(--white);
        display: flex;
        flex-direction: column;
        padding: 4rem 2rem;
        gap: 1rem;
        box-shadow: -10px 0 30px rgba(0, 0, 0, 0.1);
        transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1001;
    }

    .header .navbar.active {
        right: 0;
        /* একটিভ হলে স্ক্রিনে আসবে */
    }

    .header .navbar a {
        font-size: 2rem;
        display: block;
        padding: 1.5rem;
        margin: 0;
        border-bottom: 1px solid #f1f2f6;
        width: 100%;
        color: var(--dark);
    }

    .header .navbar a:hover {
        background: var(--light-gray);
        padding-left: 2.5rem;
        /* হোভার করলে একটু ডানে সরবে */
    }

    /* আইকন সাইজ মোবাইলে সামান্য ছোট করা */
    .header .icons div,
    .header .icons a div {
        height: 5rem;
        width: 5rem;
        line-height: 5rem;
        font-size: 2rem;
    }

    .header .search-form {
        width: 90%;
        height: 5.5rem;
    }
}

/* আরও ছোট ফোনের জন্য (৪৫০ পিক্সেল) */
@media (max-width: 450px) {
    .header .logo span {
        display: none;
        /* খুব ছোট ফোনে শুধু আইকন দেখাবে বা নাম হাইড হবে (অপশনাল) */
    }

    /* যদি নাম রাখতে চান তবে নিচের কোডটি ব্যবহার করুন */
    /* .header .logo { font-size: 1.6rem; } */
}




.checkout-container {
    max-width: 1100px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 30px;
    padding: 0 15px;
}

.box {
    background: var(--white);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px var(--shadow);
}

h2 {
    font-size: 2.5rem;
    margin-bottom: 25px;
    color: var(--secondary);
    display: flex;
    align-items: center;
    gap: 10px;
}

h2 i {
    color: var(--primary);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-size: 1.2rem;
    margin-bottom: 8px;
    display: block;
    color: #555;
}

.form-group input, .form-group textarea {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    border: 1px solid #ddd;
    font-size: 1.3rem;
    transition: 0.3s;
}

.form-group input:focus, .form-group textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 10px rgba(255,120,0,0.2);
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
    font-size: 1.3rem;
}

.order-item img {
    width: 50px;
    border-radius: 8px;
}

.total-box {
    margin-top: 20px;
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary);
    text-align: right;
}

.place-order-btn {
    width: 100%;
    background: var(--primary);
    color: var(--white);
    border: none;
    padding: 16px;
    border-radius: 12px;
    font-size: 1.3rem;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.place-order-btn:hover {
    background: #e66b00;
    transform: translateY(-2px);
}

/* Toast Notification */
#toast {
    position: fixed;
    top: 30px;
    right: 30px;
    background: var(--success);
    color: var(--white);
    padding: 18px 25px;
    border-radius: 12px;
    font-size: 1.2rem;
    font-weight: 600;
    display: none;
    box-shadow: 0 5px 20px var(--shadow);
    z-index: 9999;
    animation: slideIn 0.5s forwards;
}

@keyframes slideIn {
    0% { opacity: 0; transform: translateX(100%); }
    100% { opacity: 1; transform: translateX(0); }
}

@media (max-width: 900px) {
    .checkout-container { grid-template-columns: 1fr; }
}



/* Footer Styles */
:root {
    --primary: #ff7800; /* আপনার মেইন কালার */
    --footer-dark: #0a0a0a;
    --glass: rgba(255, 255, 255, 0.05);
}


.footer {
    background: var(--footer-dark);
    padding-top: 50px;
    position: relative;
    overflow: hidden;
}

/* Newsletter Style */
.newsletter-section {
    max-width: 1200px;
    margin: 0 auto 60px;
    padding: 40px;
    background: linear-gradient(135deg, var(--primary), #e66a00);
    border-radius: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
}

.newsletter-text h3 { color: #fff; font-size: 2.2rem; }
.newsletter-text p { color: #f0f0f0; font-size: 1.4rem; }

.newsletter-form {
    display: flex;
    background: #fff;
    padding: 5px;
    border-radius: 50px;
    width: 100%;
    max-width: 450px;
}

.newsletter-form input {
    flex: 1;
    padding: 12px 20px;
    border: none;
    outline: none;
    font-size: 1.4rem;
    border-radius: 50px;
}

.newsletter-form button {
    background: var(--footer-dark);
    color: #fff;
    padding: 10px 25px;
    border-radius: 50px;
    cursor: pointer;
    font-size: 1.4rem;
    transition: 0.3s;
}

.newsletter-form button:hover { background: #333; }






/* Container & Boxes */
.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 7%;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 40px;
}

.footer-logo {
    font-size: 2.2rem;
    color: #fff;
    font-weight: bold;
    margin-bottom: 20px;
}

.footer-logo i { color: var(--primary); }

.footer-box h3 {
    color: #fff;
    font-size: 1.8rem;
    margin-bottom: 25px;
    position: relative;
}

.footer-box h3::after {
    content: '';
    position: absolute;
    left: 0; bottom: -8px;
    width: 40px; height: 3px;
    background: var(--primary);
}

/* Links & Icons */
.footer-links li { margin-bottom: 12px; }
.footer-links li a {
    color: #bbb;
    font-size: 1.5rem;
    transition: 0.3s;
}

.footer-links li a:hover {
    color: var(--primary);
    padding-left: 10px;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.social-links a {
    height: 40px; width: 40px;
    background: var(--glass);
    display: flex;
    align-items: center; justify-content: center;
    border-radius: 50%;
    color: #fff;
    font-size: 1.6rem;
    transition: 0.4s;
    border: 1px solid rgba(255,255,255,0.1);
}

.social-links a:hover {
    background: var(--color);
    transform: rotate(360deg) scale(1.1);
    border-color: var(--color);
}

/* Contact Info */
.contact-info p {
    color: #bbb;
    font-size: 1.5rem;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.contact-info i { color: var(--primary); }

/* Footer Bottom */
.footer-bottom {
    margin-top: 60px;
    background: #000;
    padding: 25px 7%;
    border-top: 1px solid var(--glass);
}

.bottom-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.bottom-container p { font-size: 1.4rem; color: #888; }
.bottom-container p span { color: var(--primary); }

.payment-icons { display: flex; gap: 15px; opacity: 0.7; }

/* Responsive */
@media (max-width: 768px) {
    .newsletter-section { text-align: center; justify-content: center; margin: 0 20px 40px; }
    .bottom-container { justify-content: center; text-align: center; }
}

</style>
</head>
<body>






<header class="header">
    <a href="index.php" class="logo">
        <i class="fas fa-shopping-basket"></i> <span>ময়মনসিংহ শপঘর</span>
    </a>

    <nav class="navbar">
        <a href="index.php">হোম</a>
        <a href="#products">পণ্য</a>
        <a href="#categories">বিভাগ</a>
        <a href="#reviews">বৈশিষ্ট্য</a>
        <a href="#blogs">ব্লগ</a>
    </nav>
    
    <div class="icons">
        <div id="menu-btn" class="fas fa-bars"></div>
        <div id="search-btn" class="fas fa-search"></div>
        <a href="view_cart.php" id="cart-btn" class="fas fa-shopping-cart">
            <span class="cart-count">0</span>
        </a>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="profile.php" class="fas fa-user" id="login-btn" title="প্রোফাইল"></a>
        <?php else: ?>
            <a href="login.php" class="fas fa-user" id="login-btn" title="লগইন"></a>
        <?php endif; ?>
    </div>

    <form action="index.php" method="GET" class="search-form">
        <input type="search" name="search" id="search-box" value="<?php echo htmlspecialchars($search); ?>" placeholder="পণ্য খুঁজুন...">
        <button type="submit" style="background:none; border:none; cursor:pointer;">
            <label for="search-box" class="fas fa-search"></label>
        </button>
    </form>
</header>

<!-- Toast -->
<div id="toast">অর্ডার সফল হয়েছে!</div>



<div class="checkout-container">

    <!-- Delivery Form -->
    <div class="box">
        <h2><i class="fas fa-truck"></i> ডেলিভারি ঠিকানা</h2>
        <form id="checkoutForm" method="POST">
            <div class="form-group">
                <label>আপনার ইমেইল</label>
                <input type="email" name="email" placeholder="আপনার ইমেইল লিখুন" required>
            </div>
            <div class="form-group">
                <label>আপনার পূর্ণ নাম</label>
                <input type="text" name="full_name" placeholder="নাম লিখুন" required>
            </div>
            <div class="form-group">
                <label>ফোন নম্বর</label>
                <input type="text" name="phone" placeholder="০১৭xxxxxxxx" required>
            </div>
            <div class="form-group">
                <label>বিস্তারিত ঠিকানা</label>
                <textarea name="address" rows="3" placeholder="গ্রাম/মহল্লা, থানা, জেলা" required></textarea>
            </div>

            <input type="hidden" name="cart_json" id="cart_json">
            <input type="hidden" name="total_price" id="total_price_input">
            
            <button type="submit" name="place_order" class="place-order-btn">অর্ডার কনফার্ম করুন</button>
        </form>
    </div>

    <!-- Order Summary -->
    <div class="box">
        <h2><i class="fas fa-shopping-cart"></i> আপনার অর্ডার</h2>
        <div id="checkout-items-list"></div>
        <div class="total-box" id="final-total">সর্বমোট: ৳ ০</div>
    </div>

</div>




<footer class="footer">
    <div class="newsletter-section">
        <div class="newsletter-container">
            <div class="newsletter-text">
                <h3>আমাদের সাথে যুক্ত থাকুন</h3>
                <p>নতুন অফার এবং আপডেট পেতে সাবস্ক্রাইব করুন</p>
            </div>
            <form class="newsletter-form">
                <input type="email" placeholder="আপনার ইমেইল দিন...">
                <button type="submit">সাবস্ক্রাইব</button>
            </form>
        </div>
    </div>

    <div class="footer-container">
        <div class="footer-box about">
            <div class="footer-logo">
                <i class="fas fa-shopping-basket"></i> <span>ময়মনসিংহ শপঘর</span>
            </div>
            <p>আমরা ময়মনসিংহের সেরা এবং খাঁটি পণ্য পৌঁছে দেই আপনার দোরগোড়ায়। গুণমান এবং বিশ্বাসই আমাদের মূল ভিত্তি।</p>
            <div class="social-links">
                <a href="#" style="--color: #1877F2;"><i class="fab fa-facebook-f"></i></a>
                <a href="#" style="--color: #E4405F;"><i class="fab fa-instagram"></i></a>
                <a href="#" style="--color: #FF0000;"><i class="fab fa-youtube"></i></a>
                <a href="#" style="--color: #25D366;"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>

        <div class="footer-box">
            <h3>কুইক লিংকস</h3>
            <ul class="footer-links">
                <li><a href="index.php">হোম পেজ</a></li>
                <li><a href="#products">পণ্য সমূহ</a></li>
                <li><a href="#categories">বিভাগ</a></li>
                <li><a href="#blogs">আমাদের ব্লগ</a></li>
            </ul>
        </div>

        <div class="footer-box">
            <h3>কাস্টমার সাপোর্ট</h3>
            <ul class="footer-links">
                <li><a href="#">অর্ডার ট্র্যাকিং</a></li>
                <li><a href="#">রিটার্ন পলিসি</a></li>
                <li><a href="#">প্রাইভেসি পলিসি</a></li>
                <li><a href="#">যোগাযোগ</a></li>
            </ul>
        </div>

        <div class="footer-box contact-info">
            <h3>যোগাযোগ</h3>
            <p><i class="fas fa-map-marker-alt"></i>ময়মনসিংহ পলিটেকনিক ইনস্টিটিউটে</p>
            <p><i class="fas fa-phone-alt"></i> +৮৮০ ১৭০০-০০০০০০</p>
            <p><i class="fas fa-envelope"></i> info@shopghor.com</p>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="bottom-container">
            <p>&copy; 2026 <span>ময়মনসিংহ শপঘর</span>. অল রাইট রিজার্ভড।</p>
            <div class="payment-icons">
                <img src="https://logos-world.net/wp-content/uploads/2024/10/Bkash-Logo.jpg" alt="bkash" style="height: 30px;">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRwxvjmtyGG55lb7Z88oSK1x4QhWGd_r3e3dA&s" alt="nagad" style="height: 30px;">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSaRBbh5d56jKusKWr6RWFy3C24K_HLwcqevg&s" alt="visa" style="height: 30px;">
            </div>
        </div>
    </div>
</footer>




<script>
function loadCheckout() {
    let cart = JSON.parse(localStorage.getItem('my_cart')) || [];
    let itemsList = document.getElementById('checkout-items-list');
    let finalTotal = document.getElementById('final-total');
    let cartJsonInput = document.getElementById('cart_json');
    let totalPriceInput = document.getElementById('total_price_input');
    
    let totalAmount = 0;

    if (cart.length === 0) {
        window.location.href = 'index.php';
        return;
    }

    itemsList.innerHTML = '';
    cart.forEach(item => {
        let subtotal = parseFloat(item.price) * parseInt(item.quantity);
        totalAmount += subtotal;

        itemsList.innerHTML += `
            <div class="order-item">
                <div style="display:flex; align-items:center; gap:10px;">
                    <img src="../admin_panel/uploads/${item.image}">
                    <span>${item.name} (x${item.quantity})</span>
                </div>
                <strong>৳ ${subtotal}</strong>
            </div>
        `;
    });

    finalTotal.innerText = 'সর্বমোট: ৳ ' + totalAmount;
    cartJsonInput.value = JSON.stringify(cart);
    totalPriceInput.value = totalAmount;
}

// অর্ডার সফল হলে টোস্ট দেখানো এবং লোকালস্টোরেজ ক্লিয়ার
<?php if($success_msg == "OrderPlaced"): ?>
localStorage.removeItem('my_cart');
const toast = document.getElementById('toast');
toast.style.display = 'block';
setTimeout(() => {
    toast.style.display = 'none';
}, 4000);
<?php endif; ?>

document.addEventListener('DOMContentLoaded', loadCheckout);

// Header elements
const header = document.querySelector('.header');
const searchForm = document.querySelector('.search-form');
const navbar = document.querySelector('.navbar');

// Scroll Effect
window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 50);
});

// Search Toggle
document.querySelector('#search-btn').onclick = (e) => {
    e.stopPropagation();
    searchForm.classList.toggle('active');
    navbar.classList.remove('active');
};

// Menu Toggle (Mobile)
document.querySelector('#menu-btn').onclick = (e) => {
    e.stopPropagation();
    navbar.classList.toggle('active');
    searchForm.classList.remove('active');
};

// Close everything on Click Outside
document.addEventListener('click', (e) => {
    if (!header.contains(e.target)) {
        searchForm.classList.remove('active');
        navbar.classList.remove('active');
    }
});


</script>

</body>
</html>
