<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ</title>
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
            $(".header").load("header.php")
            $(".footer").load("footer.php");
        });
    </script>
</head>
<body>
    <header class="header"></header>
<section class="faq-section-page py-5 mt-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- LEFT IMAGE -->
            <div class="col-lg-6 mb-4">
                <img src="/multipage_task/images/pexels-yankrukov-8430058.jpg" class="faq-img">
            </div>
            <!-- RIGHT CONTENT -->
            <div class="col-lg-6 text-center text-lg-center">
                <h1 class="faq-title">FAQ</h1>
                <a href="#" class="btn1 mt-4">LEARN MORE</a>
            </div>
        </div>
    </div>
            <div class="container-fluid  my-5">
            <div class="row w-100">
                <div class="col-lg-5 mt-5">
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
          <div class="container-fluid mt-5 pt-3">
        <div class="row mt-5 align-items-center">
            <div class="col-lg-5 mb-4">
               <h2 class="h4col">Your little ones deserve the very best care.</h2>
            </div>
            <!-- RIGHT CONTENT -->
            <div class="col-lg-6 text-center text-lg-center">
            <button class="btn1">BOOK NOW</button>
            </div>
        </div>
    </div>
</section>
<footer class="footer"></footer>
</body>
</html>