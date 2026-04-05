<?php 
session_start();
include '../admin_panel/includes/config.php';

// ইউজার লগইন চেক
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ইউজারের ইমেইল নাও
$email_query = mysqli_query($conn, "SELECT email, full_name FROM users WHERE id='$user_id'");
$user_data = mysqli_fetch_assoc($email_query);
$user_email = $user_data['email'];

// ইউজারের অর্ডারগুলো আনা
$order_query = mysqli_query($conn, "SELECT * FROM orders WHERE email='$user_email' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>আমার অর্ডারসমূহ | ময়মনসিংহ শপঘর</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { 
            --primary: #ff7800; 
             --light-gray: #000;
            --dark: #130f40; 
            --bg: #000; 
            --white: #fff;
            --shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        * {   margin: 0; padding: 0;
            box-sizing: border-box;
            font-family: 'Hind Siliguri', sans-serif;
            text-decoration: none;
            transition: var(--transition);}
        html { font-size: 62.5%; overflow-x: hidden; }
        body { background: var(--bg); padding-top: 10rem; }



        
/* --- HEADER --- */
.header {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem 7%;
    background: var(--primary);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(0,0,0,0.05);
    transition: var(--transition);
}

.header.scrolled {
    padding: 1rem 7%;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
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
    bottom: 0; left: 0;
    width: 0; height: 2px;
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
    background: var(--light-gray);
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
    top: -120%; left: 50%;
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
    display: none; /* ডেক্সটপে মেনু বাটন দেখা যাবে না */
}

/* --- Mobile & Tablet Responsive (৭৬৮ পিক্সেল বা তার নিচে) --- */
@media (max-width: 768px) {
    
    html { font-size: 50%; } /* ফন্ট সাইজ আরও একটু ছোট করা হয়েছে */

    .header {
        padding: 1.5rem 2rem;
    }

    /* মোবাইল লোগো ছোট করা */
    .header .logo {
        font-size: 2.3rem; /* ডেক্সটপের চেয়ে ছোট */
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
        right: -110%; /* শুরুতে স্ক্রিনের বাইরে থাকবে */
        width: 28rem;
        height: 100vh;
        background: var(--white);
        display: flex;
        flex-direction: column;
        padding: 4rem 2rem;
        gap: 1rem;
        box-shadow: -10px 0 30px rgba(0,0,0,0.1);
        transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1001;
    }

    .header .navbar.active {
        right: 0; /* একটিভ হলে স্ক্রিনে আসবে */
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
        padding-left: 2.5rem; /* হোভার করলে একটু ডানে সরবে */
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
        display: none; /* খুব ছোট ফোনে শুধু আইকন দেখাবে বা নাম হাইড হবে (অপশনাল) */
    }
    
    /* যদি নাম রাখতে চান তবে নিচের কোডটি ব্যবহার করুন */
    /* .header .logo { font-size: 1.6rem; } */
}


        .container { max-width: 1300px; margin: 3rem auto; background: var(--white); padding: 25px; border-radius: 15px; box-shadow: var(--shadow); }
        h2 { margin-bottom: 25px; border-left: 5px solid var(--primary); padding-left: 15px; font-size: 2rem; }

        .order-card { border: 1px solid #eee; border-radius: 10px; padding: 20px; margin-bottom: 20px; transition: 0.3s; }
        .order-card:hover { border-color: var(--primary); box-shadow: 0 5px 10px rgba(0,0,0,0.05); }
        
        .order-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f1f1; padding-bottom: 10px; margin-bottom: 10px; flex-wrap: wrap; }
        .order-id { font-weight: bold; color: var(--primary); font-size: 2rem; }
        .order-date { font-size: 1.5rem; color: #777; margin-top: 5px; }

        .status-badge { padding: 6px 15px; border-radius: 20px; font-size:1.5rem; font-weight: bold; text-transform: capitalize; }
        .status-pending { background: #fff4e5; color: #ffab00; }
        .status-processing { background: #e3f2fd; color: #1976d2; }
        .status-shipping { background: #fff3e0; color: #ff6d00; }
        .status-completed { background: #e6fcf5; color: #0ca678; }
        .status-cancelled { background: #fff5f5; color: #ff6b6b; }

        .product-list { font-size: 1.5rem; color: #555; margin-top: 10px; }
        .product-list div { padding: 4px 0; }
        .total-price { text-align: right; font-weight: bold; font-size: 1.5rem; margin-top: 10px; color: var(--dark); }

        .empty-msg { text-align: center; padding: 50px; color: #888; }
        .btn-back { display: inline-block; margin-top: 20px; text-decoration: none; color: var(--primary); font-weight: bold;font-size: 1.5rem; }
        @media(max-width:600px){
            .order-header { flex-direction: column; align-items: flex-start; }
            .status-badge { margin-top: 10px; }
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


<div class="container">
    <h2><i class="fas fa-box"></i> আমার অর্ডারসমূহ</h2>

    <?php if(mysqli_num_rows($order_query) > 0): ?>
        <?php while($order = mysqli_fetch_assoc($order_query)): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <span class="order-id">অর্ডার আইডি: #<?php echo $order['id']; ?></span><br>
                        <span class="order-date"><?php echo date('d M, Y h:i A', strtotime($order['order_date'])); ?></span>
                    </div>
                    <?php 
                        $status = $order['order_status'];
                        $status_class = 'status-pending';
                        if($status=='processing') $status_class='status-processing';
                        elseif($status=='shipping') $status_class='status-shipping';
                        elseif($status=='completed') $status_class='status-completed';
                        elseif($status=='cancelled') $status_class='status-cancelled';
                    ?>
                    <span class="status-badge <?php echo $status_class; ?>"><?php echo $status; ?></span>
                </div>

                <div class="product-list">
                    <strong>পণ্যসমূহ:</strong>
                    <?php 
                        $items = json_decode($order['order_item'], true);
                        if($items){
                            foreach($items as $item){
                                echo "<div>• {$item['name']} (x{$item['quantity']})</div>";
                            }
                        } else {
                            echo "<div>পণ্য নেই</div>";
                        }
                    ?>
                </div>

                <div class="total-price">
                    সর্বমোট: ৳ <?php echo number_format($order['total_amount'], 2); ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="empty-msg">
            <i class="fas fa-shopping-basket" style="font-size: 3rem; margin-bottom: 15px;"></i>
            <p>আপনি এখন পর্যন্ত কোনো অর্ডার করেননি।</p>
            <a href="index.php" class="btn-back">কেনাকাটা শুরু করুন</a>
        </div>
    <?php endif; ?>

    <a href="profile.php" class="btn-back"><i class="fas fa-arrow-left"></i> প্রোফাইলে ফিরে যান</a>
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
