<?php
session_start();
include_once "connection.php";

if (isset($_SESSION["user_id"]) && !empty($_SESSION["user_id"])) {

    $user_type = $_SESSION['user_type'] ?? "";

    // Include the header file based on user type
    switch ($user_type) {
        case "student":
            include "./student/dashboard.php";
            break;
        case "admin":
            include "./admin/dashboard.php";
            break;
        case "teacher":
            include "./dashboard.php";
            break;
        default:
            header("location:" . $_SESSION['base_url'] . "student/index.php");
            exit;
    }

    ?>

    <title>FAQ - CODERUSH</title>
    <style>
        <style>body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f9;
            color: #333;
        }

        .faq-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
        }

        .logo-heading {
            font-family: 'Arial Black', Gadget, sans-serif;
            font-size: 2.8em;
            font-weight: 900;
            color: #1a73e8;
            /* A vibrant blue for the brand */
            text-align: center;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .accordion-item {
            border: none;
            margin-bottom: 15px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease-in-out;
        }

        .accordion-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .accordion-button {
            background-color: #e8f0fe;
            /* Light blue for button */
            color: #1a73e8;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
            padding: 18px 25px;
            border-radius: 10px;
            text-align: left;
            transition: all 0.3s ease;
        }

        .accordion-button:not(.collapsed) {
            background-color: #1a73e8;
            color: #ffffff;
            box-shadow: none;
        }

        .accordion-button::after {
            color: #1a73e8;
            filter: brightness(0.8);
            transition: transform 0.3s ease;
        }

        .accordion-button:not(.collapsed)::after {
            color: #ffffff;
            transform: rotate(-180deg);
            filter: none;
        }

        .accordion-body {
            background-color: #fbfbfb;
            color: #495057;
            padding: 25px;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .faq-container {
                margin: 20px;
                padding: 15px;
            }

            .logo-heading {
                font-size: 2em;
            }
        }
    </style>
    </style>
    <!-- partial -->
    <div class="main-panel">
        <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="faq-container">
                <h1 class="logo-heading">CODERUSH FAQ ✨</h1>
                <p class="text-center text-muted mb-5">Your one-stop guide to all things CODERUSH.</p>

                <div class="accordion" id="faqAccordion">

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                What is CODERUSH?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                CODERUSH is an exclusive technical MCQ test platform for students of the CA Department at
                                FIEM. It's designed to help you prepare for technical interviews and brush up on your
                                programming knowledge.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                How do I get an account?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Your account is created and managed by the department administration. Please contact your
                                HOD or designated faculty member to get your login credentials.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Are the tests timed?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, each test is timed. The timer is displayed prominently on the test page. Make sure you
                                complete the test within the allocated time to submit your answers.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Can I review my answers after a test?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Currently, for security and test integrity purposes, we do not allow users to review their
                                answers immediately after the test. However, the results are shared with the department for
                                analysis.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                What topics do the MCQs cover?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                The tests cover a wide range of topics essential for computer applications, including data
                                structures, algorithms, various programming languages (like C, C++, Java, Python), database
                                management, and operating systems.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <?php
        switch ($user_type) {
            case "student":
                include "./student/footer.php";
                break;
            case "admin":
                include "./admin/footer.php";
                break;
            case "teacher":
                include "./footer.php";
                break;
            default:
                header("location:" . $_SESSION['base_url'] . "student/index.php");
                exit;
        }
        ?>
    </div>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php
    // Include the footer file based on user type
} else {
    // If the user is not logged in, redirect them
    header("location:" . $_SESSION['base_url'] . "student/index.php");
    exit;
}
?>