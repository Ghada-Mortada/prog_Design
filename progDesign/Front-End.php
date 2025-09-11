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
    <link rel="stylesheet" href="css/front-end.css">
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
                    <a href="Front-End.php" class="dropdown-item active">Front-End page</a>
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
    
     <!----------------------  Start Header ----------------------------  -->
     <div class="header">
        <div class=".containerr">
        <img class="imgs top-left" src="imgs/programming/f-1.png" >
        <img class="imgs top-right" src="imgs/programming/f-3.png" >
        <img class="imgs bottom-left" src="imgs/programming/f-2.png">
        <img  class="imgs bottom-right"src="imgs/programming/f-4.png">
       </div>
      </div>
      <!---------------- Header End----------->

      <!------------------Front-end Development start-------------------->
      <div class="container-fluid-row py-5 wow fadeInUp " data-wow-delay="0.1s">
        <div class="container " >
            <div class="row g-5">
                <div class="col-lg-5 img">
                    <div class="position-relative h-100 ">
                        <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s" src="imgs/programming/front-end development.png" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="section-one-title mb-4">
                        <h4 class="display-5 mb-0 fs-2"style="font-weight: bold;"><span style="color: #CC8EB1;"> (Front-end Development)</span> ماهو تطوير الواجهه الاماميه؟</h4>
                    </div> 
                   <p class="mb-4 fs-5  bold text-dark" style="direction:rtl; font-size: 20px; font-weight: bold;">يعتبر تطوير الواجهة الأمامية فرعًا من تطوير مواقع وتطبيقات الويب يُركز على الجوانب البصرية والوظيفية لأي موقع أو تطبيق ويب، وهو يتضمن برمجة الجزء الأمامي 
                    (front-end) أو جانب العميل (client-side) باستخدام لغات مثل HTML، CSS، وJavaScript،
                     بالإضافة إلى أطر العمل (Frameworks) والمكتبات (Libraries) التي تجعل عملية التطوير أسهل وأسرع. باختصار، فإن كل ما يظهر لك في أي موقع ويب من أزرار أو صور أو نصوص هو ناتج عمل مطور الواجهة الأمامية الذي
                      قام بتنفيذ هذا الموقع.</p>
                </div>
            </div>
        </div>
    </div>
  <hr>
       <!------------------Front-end Development End-------------------->

       <!------------------------Basic Languages start------------------->

       <div class="container my-5">
        <div class="text-center mb-4">
          <span class="section-two-title">Basic Languages</span>
        </div>
        <div class="row text-center">
          <div class="col-12 col-sm-6 col-md-4 mb-3">
            <div class="icon-card">
              <img class="card" src="imgs/programming/html.png" alt="HTML">
              <img class="num" src="imgs/programming/number-1.png">
              <div class="icon-title">HTML</div>
            </div>
          </div>
          <div  class="col-12 col-sm-6 col-md-4 mb-3">
            <div class="icon-card">
              <img class="card" src="imgs/programming/css.png" alt="CSS">
              <img class="num"  src="imgs/programming/number-2.png">
              <div class="icon-title">CSS</div>
            </div>
          </div>
          <div  class="col-12 col-sm-6 col-md-4 mb-3">
            <div class="icon-card">
              <img class="card" src="imgs/programming/js.png" alt="JavaScript">
              <img class="num"  src="imgs/programming/number-3.png">
              <div class="icon-title">JavaScript</div>
            </div>
          </div>
        </div>
      </div>
       <!------------------------Basic Languages end------------------->

       <!------------------HTML start------------->
       <div class="text-center mb-4">
        <h2 class="section-three-title">HTML</h2>
        <p class="fs-4"  style="font-weight: bold;">HTML is the standard markup language for</p>
        <p class="fs-4"  style="font-weight: bold;">Web pages.</p>
        <p class="fs-4"  style="font-weight: bold;">With HTML you can create your own Website.</p>
      </div>

      <div class="container my-5">
        <!----------------- First Card ------------------->
        <div class="cardd position-relative">
          <img class="direction-icons  topp-right" src="imgs/programming/arrows.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/programming/ehzero.png" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Osama Mohamed. Elzero</h5>
              <p class="mb-1 fs-5 na" >اشهر مبرمج مصري على السوشيال ميديا و لديه موقع خاص به Elzero web school</p>
              <p class="na fs-5" >عدد الفيديوهات: 37 فيديو <br> مدة الدورة: يتم مشاهدتها على 3 اسابيع</p>
              <div>
              <a href="videos.php?id=13" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
              <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
              <!-- <a href="https://www.youtube.com/playlist?list=PLDoPjvoNmBAw_t_XWUFbBX-c9MafPk9ji" class="watch">Move To Watch</a> -->
             </div>
            </div>
          </div>
        </div>
    
        <!------------- Second Card ------------------->
        <div class="cardd position-relative">
          <img class="direction-icons topp-right" src="imgs/programming/arrows.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/programming/novil.jpg" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name"  style="font-weight: bold;">Abdelrahman Gamal</h5>
              <p class="mb-1 fs-5 na">من اشهر المبرمجين المصريين و لديه موقع يسمى اكاديميه Novil</p>
              <p class="na fs-5">عدد الفيديوهات: فيديو واحد <br> مدة الفيديو: 1:39</p>
              <div>
              <a href="https://www.youtube.com/watch?v=q3yFo-t1ykw" class="watch">Move To Watch</a>
              </div>
            </div>
          </div>
        </div>
      </div>
       <!------------------HTML end------------->

       <!-------------------Css start----------------->
       <div class="text-center mb-4">
        <h2 class="section-three-title">CSS</h2>
        <p class="fs-4" style="font-weight: bold;">CSS is the language we use to style an HTML document.</p>
        <p class="fs-4"  style="font-weight: bold;">CSS describes how HTML elements should be displayed.</p>
        <p class="fs-4"  style="font-weight: bold;">This tutorial will teach you CSS from basic to advanced.</p>
      </div>
      
      <div class="container my-5">
        <!----------------- First Card ------------------->
        <div class="cardd position-relative">
          <img class="direction-icons  topp-right" src="imgs/programming/arrows.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/programming/ehzero.png" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Osama Mohamed. Elzero</h5>
              <p class="mb-1 fs-5 na" >اشهر مبرمج مصري على السوشيال ميديا و لديه موقع خاص به Elzero web school</p>
              <p class="na fs-5" >عدد الفيديوهات: 88 فيديو <br> مدة الدورة: يتم مشاهدتها على 8 اسابيع</p>
              <div>
              <a href="videos.php?id=14" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
              <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
              <!-- <a href="https://www.youtube.com/playlist?list=PLDoPjvoNmBAzjsz06gkzlSrlev53MGIKe" class="watch">Move To Watch</a> -->
             </div>
            </div>
          </div>
        </div>
    
        <!------------- Second Card ------------------->
        <div class="cardd position-relative">
          <img class="direction-icons topp-right" src="imgs/programming/arrows.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/programming/novil.jpg" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name"  style="font-weight: bold;">Abdelrahman Gamal</h5>
              <p class="mb-1  fs-5 na">من اشهر المبرمجين المصريين و لديه موقع يسمى اكاديميه Novil</p>
              <p class="na fs-5" >عدد الفيديوهات: 52 فيديو <br> مدة الدورة: يتم مشاهدتها على 4 اسابيع</p>
              <div>
              <a href="videos.php?id=15" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
              <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
              <!-- <a href="https://www.youtube.com/watch?v=_QO55W7KPmI&list=PLknwEmKsW8Os7rKViMCL8x6irVJT7McSS" class="watch">Move To Watch</a> -->
              </div>
            </div>
          </div>
        </div>
      </div>

       <!-------------------Css end----------------->
       <!----------------- Html , css start------------------->
       <div class="text-center mb-4">
        <span class="section-four-title">HTML & CSS تجميعه دورات عن</span>
      </div>

         <div class="container my-5">
        <!-----------------  Card-1 ------------------->
        <div class="cardd position-relative course">
          <img class="direction-icons  topp-right" src="imgs/programming/all-course.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/programming/Codezilla.png" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Codezilla</h5>
              <p class="mb-1 fs-5 na" >  يعتبر من اشهر المبرمجين على السوشيال ميديا و لديه موقع يسمى 
                Codezilla</p>
                <p class="na fs-5">عدد الفيديوهات: فيديو واحد <br> مدة الفيديو: 2:49:10</p>
                <div>
              <a href="https://www.youtube.com/watch?v=aHzw_8wWl48&t=19s" class="watch">Move To Watch</a>
             </div>
            </div>
          </div>
                     <!---------------------card-2----------------->
            <div class="row align-items-center">
              <div class="col-md-2 text-center">
                <img  class="profile-img" src="imgs/programming/yehia tech.png" alt="Profile">
              </div>
              <div class="col-md-10 grap-details">
                <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >yehia tech</h5>
                <p class="mb-1 fs-5 na" >  يعتبر من اشهر المبرمجين في هذا المجال و لديه
                  صفحه على Youtube تسمى  Yehia Tech
                  </p>
                  <p class="na fs-5">عدد الفيديوهات: فيديو واحد <br> مدة الفيديو: 1:24:10</p>
                  <div>
                <a href="https://www.youtube.com/watch?v=Pwatx1n1Ws0" class="watch">Move To Watch</a>
               </div>
              </div>
            </div>
        </div>

        <!----------------- Html , css end------------------->

        <!------------------------- Java script start---------------------------->
        <div class="text-center mb-4">
          <h2 class="section-three-title">Java Script</h2>
          <p class="fs-4"  style="font-weight: bold;">JavaScript is the world's most popular programming language.</p>
          <p class="fs-4"  style="font-weight: bold;">JavaScript is the programming language of the Web.</p>
          <p class="fs-4"  style="font-weight: bold;">JavaScript is easy to learn.</p>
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
                <p class="na fs-5" >عدد الفيديوهات: 188 فيديو <br> مدة الدورة: يتم مشاهدتها على 22 اسابيع</p>
                <div>
                <a href="videos.php?id=16" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
                <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
                <!-- <a href="https://www.youtube.com/watch?v=GM6dQBmc-Xg&list=PLDoPjvoNmBAx3kiplQR_oeDqLDBUDYwVv&index=2" class="watch">Move To Watch</a> -->
               </div>
              </div>
            </div>
          </div>
        </div>
         <!------------------------- Java script end---------------------------->

         <!------------------------Html , Css , JS-------------------------->
         <div class="text-center mb-4">
          <span class="section-four-title">HTML & CSS & JS انشاء موقع باستخدام</span>
        </div>
         <!----------------- Card ------------------->
         <div class="cardd position-relative">
          <img class="direction-icons  topp-right" src="imgs/programming/courses.png" alt="icon" >
          <div class="row align-items-center">
            <div class="col-md-2 text-center">
              <img  class="profile-img" src="imgs/programming/Codezilla.png" alt="Profile">
            </div>
            <div class="col-md-10 grap-details">
              <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Codezilla </h5>
              <p class="mb-1fs-5 na" >  يعتبر من اشهر المبرمجين على السوشيال ميديا و لديه موقع يسمى 
                Codezilla</p>
                <p class="na fs-5">عدد الفيديوهات: فيديو واحد <br> مدة الفيديو: 6:10:17</p>
              <div>
              <a href="https://www.youtube.com/watch?v=PRBO40Lpa18" class="watch">Move To Watch</a>
             </div>
            </div>
          </div>
        </div>
      </div>
      <hr>
         <!---------------------------END-------------------->


      <!------------------------Frame-work Languages start------------------->

      <div class="container my-5">
        <div class="text-center mb-4">
          <span class="section-two-title">Frame Work</span>
        </div>
        <div class="row text-center">
          <div class="col-12 col-sm-6 col-md-4 mb-3">
            <div class="icon-card">
              <img class="card" src="imgs/programming/jquery.png" alt="jquery">
              <img class="num" src="imgs/programming/number-1.png">
              <div class="icon-title">jquery</div>
            </div>
          </div>
          <div  class="col-12 col-sm-6 col-md-4 mb-3">
            <div class="icon-card">
              <img class="card" src="imgs/programming/bootstrap.png" alt="Bootsrap">
              <img class="num"  src="imgs/programming/number-2.png">
              <div class="icon-title">Bootsrap</div>
            </div>
          </div>
          <div  class="col-12 col-sm-6 col-md-4 mb-3">
            <div class="icon-card">
              <img class="card" src="imgs/programming/react.png" alt="React.js">
              <img class="num"  src="imgs/programming/number-3.png">
              <div class="icon-title">React.js</div>
            </div>
          </div>
        </div>
      </div>
       <!------------------------Frame-work Languages end------------------->

       <!------------------------- Jquery start---------------------------->
       <div class="text-center mb-4">
        <h2 class="section-three-title">Jquery</h2>
        <p class="fs-4"  style="font-weight: bold;">jQuery is a JavaScript Library.</p>
        <p class="fs-4"  style="font-weight: bold;">jQuery greatly simplifies JavaScript programming.</p>
        <p class="fs-4"  style="font-weight: bold;">jQuery is easy to learn.</p>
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
              <p class="na fs-5" >عدد الفيديوهات: 53 فيديو <br> مدة الدورة: يتم مشاهدتها على مدار اسبوعين</p>
              <div>
              <a href="videos.php?id=17" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
              <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
              <!-- <a href="https://www.youtube.com/playlist?list=PLDoPjvoNmBAwXDFEEpc8TT6MFbDAC5XNB" class="watch">Move To Watch</a> -->
             </div>
            </div>
          </div>
        </div>
      </div>
       <!------------------------- Jquery end---------------------------->

       <!--------------------------BootStrap start---------------------------->
       <div class="text-center mb-4">
        <h2 class="section-three-title">BoootStrap</h2>
        <p class="fs-4"  style="font-weight: bold;">Bootstrap 4 is a newer version of Bootstrap, which is the</p>
        <p class="fs-4"  style="font-weight: bold;">most popular HTML, CSS, and JavaScript framework for</p>
        <p class="fs-4"  style="font-weight: bold;">developing responsive, mobile-first websites.</p>
        <p class="fs-4"  style="font-weight: bold;">Bootstrap 4 is completely free to download and use!</p>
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
              <p class="na fs-5" >عدد الفيديوهات: 12 فيديو <br> مدة الدورة: يتم مشاهدتها على مدار اسبوع</p>
              <div>
              <a href="videos.php?id=18" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
              <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
              <!-- <a href="https://www.youtube.com/watch?v=9mdGUKFu5OQ&list=PLDoPjvoNmBAyvm7f--dc6XqkpfDcen_vQ" class="watch">Move To Watch</a> -->
             </div>
            </div>
          </div>
        </div>
      </div>
       <!------------------------- BoootStrap end---------------------------->

<!------------------------- React start---------------------------->
<div class="text-center mb-4">
  <h2 class="section-three-title">React.JS</h2>
  <p class="fs-4"  style="font-weight: bold;">React is a JavaScript library for building user interfaces.</p>
  <p class="fs-4"  style="font-weight: bold;">React is used to build single-page applications.</p>
  <p class="fs-4"  style="font-weight: bold;">React allows us to create reusable UI components.</p>
</div>

<div class="container my-5">
  <!----------------- Card ------------------->
  <div class="cardd position-relative">
    <img class="direction-icons  topp-right" src="imgs/programming/arrows.png" alt="icon" >
    <div class="row align-items-center">
      <div class="col-md-2 text-center">
        <img  class="profile-img" src="imgs/programming/yehia tech.png" alt="Profile">
      </div>
      <div class="col-md-10 grap-details">
        <h5 class="mb-1 fs-4 name" style="font-weight: bold;" >Yehia tech</h5>
        <p class="mb-1 fs-5 na" >  يعتبر من اشهر المبرمجين في هذا المجال و لديه
          صفحه على Youtube تسمى  Yehia Tech
          </p>
          <p class="na fs-5">عدد الفيديوهات: فيديو واحد <br> مدة الفيديو: 1:36:50</p>
        <div>
        <a href="https://www.youtube.com/watch?v=fJSFus0pxZI&list=PL8q8h6vqfkSVeuw14BwrtJRIg3tAwq0ds" class="watch">Move To Watch</a>
       </div>
      </div>
    </div>
  </div>
</div>
 <!-------------------------React end---------------------------->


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
