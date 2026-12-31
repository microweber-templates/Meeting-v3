<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/meeting.css') }}?v=2">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Meeting">

    <header class="site-header">
        <div class="edit" field="meeting-header" rel="global">
            <div class="navigation-holder">
                <div class="container-fluid px-md-5">
                    <div class="row align-items-center">
                        <a href="{{ site_url() }}" class="col-auto col-xl-4 w-auto align-self-center px-0 meeting-wordmark" style="font-family:Jost,sans-serif;font-weight:700;font-size:26px;color:#22272e;text-decoration:none;letter-spacing:-.01em">Summit<span style="color:#f4a261">.</span></a>
                        <div class="col d-flex align-items-center justify-content-end">
                            <module type="menu" name="header_menu" template="navbar"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main id="top">
        <div class="edit main-content" data-layout-container rel="content" field="content">

            <section class="section mw-meeting-hero p-0" style="background-image:url('{{ template_asset('img/hero.jpg') }}')">
                <div class="hero-overlay"></div>
                <div class="container hero-copy">
                    <div class="row text-center">
                        <div class="col-12 col-lg-10 mx-auto">
                            <h1 class="header-section-title">Where great ideas meet</h1>
                            <p class="header-section-p">Join industry leaders for summits, conferences and hands-on workshops designed to inspire, connect and move your business forward.</p>
                            <a class="btn btn-primary btn-lg px-5" href="#">Get tickets</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section features-skin-2">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-12 col-lg-8 mx-auto">
                            <h4 class="section-title">Everything Your Event Needs</h4>
                        </div>
                    </div>
                    <div class="row text-center mt-5">
                        <div class="mx-auto col-6 col-sm-4 mb-5 text-center">
                            <i class="features-skin-2-icons mb-2 mw-micon-Add-User"></i>
                            <div class="text-center mt-4">
                                <p>Easy registration and flexible ticket tiers get your whole team in the room, with badges and agendas ready on arrival.</p>
                            </div>
                            <a class="btn btn-outline-primary btn-md mt-3" href="#">Learn More</a>
                        </div>
                        <div class="mx-auto col-6 col-sm-4 mb-5 text-center">
                            <i class="features-skin-2-icons mb-2 mw-micon-Add-UserStar"></i>
                            <div class="text-center mt-4">
                                <p>Keynotes and expert-led workshops from speakers who share practical lessons you can apply the very next day.</p>
                            </div>
                            <a class="btn btn-outline-primary btn-md mt-3" href="#">Learn More</a>
                        </div>
                        <div class="mx-auto col-6 col-sm-4 mb-5 text-center">
                            <i class="features-skin-2-icons mb-2 mw-micon-Administrator"></i>
                            <div class="text-center mt-4">
                                <p>Modern meeting rooms and breakout spaces with full AV support, catering and a dedicated team to run every session smoothly.</p>
                            </div>
                            <a class="btn btn-outline-primary btn-md mt-3" href="#">Learn More</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-12 col-lg-10 mx-auto">
                            <h1 class="section-title">Relive the last summit <br> in under two minutes</h1>
                            <p class="section-lead">
                                Packed halls, sharp ideas. <br> See the keynotes, the workshops and the connections that made it unforgettable. <br>
                                Then save your seat for the next one.
                            </p>
                            <module type="video" template="default"/>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <module type="pictures"/>
                </div>
            </section>

            <section class="section">
                <div class="container text-center">
                    <div class="row">
                        <div class="col-12 col-lg-8 mx-auto">
                            <div class="mb-4 icon-size-64px">
                                <i class="mw-micon-Anchor icon-size-64px"></i>
                            </div>
                            <h3 class="section-title">Every Event Better Than the Last</h3>
                            <p class="section-lead mb-3">We act on attendee feedback to sharpen each agenda and
                                <br>
                                deliver an even stronger program every season.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <module type="posts" template="skin-1" slides-md="2" slides-lg="3"/>
                </div>
            </section>

            <section class="section">
                <div class="container">
                    <div class="row text-center">
                        <div class="col-12 col-lg-8 mx-auto">
                            <h5 class="section-title">What Attendees Say</h5>
                            <p class="section-lead">Thousands of professionals have joined our conferences and workshops. Here is what they say about the speakers, the venues and the connections they made on site.</p>
                        </div>
                    </div>
                    <module type="testimonials" template="skin-10"/>
                </div>
            </section>

        </div>
    </main>

    <footer class="footer-background" id="mw-footer-background">
        <div class="container-fluid">
            <div class="row text-md-start text-center">
                <div class="col-lg-5 col">
                    <div class="edit" field="meeting-footer-about" rel="global">
                        <p class="fw-bold">Summit</p>
                        <small>The two-day gathering for people building what comes next &mdash; talks, workshops and the hallway chats that spark everything.</small>
                    </div>
                    <module type="menu" name="footer_menu" template="simple" class="footer-19-menu d-flex justify-content-lg-start justify-content-center ps-0 mt-3"/>
                </div>
                <div class="col-lg-4">
                    <div class="edit" field="meeting-footer-phone" rel="global">
                        <small>Phone</small>
                        <p class="mt-2">123-456-7890</p>
                    </div>
                    <div class="edit" field="meeting-footer-email" rel="global">
                        <small>Email</small>
                        <p class="mt-2"><a href="#">mail@yourcompany.com</a></p>
                    </div>
                    <div class="edit" field="meeting-footer-social" rel="global">
                        <p>Social</p>
                        <module type="social_links" template="skin-4"/>
                    </div>
                </div>
                <div class="col-lg-3 edit" field="meeting-footer-address" rel="global">
                    <small>California</small>
                    <p class="mt-2">21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                    <small>New York</small>
                    <p class="mt-2">74 Howell Islands Suite 834 Rochester, NY</p>
                </div>
            </div>
            <div class="row py-2 mt-4">
                <div class="col-12 d-md-flex text-center">
                    <div class="col-sm-6 text-md-start text-center edit" field="meeting-footer-reserved" rel="global">
                        <small>© All Rights Reserved.</small>
                    </div>
                    <div class="col-sm-6 mb-0 text-md-end text-center">
                        <small>{!! powered_by_link() !!}</small>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <button id="to-top" class="btn btn-primary btn-square" style="display:none;"><i class="mdi mdi-arrow-up mdi-18px lh-1 m-0"></i></button>

    <script>
        (function () {
            var toTop = document.getElementById('to-top');
            if (toTop) {
                window.addEventListener('scroll', function () {
                    toTop.style.display = window.scrollY > 400 ? 'block' : 'none';
                });
                toTop.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }
        })();
    </script>

</body>
</html>
