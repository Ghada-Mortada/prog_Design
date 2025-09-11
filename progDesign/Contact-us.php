
<!DOCTYPE html>
<html lang="en"  data-bs-theme="" id="htmlPage">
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
    <link rel="stylesheet" href="css/contact.css">
    
<link rel="icon" href="imgs/logo.png">
    <title>ProgDesign</title>
    <style>
        .alertn::placeholder{
            color:red;
            font-weight: bold;
        }
    </style>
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
                    <a href="Front-End.php" class="dropdown-item">Front-End page</a>
                    <a href="Back-End.php" class="dropdown-item">Back_End page </a>
                </div>
            </div>
            <a href="Graphic.php" class="nav-item nav-link">Graphic</a>
            <a href="Technology.php" class="nav-item nav-link">Technology</a>
            <a href="About-us.php" class="nav-item nav-link">About US</a>
            <a href="Contact-us.php" class="nav-item nav-link active">Contact US</a>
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
            <img src="imgs/contactus2.png">
        </div>
        
      </div>
      <!---------------- Header End----------->

       <!---------- Contact Start-------------- -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-4 col-lg-6 wow slideInUp" data-wow-delay="0.1s">
                    <div class=" rounded-5 h-100 p-5" style="background-color: #738FBD;">
                        <div class="section-title">
                            <h5 class="position-relative d-inline-block text-light text-uppercase">Contact Us</h5>
                            <h1 class="display-6 mb-4 text-light">Feel Free To Contact Us</h1>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fa-solid fa-location-dot fs-3 text-light me-3"></i>

                            <div class="text-start">
                                <h5 class="mb-0 text-light">Our Office</h5>
                                <span class="text-light">Eldahlia _ MitGhamer</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fa-brands fa-linkedin fs-3 text-light me-3"></i>
                            <div class="text-start">
                                <h5 class="mb-0 text-light">Linkedin</h5>
                                <span class="text-light">info@example.com</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                           
                            <i class="fa-brands fa-whatsapp fs-3 text-light me-3"></i>
                            <div class="text-start">
                                <h5 class="mb-0 text-light">Whatsapp</h5>
                                <span class="text-light">+01159458058</span>
                                <br>
                                <span class="text-light">+01028690881</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4 col-lg-6 wow slideInUp" data-wow-delay="0.3s">
                    <form id="contactForm">
                        <div class="row g-3"  >
                            <div class="col-12">
                                <input type="text" class="form-control _name border-0 rounded-4  bg-light px-4 " 
                                 placeholder="Your Name"  required="required" data-validation-required-message="Please enter your name" style="height: 55px;">
                                 
                            </div>
                            <div class="col-12">
                                <input type="email" class="form-control _email border-0 rounded-4 bg-light px-4"
                                 placeholder="Your Email"  required="required" data-validation-required-message="Please enter your email" style="height: 55px; color: rgb(45, 42, 42);">
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control _subject border-0 rounded-4 bg-light px-4" 
                                placeholder="Subject"  required="required" data-validation-required-message="Please enter a subject"  style="height: 55px; color: rgb(45, 42, 42);">
                            </div>
                            <div class="col-12">
                                <textarea class="form-control _message border-0 rounded-4 bg-light  px-4 py-3" rows="5"
                                 placeholder="Message"  required="required" data-validation-required-message="Please enter your message" style="color: rgb(45, 42, 42);"></textarea>
                            </div>
                            <div class="col-12">
                                <button class="w-100  bt" type="submit">Send Message</button>
                            </div>
                            <br>
                        
                        </div>
                        <br> 
                        <div class="msg_sent_success"></div>
                    </form>
                </div>
                <div class="col-xl-4 col-lg-12 wow slideInUp" data-wow-delay="0.6s">
                    <iframe class="position-relative rounded w-100 h-100"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3429.891290460091!2d31.253991584868682!3d30.72145638164102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14f7c1da39f80fff%3A0x4aa3ded66eca5a8!2z2YPZhNmK2Kkg2KfZhNiq2LHYqNmK2Kkg2KfZhNmG2YjYudmK2KkgLSDZhdmK2Kog2LrZhdix!5e0!3m2!1sar!2seg!4v1742366022061!5m2!1sar!2seg"
                        frameborder="0" style="min-height: 400px; border:0;" allowfullscreen="" aria-hidden="false"
                        tabindex="0"></iframe>
                </div>
            </div>
        </div>
    </div>
    <!------------------ Contact End -------------->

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
    <div class="container-fluid text-dark py-5 wow fadeInUp footer "data-wow-delay="0.3s" >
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
                        <a class="text-dark fs-5  mb-2" style="text-decoration: none; " href="#"><i class="bi bi-arrow-right  me-2"></i>Technology</a>
                        <a class="text-dark fs-5 mb-2" style="text-decoration: none; " href="About-us.html"><i class="bi bi-arrow-right me-2"></i>About US</a>
                        <a class="text-dark fs-5 mb-2" style="text-decoration: none; "  href="Contact-us.html"><i class="bi bi-arrow-right me-2"></i>Contact US</a>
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




$("#contactForm").submit(function(e){

    e.preventDefault();


    var _name = $("._name").val();
    var _email = $("._email").val();
    var _subject = $("._subject").val();
    var _message = $("._message").val();

     console.log(_name+" "+_email+" "+_subject+" "+_message+" ");
    
    if(!_name){
        $("._name").attr("placeholder","please enter your name").addClass("alertn");
    }

    if(!_email){
        $("._email").attr("placeholder","please enter your email").addClass("alertn");

    }
    if(!_subject){
        $("._subject").attr("placeholder","please enter your subject").addClass("alertn");
    }
    if(!_message){
        $("._message").attr("placeholder","please enter your message").addClass("alertn");
    }

    if(_name && _email && _subject && _message){
        $.post( "../admin-pure/functions/add_message.php",{

            N_name:_name,
            N_email:_email,
            N_subject:_subject,
            N_message:_message

        },function(data){

            $(".msg_sent_success").html(data);


        }
    )

    }


})

})

</script>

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
  