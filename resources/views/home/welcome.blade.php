<!DOCTYPE html>
<html lang="en">

<head>
@include('home.head')
</head>

<body>
    <nav id="nav-color" class="navbar navbar-expand-lg navbar-dark ">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Bean Brew</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('shop') }}">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Cart</a>
                    </li>
                </ul>

                <body class="antialiased">
                    <div
                        class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
                        @if (Route::has('login'))
                        <div class="nav-item">
                            @auth
                            <a href="{{ url('/') }}" id="home-name1"
                                class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Home</a>
                            @else
                            <a href="{{ route('login') }}" id="home-name1"
                                class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log
                                in</a>

                            @if (Route::has('register'))
                            <a href="{{ route('register') }}" id="home-name1"
                                class="ml-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</a>
                            @endif
                            @endauth
                        </div>
                        @endif

                    </div>
            </div>
    </nav>

    <div class="banner">
    </div>
    <div class="content" data-aos="fade-up" data-aos-duration="1000">
        <h2>Welcome</h2>
        <h1>THE BEST COFFEE TESTING<br>EXPERIENCE</h1>
        <p>Your Daily Dose of Roasted Delight</p>
    <div data-aos="fade-up" data-aos-duration="1200">
        <button type="button" class="button1" href="{{ route('login') }}"><span class="buttonspan"></span>Order now</button>
        <button type="button" class="button1"><span class="buttonspan"></span>View description</button>
    </div>
    </div>
    <main>
        <section class="content-area">
            <div class="content-text">
                <h2 data-aos="fade-up" data-aos-duration="800">_Our <span class="Story">story_</span></h2>
                <p data-aos="fade-up" data-aos-duration="1000">. . . . Welcome to BeanBrew, where passion meets perfection in every roast. Our journey began with a simple dream: to bring the world's finest coffee beans to your cup, one carefully curated batch at a time. As dedicated coffee artisans, we meticulously select and roast only the highest quality beans to unlock their full flavor potential.</p>
                <p data-aos="fade-up" data-aos-duration="1200">Our commitment to quality extends from sourcing sustainable and ethically grown beans to employing artisanal roasting techniques that enhance the unique character of each origin. Every sip of our coffee is a sensory adventure, a testament to the artistry and dedication we pour into each batch.</p>
            </div>
            <div class="content-image">
                <img src="Images/ourstory.jpg" alt="Description of the image">
            </div>
        </section>
        <section class="image-row">
            <img src="Images/row1.jpg" alt="row 1" data-aos="fade-up" data-aos-duration="400">
            <img src="Images/row2.png" alt="row 2" data-aos="fade-up" data-aos-duration="600">
            <img src="Images/row33.png" alt="row 3" data-aos="fade-up" data-aos-duration="800">
            <img src="Images/row44.png" alt="row 4" data-aos="fade-up" data-aos-duration="1000">
            <img src="Images/row5.png" alt="row 5" data-aos="fade-up" data-aos-duration="1200">
        </section>
        <div class="cardstitle">
            <h2 data-aos="fade-up" data-aos-duration="1000">_Read about <span class="ourproducts">our products_</span></h2>
        </div>
    <div class="cardscards">
          <div class="cardcard" data-aos="fade-up" data-aos-duration="600">
            <img src="Images/lightroast.png" class="card_img_top" alt="...">
            <div class="card_body">
              <p class="card_title">Light Roast</p>
              <p class="card_text">Delicate, bright, and lively, our light roasts shine</p>
              <button class="readmore">Read more</button>
            </div>
          </div>
          <div class="cardcard" data-aos="fade-up" data-aos-duration="600">
            <img src="Images/mediumroast.png" class="card_img_top" alt="...">
            <div class="card_body">
              <p class="card_title">Medium Roast</p>
              <p class="card_text">Delicate, bright, and lively, our light roasts shine</p>
              <button class="readmore">Read more</button>
            </div>
          </div>
          <div class="cardcard" data-aos="fade-up" data-aos-duration="600">
            <img src="Images/darkroast.png" class="card_img_top" alt="...">
            <div class="card_body">
              <p class="card_title">Dark Roast</p>
              <p class="card_text">Delicate, bright, and lively, our light roasts shine</p>
              <button class="readmore">Read more</button>
            </div>
          </div>
        </div>

        <div class="SERVICESSERVICES">
            <div class="servicesservices" data-aos="fade-up" data-aos-duration="600">
                <img src="Images/coffee.png" alt="coffee">
                <h2>Quality coffee</h2>
            </div>
            <div class="servicesservices" data-aos="fade-up" data-aos-duration="800">
                <img src="Images/delivery.png" alt="delivery">
                <h2>Fast delivery</h2>
            </div> 
            <div class="servicesservices" data-aos="fade-up" data-aos-duration="1000">
                <img src="Images/orders-icon.png" alt="order">
                <h2>Easy to order</h2>
            </div>
        </div>
        
        
        <!--footer-->
        <footer>
        @include('home.footer')
</footer>
                <!--footer-->
            
        <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
        <script>
          AOS.init();
        </script>
        <script src="nav.js"></script>
    </main>
</body>
</html>