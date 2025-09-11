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
    <link rel="stylesheet" href="css/graphic.css">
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
                <a href="#" class="nav-link dropdown-toggle " data-bs-toggle="dropdown">Programming</a>
                <div class="dropdown-menu m-0">
                    <a href="Front-End.php" class="dropdown-item ">Front-End page</a>
                    <a href="Back-End.php" class="dropdown-item">Back_End page </a>
                </div>
            </div>
            <a href="Graphic.php" class="nav-item nav-link active">Graphic</a>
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

     <!----------------------  Start Header ----------------------------  -->
     <div class="header">
        <div class=".containerr">
        <img class="imgs top-left" src="imgs/photos/gra1.png" >
        <img class="imgs top-right" src="imgs/photos/gra2.png" >
        <img class="imgs bottom-left" src="imgs/photos/gra3.png">
        <img  class="imgs bottom-right"src="imgs/photos/gra4.png">
       </div>
      </div>
      <!---------------- Header End----------->                

      <!----------------------Languages start----------------->
      <section class="graph-details">
        <div class="details">
            <div class="details-top">
                <img src="imgs/photos/graph1.png" alt="">
                <p>01</p>
            </div>
            <div class="details-bottom">
                <a href="">Photoshop</a>
            </div>
        </div> 
        <div class="details">
            <div class="details-top">
                <img src="imgs/photos/graph2.png" alt="">
                <p>02</p>
            </div>
            <div class="details-bottom">
                <a href="">lllustrator</a>
            </div>
        </div>
        <div class="details">
            <div class="details-top">
                <img src="imgs/photos/graph3.png" alt="">
                <p>03</p>
            </div>
            <div class="details-bottom">
                <a href="">Aftereffect</a>
            </div>
        </div>
        <div class="details">
            <div class="details-top">
                <img src="imgs/photos/graph4.png" alt="">
                <p>04</p>
            </div>
            <div class="details-bottom">
                <a href="">Premiere</a>
            </div>
        </div>
    </section>
      <!----------------------Languages end----------------->
      
       <!------------------PhotoShop start------------->
       <div class="text-center mb-4">
        <h2 class="section-three-title">PhotoShop </h2>
        <p class="fs-3"  style="font-weight: bold;">تم تجميع افضل الدورات لتعلم برنامج الفوتشوب والاحتراف به يمكنك الاختيار من بينها الأنسب لك </p>

      </div>

      <div class="container my-5">
        <!----------------- First Card ------------------->
        <div class="cardd position-relative">
          <img class="direction-icons  topp-right" src="imgs/programming/arrows.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/photos/mostafa makaram.png" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Mostafa Makram</h5>
              <p class="mb-1 fs-5 na" >يعتبر من افضل معلمين الجرافيك قام بعمل دورة لبرنامج الفوتشوب تحتوي علي البدء في الأساسيات ثم التأهيل الي سوق العمل للاحتراف  </p>
              <p class="na fs-5" >عدد الفيديوهات: 26 فيديو <br>مدة الفيديو       :   تتراوح ما بين 20 و 30 دقيقة
                <br> الدورة: يتم مشاهدتها فى 6 ساعات</p>
              <div>
              <a href="videos.php?id=1" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>

        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->

              <!-- <a href="https://youtube.com/playlist?list=PLZ5zEGbaMXXWsB4rL674dSs3K4B_95pOk&si=tmfb4gMm-N6P9s_F" class="watch">Move To Watch</a> -->
             </div>
             
            </div>
          </div>
        </div>
    
        <!------------- Second Card ------------------->
        <div class="cardd position-relative">
          <img class="direction-icons topp-right" src="imgs/programming/arrows.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/photos/nour.png" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name"  style="font-weight: bold;">Nour Design</h5>
              <p class="mb-1 fs-5 na">يعتبر من افضل مصممين الجرافيك قام بعمل دورة لبرنامج الفوتشوب تحتوي علي البدء في الأساسيات  للمبتدئين كبداية سليمة لهم</p>
              <p class="na fs-5" >عدد الفيديوهات: 12 فيديو <br>مدة الفيديو       :   تتراوح ما بين 25 و 30 دقيقة
                <br> الدورة: يتم مشاهدتها فى 8 ساعات</p>
              <div>
              <a href="videos.php?id=4" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
              <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->

              <!-- <a href="https://youtube.com/playlist?list=PL3u1QOo0h2a4vvznkkBdVKkRHvNTHXp9G&si=58tDfIc3KRlbqpNF" class="watch">Move To Watch</a> -->
              </div>
            </div>
          </div>
        </div>
        <!----------------------------thrid card---------------->
        <div class="cardd position-relative">
            <img class="direction-icons topp-right" src="imgs/programming/all-course.png" alt="icon" >
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <img  class="profile-img" src="imgs/photos/amr.png" alt="Profile">
              </div>
              <div class="col-md-10 grap-details">
                <h5 class="mb-1 fs-4 name"  style="font-weight: bold;">Amr atalla</h5>
                <p class="mb-1 fs-5 na">يعتبر من المصممين الجيدين في عالم الجرافيك قام بعمل مراجعة سريعة لكل لاساسيات البرنامج </p>
                <p class="na fs-5" >مدة الفيديو :  2:29:22</p>
                <div>
                <a href="https://youtu.be/yD66BBLtcM8?si=gAPpAZbCAAEAlmX- " class="watch">Move To Watch</a>
                </div>
              </div>
            </div>
          </div>
      </div>
      
       <!------------------PhotoShop end------------->

       <!-------------------lllustrator start----------------->
       <div class="text-center mb-4">
        <h2 class="section-three-title">lllustrator</h2>
        <p class="fs-3" style="font-weight: bold;">تم تجميع افضل الدورات لتعلم برنامج الاليستريتور والاحتراف به يمكنك الاختيار من بينها الأنسب لك </p>
      </div>
    
      <div class="container my-5">
        
         <!----------------- First Card ------------------->
         <div class="cardd position-relative">
            <img class="direction-icons  topp-right" src="imgs/programming/arrows.png" alt="icon" >
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <img  class="profile-img" src="imgs/photos/mostafa makaram.png" alt="Profile">
              </div>
              <div class="col-md-10 grap-details">
                <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Mostafa Makram</h5>
                <p class="mb-1 fs-5 na" >يعتبر من افضل معلمين الجرافيك قام بعمل دورة لبرنامج الفوتشوب تحتوي علي البدء في الأساسيات ثم التأهيل الي سوق العمل للاحتراف  </p>
                <p class="na fs-5" >عدد الفيديوهات: 26 فيديو <br>مدة الفيديو       :   تتراوح ما بين 10 و 15 دقيقة
                  <br> الدورة: يتم مشاهدتها فى 4 ساعات</p>
                <div>
                <a href="videos.php?id=6" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>

                <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->

                <!-- <a href="https://youtube.com/playlist?list=PLZ5zEGbaMXXVg7zXIEqOqHHFOxX3PO0tU&si=XsQr5QxwXbiaNW5L" class="watch">Move To Watch</a> -->
               </div>
              </div>
            </div>
          </div>
    
        <!------------- Second Card ------------------->
        <div class="cardd position-relative">
          <img class="direction-icons topp-right" src="imgs/programming/arrows.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/photos/amr.png" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name"  style="font-weight: bold;">Amr atalla</h5>
              <p class="mb-1  fs-5 na">يعتبر من المصممين الجيدين في عالم الجرافيك قام بعمل دورة لبرنامج الاليستريتور  تحتوي علي البدء في الأساسيات  للمبتدئين كبداية سليمة لهم 
            </p>
              <p class="na fs-5" >عدد الفيديوهات: 30 فيديو <br>مدة الفيديو       :   تتراوح ما بين 20 و 40 دقيقة
                <br> الدورة: يتم مشاهدتها فى 6 ساعات</p>
              <div>
              <a href="videos.php?id=7" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
                <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->

              <!-- <a href="https://youtube.com/playlist?list=PLg9ps5Gu0MiC_T2Spv3tMmmQjhpCrKC7Z&si=65wy3pAnZ-YZtPf7" class="watch">Move To Watch</a> -->
              </div>
            </div>
          </div>
        </div>
         <!----------------------------thrid card---------------->
         <div class="cardd position-relative">
            <img class="direction-icons topp-right" src="imgs/programming/all-course.png" alt="icon" >
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <img  class="profile-img" src="imgs/photos/Ahmed_Ghazzaly.png" alt="Profile">
              </div>
              <div class="col-md-10 grap-details">
                <h5 class="mb-1fs-4 name"  style="font-weight: bold;">Ahmed Ghazzaly</h5>
                <p class="mb-1  fs-5 na ">يعتبر من المصممين الجيدين في عالم الجرافيك قام بعمل مراجعة سريعة لكل لاساسيات البرنامج وقسمها الي جزئين  
                </p>
                <p class="na fs-5" > مدة الفيديو  الأول:   28:34<br> مدة الفيديو  الثانى:13:33</p>
                 <div >
                    <a href="https://youtu.be/YYDAj9npEGU?si=Bep5fxbHLXxsh2fM" class="watch">Move To Video 1</a>
                    </div>
                    <br>
                    <div>
                    <a href="https://youtu.be/ZyZ2MYq53MQ?si=uRHgG4nBJVP714fU" class="watch">Move To Video 2</a>
                    </div>
                </div>
              </div>
            </div>
          </div>
      </div>

       <!-------------------lllustrator end----------------->


        <!-------------------Aftereffect start----------------->
        <div class="text-center mb-4">
            <h2 class="section-three-title">Aftereffect</h2>
            <p class="fs-3" style="font-weight: bold;">تم تجميع افضل الدورات لتعلم برنامج الافترافيكت والاحتراف به يمكنك الاختيار من بينها الأنسب لك</p>
          </div>
          
          <div class="container my-5">
            
             <!----------------- First Card ------------------->
             <div class="cardd position-relative">
                <img class="direction-icons  topp-right" src="imgs/programming/arrows.png" alt="icon" >
                <div class="row align-items-center">
                  <div class="col-md-2 text-center">
                    <img  class="profile-img" src="imgs/photos/mostafa makaram.png" alt="Profile">
                  </div>
                  <div class="col-md-10 grap-details">
                    <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Mostafa Makram</h5>
                    <p class="mb-1 fs-5 na" >يعتبر من افضل معلمين الجرافيك قام بعمل دورة لبرنامج الفوتشوب تحتوي علي البدء في الأساسيات ثم التأهيل الي سوق العمل للاحتراف  </p>
                    <p class="na fs-5" >عدد الفيديوهات: 26 فيديو <br>مدة الفيديو       :   تتراوح ما بين 10 و 15 دقيقة
                      <br> الدورة: يتم مشاهدتها فى 7 ساعات</p>
                    <div>
                    <a href="videos.php?id=9" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
                <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->

                    <!-- <a href="https://youtube.com/playlist?list=PLZ5zEGbaMXXWaWA35YyocBd5djZPLaTsX&si=VXEJynd4FO2q6b7s" class="watch">Move To Watch</a> -->
                   </div>
                  </div>
                </div>
              </div>
        
            <!------------- Second Card ------------------->
            <div class="cardd position-relative">
              <img class="direction-icons topp-right" src="imgs/programming/arrows.png" alt="icon" >
              <div class="row align-items-center">
                <div class="col-md-2 text-center">
                  <img  class="profile-img" src="imgs/photos/amr.png" alt="Profile">
                </div>
                <div class="col-md-10 grap-details">
                  <h5 class="mb-1 fs-4 name"  style="font-weight: bold;">Amr atalla</h5>
                  <p class="mb-1 fs-5 na">يعتبر من المصممين الجيدين في عالم الجرافيك قام بعمل دورة لبرنامج الاليستريتور  تحتوي علي البدء في الأساسيات  للمبتدئين كبداية سليمة لهم 
                </p>
                  <p class="na fs-5" >عدد الفيديوهات: 20 فيديو <br>مدة الفيديو       :   تتراوح ما بين 20 و 40 دقيقة
                    <br> الدورة: يتم مشاهدتها فى 5 ساعات</p>
                  <div>
                  <a href="videos.php?id=10" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
                <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->

                  <!-- <a href="https://youtube.com/playlist?list=PLg9ps5Gu0MiANa46_HgzOibsysnBZRtPx&si=BP5KhVXD87vQKsV_" class="watch">Move To Watch</a> -->
                  </div>
                </div>
              </div>
            </div>
             <!----------------------------thrid card---------------->
             <div class="cardd position-relative">
                <img class="direction-icons topp-right" src="imgs/programming/courses.png" alt="icon" >
                <div class="row align-items-center">
                  <div class="col-md-2 text-center">
                    <img  class="profile-img" src="imgs/photos/Mohamed_Esmail.png" alt="Profile">
                  </div>
                  <div class="col-md-10 grap-details">
                    <h5 class="mb-1 fs-4 name"  style="font-weight: bold;">Mohamed Esmail</h5>
                    <p class="mb-1 fs-5 na ">لديه قناة بها فيديوهات قصيرة لشرح البرنامج ستساعدك علي اختراف البرنامج 
                    </p>
                    <div>
                    <a href="https://youtube.com/@m-ismail?si=S8CiUci3s4sSsM2Z " class="watch">Move To Channel</a>
                    </div>
                  </div>
                </div>
              </div>
          </div>
    
           <!-------------------Aftereffect end----------------->
           
        <!-------------------Premiere start----------------->
        <div class="text-center mb-4">
            <h2 class="section-three-title">Premiere</h2>
            <p class="fs-3" style="font-weight: bold;">تم تجميع افضل الدورات لتعلم برنامج البريمير والاحتراف به يمكنك الاختيار من بينها الأنسب لك </p>
          </div>
          
          <div class="container my-5">
            
             <!----------------- First Card ------------------->
             <div class="cardd position-relative">
                <img class="direction-icons  topp-right" src="imgs/programming/arrows.png" alt="icon" >
                <div class="row align-items-center">
                  <div class="col-md-2 text-center">
                    <img  class="profile-img" src="imgs/photos/mostafa makaram.png" alt="Profile">
                  </div>
                  <div class="col-md-10 grap-details">
                    <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Mostafa Makram</h5>
                    <p class="mb-1  fs-5 na" >يعتبر من افضل معلمين الجرافيك قام بعمل دورة لبرنامج الفوتشوب تحتوي علي البدء في الأساسيات ثم التأهيل الي سوق العمل للاحتراف  </p>
                    <p class="na fs-5" >عدد الفيديوهات: 26 فيديو <br>مدة الفيديو       :   تتراوح ما بين 25 و 15 دقيقة
                      <br> الدورة: يتم مشاهدتها فى 6 ساعات</p>
                    <div>
                    <a href="videos.php?id=11" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
                <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->

                    <!-- <a href="https://youtube.com/playlist?list=PLZ5zEGbaMXXXAr0Kz16KjinCUT7gvSqHY&si=WHgS4u6FVD_FYVR0" class="watch">Move To Watch</a> -->
                   </div>
                  </div>
                </div>
              </div>
        
            <!------------- Second Card ------------------->
            <div class="cardd position-relative">
              <img class="direction-icons topp-right" src="imgs/programming/arrows.png" alt="icon" >
              <div class="row align-items-center">
                <div class="col-md-2 text-center">
                  <img  class="profile-img" src="imgs/photos/amr.png" alt="Profile">
                </div>
                <div class="col-md-10 grap-details">
                  <h5 class="mb-1 fs-4 name"  style="font-weight: bold;">Amr atalla</h5>
                  <p class="mb-1 fs-5  na">يعتبر من المصممين الجيدين في عالم الجرافيك قام بعمل دورة لبرنامج الاليستريتور  تحتوي علي البدء في الأساسيات  للمبتدئين كبداية سليمة لهم 
                </p>
                  <p class="na fs-5" >عدد الفيديوهات: 28 فيديو <br>مدة الفيديو       :   تتراوح ما بين 20 و15 دقيقة
                    <br> الدورة: يتم مشاهدتها فى 7 ساعات</p>
                  <div>
                  <a href="videos.php?id=12" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
                <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->

                  <!-- <a href="https://youtube.com/playlist?list=PLg9ps5Gu0MiDSuyZDiQycCJdjTiWNPjxI&si=Bl59ChGVY8HyGPTL" class="watch">Move To Watch</a> -->
                  </div>
                </div>
              </div>
            
            </div>
             <!----------------------------thrid card---------------->
             <div class="cardd position-relative">
                <img class="direction-icons topp-right" src="imgs/programming/courses.png" alt="icon" >
                <div class="row align-items-center">
                  <div class="col-md-2 text-center">
                    <img  class="profile-img" src="imgs/photos/Ahmed_Abo_Zaid.png" alt="Profile">
                  </div>
                  <div class="col-md-10 grap-details">
                    <h5 class="mb-1 fs-4 name"  style="font-weight: bold;">Ahmed Abo Zaid</h5>
                    <p class="mb-1 fs-5  na ">من افضل الأشخاص لتعلم أي شيء قام بعمل فيديو لشرح اساسيات البرنامج في فيديوهين كمراجعة بسيطة </p>
                    <p class="na fs-5" > مدة الفيديو  الأول:   47:02<br> مدة الفيديو  الثانى14:30 </p>

                    <div>
                    <a href="https://youtu.be/Gy46eYYI5KA?si=bA5ZFIbSyGqDGNXH" class="watch">Move To Video 1</a>
                    </div>
                    <br>
                    <div>
                    <a href="https://youtu.be/sm51PAGPPPM?si=jBbQo1IIMqKfoQim" class="watch">Move To Video 2</a>
                    </div>
                  </div>
                </div>
              </div>
          </div>
          
    
           <!-------------------Premiere end----------------->
                  

<!------------------ Logout Start ---------------->
<div class="container-fluid position-relative pt-5 wow fadeInUp logout" data-wow-delay="0.1s" style="z-index: 1;">
  <div class="container">
      <div class=" p-5" style="background-color: #CC8EB1;">
          <form class="mx-auto" style="max-width: 600px;" action="http://localhost/progDesign_project/progDesign/Login.php" method="post">
              <div class="input-group">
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
