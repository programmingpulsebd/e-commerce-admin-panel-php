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

// Slider logic remains same as your code, it's good!


document.addEventListener("DOMContentLoaded", () => {
    const slides = document.querySelector('.slides');
    const slideItems = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');

    if(slideItems.length === 0) return;

    let index = 0;

    function updateSlide() {
        slides.style.transform = `translateX(-${index * 100}%)`;
        dots.forEach(dot => dot.classList.remove('active'));
        dots[index].classList.add('active');
    }

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            index = i;
            updateSlide();
        });
    });

    setInterval(() => {
        index = (index + 1) % slideItems.length;
        updateSlide();
    }, 4000);

    updateSlide();
});





/* PRODUCTS + PAGINATION */
const products = Array.from({length:40}, (_,i)=>({
    name:`Product ${i+1}`,
    price:`৳ ${(i+1)*50}`,
    img:`https://picsum.photos/300/200?random=${i+1}`
}));

const productsPerPage = 8;
let currentPage = 1;

const grid = document.getElementById('productsGrid');
const pagination = document.getElementById('pagination');

function renderProducts(){
    grid.innerHTML = "";
    const start = (currentPage-1)*productsPerPage;
    const end = start + productsPerPage;

    products.slice(start,end).forEach(p=>{
        grid.innerHTML += `
            <div class="product-card">
                <img src="${p.img}">
                <h3>${p.name}</h3>
                <div class="price">${p.price}</div>
            </div>
        `;
    });
}

function renderPagination(){
    pagination.innerHTML="";
    const totalPages = Math.ceil(products.length/productsPerPage);

    for(let i=1;i<=totalPages;i++){
        pagination.innerHTML += `
            <button class="${i===currentPage?'active':''}"
            onclick="goPage(${i})">${i}</button>
        `;
    }
}

function goPage(page){
    currentPage = page;
    renderProducts();
    renderPagination();
}

renderProducts();
renderPagination();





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






