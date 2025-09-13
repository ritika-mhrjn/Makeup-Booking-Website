<?php
    $servername='localhost';
    $dbname='mua';
    $username='root';
    $password='';

    $conn=mysqli_connect($servername,$username,$password,$dbname);
    if(!$conn){
        die("Connection Failed");
    }
    

    if(isset($_POST['submit'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $message=$_POST['message'];
        $subject=$_POST['subject'];

        $sql="insert into userinfo(name,email,subject,message) values('$name','$email','$subject','$message')";
        $result=mysqli_query($conn,$sql);
        // if($result){
        //     echo "Inserted Successfully";
        // }
        

    }
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.linearicons.com/free/1.0.0/icon-font.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Makeup Artist booking</title>
</head>

<body>
    <nav>
        <div class="container nav-container">
            <a href="#home" class="logo">
                <div>Make<span>up</span></div>
                <div>Fashion steps</div>
            </a>
            <ul class="navlist">
                <li><a href="#home" class="active">home</a></li>
                <li><a href="#about">about</a></li>
                <li><a href="#services">services</a></li>
                <li><a href="#shop">shop</a></li>
                <li><a href="#blog">blog</a></li>
                <li><a href="#contact">contact</a></li>
            </ul>
            <div class="nav-icon">
                <div class="menu-btn"></div>
                <span class="lnr lnr-menu"></span>
                <span class="lnr lnr-heart"></span>
                <span class="lnr lnr-cart"></span>
            </div>

        </div>
    </nav>

    <!--==========================================
                        HOME
    ===========================================-->

    <section class="home" id="home">
        <div class="home-container">
            <div class="swiper mySwiper home-swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide slide1">
                        <div class="content">
                            <h1>We care about your beauty</h1>
                            <p>Everything you need, from scheduling to getting paid. Get more appointments and grow your business like a pro with our makeup artist software</p>
                            <form action="" class="home-search">
                                <input type="text" name="search" placeholder="Search here">
                                <button type="submit" class="btn"><span class="lnr lnr-magnifier"></span></button>
                            </form>
                        </div>
                    </div>
                    <div class="swiper-slide slide2">
                        <div class="content">
                            <h1>World's best beauty product</h1>
                            <p>Everything you need, from scheduling to getting paid. Get more appointments and grow your business like a pro with our makeup artist software</p>
                            <form action="" class="home-search">
                                <input type="text" name="search" placeholder="Search here">
                                <button type="submit" class="btn"><span class="lnr lnr-magnifier"></span></button>
                            </form>
                        </div>
                    </div>

                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>

            </div>

        </div>
    </section>



    <!--==========================================
                        About
    ===========================================-->
    <section class="about" id="about">
        <div class="container about-container">
            <div class="left">
                <div class="content">
                    <div class="title">
                        <h2>Home of Professional's</h2>
                    </div>
                    <p>Take full control of your calendar with an intuitive and easy to use online booking system for makeup artists. Accept or decline each appointment, according to your convenience. MakeUp’s user-friendly interface ensures smooth navigation for your clients, allowing them to book online 24/7.</p>
                    <button class="btn">Learn more</button>
                </div>
            </div>
            <div class="right">
                <div class="image">
                    <img src="image/about2.jpg" alt="">
                </div>
            </div>
        </div>
    </section>


    <!--==========================================
                      Services
    ===========================================-->
    <section class="services" id="services">
        <div class="title">
            <h2>Our Makeup Services</h2>
        </div>
        <div class="container services-container">
            <div class="col">
                <img src="image/services (1).jpg" alt="">
                <div class="info">
                    <h4>DAILY MAKEUP</h4>
                    <ul>
                        <li>$40.00</li>
                        <li class="dis">$60.00</li>
                    </ul>
                    <a href="">Book service</a>
                </div>
            </div>
            <div class="col">
                <div class="info">
                    <h4>PARTY MAKEUP</h4>
                    <ul>
                        <li>$40.00</li>
                        <li class="dis">$60.00</li>
                    </ul>
                    <a href="">Book service</a>
                </div>
                <img src="image/services (2).jpg" alt="">
            </div>
            <div class="col">
                <img src="image/services (3).jpg" alt="">
                <div class="info">
                    <h4>MATTE MAKEUP</h4>
                    <ul>
                        <li>$40.00</li>
                        <li class="dis">$60.00</li>
                    </ul>
                    <a href="">Book service</a>
                </div>
            </div>
            <div class="col">
                <div class="info">
                    <h4>WEDDING MAKEUP</h4>
                    <ul>
                        <li>$40</li>
                        <li class="dis">$60.00</li>
                    </ul>
                    <a href="">Book service</a>
                </div>
                <img src="image/services (4).jpg" alt="">
            </div>
        </div>
    </section>

    <!--==========================================
                        Shop
    ===========================================-->

    <section class="shop" id="shop">
        <div class="title">
            <h2>Our Products</h2>
        </div>
        <div class="container shop-container">
            <div class="swiper mySwiper shop-swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (1).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (2).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (3).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (4).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (5).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (6).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (7).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (8).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (9).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (10).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (11).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (12).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (13).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (14).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="box">
                            <div class="image">
                                <img src="image/shop (15).png" alt="">
                                <div class="add">
                                    <span class="lnr lnr-cart"></span>
                                    <span class="lnr lnr-heart"></span>
                                    <span class="lnr lnr-magnifier"></span>
                                </div>
                            </div>
                            <div class="info">
                                <p>Sunblock</p>
                                <h4>Lovely whitening facial</h4>
                                <span>$29.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!--==========================================
                    Testimonial
    ===========================================-->
    <section class="testimonial">
        <div class="container testimonial-container">
            <div class="swiper mySwiper testimonial-swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide ">
                        <div class="quote">
                            <img src="image/quote.png" alt="">
                        </div>
                        <div class="profile">
                            <img src="image/user (1).jpg" alt="">
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime debitis, architecto
                                pariatur quae odio at tempora nemo enim deserunt placeat, fugit laborum vitae eveniet
                                voluptatibus voluptas et fuga nisi quas?</p>
                        </div>
                        <div class="det">
                            <div class="rating">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star-half"></i>
                            </div>
                            <h4>Izabella Diana</h4>
                        </div>
                    </div>
                    <div class="swiper-slide ">
                        <div class="quote">
                            <img src="image/quote.png" alt="">
                        </div>
                        <div class="profile">
                            <img src="image/user (2).jpg" alt="">
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime debitis, architecto
                                pariatur quae odio at tempora nemo enim deserunt placeat, fugit laborum vitae
                                eveniet voluptatibus voluptas et fuga nisi quas?</p>
                        </div>
                        <div class="det">
                            <div class="rating">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star-half"></i>
                            </div>
                            <h4>Izabella Diana</h4>
                        </div>
                    </div>
                    <div class="swiper-slide ">
                        <div class="quote">
                            <img src="image/quote.png" alt="">
                        </div>
                        <div class="profile">
                            <img src="image/user (3).jpg" alt="">
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime debitis,
                                architecto pariatur quae odio at tempora nemo enim deserunt placeat, fugit
                                laborum vitae eveniet voluptatibus voluptas et fuga nisi quas?</p>
                        </div>
                        <div class="det">
                            <div class="rating">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star-half"></i>
                            </div>
                            <h4>Izabella Diana</h4>
                        </div>
                    </div>
                </div>
            </div>
    </section>


    <!--==========================================
                      Experts
    ===========================================-->

    <section class="experts">
        <div class="title">
            <h2>Our MakeUp Experts</h2>
        </div>
        <div class="container experts-container">
            <div class="box">
                <div class="image">
                    <img src="image/expert (1).jpg" alt="">
                    <div class="social">
                        <i class="fa-brands fa-facebook"></i>
                        <i class="fa-brands fa-instagram"></i>
                        <i class="fa-brands fa-twitter"></i>
                        <i class="fa-brands fa-linkedin"></i>
                    </div>
                    <span></span>
                </div>
                <div class="info">
                    <h3>Emily Chloe</h3>
                    <span>Hairstylist</span>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="image/expert (2).jpg" alt="">
                    <div class="social">
                        <i class="fa-brands fa-facebook"></i>
                        <i class="fa-brands fa-instagram"></i>
                        <i class="fa-brands fa-twitter"></i>
                        <i class="fa-brands fa-linkedin"></i>
                    </div>
                    <span></span>
                </div>
                <div class="info">
                    <h3>Izabella Doe</h3>
                    <span>Hairstylist</span>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half"></i>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="image/expert (3).jpg" alt="">
                    <div class="social">
                        <i class="fa-brands fa-facebook"></i>
                        <i class="fa-brands fa-instagram"></i>
                        <i class="fa-brands fa-twitter"></i>
                        <i class="fa-brands fa-linkedin"></i>
                    </div>
                    <span></span>
                </div>
                <div class="info">
                    <h3>Lady Nina</h3>
                    <span>Hairstylist</span>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="image/expert (4).jpg" alt="">
                    <div class="social">
                        <i class="fa-brands fa-facebook"></i>
                        <i class="fa-brands fa-instagram"></i>
                        <i class="fa-brands fa-twitter"></i>
                        <i class="fa-brands fa-linkedin"></i>
                    </div>
                    <span></span>
                </div>
                <div class="info">
                    <h3>Nina William</h3>
                    <span>Hairstylist</span>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!--==========================================
                      Blogs
    ===========================================-->
    <section class="blog" id="blog">
        <div class="title">
            <h2>Our Work</h2>
        </div>
        <div class="container blog-container">
            <div class="box">
                <div class="image">
                    <img src="image/blog (1).jpg" alt="">
                    <div class="tag">
                        <span>20</span>
                        <s>JUN</s>
                    </div>
                </div>
                <div class="detail">
                    <h1>People's Number One Choice</h1>
                    <div class="respnc">
                        <span>222 <i class="fa-solid fa-thumbs-up"></i></span>
                        <span>42 <i class="fa-solid fa-comment"></i></span>
                    </div>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Cupiditate est inventore quis soluta
                        reprehenderit sequi nesciunt, blanditiis vitae repellendus voluptate eligendi nobis esse
                        adipisci maiores, ullam tenetur quaerat, amet sunt?</p>
                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="image/blog (2).jpg" alt="">
                    <div class="tag">
                        <span>20</span>
                        <s>JUL</s>
                    </div>
                </div>
                <div class="detail">
                    <h1>People's Number One Choice</h1>
                    <div class="respnc">
                        <span>222 <i class="fa-solid fa-thumbs-up"></i></span>
                        <span>42 <i class="fa-solid fa-comment"></i></span>
                    </div>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Cupiditate est inventore quis soluta
                        reprehenderit sequi nesciunt, blanditiis vitae repellendus voluptate eligendi nobis esse
                        adipisci maiores, ullam tenetur quaerat, amet sunt?</p>
                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="image/blog (3).jpg" alt="">
                    <div class="tag">
                        <span>20</span>
                        <s>JUN</s>
                    </div>
                </div>
                <div class="detail">
                    <h1>People's Number One Choice</h1>
                    <div class="respnc">
                        <span>222 <i class="fa-solid fa-thumbs-up"></i></span>
                        <span>42 <i class="fa-solid fa-comment"></i></span>
                    </div>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Cupiditate est inventore quis
                        soluta reprehenderit sequi nesciunt, blanditiis vitae repellendus voluptate eligendi
                        nobis esse adipisci maiores, ullam tenetur quaerat, amet sunt?</p>
                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="image/blog (4).jpg" alt="">
                    <div class="tag">
                        <span>20</span>
                        <s>JUN</s>
                    </div>
                </div>
                <div class="detail">
                    <h1>People's Number One Choice</h1>
                    <div class="respnc">
                        <span>222 <i class="fa-solid fa-thumbs-up"></i></span>
                        <span>42 <i class="fa-solid fa-comment"></i></span>
                    </div>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Cupiditate est inventore
                        quis soluta reprehenderit sequi nesciunt, blanditiis vitae repellendus voluptate
                        eligendi nobis esse adipisci maiores, ullam tenetur quaerat, amet sunt?</p>
                </div>
            </div>
        </div>

    </section>


    <!--==========================================
                      Contact
    ===========================================-->
    <section class="contact" id="contact">
        <div class="container contact-container">
            <div class="left col">
                <div class="title">
                    <h2>Get In Touch</h2>
                </div>
                <form action="index.php" class="contact-form" method="POST">
                    <div class="form-name">
                        <input type="text" name="name" placeholder="Enter your name">
                        <input type="email" name="email" id="" placeholder="Enter your email">
                    </div>
                    <input type="text" name="subject" placeholder="Subject">
                    <textarea name="message" id="" cols="30" rows="10" placeholder="Enter your message"></textarea>
                    <button class="btn" name="submit">Send Message<span></span></button>
                </form>
            </div>
            <div class="right col">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.457470814766!2d85.31294899999999!3d27.7031583!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb18553a7b521b%3A0xa4f5772539cf2f46!2sNew%20Road%20Gate%20Market!5e0!3m2!1sen!2snp!4v1732248464097!5m2!1sen!2snp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <p>Deliver more personalized services and optimize your work efficiency with a powerful makeup artist booking app. Let clients add images, location information and service descriptions when they book and get a better understanding of their preferences.</p>
                <span>Tel:0123456789
                    Email:makeup@yoursite.com
                    Address: P.O Box 283 8564 fusce RD,NY
                </span>
            </div>
          
        </div>
    </section>
    



    <!--==========================================
                      Footer
    ===========================================-->

    <footer class="footer">
        <div class="container footer-container">
            <div class="box">
                <a href="#home" class="logo">
                    <div>Make<span>up</span></div>
                    <div>Fashion steps</div>
                </a>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Amet ducimus quaerat sint aliquid? Modi tenetur omnis id unde veniam error, libero sunt nobis! Architecto qui facilis doloribus, neque nobis eius.</p>

            </div>
            <div class="box">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="">Services</a></li>
                    <li><a href="">Privacy POlicy</a></li>
                    <li><a href="">Terms and Condition</a></li>
                    <li><a href="">Bookings</a></li>
                    <li><a href="">Discounts</a></li>
                </ul>
            </div>
            <div class="box">
                <h4>Newsletter</h4>
                <p>Stay update with our latest profucts, news and discouonts</p>
                <form action="mail.php" class="newsletter" method="POST">
                    <input type="email" name="email" id="" placeholder="Enter your email">
                         <button type="submit" class="btn" name="submit">
                        <span class="lnr lnr-arrow-right"></span>
                    </button>
                </form>
            </div>
            <div class="box">
                <h4>Follow us</h4>
                <p>Follow us on Social media platforms.</p>
                <div class="social">
                    <i class="fa-brands fa-facebook"></i>
                        <i class="fa-brands fa-instagram"></i>
                        <i class="fa-brands fa-twitter"></i>
                        <i class="fa-brands fa-linkedin"></i>
                </div>
            </div>
        </div>
    </footer>
    <div class="copyright">
        <p>Copyright &copy;2024 All rights reserved. this template is made with <i class="fa-solid fa-heart"></i> by YT channel
        <a href=""></a>CodeatUsman</p>
        <p>images by pexels unsplash pngegg websites</p>
    </div>

    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.linearicons.com/free/1.0.0/svgembedder.min.js"></script>
    <script src="script.js"></script>
</body>

</html>