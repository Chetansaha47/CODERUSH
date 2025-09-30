<?php

    if(isset($_SESSION["examid"]) && !empty($_SESSION["examid"]))
    {
		header("location: question_each.php?Qno=".base64_encode(0));
    }
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
    .social-icon {
        display: inline-block;
        width: 55px;
        height: 55px;
        line-height: 55px;
        /* margin: 0 6px; */
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        /* lighter background for contrast */
        color: #ffffff;
        /* icon color white for gray bg */
        text-align: center;
        font-size: 18px;
        transition: all .2s ease;
        border: 1px solid rgba(255, 255, 255, 0.3);
        text-decoration: none;
    }

    .social-icon:hover {
        transform: translateY(-3px);
        background: rgba(255, 255, 255, 0.4);
        color: #000000;
        /* optional: invert icon on hover */
    }

    .social-icon i {
        vertical-align: middle;
    }

    @media (max-width:480px) {
        .social-icon {
            width: 40px;
            height: 40px;
            line-height: 40px;
            margin: 0 4px;
            font-size: 16px;
        }
    }
</style>

<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <div class="row text-center d-flex flex-column align-items-center justify-content-center">
                    <div class="col-md-6 text-center d-flex flex-column align-items-center justify-content-center">
                        <img src="<?= $_SESSION['base_url']; ?>assets/images/ca-main.png" class="rounded-circle"
                            alt="CA-FIEM" title="Computer Application Department | FIEM"
                            style="width:40px; height:40px;">
                    </div>
                    <div class="col-md-6 text-center d-flex flex-column align-items-center justify-content-center">
                        <p class="mb-1" style="color: dark;">
                            Copyright © CA-FIEM
                        </p>
                        <p class="mb-1" style="color: dark;">
                            Designed & Developed by ACCOLADES Tech-Team
                        </p>
                        <p class="mb-0" style="color: dark;">
                            Maintained by CA Department, FIEM
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 text-center">
                <div style="text-align:center;">
                    <a class="social-icon" href="#" target="_blank" aria-label="Facebook">
                        <img src="<?= $_SESSION['base_url']; ?>assets/facebook.png" alt="Facebook"
                            style="width:24px; height:24px; margin-top:14px;" title="Follow us on Facebook">
                    </a>
                    <a class="social-icon" href="#" target="_blank" aria-label="WhatsApp">
                        <img src="<?= $_SESSION['base_url']; ?>assets/whatsapp.png" alt="WhatsApp"
                            style="width:24px; height:24px; margin-top:14px;" title="Chat on WhatsApp">
                    </a>
                    <a class="social-icon" href="tel:+91-9433555690" aria-label="Phone">
                        <img src="<?= $_SESSION['base_url']; ?>assets/phone.png" alt="Phone"
                            style="width:24px; height:24px; margin-top:14px;" title="Call Us">
                    </a>
                    <a class="social-icon" href="mailto:smarak.haldar.official@gmail.com" aria-label="Email">
                        <img src="<?= $_SESSION['base_url']; ?>assets/mail.png" alt="Email"
                            style="width:24px; height:24px; margin-top:14px;" title="Email Us">
                    </a>
                    <a class="social-icon" href="#" target="_blank" aria-label="Instagram">
                        <img src="<?= $_SESSION['base_url']; ?>assets/instagram.png" alt="Instagram"
                            style="width:24px; height:24px; margin-top:14px;" title="Follow us on Instagram">
                    </a>
                    <a class="social-icon" href="#" target="_blank" aria-label="LinkedIn">
                        <img src="<?= $_SESSION['base_url']; ?>assets/linkedin.png" alt="LinkedIn"
                            style="width:24px; height:24px; margin-top:14px;" title="Connect on LinkedIn">
                    </a>
                    <p style="color:dark; margin-top:12px; font-size:13px;">&copy; <?php echo date('Y'); ?> CODERUSH
                        - ACCOLADES | CA - FIEM</p>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="<?= $_SESSION['base_url']; ?>assets/vendors/js/vendor.bundle.base.js"></script>
<script src="<?= $_SESSION['base_url']; ?>assets/vendors/js/vendor.bundle.addons.js"></script>
<script src="<?= $_SESSION['base_url']; ?>assets/js/shared/off-canvas.js"></script>
<script src="<?= $_SESSION['base_url']; ?>assets/js/shared/misc.js"></script>
<script src="<?= $_SESSION['base_url']; ?>assets/js/demo_1/dashboard.js"></script>
<script src="<?= $_SESSION['base_url']; ?>assets/js/shared/jquery.cookie.js" type="text/javascript"></script>