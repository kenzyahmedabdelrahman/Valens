<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>FAQ | Valens</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="stylesheet.css">

</head>

<body>

<!-- NAVBAR -->

<?php include('navbar.php'); ?>

<!-- FAQ PAGE -->

<div class="faq-wrapper">

    <!-- HERO -->

    <div class="faq-hero-box">

        <div class="faq-overlay"></div>

        <div class="faq-hero-content">

            <p class="faq-mini-title">VALENS SUPPORT</p>

            <h1>How can we help you?</h1>

            <p>
                Find answers to common questions, delivery details,
                returns, orders, and everything related to your Valens experience.
            </p>

            <div class="faq-search-box">

                <input type="text" placeholder="Search for a question">

                <button>
                    Search
                </button>

            </div>

        </div>

    </div>

    <!-- FAQ CONTENT -->

    <div class="faq-content-box">

        <!-- LEFT SIDE -->

        <div class="faq-left">

            <p class="faq-support-text">Support</p>

            <h2>FAQs</h2>

            <p class="faq-left-description">

                Have questions? We've got answers.
                Explore our frequently asked questions to learn more
                about shopping, delivery, returns, and your account.

            </p>

        </div>

        <!-- RIGHT SIDE -->

        <div class="faq-right">

            <div class="accordion" id="faqAccordion">

                <!-- FAQ 1 -->

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq1">

                            What products does Valens offer?

                        </button>

                    </h2>

                    <div id="faq1"
                         class="accordion-collapse collapse show"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            Valens offers elegant furniture,
                            luxury décor pieces, aesthetic room accessories,
                            and curated interior collections.

                        </div>

                    </div>

                </div>

                <!-- FAQ 2 -->

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq2">

                            How can I place an order?

                        </button>

                    </h2>

                    <div id="faq2"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            Browse products, add your favourite items
                            to the cart, and proceed to checkout.

                        </div>

                    </div>

                </div>

                <!-- FAQ 3 -->

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq3">

                            Does Valens provide delivery services?

                        </button>

                    </h2>

                    <div id="faq3"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            Yes, we provide delivery services
                            to ensure products arrive safely.

                        </div>

                    </div>

                </div>

                <!-- FAQ 4 -->

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq4">

                            Can I return or exchange products?

                        </button>

                    </h2>

                    <div id="faq4"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            Yes, returns and exchanges are available
                            within the approved return period.

                        </div>

                    </div>

                </div>

                <!-- FAQ 5 -->

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq5">

                            Do I need an account to shop?

                        </button>

                    </h2>

                    <div id="faq5"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            Creating an account allows you
                            to track orders and save favourites.

                        </div>

                    </div>

                </div>

                <!-- FAQ 6 -->

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq6">

                            How can I contact support?

                        </button>

                    </h2>

                    <div id="faq6"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            You can contact us through
                            the Contact page for assistance.

                        </div>

                    </div>

                </div>

                <!-- FAQ 7 -->

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq7">

                            What makes Valens unique?

                        </button>

                    </h2>

                    <div id="faq7"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAccordion">

                        <div class="accordion-body">

                            Valens combines timeless luxury,
                            minimal elegance, and modern interiors.

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>