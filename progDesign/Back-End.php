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
    <link rel="stylesheet" href="css/back-end.css">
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
                <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown">Programming</a>
                <div class="dropdown-menu m-0">
                    <a href="Front-End.php" class="dropdown-item ">Front-End page</a>
                    <a href="Back-End.php" class="dropdown-item active">Back_End page </a>
                </div>
            </div>
            <a href="Graphic.php" class="nav-item nav-link">Graphic</a>
            <a href="Technology.php" class="nav-item nav-link">Technology</a>
            <a href="About-us.php" class="nav-item nav-link ">About US</a>
            <a href="Contact-us.php" class="nav-item nav-link ">Contact US</a>
            <button type="button" class="nav-item nav-link search" data-bs-toggle="modal" data-bs-target="#searchModal">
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
        <div class=".containerr">
        <img class="imgs top-left" src="imgs/programming/b-1.png" >
        <img class="imgs top-right" src="imgs/programming/b-2.png" >
        <img class="imgs bottom-left" src="imgs/programming/b-3.png">
        <img  class="imgs bottom-right"src="imgs/programming/b-4.png">
       </div>
      </div>
     
      <!---------------- Header End----------->

      <!------------------Back-end Development start-------------------->
      <div class="container-fluid-row py-5 wow fadeInUp " data-wow-delay="0.1s">
        <div class="container " >
            <div class="row g-5">
                <div class="col-lg-5 img">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s" src="imgs/programming/back-end development.png" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="section-one-title mb-4">
                        <h4 class="display-5 mb-0 fs-2" style="font-weight: bold;"><span style="color: #CC8EB1;"> (Back-end Development)</span> ماهو تطوير الواجهه الخلفيه؟</h4>
                    </div> 
                   <p class="mb-4 fs-5  bold text-dark" style="direction:rtl; font-size: 20px; font-weight: bold;">الباك اند هو تخصص برمجي في مجال الويب يختص ببرمجة المواقع 
                    وهو ببساطة كل التعليمات البرمجة في صفحة الويب التي لا يراها المستخدم و لذلك تسمى باك اند و يمكن ان نقول ايضا ان الشخص المسؤول عن الباك اند في الموقع ويظفته ببساطة هو ان يجعل الموقع يتفاعل مع المستخدم 
                    من خلال اوامر برمجية تم كتابتها في الخلفيةهو الجزء الذى لا تراه بعينك داخل الموقع .
                    اى هو الجزئ الذى يرسل و يستقبل ثم يعرض ما يحدث على الموقع.</p>
                </div>
            </div>
        </div>
    </div>
  <hr>
       <!------------------Back-end Development End-------------------->

        <!------------------------Basic Languages start------------------->

        <div class="container my-5">
            <div class="text-center mb-4">
              <span class="section-two-title">Basic Languages</span>
            </div>
            <div class="row text-center courses">
              <div class="col-12 col-sm-6 col-md-4 mb-3 ">
                <div class="icon-card">
                  <img class="card" src="imgs/programming/php.png" alt="PHP">
                  <img class="num" src="imgs/programming/number-1.png">
                  <div class="icon-title">PHP</div>
                </div>
              </div>
              <div  class="col-12 col-sm-6 col-md-4 mb-3">
                <div class="icon-card">
                  <img class="card" src="imgs/programming/mysql-database.png" alt="MY-SQL">
                  <img class="num"  src="imgs/programming/number-2.png">
                  <div class="icon-title">MY-SQL</div>
                </div>
              </div>
            </div>
          </div>
           <!------------------------Basic Languages end------------------->


           <!------------------------- php start---------------------------->
       <div class="text-center mb-4">
        <h2 class="section-three-title">PHP</h2>
        <p class="fs-4"  style="font-weight: bold;">PHP is a server scripting language, and a powerful tool </p>
        <p class="fs-4"  style="font-weight: bold;">for making dynamic and interactive Web pages.</p>
        <p class="fs-4"  style="font-weight: bold;">PHP is a widely-used, free, and efficient alternative to </p>
        <p class="fs-4"  style="font-weight: bold;">competitors such as Microsoft's ASP. </p>

      </div>

      <div class="container my-5">
        <!----------------- Card ------------------->
        <div class="cardd position-relative">
          <img class="direction-icons  topp-right" src="imgs/programming/arrows.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/programming/ehzero.png" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Osama Mohamed. Elzero</h5>
              <p class="mb-1 fs-5 na" >اشهر مبرمج مصري على السوشيال ميديا و لديه موقع خاص به Elzero web school</p>
              <p class="na fs-5" >عدد الفيديوهات: 105 فيديو <br> مدة الدورة: يتم مشاهدتها على مدار 12 اسبوع </p>
              <div>
              <a href="videos.php?id=19" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
              <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
              <!-- <a href="https://www.youtube.com/watch?v=xcg9qq6SZ0w&list=PLDoPjvoNmBAy41u35AqJUrI-H83DObUDq&index=2" class="watch">Move To Watch</a> -->
             </div>
            </div>
          </div>
        </div>
      </div>
       <!------------------------- Php end---------------------------->

        <!------------------------- My-sql start---------------------------->
        <div class="text-center mb-4">
            <h2 class="section-three-title">MY-SQL</h2>
            <p class="fs-4"  style="font-weight: bold;">MySQL is a widely used relational database management </p>
            <p class="fs-4"  style="font-weight: bold;">system (RDBMS).</p>
            <p class="fs-4"  style="font-weight: bold;">MySQL is free and open-source.</p>
            <p class="fs-4"  style="font-weight: bold;">MySQL is ideal for both small and large applications. </p>
    
          </div>
    
          <div class="container my-5">
            <!----------------- Card ------------------->
            <div class="cardd position-relative">
              <img class="direction-icons  topp-right" src="imgs/programming/arrows.png" alt="icon" >
              <div class="row align-items-center">
                <div class="col-md-2 text-center">
                  <img  class="profile-img" src="imgs/programming/ehzero.png" alt="Profile">
                </div>
                <div class="col-md-10 grap-details">
                  <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Osama Mohamed. Elzero</h5>
                  <p class="mb-1 fs-5 na" >اشهر مبرمج مصري على السوشيال ميديا و لديه موقع خاص به Elzero web school</p>
                  <p class="na fs-5" >عدد الفيديوهات: 51 فيديو <br> مدة الدورة: يتم مشاهدتها على مدار3 اسابيع </p>
                  <div>
                  <a href="videos.php?id=20" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
                  <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
                  <!-- <a href="https://www.youtube.com/watch?v=DftlOK7fCtc&list=PLDoPjvoNmBAz6DT8SzQ1CODJTH-NIA7R9" class="watch">Move To Watch</a> -->
                 </div>
                </div>
              </div>
            </div>
          </div>
           <!------------------------- My-sql end---------------------------->

           <!----------------- php & my-sql start------------------->
       <div class="text-center mb-4">
        <span class="section-four-title">PHP & My-SQL تجميعه دورات عن</span>
      </div>

         <div class="container my-5">
        <!-----------------  Card-1 ------------------->
        <div class="cardd course position-relative">
          <img class="direction-icons  topp-right" src="imgs/programming/all-course.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/programming/coder Shiyar.png" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >coder Shiyar</h5>
              <p class="na fs-5" >عدد الفيديوهات: 62 فيديو <br> مدة الدورة: يتم مشاهدتها على 4 اسابيع</p>
              <div>
              <a href="videos.php?id=21" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
              <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
              <!-- <a href="https://www.youtube.com/watch?v=EBacMdA7id0&list=PLMTdZ61eBnyrUuvaVAsnGBQdLuNDGlxEg" class="watch">Move To Watch</a> -->
             </div>
            </div>
          </div>
        </div>
         </div>

        <!----------------- php & my-sql end------------------->

        <!------------------------- oop start---------------------------->
        <div class="container my-5">
            <div class="text-center mb-4">
              <span class="section-two-title">Object-Oriented Programming <br>البرمجه بالكائنات</span>
            </div>
       <div class="text-center mb-4">
        <h2 class="section-three-title">OOP</h2>
        <p class="fs-4"  style="font-weight: bold;">Let's assume we have a class named Fruit. A Fruit can have </p>
        <p class="fs-4"  style="font-weight: bold;">properties like name, color, weight, etc. We can define </p>
        <p class="fs-4"  style="font-weight: bold;">variables like $name, $color, and $weight to hold the values of</p>
        <p class="fs-4"  style="font-weight: bold;">these properties. </p>
        <p class="fs-4"  style="font-weight: bold;">When the individual objects (apple, banana, etc.) are created, </p>
        <p class="fs-4"  style="font-weight: bold;">they inherit all the properties and behaviors from the class,  </p>
        <p class="fs-4"  style="font-weight: bold;">but each object will have different values for the properties.</p>
      </div>
      <!----------------- Card ------------------->
      <div class="cardd position-relative">
        <img class="direction-icons  topp-right" src="imgs/programming/arrows.png" alt="icon" >
        <div class="row align-items-center">
          <div class="col-md-2 text-center">
            <img  class="profile-img" src="imgs/programming/Codezilla.png" alt="Profile">
          </div>
          <div class="col-md-10 grap-details">
            <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Codezilla </h5>
            <p class="mb-1 fs-5 na" >  يعتبر من اشهر المبرمجين على السوشيال ميديا و لديه موقع يسمى 
              Codezilla</p>
              <p class="na fs-5">عدد الفيديوهات: 8 فيديوهات<br> مدة الدورة: يتم مشاهدتها على اسبوع واحد</p>
            <div>
            <a href="videos.php?id=22" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
            <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
            <!-- <a href="https://www.youtube.com/watch?v=fK2lLVqc8UY&list=PLuXY3ddo_8nzUrgCyaX_WEIJljx_We-c1" class="watch">Move To Watch</a> -->
           </div>
          </div>
        </div>
      </div>
    </div>
       <!------------------------- oop end---------------------------->

       <hr>
         <!---------------------------END-------------------->


      <!----------------------Frame-work Languages start----------------->

      <div class="container my-5">
        <div class="text-center mb-4">
          <span class="section-two-title">Frame Work</span>
        </div>
        <div class="row text-center frame-work">
          <div class="col-12 col-sm-6 col-md-4 mb-3">
            <div class="icon-card">
              <img class="card" src="imgs/programming/Laravel.png" alt="Laravel">
              <img class="num" src="imgs/programming/number-1.png">
              <div class="icon-title">Laravel</div>
            </div>
          </div>
        </div>
      </div>
       <!------------------------Frame-work Languages end------------------->


       <!------------------------- laravel start---------------------------->
       <div class="text-center mb-4">
        <h2 class="section-three-title">Laravel</h2>
        <p class="fs-4"  style="font-weight: bold;">Laravel is a web application framework with</p>
        <p class="fs-4"  style="font-weight: bold;">expressive, elegant syntax. We’ve already</p>
        <p class="fs-4"  style="font-weight: bold;">laid the foundation — freeing you to create </p>
        <p class="fs-4"  style="font-weight: bold;">without sweating the small things.</p>
      </div>

      <div class="container my-5">
        <!----------------- Card ------------------->
        <div class="cardd position-relative">
          <img class="direction-icons  topp-right" src="imgs/programming/arrows.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/programming/ehzero.png" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Osama Mohamed. Elzero</h5>
              <p class="mb-1fs-5 na" >اشهر مبرمج مصري على السوشيال ميديا و لديه موقع خاص به Elzero web school</p>
              <p class="na fs-5" >عدد الفيديوهات: 21 فيديو <br> مدة الدورة: يتم مشاهدتها على مدار اسبوعين</p>
              <div>
              <a href="videos.php?id=23" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
              <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
              <!-- <a href="https://www.youtube.com/watch?v=bXjRQM_VK_I&list=PLDoPjvoNmBAy_mAhY0x8cHf8oSGPKsEKP" class="watch">Move To Watch</a> -->
             </div>
            </div>
          </div>
        </div>
      </div>

      <!----------------------laravel-web start-------------------------->

      
      <div class="container my-4">
        <!----------------- Card ------------------->
        <div class="carddd position-relative" >
          <img class="direction-icons  topp-right" src="imgs/programming/all-course.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-10 grap-details">
              <p class="mb-1 fs-4 web" >موقع larvel افضل موقع يساعدك في كتابه الاكواد الخاصه بها</p>   
              <div>
              <a href="https://laravel.com/" class="watchs">Click To Go To The Website</a>
             </div>
            </div>
          </div>
        </div>
      </div>
  
      <!----------------------laravel-web end-------------------------->
      <!------------------------laravel end------------------------------>
      <!------------------------website-start-------------------->
      <div class="text-center mb-4 ">
        <h2 class="section-five-title">مواقع قد تساعدك في رحلتك لتعلم البرمجه</h2>
      </div>

      <!----------------------websit-start-------------------------->
      <div class="container my-4">
        <!----------------- Card-1 ------------------->
        <div class="carddd  position-relative" >
          <img class="direction-icons  topp-right" src="imgs/programming/responsive-design.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-10 grap-details">
              <p class="mb-1 fs-4 web" >W3Schools موقع</p>   
              <div>
              <a href="https://www.w3schools.com/" class="watchs">Click To Go To The Website</a>
             </div>
            </div>
          </div>
        </div>
      </div>

      <div class="container my-4">
        <!----------------- Card-2 ------------------->
        <div class="carddd   position-relative" >
          <img class="direction-icons  topp-right" src="imgs/programming/responsive-design.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-10 grap-details">
              <p class="mb-1 fs-4 web" >Stack OverFlow موقع</p>   
              <div>
              <a href="https://stackoverflow.com/" class="watchs">Click To Go To The Website</a>
             </div>
            </div>
          </div>
        </div>
      </div>
       <!------------------------website-end------------------->
 <!------------------ Logout Start ---------------->
<div class="container-fluid position-relative pt-5 wow fadeInUp logout" data-wow-delay="0.1s" style="z-index: 1;">
  <div class="container">
      <div class=" p-5" style="background-color: #CC8EB1;">
<form class="mx-auto" style="max-width: 600px;" action="http://localhost/progDesign_project/progDesign/Login.php" method="post">              <div class="input-group">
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
