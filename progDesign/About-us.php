<!DOCTYPE html>
<html lang="en" data-bs-theme="" id="htmlPage">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/about.css">
<link rel="icon" href="imgs/logo.png">
    <title>ProgDesign</title>
</head>
<body>
    
 <!-- ------------- Navbar Start---------------->
 <nav class="navbar navbar-expand-lg bg-white navbar-light shadow-sm px-5 py-3 py-lg-0">
    <a href="index.html" class="navbar-brand p-0">
            <div class="logo">
                <img  src="imgs/logo.png" alt="logo">
            </div> 
            <div class="tx "><h2>ProgDesign</h2>
            </div>
    </a>
     <!----------menu-->
   <button class="navbar-toggler" type="button">
    <span class="navbar-toggler-icon"></span>
  </button>
  
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto py-0">
            <a href="index.php" class="nav-item nav-link">Home</a>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Programming</a>
                <div class="dropdown-menu m-0">
                    <a href="Front-End.php" class="dropdown-item ">Front-End page</a>
                    <a href="Back-End.php" class="dropdown-item">Back_End page </a>
                </div>
            </div>
            <a href="Graphic.php" class="nav-item nav-link">Graphic</a>
            <a href="Technology.php" class="nav-item nav-link">Technology</a>
            <a href="About-us.php" class="nav-item nav-link active">About US</a>
            <a href="Contact-us.php" class="nav-item nav-link ">Contact US</a>
            <button type="button" class="nav-item nav-link search " data-bs-toggle="modal" data-bs-target="#searchModal">
                <i class="fa-solid fa-magnifying-glass"></i></button>
            <a href="Login.php" class="nav-item nav-link ">Login</a>
        </div> 
        </div>

    </nav>
    <!---------- Navbar End ----------- -->

      <!----------------------Search Start--------------------- -->
<div class="modal fade" id="searchModal" tabindex="-1">
  <div class="modal-dialog modal-fullscreen">
      <div class="modal-content" style="background: rgba(48, 74, 113, 0.7);">
          <div class="modal-header border-0">
              <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body d-flex align-items-center justify-content-center">
              <div class="input-group" style="max-width: 600px;">

              <input list="browsers" class="form-control bg-transparent border-primary p-3 fs-6 text-white input_search"  id="browser" placeholder="Type search keyword" >
            <datalist id="browsers" class="search_course">

                 </datalist>
                  
                 <a href="" class="btn btn-primary px-4 search_go">
                 <i class="fa-solid fa-magnifying-glass"></i>
                 </a>

              </div>
          </div>
      </div>
  </div>
</div>
<!------------------------------- Search End ------------------>

     <!----------------------  Start Header ----------------------------  -->

     <div class="header">
        <div class="contact">
            <img src="imgs/focus.png">
        </div>
        
      </div>
      <!---------------- Header End----------->

      <!-----------------About-us Start--------------------->
      <div class="container-fluid-row py-5 wow fadeInUp " data-wow-delay="0.1s">
        <div class="container " >
            <div class="row g-5">
                <div class="col-lg-5" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s" src="imgs/aboutus.png" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="section-title mb-4">
                        <h4 class="position-relative d-inline-block fs-4 text-uppercase" style="color: #738FBD;">About Us</h4>
                        <h1 class="display-5 mb-0">Welcome to<span style="color: #CC8EB1;"> ProgDesign</span> </h1>
                    </div>
                    <h2 class="text-body fs-1 text-lg-center mb-4"> Why This Site? </h2>
                   <p class="mb-4 fs-4 bold text-dark">Creating a website for new students of the College of Specific Education
                     to encourage them to enter this department, because most students do not know what the importance of the department
                      is at the present time and what jobs and services are available to students after graduation, in addition to helping 
                      current students know what the department and work departments offer. Available in addition to courses to teach them.</p> 
                   <p class="mb-4 fs-5  bold text-dark" style="direction:rtl">عمل موقع لطلاب كليه التربيه النوعيه الجدد لتشجيعهم على الدخول الى هذا القسم
                     و ذلك لان معظم الطلبه لا يعرفون ماهى اهميه القسم فى وقتنا الحالى و ماهى الوظائف و الخدمات التى تكون متاحه للطلاب
                      .بعد التخرج بالاضافه الى مساعده الطلاب الحاليين الى معرفه ما يقدمه القسم و اقسام العمل المتاحه بيه بالاضافه الى دورات لتعليمهم.</p>
                </div>
            </div>
        </div>
    </div>
  
      <!------------------About-us End-------------------------------------->

      <!--------------------------- Team Start--------------------------->
      <div class="container-fluid py-3">
        <h1 class="our-team">Our Team</h1>
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-4 col-lg-6 wow slideInUp" data-wow-delay="0.1s">
                    <!-- <img class="img" src="imgs/hana.png"> -->
                    <div class=" box rounded-5 p-5" >
                         <img class="img" src="imgs/hana.png">
                        <div class="section-title">
                            <h2 class=" name position-relative d-inline-block text-dark ms-5 fs-2">Hana Magdy</h2>
                            <h5 class="display-6 fs-3 text-dark" style="direction:rtl">طالبه في قسم تكنولوجيا التعليم كليه التربيه النوعيه و 
                                خريجه سنه 2025</h5>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4 col-lg-6 wow slideInUp about" data-wow-delay="0.1s">
                    <div class=" box rounded-5  p-5">
                        <img class="img" src="imgs/ghada.png">
                        <div class="section-title">
                            <h2 class=" name position-relative d-inline-block text-dark ms-5  fs-2 text-center">Ghada Mortada</h2>
                            <h5 class="display-6  fs-3 text-dark"  style="direction:rtl">طالبه في قسم تكنولوجيا التعليم كليه التربيه النوعيه و 
                                خريجه سنه 2025</h5>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>

   

      <!--------------------------- Team End--------------------------->
      
<!------------------ Logout Start ---------------->
<div class="container-fluid position-relative pt-5 wow fadeInUp logout" data-wow-delay="0.1s" style="z-index: 1;">
    <div class="container">
        <div class=" p-5" style="background-color: #CC8EB1;">
<form class="mx-auto" style="max-width: 600px;" action="http://localhost/progDesign_project/progDesign/Login.php" method="post">                <div class="input-group">
                    <input type="text" class="form-control border-white p-3" placeholder="Your Email">
                    <button class="btn btn-dark px-4" >Log-Out</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!----------- LogoutEnd ---------------->

       <!-- Footer Start -->
    <div class="container-fluid text-dark py-5 wow fadeInUp footer " data-wow-delay="0.3s">
        <div class="container pt-5">
            <div class="row  pt-4">
                <div class="col-lg-3 col-md-3">
                    
                    <div class="d-flex flex-column justify-content-start page section-one ">
                        <a class="text-dark fs-5 mb-2" style="text-decoration: none;" href="index.php"><i class="bi bi-arrow-right text-primary me-2"></i>Home</a>
                        <a class="text-dark fs-5 mb-2" style="text-decoration: none;" href="Front-End.php"><i class="bi bi-arrow-right text-primary me-2"></i>Programming</a>
                        <a class="text-dark fs-5 mb-2" style="text-decoration: none;"  href="Graphic.php"><i class="bi bi-arrow-right text-primary me-2"></i>Graphic</a>
                    </div>
                </div>
               
                <div class=" prog col-lg-3 col-md-3">
                  
                    <div class="logo">
                        <img  src="imgs/logo.png" alt="logo">
                    </div> 
                    <div class="text "><h4>ProgDesign</h4>
                    </div>
                   
                    <div class="design">
                        <div class="p"> 
                            <p class="mb-2" >BY</p>
                        </div>
                        <div class="teams">
                           

                            <p class="mb-2" >Hana Magdy &  
                                <span class="ghada">Ghada Mortada</span>
                            </p>
                        </div>
                        
                    </div>
    
                    <p class="mb-2 location" style="display: flex; justify-content: center; font-weight: bold; font-size: 18px; margin: 20px;">
                        <i class="fa-solid fa-location-dot fs-3  me-3" ></i>Elmansora- <span style="top:10px;"> MitGhamr</span></p>
                    <p class="mb-0" style="display: flex; justify-content: center;">
                        <a  href="https://chat.whatsapp.com/Hi5L0VxTjRmJGYHqPXJhER" style="color:black"> <i class="fa-brands fa-whatsapp fs-4 me-3"></i></a>
                        <a  href="https://www.linkedin.com/groups/13244147/" style="color:black"><i class="fa-brands fa-linkedin fs-4 me-3"></i></a>
                        <a  href="https://www.facebook.com/share/g/12J7emX1vRd/" style="color:black"><i class="fa-brands fa-facebook  fs-4 me-3"></i></a>
                       </p>
                </div>

                <div class="col-lg-3 col-md-3">
                    <div class="d-flex flex-column justify-content-start page  section-two">
                        <a class="text-dark fs-5  mb-2" style="text-decoration: none; " href="Technology.php"><i class="bi bi-arrow-right  me-2"></i>Technology</a>
                        <a class="text-dark fs-5 mb-2" style="text-decoration: none; " href="About-us.php"><i class="bi bi-arrow-right me-2"></i>About US</a>
                        <a class="text-dark fs-5 mb-2" style="text-decoration: none; "  href="Contact-us.php"><i class="bi bi-arrow-right me-2"></i>Contact US</a>
                    </div>
                </div>
            </div>
        </div> 
    </div>
    <!-- Footer End -->
 <!-- Back to Top -->
<a href="#" class="btn btn-sm  btn-lg-square rounded back-to-top " >
    <i class="fa-solid fa-arrow-up fs-3 text-light"></i></a>

    
    <script src="bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="jquery/jequery.js"></script>
    <script src="js/main.js"></script>

      <script>

$(document).ready(function(){

    $(".input_search").keyup(function(){

        var search = $(this).val();
       console.log(search);
        
        $.post("../admin-pure/functions/search.php",{
        Xsearch  : search
        },function(data){

      $(".search_course").html(data);
     })


     })

     $(".search_go").click(function(){

var callback_data = $(".data_search").attr("href");

$(this).attr("href",callback_data);


})

})
        </script>
      
  </body>
  </html>
