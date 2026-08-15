@extends('layouts.app')

@section('title', 'Services')

@section('content')


<!-- SERVICES HERO -->

<section class="services-hero">

    <div class="services-hero-content">

        <p class="section-label">
            What We Offer
        </p>

        <h1>
            OUR SERVICES
        </h1>

        <p class="section-description mt-4">
            Professional printing solutions designed
            to help your ideas stand out.
        </p>

    </div>

</section>


<!-- SERVICES -->

<section class="section">

    <div class="container">

        <div class="row g-4">


            <!-- 01 BUSINESS CARD -->

            <div class="col-md-6 col-lg-4">

                <div class="service-card">

                    <img
                        src="{{ asset('images/business-card.png') }}"
                        alt="Business Card Printing"
                        class="service-image"
                    >

                    <div class="service-card-content">

                        <div class="service-number">
                            01
                        </div>

                        <h3>
                            Business Card Printing
                        </h3>

                        <p>
                            Professional business cards designed
                            to help you make a strong first impression.
                        </p>

                    </div>

                </div>

            </div>


            <!-- 02 FLYER & BROCHURE -->

            <div class="col-md-6 col-lg-4">

                <div class="service-card">

                    <img
                        src="{{ asset('images/flyer-brochure.png') }}"
                        alt="Flyer and Brochure Printing"
                        class="service-image"
                    >

                    <div class="service-card-content">

                        <div class="service-number">
                            02
                        </div>

                        <h3>
                            Flyer & Brochure Printing
                        </h3>

                        <p>
                            Attractive flyers and brochures for
                            promotions, businesses, and events.
                        </p>

                    </div>

                </div>

            </div>


            <!-- 03 POSTER & BANNER -->

            <div class="col-md-6 col-lg-4">

                <div class="service-card">

                    <img
                        src="{{ asset('images/poster-banner.png') }}"
                        alt="Poster and Banner Printing"
                        class="service-image"
                    >

                    <div class="service-card-content">

                        <div class="service-number">
                            03
                        </div>

                        <h3>
                            Poster & Banner Printing
                        </h3>

                        <p>
                            High-quality posters and banners for
                            advertisements, campaigns, and events.
                        </p>

                    </div>

                </div>

            </div>


            <!-- 04 T-SHIRT -->

            <div class="col-md-6 col-lg-4">

                <div class="service-card">

                    <img
                        src="{{ asset('images/tshirt-printing.png') }}"
                        alt="T-Shirt Printing"
                        class="service-image"
                    >

                    <div class="service-card-content">

                        <div class="service-number">
                            04
                        </div>

                        <h3>
                            T-Shirt Printing
                        </h3>

                        <p>
                            Custom printed shirts for teams,
                            events, organizations, and personal projects.
                        </p>

                    </div>

                </div>

            </div>


            <!-- 05 STICKER -->

            <div class="col-md-6 col-lg-4">

                <div class="service-card">

                    <img
                        src="{{ asset('images/sticker-printing.png') }}"
                        alt="Sticker Printing"
                        class="service-image"
                    >

                    <div class="service-card-content">

                        <div class="service-number">
                            05
                        </div>

                        <h3>
                            Sticker Printing
                        </h3>

                        <p>
                            Custom stickers for brands, products,
                            packaging, and personal use.
                        </p>

                    </div>

                </div>

            </div>


            <!-- 06 INVITATION -->

            <div class="col-md-6 col-lg-4">

                <div class="service-card">

                    <img
                        src="{{ asset('images/invitation-printing.png') }}"
                        alt="Invitation Printing"
                        class="service-image"
                    >

                    <div class="service-card-content">

                        <div class="service-number">
                            06
                        </div>

                        <h3>
                            Invitation Printing
                        </h3>

                        <p>
                            Beautiful invitations for weddings,
                            birthdays, parties, and special occasions.
                        </p>

                    </div>

                </div>

            </div>


        </div>

    </div>

</section>





@endsection