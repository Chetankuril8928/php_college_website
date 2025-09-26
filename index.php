<?php
// Simple PHP script for handling the contact form submission
$message_status = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if it's a contact form submission
    if (isset($_POST['contact_form'])) {
        $name = filter_var(trim($_POST['name']), FILTER_SANITIZE_STRING);
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $form_message = filter_var(trim($_POST['message']), FILTER_SANITIZE_STRING);

        if (empty($name) || empty($email) || empty($form_message)) {
            $message_status = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert"><p>Please fill out all fields.</p></div>';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message_status = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert"><p>Invalid email format.</p></div>';
        } else {
            $to = 'info@siwscollege.edu.in'; // The college's official email address
            $subject = 'New Message from SIWS College Website Contact Form';
            $body = "Name: $name\n";
            $body .= "Email: $email\n\n";
            $body .= "Message:\n$form_message";
            $headers = "From: webmaster@siwscollege.com\r\n";
            $headers .= "Reply-To: $email\r\n";

            if (mail($to, $subject, $body, $headers)) {
                $message_status = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert"><p>Thank you for your message! We will get back to you shortly.</p></div>';
            } else {
                $message_status = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert"><p>Sorry, the email could not be sent. Please try again later.</p></div>';
            }
        }
    }
    // Placeholder for newsletter submission
    elseif (isset($_POST['newsletter_form'])) {
        // Here you would add newsletter subscription logic
        // For now, it does nothing
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIWS College - A Legacy of Excellence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .hero-bg {
            background-image: linear-gradient(rgba(17, 24, 39, 0.7), rgba(17, 24, 39, 0.7)), url('https://placehold.co/1920x1080/6b7280/ffffff?text=Modern+Campus');
            background-attachment: fixed;
        }
        .section-title {
            @apply text-4xl md:text-5xl font-bold text-gray-900 mb-4 text-center;
        }
        .section-subtitle {
            @apply text-lg text-gray-600 mb-12 text-center max-w-3xl mx-auto;
        }
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .stat-card:hover i {
            transform: scale(1.1);
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Header & Navigation -->
    <header class="bg-white/80 backdrop-blur-lg shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-3xl font-bold text-gray-900">
                SIWS<span class="text-teal-600">.</span>
            </a>
            <div class="hidden lg:flex space-x-8 items-center font-medium">
                <a href="#home" class="text-gray-600 hover:text-teal-600 transition duration-300">Home</a>
                <a href="#about" class="text-gray-600 hover:text-teal-600 transition duration-300">About</a>
                <a href="#academics" class="text-gray-600 hover:text-teal-600 transition duration-300">Academics</a>
                <a href="#campus" class="text-gray-600 hover:text-teal-600 transition duration-300">Campus Life</a>
                <a href="#placements" class="text-gray-600 hover:text-teal-600 transition duration-300">Placements</a>
            </div>
            <a href="#contact" class="hidden lg:block bg-teal-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-teal-700 transition duration-300 shadow-md">Get In Touch</a>
            <button id="mobile-menu-button" class="lg:hidden text-gray-800 focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </nav>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t">
            <a href="#home" class="block py-3 px-6 text-gray-700 hover:bg-teal-50">Home</a>
            <a href="#about" class="block py-3 px-6 text-gray-700 hover:bg-teal-50">About</a>
            <a href="#academics" class="block py-3 px-6 text-gray-700 hover:bg-teal-50">Academics</a>
            <a href="#campus" class="block py-3 px-6 text-gray-700 hover:bg-teal-50">Campus Life</a>
            <a href="#placements" class="block py-3 px-6 text-gray-700 hover:bg-teal-50">Placements</a>
            <a href="#contact" class="block py-3 px-6 text-gray-700 hover:bg-teal-50">Get In Touch</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-bg text-white min-h-screen flex items-center bg-cover bg-center">
        <div class="container mx-auto px-6 text-center">
            <div class="bg-black/20 p-8 rounded-xl backdrop-blur-sm inline-block">
                <h1 class="text-5xl md:text-7xl font-extrabold mb-4 leading-tight">Empowering Future Leaders</h1>
                <p class="text-xl md:text-2xl mb-8 font-light max-w-3xl mx-auto">Since 1932, SIWS College has been a cornerstone of academic excellence and holistic development.</p>
                <a href="#academics" class="bg-teal-500 text-white font-bold py-4 px-10 rounded-lg text-lg hover:bg-teal-600 transition duration-300 transform hover:scale-105 inline-block shadow-lg">Explore Our Programs</a>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container mx-auto px-6 py-24">

        <!-- About Us Section -->
        <section id="about" class="scroll-mt-20">
            <div class="text-center">
                <h2 class="section-title">A Tradition of Excellence</h2>
                <p class="section-subtitle">We are committed to nurturing talent and fostering an environment of intellectual growth and innovation.</p>
            </div>
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2">
                    <img src="https://placehold.co/600x450/e5e7eb/374151?text=SIWS+Legacy" alt="SIWS College History" class="rounded-xl shadow-2xl">
                </div>
                <div class="lg:w-1/2">
                    <h3 class="text-3xl font-semibold text-gray-800 mb-6">Our Mission & Vision</h3>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        Our mission is to provide an inclusive and challenging academic environment that fosters critical thinking, creativity, and social responsibility. We envision a community of learners who are prepared to make a positive impact on the world. At SIWS, we don't just educate; we empower.
                    </p>
                    <div class="space-y-6 mt-8 border-l-4 border-teal-500 pl-6">
                        <div class="flex items-start">
                           <div class="flex-shrink-0 bg-teal-100 text-teal-600 rounded-full h-12 w-12 flex items-center justify-center mr-4">
                               <i class="fas fa-users text-xl"></i>
                           </div>
                           <div>
                               <p class="text-3xl font-bold text-gray-900">5000+</p>
                               <p class="text-gray-500">Students Enrolled</p>
                           </div>
                       </div>
                       <div class="flex items-start">
                           <div class="flex-shrink-0 bg-teal-100 text-teal-600 rounded-full h-12 w-12 flex items-center justify-center mr-4">
                               <i class="fas fa-chalkboard-teacher text-xl"></i>
                           </div>
                           <div>
                               <p class="text-3xl font-bold text-gray-900">200+</p>
                               <p class="text-gray-500">Dedicated Faculty</p>
                           </div>
                       </div>
                       <div class="flex items-start">
                           <div class="flex-shrink-0 bg-teal-100 text-teal-600 rounded-full h-12 w-12 flex items-center justify-center mr-4">
                               <i class="fas fa-book-open text-xl"></i>
                           </div>
                           <div>
                               <p class="text-3xl font-bold text-gray-900">15+</p>
                               <p class="text-gray-500">Academic Programs</p>
                           </div>
                       </div>
                   </div>
                </div>
            </div>
        </section>

        <!-- Academics Section -->
        <section id="academics" class="py-24 scroll-mt-20">
            <div class="text-center">
                <h2 class="section-title">Pathways to Success</h2>
                <p class="section-subtitle">Our diverse range of programs is designed to equip students with the knowledge and skills needed for a successful career.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Program Card 1: Science -->
                <div class="group relative rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 h-96">
                    <img src="https://placehold.co/600x800/0f766e/99f6e4?text=Innovation" alt="Science Program" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/60 to-transparent"></div>
                    <div class="relative p-8 flex flex-col h-full justify-end text-white">
                        <i class="fas fa-atom text-4xl text-teal-300 mb-4"></i>
                        <h3 class="text-3xl font-bold mb-2">Faculty of Science</h3>
                        <div class="opacity-0 max-h-0 group-hover:opacity-100 group-hover:max-h-40 transition-all duration-500 ease-in-out">
                            <p class="mb-4">Push the boundaries of innovation with our cutting-edge B.Sc. programs, including Computer Science and IT.</p>
                        </div>
                        <a href="#" class="font-semibold text-teal-300 hover:text-white mt-2 inline-block">View Courses <i class="fas fa-arrow-right ml-1"></i></a>
                    </div>
                </div>
                <!-- Program Card 2: Commerce -->
                <div class="group relative rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 h-96">
                    <img src="https://placehold.co/600x800/0e7490/a5f3fc?text=Strategy" alt="Commerce Program" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/60 to-transparent"></div>
                    <div class="relative p-8 flex flex-col h-full justify-end text-white">
                        <i class="fas fa-chart-line text-4xl text-cyan-300 mb-4"></i>
                        <h3 class="text-3xl font-bold mb-2">Faculty of Commerce</h3>
                         <div class="opacity-0 max-h-0 group-hover:opacity-100 group-hover:max-h-40 transition-all duration-500 ease-in-out">
                            <p class="mb-4">Build a strong foundation in business and finance with our comprehensive B.Com and B.M.S. degrees.</p>
                        </div>
                        <a href="#" class="font-semibold text-cyan-300 hover:text-white mt-2 inline-block">View Courses <i class="fas fa-arrow-right ml-1"></i></a>
                    </div>
                </div>
                <!-- Program Card 3: Arts -->
                <div class="group relative rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 h-96">
                    <img src="https://placehold.co/600x800/3730a3/c7d2fe?text=Culture" alt="Arts Program" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/60 to-transparent"></div>
                    <div class="relative p-8 flex flex-col h-full justify-end text-white">
                        <i class="fas fa-palette text-4xl text-indigo-300 mb-4"></i>
                        <h3 class="text-3xl font-bold mb-2">Faculty of Arts</h3>
                         <div class="opacity-0 max-h-0 group-hover:opacity-100 group-hover:max-h-40 transition-all duration-500 ease-in-out">
                            <p class="mb-4">Explore human culture, history, and society through our enriching and diverse B.A. program offerings.</p>
                        </div>
                        <a href="#" class="font-semibold text-indigo-300 hover:text-white mt-2 inline-block">View Courses <i class="fas fa-arrow-right ml-1"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Campus Life Section -->
        <section id="campus" class="scroll-mt-20 bg-white -mx-6 px-6 py-24">
            <div class="container mx-auto">
                <div class="text-center">
                    <h2 class="section-title">Life Beyond the Classroom</h2>
                    <p class="section-subtitle">Our vibrant campus life provides countless opportunities for students to grow, learn, and connect outside of their academic pursuits.</p>
                </div>
                <div class="space-y-16">
                    <!-- Campus Life Item 1 -->
                    <div class="grid md:grid-cols-2 gap-8 lg:gap-16 items-center">
                        <div>
                            <img src="https://placehold.co/600x400/a7f3d0/059669?text=Student+Clubs" alt="Student Clubs" class="rounded-xl shadow-lg w-full h-full object-cover">
                        </div>
                        <div>
                            <span class="text-teal-600 font-semibold">Connect & Collaborate</span>
                            <h3 class="text-3xl font-bold text-gray-800 my-3">Student Organizations</h3>
                            <p class="text-gray-600 leading-relaxed">Join a wide variety of clubs that cater to every interest, from technology and entrepreneurship to theatre and literature. It's the perfect way to build new skills and make lifelong friends.</p>
                        </div>
                    </div>
                    <!-- Campus Life Item 2 -->
                     <div class="grid md:grid-cols-2 gap-8 lg:gap-16 items-center">
                        <div class="md:order-last">
                            <img src="https://placehold.co/600x400/fecaca/991b1b?text=Sports+Event" alt="Athletics" class="rounded-xl shadow-lg w-full h-full object-cover">
                        </div>
                        <div>
                             <span class="text-red-600 font-semibold">Compete & Conquer</span>
                            <h3 class="text-3xl font-bold text-gray-800 my-3">Athletics Program</h3>
                            <p class="text-gray-600 leading-relaxed">Compete and stay fit with our excellent sports facilities and inter-college events. Whether you're a seasoned athlete or just looking for fun, our campus has a place for you.</p>
                        </div>
                    </div>
                    <!-- Campus Life Item 3 -->
                    <div class="grid md:grid-cols-2 gap-8 lg:gap-16 items-center">
                        <div>
                           <img src="https://placehold.co/600x400/fde68a/b45309?text=Cultural+Fest" alt="Arts & Culture" class="rounded-xl shadow-lg w-full h-full object-cover">
                        </div>
                        <div>
                            <span class="text-amber-600 font-semibold">Create & Inspire</span>
                            <h3 class="text-3xl font-bold text-gray-800 my-3">Arts & Culture</h3>
                            <p class="text-gray-600 leading-relaxed">Express your creativity through our annual cultural festival, music showcases, and art exhibitions. Our vibrant arts scene is the heart of campus culture and a source of constant inspiration.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Placements Section -->
        <section id="placements" class="py-24 scroll-mt-20">
            <div class="text-center">
                <h2 class="section-title">Launching Successful Careers</h2>
                <p class="section-subtitle">Our strong industry connections and dedicated placement cell pave the way for our students' professional success.</p>
            </div>
            <div class="max-w-6xl mx-auto">
                 <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                    <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                        <p class="text-5xl font-bold text-teal-600 mb-2">95%</p>
                        <p class="text-lg text-gray-600 font-medium">Placement Rate</p>
                    </div>
                     <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                        <p class="text-5xl font-bold text-teal-600 mb-2">₹8 LPA</p>
                        <p class="text-lg text-gray-600 font-medium">Average Package</p>
                    </div>
                     <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                        <p class="text-5xl font-bold text-teal-600 mb-2">200+</p>
                        <p class="text-lg text-gray-600 font-medium">Companies Visited</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Contact Form Section -->
        <section id="contact" class="bg-white -mx-6 px-6 py-24 scroll-mt-20">
             <div class="container mx-auto grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Start Your Journey With Us</h2>
                    <p class="text-lg text-gray-600 mb-8">
                        We're here to help you take the next step. Contact us for any inquiries about our programs, admissions process, or campus tours.
                    </p>
                    <div class="space-y-4">
                        <p class="text-gray-700 flex items-start"><i class="fas fa-map-marker-alt text-teal-600 mt-1 mr-4"></i><span>Wadala, Mumbai - 400031</span></p>
                        <p class="text-gray-700 flex items-center"><i class="fas fa-phone text-teal-600 mr-4"></i><span>+91-22-2411-4796</span></p>
                        <p class="text-gray-700 flex items-center"><i class="fas fa-envelope text-teal-600 mr-4"></i><span>info@siwscollege.edu.in</span></p>
                    </div>
                </div>
                <div class="bg-gray-50 p-8 rounded-xl shadow-lg">
                    <form action="siws-college.php#contact" method="post" class="space-y-6">
                        <input type="hidden" name="contact_form" value="1">
                        <!-- Display status message here -->
                        <?php if (!empty($message_status)) echo '<div class="mb-6">' . $message_status . '</div>'; ?>

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" id="name" name="name" required class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" id="email" name="email" required class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 transition">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                            <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500 transition"></textarea>
                        </div>
                        <div>
                            <button type="submit" class="w-full bg-teal-600 text-white font-bold py-3 px-6 rounded-lg text-lg hover:bg-teal-700 transition duration-300 shadow-md">
                                Send Inquiry
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
        <div class="container mx-auto px-6 py-12">
            <div class="grid lg:grid-cols-3 gap-8 border-b border-gray-800 pb-10 mb-8">
                <div class="lg:col-span-1">
                    <h3 class="text-3xl font-bold mb-2">SIWS<span class="text-teal-500">.</span></h3>
                    <p class="text-gray-400">A premier institution dedicated to academic excellence and student success since 1932.</p>
                </div>
                <div class="lg:col-span-2">
                    <h4 class="text-lg font-semibold mb-3">Subscribe to our Newsletter</h4>
                    <p class="text-gray-400 mb-4">Get the latest news, event updates, and admissions information delivered right to your inbox.</p>
                    <form action="siws-college.php" method="post" class="flex flex-col sm:flex-row gap-2">
                        <input type="hidden" name="newsletter_form" value="1">
                        <input type="email" name="newsletter_email" placeholder="Enter your email" required class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg focus:ring-teal-500 focus:border-teal-500 transition text-white">
                        <button type="submit" class="bg-teal-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-teal-700 transition duration-300">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="flex flex-col-reverse md:flex-row justify-between items-center text-center md:text-left">
                <p class="text-gray-500 mt-4 md:mt-0">&copy; <span id="year"></span> SIWS College. All Rights Reserved. Developed By Chetan</p>
                <div class="flex items-center space-x-6">
                    <div class="flex space-x-4">
                        <a href="#about" class="text-gray-400 hover:text-white transition">About</a>
                        <a href="#academics" class="text-gray-400 hover:text-white transition">Academics</a>
                        <a href="#contact" class="text-gray-400 hover:text-white transition">Contact</a>
                    </div>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-teal-500 text-xl transition"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-gray-400 hover:text-teal-500 text-xl transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-teal-500 text-xl transition"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
        const mobileMenuLinks = document.querySelectorAll('#mobile-menu a');
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
        });
        
        // Set current year in footer
        document.getElementById('year').textContent = new Date().getFullYear();
        
        // Fade-in animations on scroll
        const faders = document.querySelectorAll('section > div');
        const appearOptions = {
            threshold: 0.1,
            rootMargin: "0px 0px -100px 0px"
        };
        const appearOnScroll = new IntersectionObserver(function(entries, appearOnScroll) {
            entries.forEach(entry => {
                if (!entry.isIntersecting) {
                    return;
                } else {
                    entry.target.classList.add('fade-in');
                    entry.target.classList.add('visible');
                    appearOnScroll.unobserve(entry.target);
                }
            });
        }, appearOptions);

        faders.forEach(fader => {
            appearOnScroll.observe(fader);
        });
    </script>
</body>
</html>

