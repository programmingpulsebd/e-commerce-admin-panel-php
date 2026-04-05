<?php
session_start(); 
include '../admin_panel/includes/config.php';

/* --- ১. ইনপুট সংগ্রহ (Search & Category) --- */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

/* --- ২. ডাইনামিক ফিল্টার (একত্রে সার্চ এবং ক্যাটাগরি) --- */
$where_clause = " WHERE 1=1 "; // ডিফল্ট কন্ডিশন

if ($search != '') {
    $where_clause .= " AND name LIKE '%$search%' ";
}

if ($category != '') {
    $where_clause .= " AND category_id = '$category' ";
}

/* --- ৩. পেজিনেশন (Pagination) --- */
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = ($page < 1) ? 1 : $page;
$offset = ($page - 1) * $limit;

/* মোট পণ্যের সংখ্যা বের করা */
$totalRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM product $where_clause");
$totalRow = mysqli_fetch_assoc($totalRes);
$totalProducts = $totalRow['total'];
$totalPages = ceil($totalProducts / $limit);

/* পণ্যগুলো ডাটাবেজ থেকে আনা */
$productQuery = mysqli_query(
    $conn,
    "SELECT * FROM product $where_clause ORDER BY id DESC LIMIT $limit OFFSET $offset"
);

/* স্লাইডার কুয়েরি */
$sliderQuery = mysqli_query(
    $conn,
    "SELECT * FROM banner WHERE status=1 ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ময়মনসিংহ শপঘর</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header class="header",style>
    <a href="index.php" class="logo">
        <i class="fas fa-shopping-basket"></i> <span>ময়মনসিংহ শপঘর</span>
    </a>

    <nav class="navbar">
        <a href="index.php">হোম</a>
        <a href="index.php">পণ্য</a>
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

<div class="offer-wrapper">
    <div class="offer-bar">
        <span class="offer-badge">🔥 অফার</span>
        <div class="offer-track">
            <div class="offer-text">
                🛒 আজকের ফ্ল্যাশ সেল! | 🚚 ৯৯৯ টাকার উপরে ফ্রি ডেলিভারি | 🎉 ২০% ছাড় শুধু আজ | 💳 কাশ অন ডেলিভারি সুবিধা | 🍯 খাঁটি মধুতে ১০% ছাড় | 🥗 অর্গানিক সবজিতে বিশেষ ডিসকাউন্ট | 🛍️ নতুন গ্রাহকদের জন্য বিশেষ কুপন | 📦 এক্সপ্রেস ডেলিভারি পাওয়া যাচ্ছে | 🎁 ক্রয় করার সাথে ফ্রি গিফট | 🔥 সীমিত সময়ের জন্য অফার
            </div>
        </div>
    </div>
</div>









<section class="products-section" id="products">
    <?php 
        $displayTitle = "আমাদের সকল পণ্য";
        if($category != '') {
            $catTitleQuery = mysqli_query($conn, "SELECT name FROM category WHERE id = '$category'");
            if($catRow = mysqli_fetch_assoc($catTitleQuery)) $displayTitle = "বিভাগ: " . $catRow['name'];
        } elseif($search != '') {
            $displayTitle = "সার্চ রেজাল্ট: " . htmlspecialchars($search);
        }
    ?>
  

    <div class="products-grid">
        <?php if(mysqli_num_rows($productQuery) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($productQuery)): ?>
                <?php 
                    $hasDiscount = ($row['discount_price'] > 0 && $row['discount_price'] < $row['price']);
                    $finalPrice = $hasDiscount ? $row['discount_price'] : $row['price'];
                ?>
                <div class="product-card">
                    <?php if($hasDiscount): ?>
                        <span class="discount-badge">Sale!</span>
                    <?php endif; ?>
                    <div class="product-img">
                        <a href="product_details.php?id=<?php echo $row['id']; ?>">
                            <img src="../admin_panel/uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                        </a>
                    </div>
                    <h3 title="<?php echo $row['name']; ?>"><?php echo $row['name']; ?></h3>
                    <div class="price-container">
                        <span class="current-price">৳ <?php echo $finalPrice; ?></span>
                        <?php if($hasDiscount): ?>
                            <span class="old-price">৳ <?php echo $row['price']; ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="javascript:void(0);" class="add-to-cart" onclick="addToCart('<?php echo $row['id']; ?>', '<?php echo addslashes($row['name']); ?>', '<?php echo $finalPrice; ?>', '<?php echo $row['image']; ?>')">
                            <i class="fas fa-shopping-cart"></i> কার্টে যোগ করুন
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="add-to-cart"><i class="fas fa-lock"></i> লগইন করে কিনুন</a>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column:1/-1;text-align:center;padding:50px;">
                <i class="fas fa-box-open" style="font-size:3rem;color:#ccc;"></i>
                <p style="margin-top:15px;font-size:1.2rem;color:#777;">দুঃখিত, এই বিভাগে কোনো পণ্য পাওয়া যায়নি</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="pagination">
        <?php 
            $search_url = ($search != '') ? "&search=" . urlencode($search) : ""; 
            $cat_url = ($category != '') ? "&category=" . urlencode($category) : ""; 
        ?>
        <?php if($page > 1): ?>
            <a href="?page=<?php echo $page-1 . $search_url . $cat_url; ?>#products"><i class="fas fa-chevron-left"></i> Prev</a>
        <?php endif; ?>
        <?php for($p=1;$p<=$totalPages;$p++): ?>
            <a href="?page=<?php echo $p . $search_url . $cat_url; ?>#products" class="<?php echo ($p==$page)?'active':''; ?>"><?php echo $p; ?></a>
        <?php endfor; ?>
        <?php if($page < $totalPages): ?>
            <a href="?page=<?php echo $page+1 . $search_url . $cat_url; ?>#products">Next <i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
    </div>
</section>


<section class="category-section" id="categories">
    <h2 class="section-title">বিভাগ সমূহ</h2>
    <div class="category-filter-container">
        <a href="index.php#products" class="cat-filter-btn <?php echo ($category == '') ? 'active' : ''; ?>">
            সব পণ্য
        </a>
        <?php
        $catListQuery = mysqli_query($conn, "SELECT * FROM category");
        while($cat = mysqli_fetch_assoc($catListQuery)):
        ?>
            <a href="index.php?category=<?php echo $cat['id']; ?>#products" 
               class="cat-filter-btn <?php echo ($category == $cat['id']) ? 'active' : ''; ?>">
                <?php echo $cat['name']; ?>
            </a>
        <?php endwhile; ?>
    </div>
</section>


<?php if($search == '' && $category == ''): ?>
<div class="slider">
    <div class="slides">
        <?php $i=0; while($row=mysqli_fetch_assoc($sliderQuery)): ?>
            <?php 
                $imgPath = '../admin_panel/uploads/'.$row['image'];
                if(!file_exists($imgPath)) $imgPath = 'assets/images/default.jpg';
            ?>
            <?php if($row['link']): ?>
                <a href="<?php echo $row['link']; ?>" class="slide" style="background-image:url('<?php echo $imgPath; ?>')"></a>
            <?php else: ?>
                <div class="slide" style="background-image:url('<?php echo $imgPath; ?>')"></div>
            <?php endif; ?>
        <?php $i++; endwhile; ?>
    </div>
    <div class="dots">
        <?php for($j=0; $j<$i; $j++): ?>
            <span class="dot <?php echo ($j==0)?'active':''; ?>"></span>
        <?php endfor; ?>
    </div>
</div>
<?php endif; ?>






<section class="reviews" id="reviews">
    <h2 class="section-title">গ্রাহকের মতামত</h2>

    <div class="reviews-container">

        <div class="review-card">
            <div class="user-icon"><i class="fas fa-user"></i></div>
            <p>"ময়মনসিংহ শপঘর থেকে মধু অর্ডার করেছিলাম। কোয়ালিটি খুব ভালো ছিল এবং ডেলিভারি অনেক দ্রুত পেয়েছি।"</p>
            <h3>আব্দুর রহমান</h3>
            <div class="stars">★★★★★</div>
        </div>

        <div class="review-card">
            <div class="user-icon"><i class="fas fa-user"></i></div>
            <p>"পণ্যের দাম বাজারের তুলনায় কম এবং সার্ভিস অনেক প্রফেশনাল। ধন্যবাদ শপঘর টিমকে!"</p>
            <h3>সুমি আক্তার</h3>
            <div class="stars">★★★★☆</div>
        </div>

        <div class="review-card">
            <div class="user-icon"><i class="fas fa-user"></i></div>
            <p>"খুবই ট্রাস্টেড একটি অনলাইন শপ। ময়মনসিংহের ভেতর হোম ডেলিভারি সিস্টেমটা দারুণ।"</p>
            <h3>জাহিদ হাসান</h3>
            <div class="stars">★★★★★</div>
        </div>

        <div class="review-card">
            <div class="user-icon"><i class="fas fa-user"></i></div>
            <p>"আমি এখান থেকে গ্রোসারি আইটেম নিয়েছি। প্যাকেজিং খুব উন্নত ছিল এবং জিনিসগুলো একদম ফ্রেশ।"</p>
            <h3>নাহিদ আহমেদ</h3>
            <div class="stars">★★★★★</div>
        </div>

        <div class="review-card">
            <div class="user-icon"><i class="fas fa-user"></i></div>
            <p>"কাস্টমার সার্ভিসের ব্যবহার অনেক অমায়িক। যেকোনো প্রশ্নে দ্রুত সাপোর্ট পেয়েছি।"</p>
            <h3>সাদিয়া ইসলাম</h3>
            <div class="stars">★★★★★</div>
        </div>

        <div class="review-card">
            <div class="user-icon"><i class="fas fa-user"></i></div>
            <p>"সহজ পেমেন্ট সিস্টেম আর ঝামেলাহীন অর্ডার প্রসেস। নিয়মিত এখান থেকেই কেনাকাটা করি।"</p>
            <h3>মিজানুর রহমান</h3>
            <div class="stars">★★★★★</div>
        </div>

        <div class="review-card">
            <div class="user-icon"><i class="fas fa-user"></i></div>
            <p>"ঘরে বসে ফ্রেশ সবজি ও মাছ পাওয়া আমাদের মতো ব্যস্ত মানুষের জন্য সত্যিই সুবিধাজনক।"</p>
            <h3>জান্নাতুল ফেরদৌস</h3>
            <div class="stars">★★★★★</div>
        </div>

        <div class="review-card">
            <div class="user-icon"><i class="fas fa-user"></i></div>
            <p>"অর্ডার কনফার্মেশন থেকে ডেলিভারি—সবকিছুই খুব প্রফেশনালভাবে করা হয়।"</p>
            <h3>তানভীর আহমেদ</h3>
            <div class="stars">★★★★☆</div>
        </div>

        <div class="review-card">
            <div class="user-icon"><i class="fas fa-user"></i></div>
            <p>"ময়মনসিংহে সেরা অনলাইন শপিং অভিজ্ঞতা। পণ্যের কালেকশন খুব ভালো।"</p>
            <h3>নুসরাত জাহান</h3>
            <div class="stars">★★★★★</div>
        </div>

        <div class="review-card">
            <div class="user-icon"><i class="fas fa-user"></i></div>
            <p>"বাজারে যাওয়ার ঝামেলা ছাড়াই ঘরে বসে প্রয়োজনীয় সবকিছু পাওয়া যায়। খুবই সন্তুষ্ট।"</p>
            <h3>শফিকুল ইসলাম</h3>
            <div class="stars">★★★★★</div>
        </div>

    </div>
</section>


<section class="blogs" id="blogs">
    <h2 class="section-title">আমাদের ব্লগ</h2>

    <div class="blogs-container">

        <div class="blog-card">
            <div class="blog-img">
                <img src="https://cdn.jagonews24.com/media/imgAllNew/BG/2018June/houny-20180707075959.jpg" alt="খাঁটি মধু">
            </div>
            <div class="blog-content">
                <div class="blog-meta">
                    <span><i class="fas fa-user"></i> এডমিন</span>
                    <span><i class="fas fa-calendar"></i> ২০ ডিসে, ২০২৫</span>
                </div>
                <h3>খাঁটি মধু চেনার ৫টি সহজ উপায়</h3>
                <p>বাজারের ভেজাল মধুর ভিড়ে আসল মধু চিনে নেওয়া জরুরি। জেনে নিন ঘরোয়া কিছু সহজ পরীক্ষা...</p>
                <a href="#" class="read-more">আরও পড়ুন</a>
            </div>
        </div>

        <div class="blog-card">
            <div class="blog-img">
                <img src="https://dmpnews.org/wp-content/uploads/2017/11/895891.jpg" alt="পুষ্টিকর নাস্তা">
            </div>
            <div class="blog-content">
                <div class="blog-meta">
                    <span><i class="fas fa-user"></i> এডমিন</span>
                    <span><i class="fas fa-calendar"></i> ১৮ ডিসে, ২০২৫</span>
                </div>
                <h3>শীতের সকালে পুষ্টিকর নাস্তার গুরুত্ব</h3>
                <p>সুস্থ থাকতে সকালে পুষ্টিকর খাবার খাওয়া অত্যন্ত প্রয়োজন। জেনে নিন শীতকালীন সেরা খাবারগুলো...</p>
                <a href="#" class="read-more">আরও পড়ুন</a>
            </div>
        </div>

        <div class="blog-card">
            <div class="blog-img">
                <img src="https://media.prothomalo.com/prothomalo-bangla/2022-06/92f8d1a2-4295-47d5-9d8c-3284cda85bf3/herbal_medicines_ss_18_scaled.webp?w=1200&h=675&auto=format%2Ccompress&fit=max" alt="অর্গানিক খাবার">
            </div>
            <div class="blog-content">
                <div class="blog-meta">
                    <span><i class="fas fa-user"></i> এডমিন</span>
                    <span><i class="fas fa-calendar"></i> ১৫ ডিসে, ২০২৫</span>
                </div>
                <h3>কেন অর্গানিক পণ্য আপনার স্বাস্থ্যের জন্য ভালো?</h3>
                <p>রাসায়নিক মুক্ত খাবার মানেই সুস্থ জীবন। অর্গানিক খাবার কেন গুরুত্বপূর্ণ তা জানুন...</p>
                <a href="#" class="read-more">আরও পড়ুন</a>
            </div>
        </div>


        <div class="blog-card">
    <div class="blog-img">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQTQnXM0ky_KvluG-AKUNDFxLpiFVfKlV_gRg&s" alt="ফলমূল খাওয়ার উপকারিতা">
    </div>
    <div class="blog-content">
        <div class="blog-meta">
            <span><i class="fas fa-user"></i> এডমিন</span>
            <span><i class="fas fa-calendar"></i> ১০ ডিসে, ২০২৫</span>
        </div>
        <h3>নিয়মিত ফলমূল খাওয়ার ৭টি উপকারিতা</h3>
        <p>প্রতিদিন ফলমূল খেলে শরীর থাকে সুস্থ ও সতেজ। জেনে নিন কোন ফল কোন উপকার করে...</p>
        <a href="#" class="read-more">আরও পড়ুন</a>
    </div>
</div>

<div class="blog-card">
    <div class="blog-img">
        <img src="https://www.dailyshomoyersandhane.com/wp-content/uploads/2023/12/original_1703242874.jpg" alt="ফ্রেশ সবজি">
    </div>
    <div class="blog-content">
        <div class="blog-meta">
            <span><i class="fas fa-user"></i> এডমিন</span>
            <span><i class="fas fa-calendar"></i> ০৭ ডিসে, ২০২৫</span>
        </div>
        <h3>ফ্রেশ সবজি কেন স্বাস্থ্যের জন্য জরুরি?</h3>
        <p>প্রতিদিনের খাবারে ফ্রেশ সবজি থাকলে রোগ প্রতিরোধ ক্ষমতা বাড়ে। বিস্তারিত জানুন...</p>
        <a href="#" class="read-more">আরও পড়ুন</a>
    </div>
</div>

<div class="blog-card">
    <div class="blog-img">
        <img src="https://cdx.dhakamail.com/media/images/2024February/water2_20240229_123126168.jpg" alt="পানি পান করার উপকারিতা">
    </div>
    <div class="blog-content">
        <div class="blog-meta">
            <span><i class="fas fa-user"></i> এডমিন</span>
            <span><i class="fas fa-calendar"></i> ০৫ ডিসে, ২০২৫</span>
        </div>
        <h3>পর্যাপ্ত পানি পান কেন এত গুরুত্বপূর্ণ?</h3>
        <p>পানি শরীরের প্রতিটি অঙ্গের জন্য অপরিহার্য। কম পানি পান করলে কী সমস্যা হয় জানুন...</p>
        <a href="#" class="read-more">আরও পড়ুন</a>
    </div>
</div>


    </div>
</section>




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

<script src="assets/js/main.js"></script>
</body>
</html>