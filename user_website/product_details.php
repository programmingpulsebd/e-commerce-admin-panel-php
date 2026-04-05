<?php
session_start();
include '../admin_panel/includes/config.php'; 

if(isset($_GET['id'])){
    $product_id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = mysqli_query($conn, "SELECT * FROM product WHERE id = '$product_id'");
    
    if(mysqli_num_rows($query) > 0){
        $product = mysqli_fetch_assoc($query);
        $hasDiscount = ($product['discount_price'] > 0 && $product['discount_price'] < $product['price']);
        $finalPrice = $hasDiscount ? $product['discount_price'] : $product['price'];
    } else {
        die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'><h1>দুঃখিত!</h1><p>পণ্যটি খুঁজে পাওয়া যায়নি।</p><a href='index.php'>হোমে ফিরে যান</a></div>");
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> | ময়মনসিংহ শপঘর</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>


        :root { --primary: #ff7800; --primary-dark: #e66c00; --dark: #130f40; --light: #666; --bg: #f4f6f9; }
        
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





  .wrapper { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .back-link { display: inline-flex; align-items: center; gap: 8px; color: #fff;font-size: 2rem; text-decoration: none; font-weight: 500; margin-bottom: 20px; transition: 0.3s; }
        .back-link:hover { color: var(--primary); }

        /* Main Grid Layout */
        .product-container { display: grid; grid-template-columns: 1fr 400px; gap: 30px; align-items: start; }

        /* Left Side: Image & Description */
        .left-column { display: flex; flex-direction: column; gap: 30px; }
        
        .image-card { background: #fff; padding: 20px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); text-align: center; }
        .image-gallery { position: relative; height: 500px; display: flex; align-items: center; justify-content: center; background: #fff; overflow: hidden; }
        .image-gallery img { max-width: 100%; max-height: 100%; object-fit: contain; }
        
        .description-card { background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .description-card h3 { font-size: 2.5rem; margin-bottom: 15px; border-bottom: 2px solid #f1f1f1; padding-bottom: 10px; color: var(--primary); }
        .description-card p { font-size: 2rem; color: #444; white-space: pre-line; text-align: justify; }

        /* Right Side: Sticky Buy Box */
        .right-column { position: sticky; top: 20px; }
        .buy-card { background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid #eee; }
        
        .product-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 15px; line-height: 1.3; }
        .price-box { margin: 20px 0; padding: 15px; background: #fff9f4; border-radius: 12px; }
        .current-price { font-size: 2.5rem; font-weight: 700; color: var(--primary); display: block; }
        .old-price { font-size: 2rem; color: #999; text-decoration: line-through; }

        .feature-list { margin: 20px 0; list-style: none; }
        .feature-list li { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; font-size: 2.0rem; color: #555; }
        .feature-list li i { color: #2ecc71; }

        /* Buttons */
        .action-area { display: flex; flex-direction: column; gap: 12px; margin-top: 25px; }
        .btn { width: 100%; padding: 16px; border-radius: 12px; font-size: 2.0rem; font-weight: 600; text-align: center; border: none; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; }
        
        .btn-cart { background: #fff; color: var(--primary); border: 2px solid var(--primary); }
        .btn-cart:hover { background: #fff5eb; }
        
        .btn-buy { background: var(--primary); color: #fff; }
        .btn-buy:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(255,120,0,0.3); }

        /* Related Products */
        .related-section { margin-top: 50px; }
        .related-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px; margin-top: 20px; }
        .rel-card { background: #fff; padding: 15px; border-radius: 15px; text-align: center; text-decoration: none; color: inherit; transition: 0.3s; box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        .rel-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); }
        .rel-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 10px; margin-bottom: 10px; }

        @media (max-width: 992px) {
            .product-container { grid-template-columns: 1fr; }
            .right-column { position: static; }
            .image-gallery { height: 350px; }
        }


        /* Footer Styles */
footer {
    background: #000000;
    color: #fff;
    padding: 60px 0 20px;
    margin-top: 80px;
    font-family: 'Hind Siliguri', sans-serif;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
}

.footer-box h3 {
    color: var(--primary);
    font-size: 1.4rem;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 10px;
}

.footer-box h3::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 50px;
    height: 2px;
    background: var(--primary);
}

.footer-box p {
    color: #ccc;
    font-size: 0.95rem;
    line-height: 1.8;
}

.footer-links {
    list-style: none;
}

.footer-links li {
    margin-bottom: 12px;
}

.footer-links li a {
    color: #ccc;
    text-decoration: none;
    transition: 0.3s;
    display: flex;
    align-items: center;
    gap: 10px;
}

.footer-links li a:hover {
    color: var(--primary);
    padding-left: 5px;
}

.social-icons {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.social-icons a {
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    border-radius: 50%;
    text-decoration: none;
    transition: 0.3s;
}

.social-icons a:hover {
    background: var(--primary);
    transform: translateY(-5px);
}

.footer-bottom {
    text-align: center;
    margin-top: 50px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
    color: #888;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .footer-container {
        grid-template-columns: 1fr;
        text-align: center;
    }
    .footer-box h3::after {
        left: 50%;
        transform: translateX(-50%);
    }
    .footer-links li a {
        justify-content: center;
    }
    .social-icons {
        justify-content: center;
    }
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

<div class="wrapper">
    <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> কেনাকাটা চালিয়ে যান</a>

    <div class="product-container">
        
        <div class="left-column">
            <div class="image-card">
                <div class="image-gallery">
                    <?php if($hasDiscount): ?>
                        <div class="discount-tag" style="position: absolute; top: 10px; left: 10px; background: #ff4757; color: #fff; padding: 5px 15px; border-radius: 50px; font-weight: 700;">ছাড় চলছে!</div>
                    <?php endif; ?>
                    <img src="../admin_panel/uploads/<?php echo $product['image']; ?>" alt="">
                </div>
            </div>

            <div class="description-card">
                <h3><i class="fas fa-file-alt"></i> পণ্যের বিস্তারিত বিবরণ</h3>
                <p><?php echo nl2br($product['description']); ?></p>
            </div>
        </div>

        <div class="right-column">
            <div class="buy-card">
                <h1 class="product-title"><?php echo $product['name']; ?></h1>
                
                <div class="price-box">
                    <?php if($hasDiscount): ?>
                        <span class="old-price">৳ <?php echo $product['price']; ?></span>
                    <?php endif; ?>
                    <span class="current-price">৳ <?php echo $finalPrice; ?></span>
                </div>

                <ul class="feature-list">
                    <li><i class="fas fa-check-circle"></i> ১০০% অরিজিনাল পণ্য</li>
                    <li><i class="fas fa-truck"></i> সারা দেশে দ্রুত ডেলিভারি</li>
                    <li><i class="fas fa-shield-alt"></i> ক্যাশ অন ডেলিভারি সুবিধা</li>
                    <li><i class="fas fa-headset"></i> ২৪/৭ কাস্টমার সাপোর্ট</li>
                </ul>

                <div class="action-area">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <button  class="btn btn-buy" onclick="buyNow('<?php echo $product['id']; ?>', '<?php echo addslashes($product['name']); ?>', '<?php echo $finalPrice; ?>', '<?php echo $product['image']; ?>')">
                            <i class="fas fa-bolt"></i> সরাসরি অর্ডার করুন
                        </button>
                        <button class="btn btn-cart" onclick="addToCart('<?php echo $product['id']; ?>', '<?php echo addslashes($product['name']); ?>', '<?php echo $finalPrice; ?>', '<?php echo $product['image']; ?>')">
                            <i class="fas fa-shopping-basket"></i> কার্টে যোগ করুন
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-buy" style="background: var(--dark);">
                            <i class="fas fa-lock"></i> লগইন করে অর্ডার করুন
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

    <div class="related-section">
        <h2 style="font-size:2.5rem; border-left: 5px solid var(--primary); padding-left: 15px;  color: #fff;">আরও কিছু পণ্য দেখুন</h2>
        <div class="related-grid">
            <?php
            $rel_sql = "SELECT * FROM product WHERE id != '$product_id' ORDER BY RAND() LIMIT 10";
            $rel_res = mysqli_query($conn, $rel_sql);
            while($rel = mysqli_fetch_assoc($rel_res)){
                $rp = ($rel['discount_price'] > 0) ? $rel['discount_price'] : $rel['price'];
            ?>
                <a href="product_details.php?id=<?php echo $rel['id']; ?>" class="rel-card">
                    <img src="../admin_panel/uploads/<?php echo $rel['image']; ?>" alt="">
                    <h4 style="font-size: 1.5rem; margin-bottom: 5px; height: 40px; overflow: hidden;"><?php echo $rel['name']; ?></h4>
                    <p style="color: var(--primary);font-size: 1.5rem; font-weight: 700;">৳ <?php echo $rp; ?></p>
                </a>
            <?php } ?>
        </div>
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
function buyNow(id, name, price, image) {
    if(typeof addToCart === "function"){
        addToCart(id, name, price, image);
        setTimeout(() => { window.location.href = 'checkout.php'; }, 300);
    } else {
        alert("কার্ট সিস্টেম কাজ করছে না। পেজ রিফ্রেশ দিন।");
    }
}

// কার্ট ডাটা স্টোর করার ফাংশন
function addToCart(id, name, price, image) {
    // আগে থেকে কার্টে কিছু আছে কি না দেখা
    let cart = JSON.parse(localStorage.getItem('my_cart')) || [];

    // চেক করা পণ্যটি আগে থেকেই কার্টে আছে কি না
    let existingItem = cart.find(item => item.id === id);

    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            image: image,
            quantity: 1
        });
    }

    // ব্রাউজারের LocalStorage-এ সেভ করা
    localStorage.setItem('my_cart', JSON.stringify(cart));
    
    updateCartCount(); // কাউন্ট আপডেট করা
    alert(name + " কার্টে যোগ করা হয়েছে!");
}

// হেডারের কার্ট কাউন্ট আপডেট করার ফাংশন
function updateCartCount() {
    let cart = JSON.parse(localStorage.getItem('my_cart')) || [];
    let totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    
    // আপনার .cart-count ক্লাসে সংখ্যা বসানো
    document.querySelector('.cart-count').innerText = totalItems;
}

// পেজ লোড হলে কাউন্ট আপডেট হবে
window.onload = updateCartCount;
</script>

</body>
</html>