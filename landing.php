<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>STREAMFLIX - Unlimited Movies</title>

    <link rel="stylesheet"
          href="assets/css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            background:black;
            color:white;
            overflow-x:hidden;
        }

        .hero{
            width:100%;
            height:100vh;
            background:
                linear-gradient(to top,
                rgba(0,0,0,0.9),
                rgba(0,0,0,0.5)),
                url('assets/img/banner.jpg');

            background-size:cover;
            background-position:center;
            position:relative;
        }

        .navbar{
            width:100%;
            padding:25px 8%;
            display:flex;
            justify-content:space-between;
            align-items:center;
            position:absolute;
            top:0;
            left:0;
            z-index:100;
        }

        .logo{
            color:#e50914;
            font-size:40px;
            font-weight:700;
        }

        .nav-buttons{
            display:flex;
            gap:15px;
        }

        .btn-login{
            background:#e50914;
            color:white;
            padding:10px 20px;
            border-radius:5px;
            text-decoration:none;
            font-weight:500;
        }

        .hero-content{
            width:100%;
            height:100%;
            display:flex;
            justify-content:center;
            align-items:center;
            text-align:center;
            flex-direction:column;
            padding:20px;
        }

        .hero-content h1{
            font-size:70px;
            max-width:900px;
            line-height:85px;
            margin-bottom:20px;
        }

        .hero-content h3{
            font-size:28px;
            font-weight:400;
            margin-bottom:20px;
        }

        .hero-content p{
            font-size:20px;
            margin-bottom:30px;
        }

        .email-form{
            display:flex;
            width:100%;
            max-width:700px;
            gap:10px;
        }

        .email-form input{
            flex:1;
            padding:18px;
            border:none;
            outline:none;
            border-radius:5px;
            background:rgba(255,255,255,0.2);
            color:white;
            font-size:16px;
        }

        .email-form input::placeholder{
            color:#ddd;
        }

        .email-form button{
            background:#e50914;
            border:none;
            color:white;
            padding:18px 35px;
            border-radius:5px;
            font-size:20px;
            cursor:pointer;
            font-weight:600;
        }

        .section{
            width:100%;
            padding:80px 10%;
            border-top:8px solid #222;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:50px;
        }

        .section-text{
            flex:1;
        }

        .section-text h1{
            font-size:55px;
            margin-bottom:20px;
        }

        .section-text p{
            font-size:24px;
            line-height:35px;
        }

        .section-image{
            flex:1;
        }

        .section-image img{
            width:100%;
            border-radius:15px;
        }

        .faq{
            width:100%;
            padding:80px 10%;
            border-top:8px solid #222;
            text-align:center;
        }

        .faq h1{
            font-size:60px;
            margin-bottom:40px;
        }

        .faq-box{
            background:#2d2d2d;
            padding:25px;
            margin-bottom:10px;
            text-align:left;
            font-size:24px;
            cursor:pointer;
            transition:0.3s;
        }

        .faq-box:hover{
            background:#444;
        }

        .footer{
            border-top:8px solid #222;
            padding:50px 10%;
            color:#999;
            text-align:center;
        }

        .footer p{
            margin-top:15px;
        }

        @media(max-width:900px){

            .hero-content h1{
                font-size:45px;
                line-height:55px;
            }

            .hero-content h3{
                font-size:22px;
            }

            .section{
                flex-direction:column;
                text-align:center;
            }

            .section-text h1{
                font-size:40px;
            }

            .section-text p{
                font-size:20px;
            }

            .email-form{
                flex-direction:column;
            }

            .email-form button{
                width:100%;
            }

        }

    </style>

</head>
<body>

<!-- HERO -->
<div class="hero">

    <!-- NAVBAR -->
    <div class="navbar">

        <div class="logo">
            STREAMFLIX
        </div>

        <div class="nav-buttons">

            <a href="login.php"
               class="btn-login">
               Sign In
            </a>

        </div>

    </div>

    <!-- HERO CONTENT -->
    <div class="hero-content">

        <h1>
            Unlimited movies, TV shows, and more.
        </h1>

        <h3>
            Watch anywhere. Cancel anytime.
        </h3>

        <p>
            Ready to watch? Enter your email to create or restart your membership.
        </p>

        <form action="register.php"
              method="GET"
              class="email-form">

            <input type="email"
                   placeholder="Email address"
                   required>

            <button type="submit">
                Get Started >
            </button>

        </form>

    </div>

</div>

<!-- SECTION 1 -->
<div class="section">

    <div class="section-text">

        <h1>
            Enjoy on your TV.
        </h1>

        <p>
            Watch on Smart TVs, Playstation, Xbox, Chromecast,
            Apple TV, Blu-ray players, and more.
        </p>

    </div>

    <div class="section-image">

        <img src="assets/img/movie1.jpg">

    </div>

</div>

<!-- SECTION 2 -->
<div class="section">

    <div class="section-image">

        <img src="assets/img/movie2.jpg">

    </div>

    <div class="section-text">

        <h1>
            Download your shows to watch offline.
        </h1>

        <p>
            Save your favorites easily and always have something to watch.
        </p>

    </div>

</div>

<!-- SECTION 3 -->
<div class="section">

    <div class="section-text">

        <h1>
            Watch everywhere.
        </h1>

        <p>
            Stream unlimited movies and TV shows
            on your phone, tablet, laptop, and TV.
        </p>

    </div>

    <div class="section-image">

        <img src="assets/img/movie3.jpg">

    </div>

</div>

<!-- FAQ -->
<div class="faq">

    <h1>
        Frequently Asked Questions
    </h1>

    <div class="faq-box">
        What is STREAMFLIX?
    </div>

    <div class="faq-box">
        How much does STREAMFLIX cost?
    </div>

    <div class="faq-box">
        Where can I watch?
    </div>

    <div class="faq-box">
        How do I cancel?
    </div>

    <div class="faq-box">
        What can I watch on STREAMFLIX?
    </div>

</div>

<!-- FOOTER -->
<div class="footer">

    <h2>STREAMFLIX</h2>

    <p>
        © 2025 STREAMFLIX. All rights reserved.
    </p>

</div>

</body>
</html>