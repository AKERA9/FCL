<?php include 'menu.php'?>

<!-- Slider Start -->

<main>
<!----------<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">

    <ol class="carousel-indicators">

        <li data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></li>

        <li data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></li>

        <li data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></li>

    </ol>

    <div class="carousel-inner">
	  <a href="index.php">

        <div class="carousel-item active">

            <img class="d-block w-100" id="slide1" src="img/fire.png" alt="First slide">

        </div>

        <div class="carousel-item">

            <img class="d-block w-100" id="slide2" src="img/saftey.png" alt="Second slide">

        </div>

        <div class="carousel-item">

            <img class="d-block w-100" id="slide3" src="img/third.png" alt="Third slide">

        </div>
	  </a>
    </div>

    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-bs-slide="prev">

        <span class="carousel-control-prev-icon" aria-hidden="true"></span>

        <span class="visually-hidden">Previous</span>

    </a>

    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-bs-slide="next">

        <span class="carousel-control-next-icon" aria-hidden="true"></span>

        <span class="visually-hidden">Next</span>

    </a>

</div>
Slider End -->
<section class="hero-showcase">
    <div class="hero-showcase-inner">
        <div class="hero-content">
            <span class="hero-eyebrow">FCL Wire &amp; Cable &bull; Estd. 1987</span>
            <h1>Your Connection To A Safer Future</h1>
            <p>99.97% Pure Copper &bull; Fire Protection Up to 250&deg;C &bull; Built for Every Generation</p>
        </div>
    </div>
</section>
<div class="hero-enquiry-wrap">
    <div class="hero-enquiry-card">
        <div>
            <p class="hero-enquiry-top">Protect your loved ones with extra safety with FCL Wires</p>
            <h2>Got a query?</h2>
            <p class="hero-enquiry-sub">Click on enquiry button and we'll get back to you</p>
        </div>
        <a href="partner.php" class="hero-enquiry-btn">Enquire now</a>
    </div>
</div>
<style>
    .section-title {
      font-weight: 700;
      margin-top: 40px;
      margin-bottom: 20px;
    }
    .blog-img {
      width: 100%;
      height: auto;
      border-radius: 5px;
    }
	.blog-img:hover{
		opacity:0.8;
	}
    .blog-title {
      margin-top: 10px;
      font-size: 1.1rem;
      font-weight: 500;
    }


/* ग्रिड का मेन कंटेनर */
.category-grid-container {
    padding: 15px;
    background-color: #ffffff;
}

/* ग्रिड लेआउट */
.category-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-auto-rows: minmax(200px, auto);
    gap: 15px;
}
/* हर कार्ड की बेसिक स्टाइल */
.grid-card {
    position: relative;
    overflow: hidden;
    border-radius: 0px;  /* बदला हुआ: 0px */
    background-size: cover;
    background-position: center;
    text-decoration: none;
    transition: opacity 0.3s ease; /* बदला हुआ: opacity transition */
}

.grid-card:hover {
    opacity: 0.8; /* बदला हुआ: hover effect */
}

/* --- अलग-अलग कार्ड के लिए बैकग्राउंड इमेज --- */
/* Note: यहाँ अपनी इमेज का URL डालें */
.card-perfumes { background-image: url('path/to/perfume.jpg'); }
.card-sneakers { background-image: url('path/to/sneaker.jpg'); }
.card-caps { background-image: url('path/to/cap.jpg'); }
.card-watches { background-image: url('path/to/watch.jpg'); }
.card-handbags { background-image: url('path/to/handbag.jpg'); }
.card-bottomwear { background-image: url('path/to/pants.jpg'); }
.card-tees { background-image: url('path/to/tee.jpg'); }
.card-glasses { background-image: url('path/to/glasses.jpg'); }
.card-totes { background-image: url('path/to/tote.jpg'); }
.card-stanleys { background-image: url('path/to/stanley.jpg'); }
.card-wallets { background-image: url('path/to/wallet.jpg'); }


/* --- ग्रिड में कार्ड्स का साइज और पोजीशन --- */
.card-sneakers {
    grid-column: span 2;
    grid-row: span 2;
}
.card-bottomwear, .card-stanleys {
    grid-row: span 2;
}


/* --- Responsive Design --- */

/* Tablet के लिए */
@media (max-width: 900px) {
    .category-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .card-sneakers {
        grid-column: span 2;
        grid-row: span 2;
    }
}

/* Mobile के लिए (600px पर अपने आप एडजस्ट होगा) */
@media (max-width: 600px) {
    .category-grid {
        grid-template-columns: 1fr; /* 1 कॉलम का ग्रिड */
        grid-auto-rows: minmax(250px, auto);
    }
    /* मोबाइल पर सभी कार्ड बराबर साइज के होंगे */
    .card-sneakers, .card-bottomwear, .card-stanleys {
        grid-column: auto;
        grid-row: auto;
    }
}
  </style>

<section class="fcl-bento-section">
    <div class="fcl-bento-heading">
        <h2>Explore FCL</h2>
    </div>
    <div class="fcl-bento-grid">
        <!-- Box 1: Sparkshield+ (Tall Left Feature Box) -->
        <a href="hot.php" class="bento-card bento-sparkshield bento-col-5 bento-row-2">
            <div>
                <span class="bento-tag">Patented Safety Tech</span>
                <h3 class="bento-title">SPARKSHIELD+</h3>
                <p class="bento-desc">99.97% Pure Copper with fire protection up to 250&deg;C &amp; registered smart-pull packaging.</p>
            </div>
            <img src="img/sparkshield-box.png" alt="FCL Sparkshield+ Wire Coil &amp; Box" class="bento-product-img">
        </a>

        <!-- Box 2: 40 Years (Top Right Wide Box) -->
        <a href="about.php" class="bento-card bento-years bento-col-7">
            <div class="bento-years-left">
                <span class="bento-tag">Since 1987</span>
                <h3 class="bento-title">40 Years of Trust</h3>
                <p class="bento-desc">Har Peedhi Ka Bharosa, Har Ghar Ki Suraksha &mdash; nearly four decades of BIS-certified engineering.</p>
            </div>
            <div class="bento-years-emblem">
                <span class="bento-big-num">40</span>
                <span class="bento-big-label">Years</span>
                <span class="bento-big-sub">ESTD. 1987</span>
            </div>
        </a>

        <!-- Box 3: Plant (Bottom Right Wide Box) -->
        <a href="about.php" class="bento-card bento-plant bento-col-7">
            <div class="bento-plant-content">
                <span class="bento-tag">Faridabad, Haryana</span>
                <h3 class="bento-title">Manufacturing Plant</h3>
                <p class="bento-desc">State-of-the-art wire drawing, annealing, and strict quality testing facilities in India.</p>
            </div>
            <div class="bento-plant-img-wrap">
                <img src="img/plant-clean.jpg" alt="FCL Manufacturing Plant Faridabad">
            </div>
        </a>
    </div>
</section>

<section class="brand-section">
    <p class="pre-heading">THEY LOVE US</p>
    <h2 class="main-heading">WE ARE EVERYWHERE</h2>
    <p class="sub-heading">FCL Wire & Cable –<span style="font-weight:bold;"> Asia’s #1 Trusted Name in High-Performance Wiring,</span> delivering premium connectivity at the most reliable prices.</p>
    
    <div class="logo-scroller">
        <div class="logo-scroller__inner">
            <img src="img/brands/polycab.png" alt="Polycab">
            <img src="img/brands/bajaj.png" alt="Bajaj Electricals">
            <img src="img/brands/crompton.png" alt="Crompton">
            <img src="img/brands/goldmedal.png" alt="Goldmedal">
            <img src="img/brands/rrkabel.png" alt="RR Kabel">
            <img src="img/brands/orient.png" alt="Orient Electric">
            <img src="img/brands/fybros.png" alt="Fybros">
            <img src="img/brands/girish.png" alt="Girish">
            <img src="img/brands/usha.png" alt="Usha">
            <img src="img/brands/cs-electric.png" alt="C&amp;S Electric">
            <img src="img/brands/pritam.png" alt="Pritam">
            <img src="img/brands/havells.png" alt="Havells">
            <img src="img/brands/anchor.png" alt="Anchor by Panasonic">
            <img src="img/brands/maru.png" alt="Maru">
            <img src="img/brands/siemens.png" alt="Siemens">

            <img src="img/brands/polycab.png" alt="Polycab">
            <img src="img/brands/bajaj.png" alt="Bajaj Electricals">
            <img src="img/brands/crompton.png" alt="Crompton">
            <img src="img/brands/goldmedal.png" alt="Goldmedal">
            <img src="img/brands/rrkabel.png" alt="RR Kabel">
            <img src="img/brands/orient.png" alt="Orient Electric">
            <img src="img/brands/fybros.png" alt="Fybros">
            <img src="img/brands/girish.png" alt="Girish">
            <img src="img/brands/usha.png" alt="Usha">
            <img src="img/brands/cs-electric.png" alt="C&amp;S Electric">
            <img src="img/brands/pritam.png" alt="Pritam">
            <img src="img/brands/havells.png" alt="Havells">
            <img src="img/brands/anchor.png" alt="Anchor by Panasonic">
            <img src="img/brands/maru.png" alt="Maru">
            <img src="img/brands/siemens.png" alt="Siemens">
        </div>
    </div>
</section>

<section class="experience-section">
    <h2 class="section-title">EXPERIENCE WIRE CIRCLE</h2>
    <p class="section-subtitle">Visit Faridabad, Haryana, India</p>

    <div class="cards-grid">
        
        <div class="location-card">
            <img src="img/1st.png" alt="Delhi Store">
        </div>

        <div class="location-card">
            <img src="img/2nd.png" alt="Hyderabad Store">
        </div>

        <div class="location-card">
             <img src="img/3rd.png" alt="Mumbai Store">
        </div>

    </div>
</section>
<style>
/* Section Container */
.brand-section {
    padding: 60px 0;
	background: #f4f4f4;
    text-align: center;
    overflow-x: hidden; /* यह सुनिश्चित करता है कि कुछ भी साइड से बाहर न निकले */
}

.brand-section .pre-heading {
    font-size: 16px;
    color: #555;
    letter-spacing: 2px;
    font-weight: 500;
}

.brand-section .main-heading {
    font-family: fantasy; /* इमेज जैसा फॉन्ट */
    font-size: clamp(3rem, 10vw, 5rem); /* Responsive Font Size */
    color: #000;
    margin: -10px 0 10px 0;
    letter-spacing: 1.5px;
}

.brand-section .sub-heading {
    font-size: 16px;
    color: #666;
    max-width: 600px;
    margin: 0 auto 50px auto;
    line-height: 1.6;
    padding: 0 20px;
}

/* Logo Scroller Styling */
.logo-scroller {
    width: 100%;
    overflow: hidden;
    /* किनारों पर fade-out इफ़ेक्ट के लिए */
    mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
    -webkit-mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
}

.logo-scroller__inner {
    display: flex;
    flex-wrap: nowrap;
    width: max-content; /* सभी लोगो को एक लाइन में रखने के लिए जरूरी */
    
    /* Animation */
    animation: scroll 30s linear infinite;
}

/* माउस ले जाने पर एनीमेशन को रोकने के लिए (Optional) */
.logo-scroller:hover .logo-scroller__inner {
    animation-play-state: paused;
}

/* Logos */
.logo-scroller img {
    height: 35px; /* लोगो की ऊंचाई एडजस्ट करें */
    width: auto;
    margin: 0 40px; /* लोगो के बीच की दूरी */
    filter: grayscale(100%); /* लोगो को ब्लैक एंड व्हाइट बनाने के लिए */
    opacity: 0.7;
}

/* Keyframes for the scrolling animation */
@keyframes scroll {
    from {
        transform: translateX(0);
    }
    to {
        /* यह इसे पहली इमेज के डुप्लीकेट सेट की शुरुआत में ले जाता है */
        transform: translateX(-50%);
    }
}



/* पूरे सेक्शन का कंटेनर */
.experience-section {
    background-color: #121212; /* डार्क बैकग्राउंड कलर */
    padding: 80px 20px; /* ऊपर-नीचे और दाएं-बाएं स्पेस */
    text-align: center;
    font-family: 'Roboto', sans-serif; /* डिफ़ॉल्ट फॉन्ट */
}

/* मुख्य टाइटल */
.experience-section .section-title {
    font-family: fantasy; /* इमेज जैसा दिखने वाला फॉन्ट */
    color: #FFFFFF;
    font-size: 2rem; /* फॉन्ट का साइज */
    letter-spacing: 3px; /* अक्षरों के बीच की जगह */
    text-transform: uppercase; /* सारे अक्षर बड़े */
    margin-bottom: 10px;
}

/* सब-टाइटल */
.experience-section .section-subtitle {
    color: #a0a0a0; /* हल्का ग्रे कलर */
    font-size: 1rem;
    margin-bottom: 50px; /* नीचे की तरफ स्पेस */
}

/* कार्ड्स का ग्रिड */
.cards-grid {
    display: flex;
    justify-content: center;
    gap: 30px; /* कार्ड्स के बीच में गैप */
    flex-wrap: wrap; /* यह सुनिश्चित करता है कि छोटी स्क्रीन पर कार्ड्स एक के नीचे एक आ जाएं */
}

/* हर एक कार्ड की स्टाइलिंग */
.location-card {
    max-width: 360px; /* कार्ड की अधिकतम चौड़ाई */
    width: 100%;
    overflow: hidden; /* ज़ूम इफ़ेक्ट के लिए */
}


/* कार्ड के अंदर की इमेज */
.location-card img {
    width: 100%;
    height: auto;
    display: block; /* इमेज के नीचे का एक्स्ट्रा स्पेस हटाने के लिए */
}

</style>

<br>
<div class="image-container">
  <img src="img/yatinsir.png" alt="Yattin Sir" class="responsive-img" style="width: 80%;display: block;margin: auto;">
</div>
<br>
<!-- Include Font Awesome CDN in your <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<section class="why-section">
  <h3>WHY</h3>
  <h2><img src="img/logofcl.png" style="width:100px;position: relative;top: -2px;"/> WIRE & CABLE</h2>

  <div class="why-container">
    <div class="why-item">
      <div class="icon"><i class="fas fa-certificate"></i></div>
      <p> Engineered for Generations
Built with advanced insulation & pure copper—designed to last across generations.
</p>
      <a href="#">LEARN MORE</a>
    </div>
    <div class="why-item">
      <div class="icon"><i class="fas fa-tags"></i></div>
      <p>More Profits for Retailers
Smartlypacked,exclusive bundles to boost shopkeepers margins.
</p>
      <a href="#">LEARN MORE</a>
    </div>
    <div class="why-item">
      <div class="icon"><i class="fas fa-globe"></i></div>
      <p>Certified Safety through Patented technology,Zero Compromise on safety.
</p>
      <a href="#">LEARN MORE</a>
    </div>
    <div class="why-item">
      <div class="icon"><i class="fas fa-shipping-fast"></i></div>
      <p>Pan-India Fast Delivery
Ready inventory + priority shipping = No delay in your supply chain</p>
      <a href="#">LEARN MORE</a>
    </div>
  </div>
</section>

<style>
.why-section {
  text-align: center;
  padding: 40px 20px;
  background: #f9f9f9;
}

.why-section h3 {
  font-weight: normal;
  color: #555;
  margin-bottom: 10px;
}

.why-section h2 {
	color: #e6bb14;
    font-weight: bold;
    display: flex;
    justify-content: center;
    align-items: baseline;
}

.why-container {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
}


.why-item {
  flex: 1 1 25%;
  max-width: 25%;
  padding: 30px 20px;
  box-sizing: border-box;
  border-left: 1px solid #ccc;
}

.why-item:first-child {
  border-left: none;
}

.icon {
  font-size: 40px;
  color: #555;
  margin-bottom: 20px;
}

.why-item p {
  font-size: 16px;
  margin-bottom: 10px;
}

.why-item a {
  color: red;
  font-weight: bold;
  text-decoration: none;
}

@media screen and (max-width: 600px) {
  .why-item {
    max-width: 100%;
    flex: 1 1 100%;
    border-left: none;
    border-top: 1px solid #ccc;
  }

  .why-item:first-child {
    border-top: none;
  }

  .why-container {
    border: none;
  }
}
</style>


<img src="img/gif.gif" style="width:100%; display:block;"/>

</main>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<?php 

include 'footer.php'; 

?>