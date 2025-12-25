<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wrap & Wonder - About Us</title>
    <link rel="icon" type= "image/png" href="banner\icon.png">
    <style>
         body {
            font-family: 'Georgia', serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        header {
            background-color: #fff;
            padding: 20px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            text-decoration: none;
        }

        nav ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        nav ul li {
            margin-left: 20px;
        }

        nav ul li a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        nav ul li a:hover, nav ul li a.active {
            background-color: #f0f0f0;
        }
    
        .location-section {
            background-color: white;
            padding: 3rem 1rem;
            margin: 2rem 0;
            border-radius: 10px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }
        .location-section h2 {
            text-align: center;
            color: #002244;
            font-size: 2rem;
            margin-bottom: 2rem;
        }
        .location-container {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            align-items: center;
            justify-content: center;
        }
        .map-container {
            flex: 1;
            min-width: 300px;
            height: 400px;
            border-radius: 10px;
            overflow: hidden;
        }
        .location-info {
            flex: 1;
            min-width: 300px;
        }
        .location-info h3 {
            color: #002244;
            margin-bottom: 1rem;
        }
        .location-info p {
            margin-bottom: 1.5rem;
        }
        .contact-details {
            background-color: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
        }
        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        .contact-item i {
            color: #002244;
            font-size: 1.2rem;
            width: 30px;
        }
    </style>
    
</head>

<body>
      <header>
        <div class="container">
            <div class="header-content">
                <a href="home.html" class="logo">Wrap & Wonder</a>
                <nav>
                    <ul>
                        <li><a href="home.html" class="active">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="login.php">Login</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <section class="location-section">
        <h2>Our Location</h2>
        <div class="location-container">
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3942.126104466135!2d80.025774!3d9.6615!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3afe547f1a5d9a6b%3A0x3f4a1c1e1e1e1e1e!2sKantharmadam%2C%20Jaffna%2C%20Sri%20Lanka!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus" 
                    width="100%" 
                    height="100%"   
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">

                </iframe>
            </div>
            <div class="location-info">
                <h3>Visit Our Store in Jaffna</h3>
                <p>We're conveniently located in the heart of Kantharmadam, Jaffna, where you can experience our gift collections in person and get personalized recommendations from our friendly staff.</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span> 123 Kantharmadam Road, Jaffna, Sri Lanka</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span> 0764583669</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span> Wrapandwonder@gmail.com</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <span> Open Daily: 9:00 AM - 7:00 PM</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
</body>
</html>