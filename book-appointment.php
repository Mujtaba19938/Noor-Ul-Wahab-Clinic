<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Appointment - Dr. Noor ul Wahab Dental Clinic</title>

  <!-- Favicon -->
  <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="./assets/css/style.css">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Roboto:wght@400;500;600&display=swap"
    rel="stylesheet">

  <style>
    /* Modern Booking Form Styles */
    .booking-section {
      padding: 120px 0 80px;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      position: relative;
      overflow: hidden;
    }

    .booking-container {
      max-width: 650px;
      margin: 0 auto;
      padding: 0 25px;
      width: 100%;
      box-sizing: border-box;
      position: relative;
      z-index: 1;
    }

    .booking-card {
      background: #fff !important;
      border-radius: 24px;
      padding: 50px 45px;
      box-shadow: 0 8px 40px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 100%;
      box-sizing: border-box;
      overflow: hidden;
      position: relative;
      animation: slideUp 0.6s ease-out;
      border-top: none !important;
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .booking-card form {
      width: 100%;
      max-width: 100%;
      box-sizing: border-box;
    }

    .booking-title {
      font-family: var(--ff-poppins);
      font-size: 2.2rem;
      font-weight: 700;
      color: var(--oxford-blue-2);
      margin-bottom: 12px;
      text-align: center;
      letter-spacing: -0.5px;
    }

    .booking-subtitle {
      text-align: center;
      color: #6b7280;
      margin-bottom: 40px;
      font-size: 1rem;
      font-weight: 400;
    }

    .form-group {
      margin-bottom: 28px;
      display: block !important;
      width: 100% !important;
      max-width: 100% !important;
      box-sizing: border-box !important;
      position: relative;
    }

    #appointment-form {
      display: block !important;
      width: 100% !important;
      max-width: 100% !important;
      box-sizing: border-box !important;
    }

    .booking-card form,
    .booking-card .form-group,
    .booking-card .form-label,
    .booking-card .form-input,
    .booking-card .form-textarea,
    .booking-card .btn-submit {
      display: block !important;
      visibility: visible !important;
      opacity: 1 !important;
    }

    .booking-card .form-label {
      display: block;
      font-weight: 700;
      color: #1f2937;
      margin-bottom: 10px;
      margin-top: 0;
      letter-spacing: 0.3px;
      text-transform: uppercase;
      font-size: 0.875rem !important;
    }

    .booking-card .form-input,
    .booking-card .form-textarea {
      width: 100% !important;
      max-width: 100% !important;
      min-width: 0 !important;
      padding: 14px 18px !important;
      margin-top: 0 !important;
      margin-left: 0 !important;
      margin-right: 0 !important;
      border: 2px solid #e5e7eb !important;
      border-radius: 12px !important;
      font-size: 1rem !important;
      font-family: var(--ff-roboto) !important;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
      outline: none !important;
      background-color: #f9fafb !important;
      box-sizing: border-box !important;
      overflow: hidden !important;
      text-overflow: ellipsis !important;
      display: block !important;
      color: #1f2937 !important;
    }

    .booking-card .form-input:hover,
    .booking-card .form-textarea:hover {
      border-color: #d1d5db !important;
      background-color: #ffffff !important;
    }

    .booking-card .form-textarea {
      overflow-y: auto !important;
      resize: vertical !important;
      white-space: pre-wrap !important;
      word-wrap: break-word !important;
    }

    .booking-card .form-input::placeholder,
    .booking-card .form-textarea::placeholder {
      overflow: hidden !important;
      text-overflow: ellipsis !important;
    }

    .booking-card .form-input[type="text"],
    .booking-card .form-input[type="email"],
    .booking-card .form-input[type="tel"],
    .booking-card .form-input[type="date"],
    .booking-card .form-input[type="time"] {
      width: 100% !important;
      max-width: 100% !important;
      min-width: 0 !important;
      box-sizing: border-box !important;
    }

    .booking-card .form-input:focus,
    .booking-card .form-textarea:focus {
      outline: none !important;
      border-color: hsl(225, 68%, 53%) !important;
      background-color: #ffffff !important;
      box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1) !important;
      transform: translateY(-1px);
    }

    .form-textarea {
      resize: vertical;
      min-height: 100px;
    }

    .form-row {
      display: grid !important;
      grid-template-columns: 1fr 1fr !important;
      gap: 24px !important;
      visibility: visible !important;
      opacity: 1 !important;
      width: 100% !important;
      max-width: 100% !important;
      box-sizing: border-box !important;
    }

    .form-row .form-group {
      width: 100% !important;
      max-width: 100% !important;
      min-width: 0 !important;
      box-sizing: border-box !important;
    }

    .form-row .form-input {
      width: 100% !important;
      max-width: 100% !important;
      min-width: 0 !important;
    }

    @media (max-width: 768px) {
      .form-row {
        grid-template-columns: 1fr;
      }
    }

    .booking-card .btn-submit {
      width: 100% !important;
      background: linear-gradient(135deg, hsl(201, 92%, 47%), hsl(225, 68%, 53%)) !important;
      color: #fff !important;
      font-weight: 600 !important;
      padding: 16px 24px !important;
      border: none !important;
      border-radius: 12px !important;
      margin-top: 10px !important;
      cursor: pointer !important;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
      font-size: 1rem !important;
      box-shadow: 
        0 10px 25px rgba(0, 123, 255, 0.3),
        0 0 0 0 rgba(0, 123, 255, 0.4) !important;
      display: block !important;
      visibility: visible !important;
      opacity: 1 !important;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      position: relative;
      overflow: hidden;
    }

    .booking-card .btn-submit::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .booking-card .btn-submit:hover::before {
      left: 100%;
    }

    .booking-card .btn-submit:hover {
      transform: translateY(-3px);
      box-shadow: 
        0 15px 35px rgba(0, 123, 255, 0.4),
        0 0 0 4px rgba(0, 123, 255, 0.1) !important;
    }

    .booking-card .btn-submit:active {
      transform: translateY(-1px);
    }

    .btn-submit:disabled {
      opacity: 0.6;
      cursor: not-allowed;
    }

    .alert {
      padding: 15px;
      border-radius: var(--radius-6);
      margin-bottom: 20px;
      display: none;
    }

    .alert-success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .alert-error {
      background: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .required {
      color: #ef4444;
      font-weight: 700;
      margin-left: 2px;
    }

    /* Modern input icons styling */
    .booking-card .form-input[type="date"],
    .booking-card .form-input[type="time"] {
      position: relative;
    }

    .booking-card .form-input[type="date"]::-webkit-calendar-picker-indicator,
    .booking-card .form-input[type="time"]::-webkit-calendar-picker-indicator {
      cursor: pointer;
      opacity: 0.6;
      transition: opacity 0.3s;
    }

    .booking-card .form-input[type="date"]::-webkit-calendar-picker-indicator:hover,
    .booking-card .form-input[type="time"]::-webkit-calendar-picker-indicator:hover {
      opacity: 1;
    }

    /* Responsive improvements */
    @media (max-width: 768px) {
      .booking-card {
        padding: 35px 25px;
        border-radius: 20px;
      }

      .booking-title {
        font-size: 1.8rem;
      }

      .booking-section {
        padding: 80px 0 40px;
      }
    }

    /* Modal Styles */
    .modal {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) scale(0.9);
      opacity: 0;
      background: #fff;
      border-radius: 12px;
      padding: 2rem;
      width: 90%;
      max-width: 450px;
      box-shadow: 0 8px 40px rgba(0, 0, 0, 0.2);
      z-index: 1000;
      transition: all 0.3s ease;
    }

    .modal.active {
      transform: translate(-50%, -50%) scale(1);
      opacity: 1;
    }

    #overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
      backdrop-filter: blur(6px);
      display: none;
      z-index: 999;
    }

    .modal label {
      font-size: 0.9rem;
      margin-top: 10px;
      font-weight: 500;
      color: #333;
    }

    .modal input,
    .modal textarea {
      width: 100%;
      padding: 10px;
      margin-top: 4px;
      border: 1px solid #ddd;
      border-radius: 6px;
      outline: none;
      font-size: 0.95rem;
    }

    .modal input:focus,
    .modal textarea:focus {
      border-color: hsl(225, 68%, 53%);
    }

    .modal .btn-submit {
      width: 100%;
      background: linear-gradient(135deg, hsl(201, 92%, 47%), hsl(225, 68%, 53%));
      color: #fff;
      font-weight: 600;
      padding: 12px;
      border: none;
      border-radius: 8px;
      margin-top: 15px;
      cursor: pointer;
    }

    .btn-close {
      position: absolute;
      top: 14px;
      right: 20px;
      background: none;
      border: none;
      font-size: 22px;
      cursor: pointer;
      color: #888;
    }
  </style>
</head>

<body id="top">

  <!-- Header -->
  <header class="header">
    <div class="header-top">
      <div class="container">
        <ul class="contact-list">
          <li class="contact-item">
            <ion-icon name="mail-outline"></ion-icon>
            <a href="mailto:info@example.com" class="contact-link">info@example.com</a>
          </li>
          <li class="contact-item">
            <ion-icon name="call-outline"></ion-icon>
            <a href="tel:+923082175829" class="contact-link">+92308 2175829</a>
          </li>
        </ul>
        <ul class="social-list">
          <li><a href="#" class="social-link"><ion-icon name="logo-facebook"></ion-icon></a></li>
          <li><a href="#" class="social-link"><ion-icon name="logo-instagram"></ion-icon></a></li>
          <li><a href="#" class="social-link"><ion-icon name="logo-twitter"></ion-icon></a></li>
          <li><a href="#" class="social-link"><ion-icon name="logo-youtube"></ion-icon></a></li>
        </ul>
      </div>
    </div>

    <div class="header-bottom" data-header>
      <div class="container">
        <a href="index.html" class="logo">Dr Noor ul Wahab</a>
        <nav class="navbar container" data-navbar>
          <ul class="navbar-list">
            <li><a href="index.html" class="navbar-link" data-nav-link>Home</a></li>
            <li><a href="services.html" class="navbar-link" data-nav-link>Services</a></li>
            <li><a href="aboutus.html" class="navbar-link" data-nav-link>About Us</a></li>
            <li><a href="blogs.html" class="navbar-link" data-nav-link>Blog</a></li>
            <li><a href="contactus.html" class="navbar-link" data-nav-link>Contact</a></li>
          </ul>
        </nav>
        <a href="book-appointment.php" class="btn">Book appointment</a>
        <button class="nav-toggle-btn" aria-label="Toggle menu" data-nav-toggler>
          <ion-icon name="menu-sharp" aria-hidden="true" class="menu-icon"></ion-icon>
          <ion-icon name="close-sharp" aria-hidden="true" class="close-icon"></ion-icon>
        </button>
      </div>
    </div>
  </header>

  <!-- Booking Section -->
  <section class="booking-section">
    <div class="booking-container">
      <div class="booking-card">
        <h1 class="booking-title">Book Your Appointment</h1>
        <p class="booking-subtitle">Fill in the form below and we'll get back to you soon</p>

        <div id="alert-container"></div>

        <form id="appointment-form" method="POST" action="backend/save_appointment.php">
          <div class="form-group">
            <label for="name" class="form-label">Full Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" class="form-input" required minlength="2" placeholder="Enter your full name">
          </div>

          <div class="form-group">
            <label for="email" class="form-label">Email Address <span class="required">*</span></label>
            <input type="email" id="email" name="email" class="form-input" required placeholder="your.email@example.com">
          </div>

          <div class="form-group">
            <label for="phone" class="form-label">Phone Number <span class="required">*</span></label>
            <input type="tel" id="phone" name="phone" class="form-input" required minlength="10" placeholder="+92 XXX XXXXXXX">
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="date" class="form-label">Preferred Date <span class="required">*</span></label>
              <input type="date" id="date" name="date" class="form-input" required>
            </div>

            <div class="form-group">
              <label for="time" class="form-label">Preferred Time <span class="required">*</span></label>
              <input type="time" id="time" name="time" class="form-input" required>
            </div>
          </div>

          <div class="form-group">
            <label for="message" class="form-label">Message (Optional)</label>
            <textarea id="message" name="message" class="form-textarea" placeholder="Any additional information or special requests..."></textarea>
          </div>

          <button type="submit" class="btn-submit" id="submit-btn">
            Book Appointment
          </button>
        </form>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-top section">
      <div class="container">
        <div class="footer-brand">
          <a href="#" class="logo">Noor Ul Wahab Clinic</a>
          <p class="footer-text">
            "Prof Noor ul Wahab FDSRCS(Ed.UK) FFDRCSI (Ireland), FCPS (Pak), BDS (Gold Medalist) Oral & Maxillofacial Surgeon Head of Dept., Ziauddin College Of Dentistry, Ziauddin University Karachi, Pakistan Secretary; Faculty of Oral & Maxillofacial Surgery, CPSP President Elect; Pakistan Dental Association (Karachi) Vice President; Pakistan Association Of Oral & Maxillofacial Surgeons Regional affair officer MENA board AOCMF, AO Foundation"
          </p>
          <div class="schedule">
            <div class="schedule-icon">
              <ion-icon name="time-outline"></ion-icon>
            </div>
            <span class="span">
              Monday - Saturday:<br>
              9:00am - 10:00Pm
            </span>
          </div>
        </div>
        <ul class="footer-list">
          <li>
            <p class="footer-list-title">Other Links</p>
          </li>
          <li><a href="index.html" class="footer-link"><ion-icon name="add-outline"></ion-icon><span class="span">Home</span></a></li>
          <li><a href="aboutus.html" class="footer-link"><ion-icon name="add-outline"></ion-icon><span class="span">About Us</span></a></li>
          <li><a href="services.html" class="footer-link"><ion-icon name="add-outline"></ion-icon><span class="span">Services</span></a></li>
          <li><a href="contactus.html" class="footer-link"><ion-icon name="add-outline"></ion-icon><span class="span">Contact</span></a></li>
          <li><a href="blogs.html" class="footer-link"><ion-icon name="add-outline"></ion-icon><span class="span">Latest Blog</span></a></li>
        </ul>
        <ul class="footer-list">
          <li>
            <p class="footer-list-title">Contact Us</p>
          </li>
          <li class="footer-item">
            <div class="item-icon"><ion-icon name="location-outline"></ion-icon></div>
            <address class="item-text">
              Bukhari Ln 5, D.H.A Phase 6 Bukhari Commercial Area Phase 6 Defence Housing Authority, Karachi, 75500
            </address>
          </li>
          <li class="footer-item">
            <div class="item-icon"><ion-icon name="call-outline"></ion-icon></div>
            <a href="tel:+923082175829" class="footer-link">+92308 2175829</a>
          </li>
          <li class="footer-item">
            <div class="item-icon"><ion-icon name="mail-outline"></ion-icon></div>
            <a href="mailto:help@example.com" class="footer-link">help@example.com</a>
          </li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container">
        <p class="copyright">&copy; Credit Moiz Ur Rehman</p>
        <ul class="social-list">
          <li><a href="#" class="social-link"><ion-icon name="logo-facebook"></ion-icon></a></li>
          <li><a href="#" class="social-link"><ion-icon name="logo-instagram"></ion-icon></a></li>
          <li><a href="#" class="social-link"><ion-icon name="logo-twitter"></ion-icon></a></li>
        </ul>
      </div>
    </div>
  </footer>

  <!-- Back to Top -->
  <a href="#top" class="back-top-btn" aria-label="back to top" data-back-top-btn>
    <ion-icon name="caret-up" aria-hidden="true"></ion-icon>
  </a>

  <!-- Scripts -->
  <script src="./assets/js/script.js" defer></script>
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

  <script>
    // Set minimum date to today
    document.addEventListener('DOMContentLoaded', function() {
      const dateInput = document.getElementById('date');
      const today = new Date().toISOString().split('T')[0];
      dateInput.setAttribute('min', today);
    });

    // Handle form submission
    document.getElementById('appointment-form').addEventListener('submit', function(e) {
      e.preventDefault();

      console.log("🔵 Form submission started...");

      const form = this;
      const submitBtn = document.getElementById('submit-btn');
      const alertContainer = document.getElementById('alert-container');
      const formData = new FormData(form);

      // Log form data for debugging
      console.log("📋 Form Data:");
      for (let [key, value] of formData.entries()) {
        console.log(`  ${key}: ${value}`);
      }

      // Disable submit button
      submitBtn.disabled = true;
      submitBtn.textContent = 'Booking...';

      // Clear previous alerts
      alertContainer.innerHTML = '';

      // Submit form via fetch
      const backendUrl = 'backend/save_appointment.php';
      console.log("🌐 Submitting to: " + backendUrl);

      fetch(backendUrl, {
        method: 'POST',
        body: formData
      })
      .then(response => {
        console.log("📥 Response received. Status: " + response.status);
        console.log("📥 Response headers: ", response.headers);
        
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        // Check if response is JSON
        const contentType = response.headers.get("content-type");
        if (!contentType || !contentType.includes("application/json")) {
          return response.text().then(text => {
            console.error("❌ Response is not JSON:", text);
            throw new Error("Server returned non-JSON response: " + text.substring(0, 100));
          });
        }
        
        return response.json();
      })
      .then(data => {
        console.log("✅ Response data:", data);
        
        if (data.success) {
          // Show success message
          alertContainer.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
          console.log("✅ Appointment booked successfully! ID: " + (data.appointment_id || 'N/A'));
          
          // Reset form
          form.reset();
          
          // Redirect after 2 seconds
          setTimeout(() => {
            console.log("🔄 Redirecting to index.html...");
            window.location.href = 'index.html';
          }, 2000);
        } else {
          // Show error message
          const errorMsg = data.message || 'An error occurred. Please try again.';
          console.error("❌ Error from server:", errorMsg);
          if (data.error) {
            console.error("❌ Technical error:", data.error);
          }
          
          // Special handling for mysqli extension error
          let errorHTML = '<div class="alert alert-error">';
          errorHTML += '<strong>' + errorMsg + '</strong>';
          
          if (data.error === 'mysqli extension not found' && data.solution) {
            errorHTML += '<br><br><strong>How to fix:</strong><ol style="margin: 10px 0; padding-left: 20px;">';
            data.solution.forEach(step => {
              errorHTML += '<li style="margin: 5px 0;">' + step + '</li>';
            });
            errorHTML += '</ol>';
            errorHTML += '<p style="margin-top: 10px;"><a href="backend/check_php_extensions.php" target="_blank" style="color: #0066cc;">Click here to verify PHP extensions</a></p>';
          }
          
          errorHTML += '</div>';
          alertContainer.innerHTML = errorHTML;
          submitBtn.disabled = false;
          submitBtn.textContent = 'Book Appointment';
        }
      })
      .catch(error => {
        console.error("❌ Fetch error:", error);
        console.error("❌ Error details:", {
          message: error.message,
          stack: error.stack,
          name: error.name
        });
        
        // Check if error message contains mysqli
        let errorHTML = '<div class="alert alert-error">';
        if (error.message.includes('mysqli')) {
          errorHTML += '<strong>PHP mysqli Extension Error</strong><br>';
          errorHTML += '<p>The mysqli extension is not enabled. Please enable it in php.ini:</p>';
          errorHTML += '<ol style="margin: 10px 0; padding-left: 20px;">';
          errorHTML += '<li style="margin: 5px 0;">Open XAMPP Control Panel</li>';
          errorHTML += '<li style="margin: 5px 0;">Click "Config" next to Apache → Select "PHP (php.ini)"</li>';
          errorHTML += '<li style="margin: 5px 0;">Find: <code>;extension=mysqli</code></li>';
          errorHTML += '<li style="margin: 5px 0;">Remove semicolon: <code>extension=mysqli</code></li>';
          errorHTML += '<li style="margin: 5px 0;">Save and restart Apache</li>';
          errorHTML += '</ol>';
          errorHTML += '<p><a href="backend/check_php_extensions.php" target="_blank" style="color: #0066cc;">Verify PHP extensions</a></p>';
        } else {
          errorHTML += 'An error occurred. Please check the console for details and try again.';
        }
        errorHTML += '</div>';
        alertContainer.innerHTML = errorHTML;
        submitBtn.disabled = false;
        submitBtn.textContent = 'Book Appointment';
      });
    });
  </script>

</body>
</html>

