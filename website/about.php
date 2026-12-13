<?php include '../website/includes/header.php'; ?>

<div class="container flex-grow-1 mt-4">

    <!-- TOP SECTION -->
    <div class="row">

        <!-- LEFT COLUMN: TEXT -->
        <div class="col-md-6">

            <h2>About Protea Archive</h2>

            <p class="mt-3">
                Protea Archive is a curated peer-to-peer marketplace designed to make fashion more sustainable,
                accessible, and community-driven. We connect buyers and sellers in a trusted digital space where
                pre-loved clothing gets a second life instead of being wasted.
            </p>

            <p>
                Our platform is built on the idea that fashion should be affordable, expressive, and responsible.
                Every item listed contributes to a circular economy where style meets sustainability.
            </p>

            <h5 class="mt-4">Our Mission</h5>

            <p>
                To empower individuals—especially small sellers and young entrepreneurs—to build income through
                reselling while promoting conscious consumption and reducing textile waste.
            </p>

            <h5>Our Vision</h5>

            <p>
                A future where second-hand fashion is the first choice, not the last resort—where every wardrobe
                tells a story of reuse, creativity, and value.
            </p>

        </div>

        <!-- RIGHT COLUMN: NEWSLETTER -->
        <div class="col-md-6">

            <div class="card p-4 shadow-sm">

                <h4>Join Our Newsletter</h4>

                <p class="text-muted">
                    Get updates, discount vouchers, and new drop alerts.
                </p>

                <form method="POST">

                    <div class="mb-3">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        Subscribe
                    </button>

                </form>

                <hr>

                <p style="font-size: 13px;" class="text-muted">
                    By subscribing, you agree to receive marketing emails and updates from Protea Archive.
                </p>

            </div>

        </div>

    </div>

    <!-- HERO SECTION BELOW -->
    <div class="mt-5">

        <img src="/protea_archive/assets/images/shoes 3.jpg"
             class="img-fluid"
             style="border-radius: 30px; height: 400px; object-fit: cover; width: 100%;">

    </div>

    <!-- SOCIAL SECTION -->
    <div class="text-center mt-5">

        <h4>Follow Us</h4>

        <p class="text-muted">Stay connected with the Protea community</p>

        <div class="d-flex justify-content-center gap-4 mt-3">

            <a href="#" class="text-dark fs-4">Instagram</a>
            <a href="#" class="text-dark fs-4">Facebook</a>
            <a href="#" class="text-dark fs-4">X (Twitter)</a>

        </div>

    </div>

</div>

<?php include '../website/includes/footer.php'; ?>