<?php
include 'activity/config.php';
//include 'activity/db.php';

$logo = select("SELECT * FROM images WHERE type='logo' ORDER BY id DESC LIMIT 1");
$logo_file = $logo ? $logo[0]["name"] : "";
?>


<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سوهان ویژه امین - طعم اصیل ایرانی</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
<script src="tailwind.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    
    <link href="tailwind.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="fontawesome/css/all.min.css">
  <link rel="shortcut icon" href="https://sohanvijeamin.com/upload/logo_69240897ca0fe.png" type="image/x-icon">



</head>

<body class="bg-gray-50" dir="rtl">
    <!-- Navigation -->
    <nav class="bg-primary text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 ">
            <div class="flex justify-between items-center py-2">
                <div class="flex items-center space-x-4 space-x-reverse">
                                                    <button id="mobile-menu" class="md:hidden">
                  <i class="fas fa-bars text-xl"></i>
                </button>
     <img id="logo"
     src="/upload/<?php echo $logo_file; ?>"
     alt="لوگو" class="h-12 w-16 rounded-full">


                    <h1 id="site-title" class="text-lg">سوهان ویژه امین </h1>
                </div>

                <div class="hidden md:flex space-x-6 space-x-reverse">
                    <a href="#home" class="nav-link hover:text-yellow-400 transition text-[14px]">خانه</a>
                    <a href="#about" class="nav-link hover:text-yellow-400 transition text-[14px]">درباره ما</a>
                    <a href="#products" class="nav-link hover:text-yellow-400 transition text-[14px]">محصولات</a>
                    <a href="#cart" class="nav-link hover:text-yellow-400 transition text-[14px]">سبد خرید</a>
                    <a href="#contact" class="nav-link hover:text-yellow-400 transition text-[14px]">تماس با ما</a>
                </div>
                
                
                




                
                
                
<script>
    function change_la(e){
        if(e.value == "en"){
             location.href = "https://en.sohanvijeamin.com/"
        }else if(e.value == "ar"){
               location.href = "https://ar.sohanvijeamin.com/"
        }else{
            location.href = "https://sohanvijeamin.com/"
        }

    }
    
</script>
                <div class="flex items-center space-x-4 space-x-reverse">
                    
                    <div>
    <select onchange="change_la(this)"
            class="bg-white/20 text-white text-sm px-1 py-1 rounded-lg
                   outline-none cursor-pointer backdrop-blur-md
                   hover:bg-white/30 transition">
        <option value="fa" class="bg-gray-800 text-white"> فارسی</option>
        <option value="en" class="bg-gray-800 text-white"> English</option>
        <option value="ar" class="bg-gray-800 text-white"> العربية</option>
    </select>
</div>
                    
                    <button id="cart-btn" class="relative">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span id="cart-count"
                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center">0</span>
                    </button>

                </div>
            </div>

            <!-- Mobile Menu -->
        <!-- Mobile Menu -->
<div id="mobile-nav"
    class="md:hidden fixed top-0 right-0 h-full w-64 bg-primary
           transform -translate-x-[-100%] transition-transform duration-300
           z-50 pt-20">
                                        <button style="    position: absolute;
    z-index: 100000;
    top: 10px;
    left: 10px;
    color: #fff;
    font-size: 25px;" id="close-menu" class="md:hidden">
                   <i class="fa-solid fa-xmark"></i>
                </button>
    <div class="p-4">
        <a href="#home" class="block py-3 hover:text-yellow-400 border-b border-gray-600">خانه</a>
        <a href="#about" class="block py-3 hover:text-yellow-400 border-b border-gray-600">درباره ما</a>
        <a href="#products" class="block py-3 hover:text-yellow-400 border-b border-gray-600">محصولات</a>
        <a href="#cart" class="block py-3 hover:text-yellow-400 border-b border-gray-600">سبد خرید</a>
        <a href="#contact" class="block py-3 hover:text-yellow-400 border-b border-gray-600">تماس با ما</a>
    </div>
</div>


            <!-- Mobile Menu Overlay -->
            <div id="mobile-overlay" class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-40 hidden"></div>
        </div>
    </nav>

    <!-- Home Section -->
        <div style="height:30px;background: #0b1022;"  id="home" ></div>
    <section  class="sm:min-h-screen border-t border-gray-700 bg-gray-900 from-primary to-gray-800 text-white">
        <div class="container mx-auto ">

            <!-- Slider -->
            
            
<div class="w-full flex justify-center px-10 py-10 relative">
    <div id="slider"
         class="relative w-full max-w-6xl mx-auto 
                aspect-[16/9] md:h-[600px] 
                rounded-2xl overflow-hidden shadow-xl bg-black">

                    <div class="banner-slider swiper">
                        <div class="swiper-wrapper">
                            <?php
                            $slide_lists = select("SELECT * FROM `slider` ");
                
                            foreach ($slide_lists as $slide_list) {
                                ?>
                                <div class="swiper-slide">
                                    <img style="width:100%;height:100%;" src="<?php echo $slide_list["link"];?>">
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                          <div style="color:#fff" class="swiper-button-prev"></div>
  <div style="color:#fff" class="swiper-button-next"></div>
                    </div>
                       <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    
    const bannerSwiper = new Swiper('.banner-slider', {
    loop: true,
    autoplay: {
        delay: 5000,
        disableOnInteraction: false,
    },
        navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
});
</script>
        <!-- دکمه قبلی -->
        <button style="display:none" id="prev-slide"
            class="absolute -left-4 top-1/2 -translate-y-1/2
                   bg-black/40 hover:bg-black/70 text-white
                   p-3 rounded-full shadow-md transition z-20">
            <i class="fas fa-chevron-right"></i>
        </button>

        <!-- دکمه بعدی -->
        <button style="display:none" id="next-slide"
            class="absolute -right-4 top-1/2 -translate-y-1/2
                   bg-black/40 hover:bg-black/70 text-white
                   p-3 rounded-full shadow-md transition z-20">
            <i class="fas fa-chevron-left"></i>
        </button>

    </div>

</div>





            <!-- Quick Links -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl px-5 py-8 mx-auto">
                <a href="#products"
                    class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6 text-center hover:bg-opacity-20 transition">
                    <i class="fas fa-shopping-bag text-3xl mb-4 text-yellow-400"></i>
                    <h3 class="font-semibold">محصولات</h3>
                </a>
                <a href="#about"
                    class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6 text-center hover:bg-opacity-20 transition">
                    <i class="fas fa-info-circle text-3xl mb-4 text-yellow-400"></i>
                    <h3 class="font-semibold">درباره ما</h3>
                </a>
                <a href="#cart"
                    class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6 text-center hover:bg-opacity-20 transition">
                    <i class="fas fa-shopping-cart text-3xl mb-4 text-yellow-400"></i>
                    <h3 class="font-semibold">سبد خرید</h3>
                </a>
                <a href="#contact"
                    class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6 text-center hover:bg-opacity-20 transition">
                    <i class="fas fa-phone text-3xl mb-4 text-yellow-400"></i>
                    <h3 class="font-semibold">تماس با ما</h3>
                </a>
            </div>
        </div>
    </section>
<div style="height:30px;background: #0b1022;" id="about"></div>
    <!-- About Section -->
    <section  class="py-10 bg-primary">
        <div class="container mx-auto px-4">
            <?php
            $main_content = select("SELECT * FROM `main_content` WHERE `id` = 1")[0];

            ?>

            <h2 class="text-2xl font-bold text-center text-white mb-16"><?php echo $main_content["title"]; ?></h2>
            <div class="max-w-4xl mx-auto text-center">
                <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-8">
                    <p id="about-text" class="text-white text-lg leading-relaxed">
                        <?php echo $main_content["content"]; ?>
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!--محصولات -->
    <div style="height:30px;background: #0b1022;"  id="products" ></div>
    <section class="py-10 border-t border-gray-700 bg-gray-900">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl text-[#ecf0f1] font-bold text-center mb-16">محصولات ما</h2>

            <!-- Category Filter -->
            <div id="category-filters" class="flex flex-wrap justify-center mb-12 space-x-4 space-x-reverse">
                <button class="category-filter active bg-yellow-600 text-white px-6 py-2 rounded-full mb-2"
                    data-target="all-products">همه محصولات</button>
                <button class="category-filter bg-gray-200 text-gray-900 px-6 py-2 rounded-full mb-2"
                    data-target="gaz-products">گز</button>
                <button class="category-filter bg-gray-200 text-gray-900 px-6 py-2 rounded-full mb-2"
                    data-target="sohan-products">سوهان</button>
            </div>

            <!-- Product Divs -->
            <div id="products-wrapper" class="relative">
                <!-- همه محصولات -->
                <div id="all-products" class="product-section grid md:grid-cols-3 lg:grid-cols-4 gap-8">
                <?php

$all_prosucts = select("SELECT * FROM `product` ");
foreach ($all_prosucts as $all_pro) {  
?>
<div class="border border-gray-700 bg-gray-800 rounded-[15px] shadow-lg overflow-hidden product-card">
    <img src="/upload/<?php echo $all_pro["image"];?>" class="h-48 w-full object-cover" alt="کیک ۱">
    <div class="p-6">
    <h3 class="font-bold text-[14px] text-[#fff] mb-2"><?php echo $all_pro["name"];?></h3>
    <span class="text-[12px] font-bold text-[#fff] block mb-3"><?php echo $all_pro["price"];?> تومان</span>
    <button amount="<?php echo $all_pro["price"];?>" name="<?php echo $all_pro["name"];?>" class="add-to-cart bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-md text-sm w-full">
        <i class="fa-solid fa-cart-plus ml-2"></i> افزودن به سبد خرید
    </button>
    </div>
</div>
<?php
}

?>

</div>
                    <!-- گز -->
                    <div id="gaz-products" class="product-section hidden grid md:grid-cols-3 lg:grid-cols-4 gap-8">
                    <?php

$all_prosucts = select("SELECT * FROM `product` WHERE `category` LIKE 'gaz'; ");
foreach ($all_prosucts as $all_pro) {  
?>
<div class="border border-gray-700 bg-gray-800 rounded-[15px] shadow-lg overflow-hidden product-card">
    <img src="/upload/<?php echo $all_pro["image"];?>" class="h-48 w-full object-cover" alt="کیک ۱">
    <div class="p-6">
    <h3 class="font-bold text-[14px] text-[#fff] mb-2"><?php echo $all_pro["name"];?></h3>
    <p class="text-[12px] text-[#bdc3c7] mb-4">محصول اصیل و با کیفیت</p>
    <span class="text-[12px] font-bold text-[#fff] block mb-3"><?php echo $all_pro["price"];?> تومان</span>
    <button amount="<?php echo $all_pro["price"];?>" name="<?php echo $all_pro["name"];?>" image="<?php echo $all_pro["image"];?>" class="add-to-cart bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-md text-sm w-full">
        <i class="fa-solid fa-cart-plus ml-2"></i> افزودن به سبد خرید
    </button>
    </div>
</div>
<?php
}

?>

                    </div>

                    <!-- سوهان -->
                    <div id="sohan-products" class="product-section hidden grid md:grid-cols-3 lg:grid-cols-4 gap-8">
                    <?php

$all_prosucts = select("SELECT * FROM `product` WHERE `category` LIKE 'sohan'");
foreach ($all_prosucts as $all_pro) {  
?>
<div class="border border-gray-700 bg-gray-800 rounded-[15px] shadow-lg overflow-hidden product-card">
    <img src="/upload/<?php echo $all_pro["image"];?>" class="h-48 w-full object-cover" alt="کیک ۱">
    <div class="p-6">
    <h3 class="font-bold text-[14px] text-[#fff] mb-2"><?php echo $all_pro["name"];?></h3>
    <p class="text-[12px] text-[#bdc3c7] mb-4">محصول اصیل و با کیفیت</p>
    <span class="text-[12px] font-bold text-[#fff] block mb-3"><?php echo $all_pro["price"];?> تومان</span>
    <button amount="<?php echo $all_pro["price"];?>" name="<?php echo $all_pro["name"];?>" image="<?php echo $all_pro["image"];?>" class="add-to-cart bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-md text-sm w-full">
        <i class="fa-solid fa-cart-plus ml-2"></i> افزودن به سبد خرید
    </button>
    </div>
</div>
<?php
}

?>

                    </div>
                </div>
            </div>
    </section>


    <!-- Cart Section -->
    <section id="cart" class="py-20 border-t border-gray-700 bg-gray-900">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold text-center text-[#ecf0f1] mb-16">سبد خرید</h2>

            <div class="max-w-4xl mx-auto">
                <div id="cart-items" class="mb-8">
                    <p class="text-center text-gray-500">سبد خرید شما خالی است</p>
                </div>

                <div id="cart-summary" class="hidden border border-gray-700 bg-gray-900 p-6 rounded-[16px]">
                    <div class="flex justify-between items-center mb-4">
                        <span class="font-semibold text-[#bdc3c7]">جمع کل:</span>
                        <span id="cart-total" class="text-xl   text-[#bdc3c7]">0 تومان</span>
                    </div>

                    <div class="mb-6">
                        <h4 class="font-semibold mb-4 text-[#bdc3c7]">نوع ارسال:</h4>
                        <div class="space-y-2">
                            <label class="flex items-center">
                               
                                <span class="text-[#bdc3c7] text-[13px]">هزینه ارسال درب منزل با تیپاکس(خرید بالای 5 میلیون هزینه ارسال رایگان)</span>
                            </label>
                        </div>
                    </div>

                    <button id="checkout-btn"
                        class="w-full bg-primary border-b border-t border-gray-700 text-white py-3 rounded-lg hover:bg-opacity-90 transition">
                        ادامه خرید
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 border-t border-gray-700 bg-primary text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold text-center mb-16">تماس با ما</h2>

            <div class="grid md:grid-cols-2 gap-12 max-w-6xl mx-auto">
                <div>
                    <h3 class="text-xl font-bold mb-8">اطلاعات تماس</h3>

                    <div class="space-y-6">


                        <?php
                        $contact_us = select("SELECT * FROM `contact_us` WHERE `id` = 1")[0];

                        ?>

                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt text-yellow-400 text-xl ml-4"></i>
                            <div>
                                <h4 class="font-semibold">مکان </h4>
                                <p id="factory-address" class="text-[#bdc3c7] text-[13px]">
                                    <?php echo $contact_us["address"]; ?>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <i class="fas fa-phone text-yellow-400 text-xl ml-4"></i>
                            <div>
                                <h4 class="font-semibold">تلفن تماس</h4>
                                <p id="phone-number" class="text-[#bdc3c7] text-[13px]">
                                    <?php echo $contact_us["phone"]; ?></p>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <i class="fab fa-whatsapp text-yellow-400 text-xl ml-4"></i>
                            <div>
                                <h4 class="font-semibold">واتساپ</h4>
                                <p id="whatsapp-number" class="text-[#bdc3c7] text-[13px]">
                                    <?php echo $contact_us["whatsapp"]; ?></p>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <i class="fab fa-instagram text-yellow-400 text-xl ml-4"></i>
                            <div>
                                <h4 class="font-semibold">اینستاگرام</h4>
                                <p id="instagram-handle" class="text-[#bdc3c7] text-[13px]">
                                    <?php echo $contact_us["instagram"]; ?></p>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <i class="fas fa-envelope text-yellow-400 text-xl ml-4"></i>
                            <div>
                                <h4 class="font-semibold">ایمیل</h4>
                                <p id="email-address" class="text-[#bdc3c7] text-[13px]">
                                    <?php echo $contact_us["email"]; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-xl  mb-8">پیام به ما</h3>
                    <form method="post" id="contact-form" class="space-y-4 ">
                        <input type="text" placeholder="نام و نام خانوادگی"
                            class="w-full p-3 rounded-lg text-white border border-gray-700 bg-gray-900" required name="name">
                        <input type="text" placeholder="شماره تماس"
                            class="w-full p-3 rounded-lg text-white border border-gray-700 bg-gray-900" required name="phone">
                        <input type="email" placeholder="ایمیل"
                            class="w-full p-3 rounded-lg text-white border border-gray-700 bg-gray-900" name="email">
                        <textarea placeholder="پیام شما" rows="5"
                            class="w-full p-3 rounded-lg text-white border border-gray-700 bg-gray-900"
                            required name="message"></textarea>
                        <button type="submit"
                            class="w-full bg-yellow-500 hover:bg-yellow-600 text-white py-3 rounded-lg transition">
                            ارسال پیام
                        </button>
                    </form>
                    
                        <?php
    if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message'])) {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
         $phone = htmlspecialchars($_POST['phone']);
        $message = htmlspecialchars($_POST['message']);

         $to = "Sohanvizheamin@gmail.com";
        $subject = "ارتباط با ما از طرف " . $name;
        $body = "نام و نام خانوادگی: " . $name . "\n" .
                "شماره تماس: " . $phone . "\n" .
                 "ایمیل : " . $email . "\n" .
                "پیام:\n" . $message;
                $headers = "From: info@sohanvijeamin.com";

if (mail($to, $subject, $body, $headers)) {
    echo ' <script>alert("درخواست شما با موفقیت ثبت شد      ")</script>';
} else {
    echo "ارسال ایمیل با خطا مواجه شد.";
}
        
    }
    ?>
                    
                    
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900  text-white py-12">
        <div class="container mx-auto px-4 text-center">
            <div class="mb-8">
                <img id="logo"
     src="/upload/<?php echo $logo_file; ?>"
     alt="لوگو" class="h-12 w-16 mx-auto rounded-full mb-4l">

                <h3 id="footer-title" class="text-lg">سوهان و گز اصفهان</h3>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h4 class=" mb-4">دسترسی سریع</h4>
                    <div class="space-y-2">
                        <a href="#home" class="block hover:text-yellow-400 transition  text-[13px]">خانه</a>
                        <a href="#about" class="block hover:text-yellow-400 transition text-[13px]">درباره ما</a>
                        <a href="#products" class="block hover:text-yellow-400 transition text-[13px]">محصولات</a>
                    </div>
                </div>

                <div>
                    <h4 class=" mb-4">خدمات</h4>
                    <div class="space-y-2">
                        <a href="#cart" class="block hover:text-yellow-400 text-[13px] transition">سبد خرید</a>
                        <a href="#contact" class="block hover:text-yellow-400 text-[13px]  transition">تماس با ما</a>
                    
                    </div>
                </div>

                <div class="flex flex-col items-center">
                    <h4 class=" mb-4">شبکه‌های اجتماعی</h4>
                    <div class="flex justify-center space-x-4 space-x-reverse">
                        <a href="https://instagram.com/sohanvijeamin_official" class="text-2xl hover:text-yellow-400 transition"><i
                                class="fab fa-instagram"></i></a>
                        <a href="https://t.me/roshanaaminrad" class="text-2xl hover:text-yellow-400 transition"><i
                                class="fab fa-telegram"></i></a>
                        <a href="https://wa.me/989193645190" class="text-2xl hover:text-yellow-400 transition"><i
                                class="fab fa-whatsapp"></i></a>
                    </div>
                    <a referrerpolicy='origin' target='_blank' href='https://trustseal.enamad.ir/?id=665258&Code=FSjMpwvrOYYGvkYKCIV868Rn8CYEPJv5'><img referrerpolicy='origin' src='https://trustseal.enamad.ir/logo.aspx?id=665258&Code=FSjMpwvrOYYGvkYKCIV868Rn8CYEPJv5' alt='' style='cursor:pointer' code='FSjMpwvrOYYGvkYKCIV868Rn8CYEPJv5'></a>
                </div>
            </div>

            <div class="border-t border-gray-700 pt-8">
                 <a href="https://www.targetline.net">سایت طراحی شده توسط شرکت تارگت لاین</a>
            </div>
        </div>
    </footer>

    <!-- Admin Panel -->

    <!-- Checkout Modal 
    <div id="checkout-modal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold">تکمیل خرید</h3>
                <button id="close-checkout" class="text-red-500 text-2xl">&times;</button>
            </div>

            <form id="checkout-form">
                <div class="space-y-4">
                    <div>
                        <label class="block font-semibold mb-2">نام و نام خانوادگی:</label>
                        <input type="text" id="customer-name" class="w-full p-3 border rounded" required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">شماره تماس:</label>
                        <input type="tel" id="customer-phone" class="w-full p-3 border rounded" required>
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">آدرس:</label>
                        <textarea id="customer-address" class="w-full p-3 border rounded" rows="3" required></textarea>
                    </div>

                    <div class="bg-gray-50 p-4 rounded">
                        <div class="flex justify-between mb-2">
                            <span>مبلغ کل:</span>
                            <span id="final-total">0 تومان</span>
                        </div>
                        <div class="flex justify-between font-bold">
                            <span>مبلغ نهایی:</span>
                            <span id="final-amount">0 تومان</span>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-lg text-lg font-bold transition">
                        <i class="fas fa-credit-card ml-2"></i>
                        پرداخت و ثبت سفارش
                    </button>
                </div>
            </form>
        </div>
    </div> 

-->
    <!-- Admin Login Modal -->
    <div id="admin-login-modal" class="modal">
        <div class="modal-content">
            <div class="text-center">
                <h3 class="text-xl font-bold mb-6">ورود به پنل مدیریت</h3>
                <form id="admin-login-form">
                    <input type="password" id="admin-password" placeholder="رمز عبور"
                        class="w-full p-3 border rounded mb-4" required>
                    <button type="submit"
                        class="w-full bg-primary text-white py-3 rounded hover:bg-opacity-90 transition">
                        ورود
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div id="checkout-modal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center hidden z-50">
  <div class="bg-gray-800 p-6 rounded-lg w-96">
    <h3 class="text-lg font-bold mb-4 text-white">مشخصات خرید</h3>
    <form id="checkout-form" class="space-y-3 text-white">
      <input type="text" placeholder="نام و نام خانوادگی" id="fullName" class="w-full px-3 py-2 rounded bg-gray-700" required>
      <input type="text" placeholder="شماره تماس" id="phone" class="w-full px-3 py-2 rounded bg-gray-700" required>
      <input type="text" placeholder="کدپستی" id="postcode" class="w-full px-3 py-2 rounded bg-gray-700" required>
      <textarea placeholder="آدرس" class="w-full px-3 py-2 rounded bg-gray-700" id="address"></textarea>
      <div class="flex justify-between items-center">
        <button type="submit" class="bg-yellow-600 px-4 py-2 rounded hover:bg-yellow-700">پرداخت</button>
        <button type="button" id="close-modal" class="bg-red-600 px-4 py-2 rounded hover:bg-red-700">انصراف</button>
      </div>
    </form>
  </div>
</div>

    <script src="https://netstreet.ir/sohan/main.js"></script>

</body>

</html>