<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+Tamma+2:wght@400..800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function () {
            $(".header").load("header.php");
            $(".footer").load("footer.php");
        });

        $(document).ready(function () {

           
            $(".btn1").click(function () {
                $("#formPopup").fadeIn();
            });

            
            $("#closeForm").click(function () {
                $("#formPopup").fadeOut();
            });

        });

    </script>
</head>

<body>
    <header class="header"></header>
    <section class="sec1 container-fluid">
        <div class="row min-vh-90">
            <div class="col-lg-5 col-12 p-0 img-box">
                <img src="/multipage_task/images/pexels-truc-giang-530101831-34689201.jpg" class="img-fluid">
            </div>
            <div class="col-lg-6 col-12 text-box d-flex justify-content-center align-items-center">
                <div class="col6 d-flex flex-column align-items-center">
                    <h1 class="colh1 text-center">Quickly find a Babysitter</h1>
                    <button class="btn1 align-self-center mt-2">BOOK A BABYSITTER</button>
                    <h6 class="pt-5">91-7861252515</h6>
                </div>
            </div>
        </div>
    </section>
    <section class="sec2 container-fluid">
        <div class="row d-flex justify-content-center">
            <div class="col col-lg-5 col-12">
                <div class="col6 ">
                    <h1 class="colh1 pt-5  ">Welcome to Babysitting Agency</h1>
                </div>
                <img src="/multipage_task/images/mother-playing-with-little-daughter-home_1157-26185.jpg" width=100%;
                    height=auto>
            </div>
            <div class="col col-lg-4 col-12  d-flex justify-content-center align-items-center">
                <div class="sec2div">
                    <p class="sec2p ">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                        incididunt ut labore
                        et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi
                        ut
                        aliquip ex ea commodo consequat.
                    </p>
                    <p class="sec2p">
                        ✔Social and Emotional Development for Children<br>
                        ✔Enhancing Communication Skills<br>
                        ✔Learning New Skills and Interests
                    </p>
                    <button class="btn1 mt-2">LEARN MORE</button>
                </div>
            </div>
        </div>
    </section>
    <section class="sec3 mt-5">
        <h1 class="colh1  text-center pt-5">What We Offer</h1>
        <p class="pt-3 text-center">Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
        </p>
        <div class="row c w-100  d-flex justify-content-center align-items-center">
            <div class=" col  col-lg-4 col-md-6 col-12 mb-4">
                <div class="card  h-100">
                    <img src="/multipage_task/images/image_504c47f9.png" class="img" alt="image">
                    <div class="card-body text-center">
                        <h5 class="card-title text-left">Child Care</h5>
                        <p class="card-text">
                            We provide safe and loving care for children with focus on growth and development.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col col-lg-4 col-md-6 col-12 mb-4">
                <div class="card h-100">
                    <img src="/multipage_task/images/2.png" class="img" alt="image">
                    <div class="card-body text-center">
                        <h5 class="card-title text-left">Child Care</h5>
                        <p class="card-text">
                            We provide safe and loving care for children with focus on growth and development.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col col-lg-4 col-md-6 col-12 mb-4">
                <div class="card h-100">
                    <img src="/multipage_task/images/Best-Ways-To-Develop-Pre-Reading-Skills-In-Preschoolers-and-Kids.jpg"
                        class="img" alt="image">
                    <div class="card-body text-center">
                        <h5 class="card-title text-left">After school Care</h5>
                        <p class="card-text">
                            We provide safe and loving care for children with focus on growth and development.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col col-lg-4 col-md-6 col-12 mb-4">
                <div class="card h-100">
                    <img src="/multipage_task/images/7Z9v2hSBsVOiS1NvNLKEQzbNbkeBAo1VrHFJBze2.jpg" class="img"
                        alt="image">
                    <div class="card-body text-center">
                        <h5 class="card-title text-left">Emergency Care</h5>
                        <p class="card-text">
                            We provide safe and loving care for children with focus on growth and development.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="sec4">
        <div class="row w-100 d-flex justify-content-center">
            <div class="col col-lg-4 col-12">
                <h1 class="colh1 pt-5  ">Need a Babysitter? </h1>

                <div class="formdiv">
                    <form action="insert.php" method="POST">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" placeholder="Enter your name" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="Enter your phone (e.g. +14155552675)"
                                class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="mess">Message</label>
                            <textarea id="mess" rows="4" name="message" placeholder="Enter message..!"
                                class="form-control"></textarea>
                        </div>
                        <button type="submit" class="btn1">
                            REQUEST FOR CALL
                        </button>
                    </form>

                </div>
            </div>
            <div class="col col-lg-4 col-12  d-flex justify-content-center align-items-center">
                <div class="sec4div2 row w-100">
                    <div class="col-lg-4  mx-4 my-lg-0 mt-5">
                        <h2>01</h2>
                        Baby Care Solutions
                    </div>
                    <div class="col-lg-4  mx-4">
                        <h2>02</h2>
                        Child Care Professionals
                    </div>
                    <div class="col-lg-4  mx-4">
                        <h2>03</h2>
                        We give children a big boost on learning
                    </div>
                    <div class="col-lg-4 mx-4">
                        <h2>04</h2>
                        For children 5 months to 6 years of age
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="sec5  ">
        <h1 class="colh1 text-center pt-5">What Clients Say</h1>
        <div class="row w-100 d-flex  justify-content-center align-items-center">
            <div class="col col-lg-3 col-md-3 col-sm-6 col-12">
                <div class="card align-items-center my-5">
                    <img src="/multipage_task/images/download (4).png" alt="logo" width="8%">
                    <div class="card-body ">
                        <p class="text-center pt-3">Proin sed libero enim sed faucibus turpis. At imperdiet dui accumsan
                            sit amet nulla facilisi morbi tempus.</p>
                        <h5 class="text-center">Celia Almeda </h5>
                    </div>
                </div>
            </div>
            <div class="col col-lg-3 col-md-3 col-sm-6 col-12">
                <div class="card align-items-center my-5">
                    <img src="/multipage_task/images/download (4).png" alt="logo" width="8%">
                    <div class="card-body ">
                        <p class="text-center pt-3">Proin sed libero enim sed faucibus turpis. At imperdiet dui accumsan
                            sit amet nulla facilisi morbi tempus.</p>
                        <h5 class="text-center">Frank Kinney </h5>
                    </div>
                </div>
            </div>
            <div class="col col-lg-3 col-md-3 col-sm-6 col-12">
                <div class="card align-items-center my-5">
                    <img src="/multipage_task/images/download (4).png" alt="logo" width="8%">
                    <div class="card-body ">
                        <p class="text-center pt-3">Proin sed libero enim sed faucibus turpis. At imperdiet dui accumsan
                            sit amet nulla facilisi morbi tempus.</p>
                        <h5 class="text-center">Marry Larson </h5>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="sec6">
        <div class="row w-100 d-flex justify-content-center">
            <div class="col col-lg-4 col-12">
                <h1 class="colh1 pt-5  ">Every Baby with Love & Safety</h1>
                <div class="">
                    <p>Sample text. Click to select the Text Element. Ut enim ad minim veniam, quis nostrud exercitation
                        ullamco laboris nisi ut aliquip ex ea commodo consequat,</p>
                    <button class="btn1">LEARN MORE</button>
                </div>
            </div>
            <div class="col col-lg-4 col-12  d-flex justify-content-center align-items-center">
                <div class="sec4div2 row w-100">
                    <div class="col-lg-5  my-lg-0 mt-5">
                        <h2><i class="bi bi-geo-alt-fill"></i>15</h2>
                        Location Service
                    </div>
                    <div class="col-lg-5 ">
                        <h2><i class="bi bi-clock-fill"></i>24/7</h2>
                        Customer care
                    </div>
                    <div class="col-lg-5  ">
                        <h2><i class="bi bi-flag-fill"></i>8</h2>
                        Years Experience
                    </div>
                    <div class="col-lg-5 ">
                        <h2><i class="bi bi-people-fill"></i>1.8 M+</h2>
                        Happy Clients
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="faq-section ">
        <div class="container ">
            <div class="row w-100">
                <div class="col-lg-5 mb-4">
                    <h1 class="faq-title">Answers to Your Questions</h1>
                </div>
                <div class="col-lg-7">
                    <div id="accordion">
                        <div class="faq-item mt-3">
                            <div class="faq-question collapsed" data-toggle="collapse" data-target="#q1">
                                How do I find a babysitter near me online?
                                <img src="/multipage_task/images/image.png" alt="" width="4%">
                            </div>
                            <div id="q1" class="collapse" data-parent="#accordion">
                                <div class="faq-answer">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                    incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                    exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                                </div>
                            </div>
                        </div>
                        <div class="faq-item mt-3">
                            <div class="faq-question collapsed" data-toggle="collapse" data-target="#q2">
                                How should I handle interviewing sitters?
                                <img src="/multipage_task/images/image.png" alt="" width="4%">
                            </div>
                            <div id="q2" class="collapse" data-parent="#accordion">
                                <div class="faq-answer">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                    incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                    exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                                </div>
                            </div>
                        </div>
                        <div class="faq-item mt-3">
                            <div class="faq-question collapsed" data-toggle="collapse" data-target="#q3">
                                How much should I pay my babysitter?
                                <img src="/multipage_task/images/image.png" alt="" width="4%">
                            </div>
                            <div id="q3" class="collapse" data-parent="#accordion">
                                <div class="faq-answer">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                    incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                    exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                                </div>
                            </div>
                        </div>
                        <div class="faq-item mt-3">
                            <div class="faq-question collapsed" data-toggle="collapse" data-target="#q4">
                                Which childcare type is right for me?
                                <img src="/multipage_task/images/image.png" alt="" width="4%">
                            </div>
                            <div id="q4" class="collapse" data-parent="#accordion">
                                <div class="faq-answer">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
                                    incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                    exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer class="footer"></footer>

    <div id="formPopup"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6);">

        <div
            style="background:white; width:400px; margin:100px auto; padding:20px; border-radius:10px; position:relative;">

            <!-- Close button -->
            <span id="closeForm"
                style="position:absolute; top:10px; right:15px; cursor:pointer; font-size:20px;">&times;</span>


            <div class="formdiv">
                <form action="insert.php" method="POST">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your phone (e.g. +14155552675)"
                            class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="mess">Message</label>
                        <textarea id="mess" rows="4" name="message" placeholder="Enter message..!"
                            class="form-control"></textarea>
                    </div>
                    <button type="submit" class="btn1">
                        REQUEST FOR CALL
                    </button>
                </form>

            </div>
</div>
</div>
</body>

</html>