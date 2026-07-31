<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thae Nay Zar | Creative Web Developer</title>
  
  <!-- Modern Fonts & Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <!-- Soft Gradient Background Blobs -->
  <div class="mesh-gradient">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
  </div>

  <!-- Navbar -->
  <nav>
    <div class="logo">
      <i class="fa-solid fa-code"></i>
      <span>ThaeNayZar</span>
    </div>
    <ul>
      <li><a href="#about">About</a></li>
      <li><a href="#projects">Work</a></li>
      <li><a href="#expertise">Expertise</a></li>
      <li><a href="#experience">Career</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>

  <!-- Hero Section -->
  <section class="hero" id="about">
    <div class="hero-content">
      <div class="status-badge">
        <div class="pulse"></div> Open for Freelance Projects
      </div>
      <h1 class="gradient-text">Thae Nay Zar</h1>
      <h2>Creative Web Developer</h2>
      <p>
        Motivated university graduate with over 3 years of hands-on web development experience. 
        Dedicated to turning complex concepts into seamless, user-centric web applications and intuitive digital experiences.
      </p>
      <div class="btn-group">
        <a href="#projects" class="btn-glow"><i class="fa-solid fa-laptop-code"></i> View Projects</a>
        <a href="#contact" class="btn-glass"><i class="fa-solid fa-paper-plane"></i> Get In Touch</a>
      </div>
    </div>

    <!-- Active Cute Anime Coder Girl Image -->
    <div class="profile-wrap">
      <div class="profile-box">
       <img src="{{ asset('images/logo.png') }}" alt="Profile">
      </div>
    </div>
  </section>

  <!-- Portfolio Section -->
  <section id="projects">
    <div class="sec-header">
      <span class="sec-tag"><i class="fa-solid fa-code"></i> Portfolio Showcase</span>
      <h2 class="sec-title">Featured Works & Web Systems</h2>
    </div>

    <div class="projects-grid">

      <!-- Card 2: Restaurant Management System -->
      <div class="project-card">
        <div class="mockup-header">
          <span class="dot-ui red"></span>
          <span class="dot-ui yellow"></span>
          <span class="dot-ui green"></span>
        </div>
        <div class="project-thumb">
          <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80" alt="Restaurant Management System">
          <span class="category-badge">Management</span>
          <div class="thumb-overlay">
            <span class="view-btn"><i class="fa-solid fa-eye"></i> View Details</span>
          </div>
        </div>
        <div class="project-info">
          <h3>Restaurant Management System</h3>
          <p>Complete web dashboard for table booking, kitchen workflow tracking, automated billing, and live sales analysis.</p>
          <div class="tags">
            <span class="tag">Table Booking</span>
            <span class="tag">Kitchen Workflow</span>
            <span class="tag">Analytics</span>
          </div>
        </div>
      </div>

      <!-- Card 3: Cafe Management System -->
      <div class="project-card">
        <div class="mockup-header">
          <span class="dot-ui red"></span>
          <span class="dot-ui yellow"></span>
          <span class="dot-ui green"></span>
        </div>
        <div class="project-thumb">
          <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=800&q=80" alt="Cafe Management System">
          <span class="category-badge">POS App</span>
          <div class="thumb-overlay">
            <span class="view-btn"><i class="fa-solid fa-eye"></i> View Details</span>
          </div>
        </div>
        <div class="project-info">
          <h3>Cafe Management System</h3>
          <p>Streamlined POS web application tailored for daily order queues, stock level alerts, and quick daily revenue summaries.</p>
          <div class="tags">
            <span class="tag">Order Queue</span>
            <span class="tag">Stock Alert</span>
            <span class="tag">Revenue Dashboard</span>
          </div>
        </div>
      </div>

      <!-- Card 4: Food Ordering Management -->
      <div class="project-card">
        <div class="mockup-header">
          <span class="dot-ui red"></span>
          <span class="dot-ui yellow"></span>
          <span class="dot-ui green"></span>
        </div>
        <div class="project-thumb">
          <img src="https://images.unsplash.com/photo-1526367790999-0150786686a2?auto=format&fit=crop&w=800&q=80" alt="Food Ordering Website">
          <span class="category-badge">E-Commerce</span>
          <div class="thumb-overlay">
            <span class="view-btn"><i class="fa-solid fa-eye"></i> View Details</span>
          </div>
        </div>
        <div class="project-info">
          <h3>Food Ordering Management</h3>
          <p>Dynamic online food ordering web platform with intuitive menu customization and instant checkout flow.</p>
          <div class="tags">
            <span class="tag">Online Ordering</span>
            <span class="tag">Menu Builder</span>
            <span class="tag">Checkout Flow</span>
          </div>
        </div>
      </div>

      <!-- Card 5: Beauty Salon Management -->
      <div class="project-card">
        <div class="mockup-header">
          <span class="dot-ui red"></span>
          <span class="dot-ui yellow"></span>
          <span class="dot-ui green"></span>
        </div>
        <div class="project-thumb">
          <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=800&q=80" alt="Beauty Salon Booking Website">
          <span class="category-badge">Booking</span>
          <div class="thumb-overlay">
            <span class="view-btn"><i class="fa-solid fa-eye"></i> View Details</span>
          </div>
        </div>
        <div class="project-info">
          <h3>Beauty Salon Management</h3>
          <p>Appointment booking portal allowing clients to schedule services and staff to manage stylist timetables effortlessly.</p>
          <div class="tags">
            <span class="tag">Appointments</span>
            <span class="tag">Scheduling</span>
            <span class="tag">Client Portal</span>
          </div>
        </div>
      </div>

      <!-- Card 6: Quiz Management System -->
      <div class="project-card">
        <div class="mockup-header">
          <span class="dot-ui red"></span>
          <span class="dot-ui yellow"></span>
          <span class="dot-ui green"></span>
        </div>
        <div class="project-thumb">
          <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=800&q=80" alt="Quiz Management System">
          <span class="category-badge">Education</span>
          <div class="thumb-overlay">
            <span class="view-btn"><i class="fa-solid fa-eye"></i> View Details</span>
          </div>
        </div>
        <div class="project-info">
          <h3>Quiz Management System</h3>
          <p>Interactive examination web app equipped with automated scoring, time limits, and comprehensive student scoreboards.</p>
          <div class="tags">
            <span class="tag">Interactive Quiz</span>
            <span class="tag">Auto Scoring</span>
            <span class="tag">Scoreboard</span>
          </div>
        </div>
      </div>

      <!-- Card 7: Consumer Compliance System -->
      <div class="project-card">
        <div class="mockup-header">
          <span class="dot-ui red"></span>
          <span class="dot-ui yellow"></span>
          <span class="dot-ui green"></span>
        </div>
        <div class="project-thumb">
          <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80" alt="Enterprise Web Application">
          <span class="category-badge">Enterprise</span>
          <div class="thumb-overlay">
            <span class="view-btn"><i class="fa-solid fa-eye"></i> View Details</span>
          </div>
        </div>
        <div class="project-info">
          <h3>Consumer Compliance System</h3>
          <p>Enterprise tracking web application designed for regulatory alignment, compliance audit records, and policy reporting.</p>
          <div class="tags">
            <span class="tag">Enterprise</span>
            <span class="tag">Audit Records</span>
            <span class="tag">Reporting</span>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Expertise Section -->
  <section id="expertise">
    <div class="sec-header">
      <span class="sec-tag"><i class="fa-solid fa-gears"></i> Why Work With Me</span>
      <h2 class="sec-title">Core Strengths & Expertise</h2>
    </div>

    <div class="skills-grid">
      <div class="skill-card">
        <div class="skill-icon"><i class="fa-solid fa-code"></i></div>
        <h3>Problem Solving</h3>
        <p>Analytical mindset focused on diagnosing technical issues and creating clean, scalable web solutions.</p>
      </div>

      <div class="skill-card">
        <div class="skill-icon"><i class="fa-solid fa-comments"></i></div>
        <h3>Client Communication</h3>
        <p>Proven track record in translating business requirements into precise technical execution plans.</p>
      </div>

      <div class="skill-card">
        <div class="skill-icon"><i class="fa-solid fa-users"></i></div>
        <h3>Teamwork & Leadership</h3>
        <p>Experienced in working alongside cross-functional teams and driving projects to successful completion.</p>
      </div>

      <div class="skill-card">
        <div class="skill-icon"><i class="fa-solid fa-calendar-check"></i></div>
        <h3>Negotiation & Planning</h3>
        <p>Adept at scope definition, project timelines, and transparent communication for optimal project outcomes.</p>
      </div>
    </div>
  </section>

  <!-- Experience Section -->
  <section id="experience">
    <div class="sec-header">
      <span class="sec-tag"><i class="fa-solid fa-terminal"></i> My Journey</span>
      <h2 class="sec-title">Work Experience & Education</h2>
    </div>

    <div class="timeline">
      <div class="timeline-card">
        <div class="timeline-header">
          <span class="timeline-role">Freelance Web Developer</span>
          <span class="timeline-badge">2023 - Present</span>
        </div>
        <div class="timeline-company">Remote Work</div>
        <ul>
          <li>Delivered customized web applications with responsive design and modern UX/UI practices.</li>
          <li>Handled end-to-end cycles: requirement gathering, layout design, database schema, and testing.</li>
          <li>Maintained client satisfaction through clear project updates and ongoing post-launch support.</li>
        </ul>
      </div>

      <div class="timeline-card">
        <div class="timeline-header">
          <span class="timeline-role">Undergraduate (B.C.Sc)</span>
          <span class="timeline-badge">University Graduate</span>
        </div>
        <div class="timeline-company">University of Computer Studies (Hinthada)</div>
        <ul>
          <li>Specialized in Software Engineering, Web Application Development, and Database Systems.</li>
          <li>Awarded First Prize in the University Project Show for technical execution and design excellence.</li>
        </ul>
      </div>
    </div>
  </section>

<!-- Contact Section -->
<section id="contact">
  <div class="sec-header">
    <span class="sec-tag"><i class="fa-solid fa-paper-plane"></i> Let's Connect</span>
    <h2 class="sec-title">Get In Touch</h2>
  </div>

  <div class="contact-container-cute">
    
    <!-- Left: Content & Badges -->
    <div class="contact-text-content">
      <div class="contact-badge-title">
        <span>📩 Project Inquiry</span>
      </div>
      <h3>Have a website or web project in mind?</h3>
      <p>
        Feel free to reach out through any channel below to discuss your project in detail. I'm ready to turn your ideas into a modern, responsive, and functional website. Let's work together!
      </p>

      <!-- Mini Contact Badges -->
      <div class="contact-mini-links">
        <a href="mailto:thaenayzar@gmail.com" class="mini-badge">
          <i class="fa-solid fa-envelope"></i> Email Me
        </a>
        <a href="https://t.me/yourusername" target="_blank" class="mini-badge">
          <i class="fa-brands fa-telegram"></i> Telegram
        </a>
        <a href="https://linkedin.com" target="_blank" class="mini-badge">
          <i class="fa-brands fa-linkedin"></i> LinkedIn
        </a>
        <a href="https://github.com" target="_blank" class="mini-badge">
          <i class="fa-brands fa-github"></i> GitHub
        </a>
      </div>
    </div>

    <!-- Right: Cute Anime Girl Art -->
<div class="contact-cute-art">
    <i class="fa-solid fa-wand-magic-sparkles sparkle sp-1"></i>
    <img src="{{ asset('images/cute.png') }}" alt="Cute Anime Coder Girl" class="cute-girl-img">
    <i class="fa-solid fa-star sparkle sp-2"></i>
</div>

  </div>
</section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2026 Thae Nay Zar. Designed with <i class="fa-solid fa-code"></i> & modern web standards.</p>
  </footer>

</body>
</html>