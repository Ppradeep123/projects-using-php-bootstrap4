
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>contact</title>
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
    <section class="contact-sec ">
        <div class="cont-div1 ">
            <h1 class="colh1 p-4">Quickly find a Babysitter</h1>
            <button class="btn1 d-block mx-auto">BOOK A BABYSITTER</button>
            <div class="mt-5 pt-5">
                <span class=""><i class="bi bi-telephone-fill phone-icon"></i>+1-800-123-4567</span>
            </div>
        </div>
    </section>
    <section class="sec4">
        <div class="row w-100 d-flex justify-content-center">
            <div class="col col-lg-4 col-12">
                <h1 class="colh1 pt-5  ">Need a Babysitter? </h1>
                <div class="formdiv">
                    <?php if(isset($_GET['success'])){ ?>
                       <script>
                      alert("Form submitted successfully ✅");
                     </script>
                    <?php } ?>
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
                            <textarea id="message" rows="4" name="message" placeholder="Enter message..!"
                                class="form-control"></textarea>
                        </div>
                        <button type="submit" class="btn1">
                            REQUEST FOR CALL
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-md-4 col-lg-4 mt-5 mx-5 pt-5">
                <h4 class="h4col ">We give children a big boost on learning, for life!</h4>
                <p class="text-secondary mb-5">Sample text. Click to select the Text Element.</p>
                <div class="phone-card d-flex align-items-center">
                    <i class="bi bi-telephone-fill phone-icon"></i>
                    <span class="phone-number ">+1-800-123-4567</span>
                </div>
                <p class="mt-4 small italic">Images from <a href="#" class="text-dark border-bottom pb-1">Freepik</a>
                </p>
            </div>
        </div>
    </section>
    <footer class="footer"></footer>
</body>

</html>