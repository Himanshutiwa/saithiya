<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $phone   = htmlspecialchars($_POST['phone']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'himanshutiwari77290@gmail.com'; // OWNER EMAIL
        $mail->Password   = 'mwhfdycyrigaapvv';      // EMAIL PASSWORD
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Email Settings
        $mail->setFrom('himanshutiwari77290@gmail.com', 'Contact');
        $mail->addAddress('ht225434@gmail.com');   // OWNER MAIL
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = $subject ?: 'New Contact Query';
        $mail->Body    = "
            <h3>New Contact Message</h3>
            <p><b>Name:</b> $name</p>
            <p><b>Email:</b> $email</p>
            <p><b>Phone:</b> $phone</p>
            <p><b>Message:</b><br>$message</p>
        ";

        $mail->send();
        echo "Message sent successfully!";
    } catch (Exception $e) {
        echo "Message could not be sent.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sainthiya Electric | Company Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="CSS/style.css">
</head>
<?php if (isset($success) && $success == true): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var successModal = new bootstrap.Modal(
                document.getElementById('successModal')
            );
            successModal.show();
        });
    </script>
<?php endif; ?>

<body>


    <!-- Top Bar -->
    <div class="top-bar py-2">
        <div class="container d-flex justify-content-between">
            <span><i class="fa fa-phone"></i> +91 98765 43210</span>
            <span><i class="fa fa-envelope"></i> info@sainthiyaelectric.com</span>
        </div>
    </div>
    <!-- Sticky Navbar -->
    <nav class="navbar navbar-expand-lg custom-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                Sainthiya Electricals India Pvt. Ltd
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="service.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="page-header text-center">
        <div class="container">
            <h1 class="fw-bold">Sainthiya Electricals India Pvt. Ltd</h1>
            <p class="mb-0">Registered Electrical Services Company</p>
        </div>
    </section>

    <section class="contact-section py-5" id="contact">
        <div class="container">

            <!-- Section Heading -->
            <div class="text-center mb-5">
                <h3 class="section-title">Get in Touch</h3>
                <p class="text-muted">We’re here to assist you with your electrical needs</p>
            </div>

            <div class="row g-4 align-items-stretch">

                <!-- Contact Info -->
                <div class="col-lg-5">
                    <div class="contact-info-box h-100">
                        <h5 class="mb-4">Contact Information</h5>

                        <div class="contact-item">
                            <span class="icon">
                                <i class="fa fa-map-marker"></i>
                            </span>
                            <div>
                                <strong>Address</strong>
                                <p>SAINTHIYA ELECTRICALS INDIA PVT LTD's Shop No-422, Nimai Palace, 4th Floor, Gurgaon
                                    Kty., Gurgaon, Haryana, India, 122001.</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <span class="icon">
                                <i class="fa fa-phone"></i>
                            </span>
                            <div>
                                <strong>Phone</strong>
                                <p>+91 98765 43210</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <span class="icon">
                                <i class="fa fa-envelope"></i>
                            </span>
                            <div>
                                <strong>Email</strong>
                                <p>satiya8285@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-form-box">
                        <h5 class="mb-4">Send Us a Message</h5>
                        <?php if (isset($success)) { ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>&check; </strong> <?php echo $success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php } ?>

                        <form method="POST" action="">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                                </div>

                                <div class="col-md-6">
                                    <input type="email" class="form-control" name="email" placeholder="Email Address" required>
                                </div>

                                <div class="col-md-6">
                                    <input type="tel" class="form-control" name="phone" placeholder="Phone Number" required>
                                </div>

                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="subject" placeholder="Subject" required>
                                </div>

                                <div class="col-12">
                                    <textarea class="form-control" name="message" rows="4" placeholder="Your Message" required></textarea>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary w-100 py-2">
                                        Send Message
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- footer -->
    <footer class="footer-section">
        <div class="container">
            <div class="row gy-4">

                <!-- Company Info -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-title">Sainthiya Electricals India Pvt. Ltd</h5>
                    <p class="footer-text">
                        Sainthiya Electricals India Private Limited is a registered
                        electrical services company delivering safe and reliable
                        solutions for residential, commercial and industrial needs.
                    </p>
                    <ul class="list-unstyled mb-4">
                        <li> <strong>&check;CIN:</strong> U43210HR2026PTC140155</li>
                        <li><strong>&check;Incorporation:</strong> 5 January 2026</li>
                        <li> <strong>&check;Nature:</strong> Electrical Services</li>
                    </ul>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="service.php">Services</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Services</h5>
                    <ul class="footer-links">
                        <li><a href="service.php">Electrical Installation</a></li>
                        <li><a href="service.php">Maintenance Services</a></li>
                        <li><a href="service.php">Industrial Support</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Contact</h5>
                    <p class="footer-text">
                        <i class="fa fa-map-marker"></i> SAINTHIYA ELECTRICALS INDIA PVT LTD's Shop No-422, Nimai Palace, 4th Floor, Gurgaon
                        Kty, Gurgaon , Haryana, India, 122001.
                    </p>
                    <p class="footer-text">
                        <i class="fa fa-phone"></i> +91 98765 43210
                    </p>
                    <p class="footer-text">
                        <i class="fa fa-envelope"></i> satiya8285@gmail.com
                    </p>
                </div>

            </div>
        </div>

        <!-- Copyright -->
        <div class="footer-bottom text-center">
            © 2026 Sainthiya Electric. All Rights Reserved.
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="JS/script.js"></script>
</body>

</html>