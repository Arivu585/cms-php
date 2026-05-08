<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>CMS</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

  <!-- ======= Header ======= -->
  
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container d-flex justify-content-between">

      <div class="logo">
        <!-- Uncomment below if you prefer to use an image logo -->
        <a href=""><img src="assets/img/logo.png" alt="" class="img-fluid"></a>
		    <h1><a href="">CMS</a></h1>
      </div>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
          <li><a class="nav-link scrollto" href="#about">About</a></li>
          <li><a class="nav-link scrollto" href="#features">Features</a></li>
          <!--<li><a class="nav-link scrollto" href="#services">Services</a></li>-->
          <!--<li><a class="nav-link scrollto" href="#team">Team</a></li>-->
          <li><a class="nav-link scrollto" href="#faq">F.A.Q</a></li>
		      <li class="dropdown"><a href="#"><span>Login</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="admin/index.php">ADMIN</a></li>
              <li><a href="staff/index.php">FACULTY</a></li>
              <li><a href="student/index.php">STUDENT</a></li>
            </ul>
          </li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->
    </div>
	  <div class='progressBar'></div>
  </header><!-- End Header -->
	
  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex flex-column justify-content-center align-items-center">
    <div class="container text-center text-md-left" data-aos="fade-up">
      <h1>Welcome to College Management System.</h1>
      <h2>The Interface should be intuitive and user-friendly for users.</h2>
      <a href="#about" class="btn-get-started scrollto">Get Started</a>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container">

        <div class="row">
          <div class="col-xl-6 col-lg-7" data-aos="fade-right">
            <img src="assets/img/about-img.jpg" class="img-fluid" alt="">
          </div>
          <div class="col-xl-6 col-lg-5 pt-5 pt-lg-0">
            <h3 data-aos="fade-up">Improved Efficiency</h3>
            <p data-aos="fade-up">Colleges and universities can implement this system to manage large numbers of students and staff, ensuring efficient operation.</p>
            <div class="icon-box" data-aos="fade-up">
              <i class="bx bx-receipt"></i>
              <h4>Automation of Attendance</h4>
              <p>The system streamlines the process of marking and tracking attendance, reducing manual effort and minimizing errors.</p>
            </div>

            <div class="icon-box" data-aos="fade-up" data-aos-delay="100">
              <i class="bx bx-cube-alt"></i>
              <h4>Academic Assessment</h4>
              <p>Automates the creation, distribution, saving significant time for staff.</p>
            </div>

            <div class="icon-box" data-aos="fade-up" data-aos-delay="200">
              <i class="bx bx-cube-alt"></i>
              <h4>Easy Access to Materials</h4>
              <p>Students can access study materials at any time, facilitating better study habits and preparation.</p>
            </div>

          </div>
        </div>

      </div>
    </section><!-- End About Section -->

    <!-- ======= Features Section ======= -->
    <section id="features" class="features">
    <div class="container">
		
		<div class="section-title" data-aos="fade-up">
          <h2>Features</h2>
        </div>
		
        <div class="row">
			<div class="col-lg-4 mb-5 col-md-4" data-aos="fade-right">
				<ul class="nav nav-tabs flex-column">
				  <li class="nav-item">
					<a class="nav-link active show" data-bs-toggle="tab" href="#tab-1">
					  <h4>Administrative Control</h4>
					  <p>Admins can add and manage staff accounts, ensuring that only authorized personnel have access to certain functionalities.</p>
					</a>
				  </li>
				  <li class="nav-item mt-2">
					<a class="nav-link" data-bs-toggle="tab" href="#tab-2">
					  <h4>Staff Control</h4>
					  <p>Staff are divided into several role. Assistant Professor can mark daily attendance, view summaries to their department classes. Assistant Professor can create multi-choice tests, post them to specific classes. Assistant Professor can assign Assignment, post them to specific classes. Assistant Professor can upload various study materials like lecture notes, reading materials to specific classes.</p>
					</a>
				  </li>
				  <li class="nav-item mt-2">
					<a class="nav-link" data-bs-toggle="tab" href="#tab-3">
					  <h4>Student Control</h4>
					  <p>Students can take tests, promoting timely engagement with course material. Students can download and access these materials anytime, aiding their studies and homework. Students receive immediate feedback on tests, aiding in quicker learning and understanding.</p>
					</a>
				  </li>
				</ul>
			</div>
			<div class="col-lg-8 col-md-8" data-aos="fade-left">
				<div class="tab-content d-flex justify-content-center align-items-center">
				  <div class="tab-pane active show" id="tab-1">
					<figure>
					  <img src="assets/img/features-1.png" alt="" class="img-fluid">
					</figure>
				  </div>
				  <div class="tab-pane" id="tab-2">
					<figure>
					  <img src="assets/img/features-2.png" alt="" class="img-fluid">
					</figure>
				  </div>
				  <div class="tab-pane" id="tab-3">
					<figure>
					  <img src="assets/img/features-3.png" alt="" class="img-fluid">
					</figure>
				  </div>
				</div>
			</div>
        </div>
	</div>
    </section><!-- End Features Section -->

    <!-- ======= Team Section ======= -->
    <!--<section id="team" class="team">
      <div class="container">

        <div class="section-title" data-aos="fade-up">
          <h2>Team</h2>
          <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
        </div>

        <div class="row">

          <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up">
            <div class="member">
              <img src="assets/img/team/team-1.jpg" class="img-fluid" alt="">
              <div class="member-info">
                <div class="member-info-content">
                  <h4>Walter White</h4>
                  <span>Chief Executive Officer</span>
                </div>
                <div class="social">
                  <a href=""><i class="bi bi-twitter"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="member">
              <img src="assets/img/team/team-2.jpg" class="img-fluid" alt="">
              <div class="member-info">
                <div class="member-info-content">
                  <h4>Sarah Jhonson</h4>
                  <span>Product Manager</span>
                </div>
                <div class="social">
                  <a href=""><i class="bi bi-twitter"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="member">
              <img src="assets/img/team/team-3.jpg" class="img-fluid" alt="">
              <div class="member-info">
                <div class="member-info-content">
                  <h4>William Anderson</h4>
                  <span>CTO</span>
                </div>
                <div class="social">
                  <a href=""><i class="bi bi-twitter"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="member">
              <img src="assets/img/team/team-4.jpg" class="img-fluid" alt="">
              <div class="member-info">
                <div class="member-info-content">
                  <h4>Amanda Jepson</h4>
                  <span>Accountant</span>
                </div>
                <div class="social">
                  <a href=""><i class="bi bi-twitter"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div>

        </div>

      </div>
    </section>--><!-- End Team Section -->

    <!-- ======= F.A.Q Section ======= -->
    <section id="faq" class="faq section-bg">
      <div class="container">

        <div class="section-title" data-aos="fade-up">
          <h2>F.A.Q</h2>
          <p>These FAQs can help users understand the functionalities and benefits on it, as well as provide solutions to common issues they might encounter. Future enhancements may include additional features such as integration with other educational tools, enhanced analytics and reporting, mobile app development, and improved user interface and experience based on user feedback.</p>
        </div>

        <div class="faq-list">
          <ul>
            <li data-aos="fade-up">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" class="collapse" data-bs-target="#faq-list-1">What is the purpose of this system? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-1" class="collapse show" data-bs-parent=".faq-list">
                <p>The system is designed to streamline the management of student attendance, conduct multi-choice tests, and manage study materials. It helps staff efficiently track attendance, create and score tests, and distribute study resources, while allowing students to access these features conveniently.</p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="100">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-2" class="collapsed">Who can use this system? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-2" class="collapse" data-bs-parent=".faq-list">
                <p>The system has three main user roles:</p>
				<div style='text-indent:20px;'><span><i class="bx bx-cube-alt"></i> Admin: Manages staff accounts and oversees system operations.</span></div>
				<div style='text-indent:20px;'><span><i class="bx bx-cube-alt"></i> Staff: Manages student attendance, creates and posts multi-choice tests, and uploads study materials.</span></div>
				<div style='text-indent:20px;'><span><i class="bx bx-cube-alt"></i> Students: Can attend and score tests, download study materials.</span></div>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="200">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-3" class="collapsed">How do staff mark attendance? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-3" class="collapse" data-bs-parent=".faq-list">
                <p>Staff can log in to the system, navigate to the attendance section, and mark attendance for each student in their class. They can also view and edit attendance records as needed.</p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="300">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-4" class="collapsed">How are multi-choice tests created and assigned? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-4" class="collapse" data-bs-parent=".faq-list">
                <p>Staff can create multi-choice tests by specifying the questions, options, correct answers. They can then assign these tests to specific students or classes. Students will be notified of the test.</p>
              </div>
            </li>

            <li data-aos="fade-up" data-aos-delay="400">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-5" class="collapsed">How are tests scored? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-5" class="collapse" data-bs-parent=".faq-list">
                <p>Tests are automatically scored by the system upon completion. Students receive immediate feedback on their performance, including their score.</p>
              </div>
            </li>
			
			<li data-aos="fade-up" data-aos-delay="500">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-6" class="collapsed">What types of study materials can be uploaded? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-6" class="collapse" data-bs-parent=".faq-list">
                <p>Staff can upload various types of study materials, including documents (PDF, Word, JPG, JPEG). These materials can be categorized by subject or topic for easy access.</p>
              </div>
            </li>

			<li data-aos="fade-up" data-aos-delay="600">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-7" class="collapsed">How can students access study materials? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-7" class="collapse" data-bs-parent=".faq-list">
                <p>Students can log in to their accounts and navigate to the study materials section. They can view and download materials uploaded by their instructors, organized by subject or topic.</p>
              </div>
            </li>

			<li data-aos="fade-up" data-aos-delay="700">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-8" class="collapsed">How is user data secured in the system? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-8" class="collapse" data-bs-parent=".faq-list">
                <p>The system employs several security measures to protect user data, including encryption, secure authentication, and role-based access control. Only authorized users can access specific functionalities and data.</p>
              </div>
            </li>

			<li data-aos="fade-up" data-aos-delay="800">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-9" class="collapsed">How can staff and students get help if they encounter issues with the system? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-9" class="collapse" data-bs-parent=".faq-list">
                <p>The system includes a help section with FAQs, user guides, and contact information for technical support. Users can reach out to the support team for assistance with any issues they encounter.</p>
              </div>
            </li>
			
			<li data-aos="fade-up" data-aos-delay="900">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-10" class="collapsed">Can the system generate reports? <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-10" class="collapse" data-bs-parent=".faq-list">
                <p>Yes, the system can generate various reports, such as attendance reports, test performance reports. These reports help staff and admins monitor and analyze student progress and system usage.</p>
              </div>
            </li>
			
          </ul>
        </div>

      </div>
    </section><!-- End F.A.Q Section -->

  </main><!-- End #main -->
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>