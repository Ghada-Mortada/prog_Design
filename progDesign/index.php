<?php
require "../admin-pure/functions/connect.php";

?>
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
    <link rel="stylesheet" href="css/home.css">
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
            <a href="Home.php" class="nav-item nav-link active">Home</a>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Programming</a>
                <div class="dropdown-menu m-0">
                    <a href="Front-End.php" class="dropdown-item ">Front-End page</a>
                    <a href="Back-End.php" class="dropdown-item">Back_End page </a>
                </div>
            </div>
            <a href="Graphic.php" class="nav-item nav-link">Graphic</a>
            <a href="Technology.php" class="nav-item nav-link">Technology</a>
            <a href="About-us.php" class="nav-item nav-link ">About US</a>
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
  
   
   
     <!-- Panner -->
     <section class="panner">
        <img src="imgs/Panner/home panner.png" alt="">
        <div class="panner-details">
        <h1>Start your journey </h1>
        <p>in top fields in Education Technology</p>
        <!-- <div class="panner-input">
            <input type="text">
            <img src="imgs/photos/search.png" alt="">
        </div> -->
        </div>
        <div class="panner-icons">
            <img src="imgs/photos/planner icon2.png" class="panner-icon2" alt="">
            <img src="imgs/photos/planner icon1.png" class="panner-icon1" alt="">
        </div>
    </section>

    <!-- Introdaction of technology -->
     <section class="education-technology">
        
        <div class="edua-img">
            <img src="imgs/photos/Education tech.png " alt="">
        </div>
        <div class="edua-details">
            <div class="edua-title">
                <p>تكنولوجيا التعليم</p>
                <img src="imgs/photos/technology tech icon.png" alt="">
            </div>
            <p>تعتبر تكنولوجيا التعليم من افضل المجالات للتعلم لانها تنقسم الي عدة مجالات مطلوية في سوق العمل  ومن امثلة هذه المجالات البرمجة والجرافيك وغيرها من المجالات ويمكن العمل بها من البيت او الانتقال للخارج وبسعر مقبول  ومن مواصفات خريجي هذا السم تصميم بيئات تعلم وموارد تعليمية رقمية ومساعدة ذوي الاحتياجات الخاصة وعمول مواقع الكترونية </p>
        </div>
     </section>

     <!-- Programming -->
      <section class="program">
        <div class="program-head">
        <p class="program-title">Programming</p>
        <p class="program-ti-de">تنقسم البرمجة لمجالات عديدة تم اختيار مجال تصميم وتطوير مواقع الويب لانه يعتبر من اشهر المجالات المطلوبة في سوق العمل فبعد الانتهاء من تعلم هذا المجال ستتمكن في بدء مسيرتك المهنية </p>
        </div>
        <div class="prog-langu">
            <div class="frontend">
                <p class="fr-title"> Frontend </p>
                <div class="front-row">
                    <p class="f1">H</p>
                    <p class="f2">Html</p>
                </div>
                <div class="front-row">
                    <p class="f1">C</p>
                    <p class="f2">Css</p>
                </div>
                <div class="front-row">
                    <p class="f1">J</p>
                    <p class="f2">Javascript</p>
                </div>
                <div class="front-row">
                    <p class="f1">R</p>
                    <p class="f2">React</p>
                </div>
                <hr>
            </div>
            <div class="backend">
                <p class="fr-title">Backend</p>
                <div class="front-row">
                    <p class="f1">P</p>
                    <p class="f2">Php</p>
                </div>
                <div class="front-row">
                    <p class="f1">S</p>
                    <p class="f2">Sql</p>
                </div>
                <div class="front-row">
                    <p class="f1">L</p>
                    <p class="f2">Laravel</p>
                </div>
                
            </div>
        </div>
    </section>

    <!-------------------------------------Graphic-------------------- -->
    <section>
        <div class="program-head graph">
            <p class="program-title">Graphic</p>
            <p class="program-ti-de">تم جمع افضل البرامج الشهيرة والمطلوبة في سوق العمل والتي تعتبر أساس للجرافيك وبعد الانتهاء من تعلمها سيكون لديك خبرات واسعة في عالم الجرافيك </p>
            </div>
            <div class="graphic">
                <div class="graphi">
                    <div class="gra">
                    <img src="imgs/photos/number-1.png" class="num1" alt="">
                    </div>
                    <img src="imgs/photos/graph1.png" class="pho1" alt="">
                    <p class="graph-tit">Photoshop</p>
                    <p class="graph-detial">يساعد برنامج الفوتشوب في تصميم البوسترات ورسم الأفكار المبدائية وتصميم الشعارات وإزالة الخلفيات من الصور واضافة التاثيرات</p>
                </div>
                <div class="graphi">
                    <div class="gra">
                    <img src="imgs/photos/number-2.png" class="num2"alt="">
                    </div>
                    <img src="imgs/photos/graph2.png" class="pho2" alt="">
                    <p class="graph-tit">lllustrator</p>
                    <p class="graph-detial">يساعد برنامج الاليستروتر علي تحويل الصورة الي فيكتور مما يقضي علي عيوب البكسلة كما يقوم برسم الاشكال والشخصيات لتحريكها داخل أي برنامج </p>
                </div>
                <div class="graphi">
                    <div class="gra">
                    <img src="imgs/photos/number-3.png" class="num3" alt="">
                    </div>
                    <img src="imgs/photos/graph3.png" class="pho3" alt="">
                    <p class="graph-tit">Aftereffect</p>
                    <p class="graph-detial">يساعد برنامج افترافيكت علي عمل فيديوهات متحركة قصيرة او عمل انيمشن فيمكن تصميم الرسومات والاشكال ببرنامج اليستريتور وتحركها في افترافيكت</p>
                </div>
                <div class="graphi">
                    <div class="gra">
                    <img src="imgs/photos/number-4.png" class="num4" alt="">
                    </div>
                    <img src="imgs/photos/graph4.png" class="pho4" alt="">
                    <p class="graph-tit">Premiere</p>
                    <p class="graph-detial">يساعد برنامج الفوتشوب في تصميم البوسترات ورسم الأفكار المبدائية وتصميم الشعارات وإزالة الخلفيات من الصور واضافة التاثيرات</p>
                </div>
            </div>

    </section>

    <!-- ---------------Technology -->
    <section>
        <div class="program-head graph">
            <p class="program-title">Technology</p>
            <p class="program-ti-de">هناك تخصصات اخري متاحة لسوق العمل غير الجرافيك والبرمجة منها برامج للتصميم التعليمي وبرامج ميكروسوفت اوفيس </p>
            </div>
            <div class="technology">
                <div class="tech">
                    <div class="tech-img">
                        <img src="imgs/photos/articulate.png" class="ar1" alt="">
                    </div>
                    <div class="tech-deta">
                        <p class="tech-tit arti">Articulate Storyline</p>
                        <p class="tech-details">يعتبر من افضل البرامج لتصميم برمجية تعليمية لما يحتوي من أدوات كثيرة للمساعدة في القيام بذلك</p>
                    </div>
                </div>
                <div class="tech">
                    <div class="tech-img">
                        <img src="imgs/photos/powerpoint1.png" class="po1" alt="">
                    </div>
                    <div class="tech-deta">
                        <p class="tech-tit">PowerPoint</p>
                        <p class="tech-details">يعتبر من اشهر البرامج في ميكروسوفت يوفر الأدوات الازمة لعمل عرض تقديمي </p>
                    </div>
                </div>
            </div>
    </section>

   <!------------------ Logout Start ---------------->
<div class="container-fluid position-relative pt-5 wow fadeInUp logout" data-wow-delay="0.1s" style="z-index: 1;">
    <div class="container">
        <div class=" p-5" style="background-color: #CC8EB1;">

        <form class="mx-auto" style="max-width: 600px;" action="http://localhost/progDesign_project/progDesign/Login.php" method="post">

    <div class="input-group">
        <input type="text" class="form-control border-white p-3" placeholder="Your Email">
        <button type="submit" class="btn btn-dark px-4">Log-Out</button>
    </div>
</form>
        </div>
    </div>
  </div>

  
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
  