<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Raj Lalwani | Founder & Managing Director | Adler Talent Solutions</title>
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/css2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visiting_card.css') }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/raj_sir_profile.JPG') }}">

    <meta content="#c552a0" name="theme-color">
    <meta content="#c552a0" name="msapplication-TileColor">
    <meta content="black-translucent" name="apple-mobile-web-app-status-bar-style">
</head>

<body>

<div class="container py-5">
    <div class="row g-4 justify-content-center">

        <!-- LEFT CARD -->
        <div class="col-lg-4">
            <div class="profile-card text-center h-100">
                <img alt="Raj Lalwani"
                     class="profile-img mx-auto d-block"
                     src="{{ asset('images/raj_sir_profile.JPG') }}">

                <h4 class="fw-semibold mt-5">Raj Lalwani</h4>
                <p class="text-muted mb-4">Founder & Managing Director</p>

                <div class="d-flex text-center mt-auto justify-content-center gap-3">
                    <a class="icon-btn" href="https://wa.me/919909511255" target="_blank"><i
                            class="fab fa-whatsapp"></i></a>
                    <a class="icon-btn" href="https://www.linkedin.com/in/rajlalwani05/" target="_blank"><i
                            class="fab fa-linkedin-in"></i></a>
                    <a class="icon-btn" href="https://www.instagram.com/rajlalwaniofficial" target="_blank"><i
                            class="fab fa-instagram"></i></a>
                    <a class="icon-btn" href="mailto:rajlalwani@adlertalent.com"><i class="fa fa-envelope"></i></a>
                </div>
            </div>
        </div>

        <!-- CENTER CARD -->
        <div class="col-lg-4">
            <div class="profile-card h-100">
                <h4 class="text-center mb-4 highlight">Profile Details</h4>

                <!-- Row 1 -->
                <div class="row mb-2">
                    <div class="col-4 fw-semibold text-secondary">
                        Name
                    </div>
                    <div class="col-8 text-dark">
                        Raj Lalwani
                    </div>
                </div>

                <!-- Row 2 -->
                <div class="row mb-2">
                    <div class="col-4 fw-semibold text-secondary">
                        Mobile
                    </div>
                    <div class="col-8 text-dark">
                        +91 99095 11255
                    </div>
                </div>

                <!-- Row 3 -->
                <div class="row mb-2">
                    <div class="col-4 fw-semibold text-secondary">
                        Email
                    </div>
                    <div class="col-8 text-dark text-break">
                        rajlalwani@adlertalent.com
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12 fw-semibold text-secondary text-center">
                        -- Address --
                    </div>
                </div>


                <!-- Row 4 -->
                <div class="row mt-4">
                    <div class="col-4 fw-semibold highlight">
                        Corporate Office
                    </div>
                    <div class="col-8 text-dark">
                        Ahmedabad, India
                    </div>
                </div>

                <!-- Row 5 -->
                <div class="row mb-3">
                    <div class="col-4 fw-semibold highlight">
                        Global HQ
                    </div>
                    <div class="col-8 text-dark">
                        Dubai, UAE
                    </div>
                </div>

                <div class="text-center mt-auto">
                    <button class="btn save-btn" onclick="downloadVCard()">Save Contact</button>
                </div>
            </div>
        </div>

        <!-- RIGHT CARD -->
        <div class="col-lg-4">
            <div class="profile-card text-center h-100">
                <img alt="Adler Logo" class="company-logo mx-auto d-block mb-3" src="{{ asset('images/adler_visiting_logo.png') }}">

                <h4 class="fw-semibold mb-3">Adler Talent Solutions</h4>

                <p class="adler-info text-muted text-start">
                    <span class="highlight">Adler Talent Solutions</span>, rooted in
                    <span class="highlight">India</span> with its
                    <span class="highlight">global headquarters in Dubai</span>,
                    delivers over a decade of excellence in HR and staffing solutions.
                    Adler serves <span class="highlight">1,000+</span> clients across
                    <span class="highlight">9+ countries</span>.
                </p>

                <div class="d-flex justify-content-center gap-2 mt-auto">
                    <a class="btn website-btn" href="https://adlertalent.com/" target="_blank">Adler India</a>
                    <a class="btn website-btn" href="https://www.linkedin.com/company/adlertalent-dubai-uae/"
                       target="_blank">Adler UAE</a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    async function downloadVCard() {
        try {
            var imageUrl = "{{ asset('images/raj_sir_profile.JPG') }}";

            var response = await fetch(imageUrl);
            var blobImg = await response.blob();

            var reader = new FileReader();
            reader.readAsDataURL(blobImg);

            reader.onloadend = function () {
                var base64Image = reader.result.split(",")[1];

                var vCardData =
                    `BEGIN:VCARD\r
VERSION:3.0\r
N:Lalwani;Raj;;;\r
FN:Raj Lalwani\r
ORG:Adler Talent Solutions\r
TITLE:Founder & Managing Director\r
ROLE:Founder\r
TEL;TYPE=CELL:+919909511255\r
EMAIL;TYPE=WORK:rajlalwani@adlertalent.com\r
URL;TYPE=WORK:https://adlertalent.com/\r
URL;TYPE=MAP:https://maps.app.goo.gl/oJ4eQJSf9cA6L4198\r
ADR;TYPE=WORK:;;Block A, 1303-1304, 13th Floor, Prahladnagar Trade Centre (PNTC), B/H Titanium City Centre, Times of India Road, Prahladnagar;Ahmedabad;;380015;India\r
ADR;TYPE=WORK:;;Meydan Grandstand, 6th Floor, Meydan Road, Nad Al Sheba;Dubai;;;United Arab Emirates\r
NOTE:Founder & Managing Director at Adler Talent Solutions. Corporate Office: Ahmedabad, India. Global HQ: Dubai, UAE.\r
CATEGORIES:Founder,Managing Director,HR,Adler Talent Solutions\r
PHOTO;ENCODING=BASE64;TYPE=JPEG:${base64Image}\r
END:VCARD`;

                var blob = new Blob([vCardData], {
                    type: "text/vcard;charset=utf-8"
                });

                var url = URL.createObjectURL(blob);
                var a = document.createElement("a");
                a.href = url;
                a.download = "Raj_Lalwani.vcf";
                document.body.appendChild(a);
                a.click();

                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            };

        } catch (error) {
            console.error("vCard generation failed:", error);
            alert("Unable to generate contact file");
        }
    }
</script>

</body>
</html>
