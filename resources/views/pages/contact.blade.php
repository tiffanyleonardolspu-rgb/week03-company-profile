@extends('layouts.app')

@section('title', 'Contact')

@section('content')


<!-- CONTACT HERO -->

<section class="contact-hero">

    <div class="contact-hero-content">

        <p class="section-label">
            Get In Touch
        </p>

        <h1>
            LET'S TALK.
        </h1>

        <p class="section-description mt-4">
            Have a project in mind? Tell us what you
            need and we'll be happy to help.
        </p>

    </div>

</section>


<!-- CONTACT -->

<section class="section">

    <div class="container">

        <div class="row g-5">


            <!-- INFORMATION -->

            <div class="col-lg-5">

                <div class="contact-box">

                    <p class="section-label">
                        Contact Information
                    </p>

                    <h2 class="fw-bold mb-4">
                        Vivid Printz
                    </h2>


                    <div class="mb-4">

                        <i class="bi bi-geo-alt fs-4"></i>

                        <p class="mt-2 mb-0 text-secondary">
                            123 Creative Avenue<br>
                            Manila, Philippines
                        </p>

                    </div>


                    <div class="mb-4">

                        <i class="bi bi-envelope fs-4"></i>

                        <p class="mt-2 mb-0">
                            hello@vividprintz.com
                        </p>

                    </div>


                    <div class="mb-4">

                        <i class="bi bi-telephone fs-4"></i>

                        <p class="mt-2 mb-0">
                            +63 912 345 6789
                        </p>

                    </div>


                    <p class="fw-bold mb-3">
                        Follow Us
                    </p>

                    <div class="d-flex gap-3">

                        <a
                            href="#"
                            class="text-dark fs-4"
                        >
                            <i class="bi bi-facebook"></i>
                        </a>

                        <a
                            href="#"
                            class="text-dark fs-4"
                        >
                            <i class="bi bi-instagram"></i>
                        </a>

                        <a
                            href="#"
                            class="text-dark fs-4"
                        >
                            <i class="bi bi-tiktok"></i>
                        </a>

                    </div>

                </div>

            </div>


            <!-- FORM -->

            <div class="col-lg-7">

                <div class="contact-box">

                    <p class="section-label">
                        Send A Message
                    </p>

                    <h2 class="fw-bold mb-4">
                        Tell us about your project.
                    </h2>


                    <form>

                        <div class="row g-3">


                            <div class="col-md-6">

                                <label class="form-label">
                                    Your Name
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    placeholder="Enter your name"
                                >

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                >

                            </div>


                            <div class="col-12">

                                <label class="form-label">
                                    Subject
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    placeholder="What can we help you with?"
                                >

                            </div>


                            <div class="col-12">

                                <label class="form-label">
                                    Message
                                </label>

                                <textarea
                                    class="form-control"
                                    rows="6"
                                    placeholder="Tell us about your project..."
                                ></textarea>

                            </div>


                            <div class="col-12">

                                <button
                                    type="button"
                                    class="btn btn-dark px-4 py-3"
                                >
                                    Send Message
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>

                            </div>


                        </div>

                    </form>

                </div>

            </div>


        </div>

    </div>

</section>


@endsection