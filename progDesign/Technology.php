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
    <link rel="stylesheet" href="css/technology.css">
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
            <a href="Graphic.php" class="nav-item nav-link">Graphic</a>
            <a href="Technology.php" class="nav-item nav-link active">Technology</a>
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
        <img class="imgs top-left" src="imgs/Technology/t-1.png" >
        <img class="imgs top-right" src="imgs/Technology/t-2.png" >
        <img class="imgs bottom-left" src="imgs/Technology/t-3.png">
        <img  class="imgs bottom-right"src="imgs/Technology/t-4.png">
       </div>
      </div>
      <!---------------- Header End----------->

      <!-----------------------Education start------------------------->
      <div class="text-center mb-4">
        <h2 class="section-one-title"> برامج التصميم التعليمى</h2>
        <p class="fs-4 "  style="font-weight: bold;">نستخدمها لإنشاء محتوى تعليمي متنوع بما في ذلك الدروس والمحاضرات </p>
        <p class="fs-4 "  style="font-weight: bold;">  يتيح البرنامج للمطورين إضافة نصوص وصور ومقاطع صوتية وفيديو ورسوم متحركه</p>
        <p class="fs-4 "  style="font-weight: bold;">وجذابة. وسنعرض لك مجموعة من افضل البرامج لمساعدتك </p>
      </div>
      <hr>
      <!-----------------------Education end------------------------->

       <!-----------------------------applications-one start--------------------------->
       <div class="container app-container">
        <div class="row">
            <div class="col-4 col-md-3 app-card">
                <img src="imgs/photos/co space.png" alt="Access">
                <p class="app-name">Co Space Edu</p>
            </div>
            <div class="col-4 col-md-3 app-card">
                <img src="imgs/photos/google-classroom.png" alt="PowerPoint">
                <p class="app-name">Google Classroom</p>
            </div>
            <div class="col-4 col-md-3 app-card">
                <img src="imgs/photos/adobe captivate.png" alt="Teams">
                <p class="app-name">Adobe Captivate</p>
            </div>
            <div class="col-4 col-md-3 app-card">
                <img src="imgs/photos/articulate storyline.png" alt="Word">
                <p class="app-name">Articulate Storyline</p>
            </div>
            <div class="col-4 col-md-3 app-card">
                <img src="imgs/photos/scratch.png" alt="Outlook">
                <p class="app-name">Scratch</p>
            </div>
            <div class="col-4 col-md-3 app-card">
                <img src="imgs/photos/blender.png" alt="OneDrive">
                <p class="app-name">Blender</p>
            </div>
            <div class="col-4 col-md-3 app-card">
                <img src="imgs/photos/quiz.png" alt="Excel">
                <p class="app-name">Quiz Creator</p>
            </div>
            <div class="col-4 col-md-3 app-card">
                <img src="imgs/photos/MIT App Inventor.png" alt="Publisher">
                <p class="app-name">MIT App Inventor</p>
            </div>
            <div class="col-4 col-md-3 app-card">
                <img src="imgs/photos/ispringsuite9_1.png" alt="OneNote">
                <p class="app-name">iSpring Suite</p>
            </div>
        </div>
    </div>
  <hr>
        <!-----------------------------applications-one end--------------------------->

        <!---------------------Courses-one start------------------>
      
      <div class="container my-5">
        <!----------------- First Card ------------------->
        <div class="card position-relative">
            <h2>Co Space Edu</h2>
            <div class="number">
                <img class="images" src="imgs/Technology/number-1 (1).png">
            </div>
          <p>
            هي أداة رائعة لإنشاء صور ثلاثية الأبعاد عبر الويب والتطبيق تتيح للطلاب إنشاء صور ثلاثية الأبعاد في بيئات الواقع الافتراضي والمعزز . يمكن بعد ذلك عرض الصور النهائية
             في الواقع الافتراضي باستخدام جهاز محمول باستخدام التطبيق (iOS | Android).


          </p>
                <div> 
                <a href="videos.php?id=25" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
                <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
                <!-- <a href="https://youtube.com/playlist?list=PLwVby6khJkrpdQ107slpx5qCmfyXidshc&si=5d1KZCnN7RYXr42Y" class="watch">Move To Watch</a> -->
               </div>
        </div>
        <br> 
        <!----------------- second Card ------------------->
        <div class="card position-relative">
            <h2>Google Classroom</h2>
            <div class="number">
                <img class="image" src="imgs/Technology/two (1).png">
            </div>
           <p>
            يسهِّل Classroom على المتعلّمين والمعلّمين 
            التواصل داخل المؤسّسة التعليمية وخارجها. ويساعدك Classroom على توفير الوقت والاستغناء عن وسائل العمل التقليدية، ويسهِّل إنشاء الصفوف الدراسية وإسناد المهام الدراسية والتواصل والحفاظ على
             التنظيم
           </p>
                <div> 
                <a href="https://youtu.be/4FiG76x-mfI?si=-8mTf-58FBxWaF4l" class="watch">Move To Watch</a>
               </div>
        </div>
<br>
<!----------------- thrid Card ------------------->
<div class="card position-relative">
    <h2>Adobe Captivate</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/three (1).png">
    </div>
   <p>
    برنامجًا رائدًا للتعليم الإلكتروني من الجيل الجديد يمزج بشكل فريد بين القوة وسهولة الاستخدام رائعة حيث تساعدك واجهة المستخدم الحديثة والبديهية على البدء في لمح البصر. اجعل قصصك 
    تنبض بالحياة من خلال عمليات المحاكاة الجذابة ومقاطع الفيديو التفاعلية
   </p>
        <div> 
        <a href="videos.php?id=27" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
        <!-- <a href="https://youtube.com/playlist?list=PLzP96yw5bTpy_yCvsX_CbUFpUm-sZnPrU&si=PWNvZGmfNZi6uw7m" class="watch">Move To Watch</a> -->
       </div>
</div>
<br>
<!-----------------fourth card------------------->
<div class="card position-relative">
    <h2>Articulate Storyline</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/4.png">
    </div>
   <p>
    الأداة التي تُمكنك من إنشاء و تصميم الدروس الإلكترونية بطريقة تفاعلية وجذابة، دون الحاجة إلى إتقان لغات برمجة من خلال عمل شرائح 
    ووضع بداخلها صور وفيديوهات واشكال واسئلة كما تريد كما يمكنك بعد انتهاء المحتوي 
    عمل أسئلة وإظهار النتيجة للطالب بعد الانتهاء وعمل وقت محدد لهذه الاسئلة
   </p>
    
        <div> 
        <a href="videos.php?id=28" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
        <!-- <a href="https://youtube.com/playlist?list=PLHfJ2y-vQKwREetGnwHeDrwdxqe7_p7Pl&si=tufOqIrBEfA5qkn0" class="watch">Move To Watch</a> -->
       </div>
</div>
<br>

<!-----------------Fifth card------------------->
<div class="card position-relative">
    <h2>Scratch</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/five (1).png">
    </div>
<p>
    يمكن تطوير قصصٍ تفاعلية، ورسومٍ متحركة، وألعابٍ موسيقية وفنية، وغيرها من الإبداعات المحوسبة. تمكن سكراتش المستخدم من إدخال صور، 
    أصوات ولا يمكن إضافة فيديو الا من خلال مجموعة من الصورعلى شكل gif، كما وتمكن من إجراء تغييرات عليها والتحكم فيها
</p>
        <div> 
        <a href="videos.php?id=29" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
        <!-- <a href="https://youtube.com/playlist?list=PLAmzEzwFOgbo2CQG8HW0173SOrn37YOfR&si=z50rQbtxsbFvwH6M" class="watch">Move To Watch</a> -->
       </div>
</div>
<br>

<!-----------------Sixth card------------------->
<div class="card position-relative">
    <h2>Blender</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/6.png">
    </div>
    <p>
        هو برنامج متخصص مكرس للنمذجة والإضاءة وعرض النماذج ثلاثية الأبعاد والنحت الرقمي.
        هو أيضًا إحدى الأدوات الأكثر 
        استخدامًا في التركيب الرقمي ومعالجة العقد بالإضافة إلى تحرير الفيديو
    </p>
    
        <div>
        <a href="videos.php?id=30" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> --> 
        <!-- <a href="https://youtube.com/playlist?list=PL4rJWNkyjYTexBRIATJg6JD5feiPs5em-&si=oJJ-o5DbAbyVp8MC" class="watch">Move To Watch</a> -->
       </div>
</div>
<br>

<!----------------- Seventh card------------------->
<div class="card position-relative">
    <h2>Quiz Creator</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/seven (1).png">
    </div>
    <p>
        هو تطبيق جيد بالنسبة للمعلمين الراغبين في إنشاء اختبارات لتلاميذهم. سيتطلب منك الأمر بعض الوقت لإنشاء اختباراتك الخاصة والمخصصة. من السهل 
        استخدام هذا التطبيق وسيساعدك على تحسين القدرات الإبداعية لتلاميذك
    </p>
    
        <div> 
        <a href="videos.php?id=31" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
        <!-- <a href="https://youtube.com/playlist?list=PLI5JulOvdBmSFTkMsaqYjrQlIydXjEJwl&si=Mbn_nCSabkc95of8" class="watch">Move To Watch</a> -->
       </div>
</div>
<br>

<!-----------------Eighth card------------------->
<div class="card position-relative">
    <h2>MIT App Inventor</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/eight (1).png">
    </div>
   <p>
    هي بيئة برمجة بديهية ومرئية تسمح للجميع، حتى الأطفال
    ، ببناء تطبيقات وظيفية بالكامل للهواتف الذكية والأجهزة اللوحية
   </p>
    
        <div> 
        <a href="videos.php?id=32" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
        <!-- <a href="https://youtube.com/playlist?list=PLw6RVYkZrzLOu0QC8MVmDu_8PkT996gd7&si=Gjgah7CKnikjwnOh" class="watch">Move To Watch</a> -->
       </div>
</div>
<br>

<!-----------------Ninth card------------------->
<div class="card position-relative">
    <h2>iSpring Suite</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/9.png">
    </div>
   <p>
    هي أداة تعليم إلكتروني سريعة وسهلة الاستخدام يتم دمجها في برنامج PowerPoint. 
باستخدام iSpring Suite، يمكنك بسهولة إنشاء دورة تدريبية وتسجيل السرد وتجميع اختبار ونشر الدورة التدريبية
 عبر الإنترنت — حتى بدون خبرة في تطوير التعليم الإلكتروني
   </p>
    
        <div> 
        <a href="https://youtu.be/QwLGBeaVvLI?si=cCoGKUgX5zNayQS0" class="watch">Move To Watch</a>
       </div>
</div>
<br>
<hr>
       </div>
      <!---------------------Courses-one end------------------>

      <!-----------------------Microsoft start------------------------->
      <div class="text-center mb-4">
        <h2 class="section-two-title"> برامج مايكروسوفت</h2>
        <p class="fs-4 "  style="font-weight: bold;">Microsoft Access  هو نظام إدارة قواعد بيانات من إنتاج شركة</p>
        <p class="fs-4 "  style="font-weight: bold;"> ويستخدم لتخزين البيانات وتنظيمها ومعالجتها بشكل منظم</p>
        <p class="fs-4 "  style="font-weight: bold;">وسهل. يُعتبر جزءًا من مجموعة Microsoft Office. يتميز Access بواجهة</p>
        <p class="fs-4 "  style="font-weight: bold;">مستخدم سهلة وبإمكانيات تصميم قواعد بيانات احترافية من دون الحاجة</p>
        <p class="fs-4 "  style="font-weight: bold;">إلى معرفة عميقة بلغات البرمجة أو قواعد البيانات</p>
      </div>
      <hr>
      <!-----------------------Microsoft end------------------------->
      <!-----------------------------applications-two start--------------------------->
      <div class="container app-container">
      <div class="row">
          <div class="col-4 col-md-3 app-card">
              <img src="imgs/Technology/access.png" alt="Access">
              <p class="app-name">Microsoft Access</p>
          </div>
          <div class="col-4 col-md-3 app-card">
              <img src="imgs/Technology/power-point.png" alt="PowerPoint">
              <p class="app-name">Microsoft PowerPoint</p>
          </div>
          <div class="col-4 col-md-3 app-card">
              <img src="imgs/Technology/teams.png" alt="Teams">
              <p class="app-name">Microsoft Teams</p>
          </div>
          <div class="col-4 col-md-3 app-card">
              <img src="imgs/Technology/word.png" alt="Word">
              <p class="app-name">Microsoft Word</p>
          </div>
          <div class="col-4 col-md-3 app-card">
              <img src="imgs/Technology/outlook.png" alt="Outlook">
              <p class="app-name">Microsoft Outlook</p>
          </div>
          <div class="col-4 col-md-3 app-card">
              <img src="imgs/Technology/onedrive.png" alt="OneDrive">
              <p class="app-name">Microsoft OneDrive</p>
          </div>
          <div class="col-4 col-md-3 app-card">
              <img src="imgs/Technology/excel.png" alt="Excel">
              <p class="app-name">Microsoft Excel</p>
          </div>
          <div class="col-4 col-md-3 app-card">
              <img src="imgs/Technology/publisher.png" alt="Publisher">
              <p class="app-name">Microsoft Publisher</p>
          </div>
          <div class="col-4 col-md-3 app-card">
              <img src="imgs/Technology/onenote.png" alt="OneNote">
              <p class="app-name">Microsoft OneNote</p>
          </div>
      </div>
  </div>
<hr>
      <!-----------------------------applications-two end--------------------------->
      <!---------------------Courses-two start------------------>
      
      <div class="container my-5">
        <!----------------- First Card ------------------->
        <div class="card position-relative">
            <h2>Microsoft Access</h2>
            <div class="number">
                <img class="images" src="imgs/Technology/number-1 (1).png">
            </div>
            <p>
                من تطوير مايكروسوفت، يُستخدم (DBMS) مايكروسوفت أكسس هو برنامج إدارة قواعد بيانات
                تخزين Access بسهولة. يتيح (Relational Databases) لإنشاء وإدارة قواعد البيانات العلائقية
                البيانات، تنظيمها، واسترجاعها بسرعة باستخدام الجداول، النماذج، الاستعلامات، والتقارير.
            </p>
                <div> 
                <a href="videos.php?id=33" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
                <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
                <!-- <a href="https://www.youtube.com/watch?v=I5B2G1At_lA&list=PLof3yw6ZFPFgJ64ioThh8IR_X9Rc6i0Zk" class="watch">Move To Watch</a> -->
               </div>
        </div>
        <br> 
        <!----------------- second Card ------------------->
        <div class="card position-relative">
            <h2>Microsoft PowerPoint</h2>
            <div class="number">
                <img class="image" src="imgs/Technology/two (1).png">
            </div>
            <p>
                مايكروسوفت باوربوينت هو برنامج عروض تقديمية من تطوير مايكروسوفت، يُستخدم لإنشاء عروض احترافية تحتوي 
                على نصوص، صور، رسوم بيانية، فيديوهات، تأثيرات حركية، وأصوات. يُعتبر PowerPoint أداة أساسية في العروض التعليمية، 
                الاجتماعات، التسويق، والمؤتمرات.            
            </p>
                <div> 
                <a href="videos.php?id=34" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
                <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
                <!-- <a href="https://www.youtube.com/watch?v=8wjjJWKXEYo&list=PLHIfW1KZRIflvbwQMS0XOcbcvq5Qn1ovy&index=1" class="watch">Move To Watch</a> -->
               </div>
        </div>
<br>
<!----------------- thrid Card ------------------->
<div class="card position-relative">
    <h2>Microsoft Teams</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/three (1).png">
    </div>
    <p>
        مايكروسوفت تيمز هو برنامج اتصال وتعاون جماعي من تطوير مايكروسوفت، يتيح للمستخدمين إجراء الاجتماعات، الدردشة،
         مشاركة الملفات، والتعاون في المشاريع داخل بيئة عمل واحدة. يُستخدم Teams 
         على نطاق واسع في الشركات،
          المدارس، والمؤسسات الحكومية لتعزيز التواصل الفعّال بين الأفراد والفرق.
    </p>
        <div>
        <a href="videos.php?id=35" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> --> 
        <!-- <a href="https://www.youtube.com/watch?v=E7d8gU3VzhA&list=PLli7jBiEhEht40V7Pq2BFIHR0VKzTiPK0" class="watch">Move To Watch</a> -->
       </div>
</div>
<br>
<!-----------------fourth card------------------->
<div class="card position-relative">
    <h2>Microsoft Word</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/4.png">
    </div>
    <p>
        مايكروسوفت وورد هو برنامج معالجة النصوص الأشهر في العالم، من تطوير مايكروسوفت، ويستخدم لإنشاء وتحرير المستندات 
        مثل التقارير، المقالات، الرسائل، السير الذاتية، والعروض النصية. يتميز 
        Word بواجهة سهلة الاستخدام وأدوات قوية لتحرير النصوص وتنسيقها.
    </p>
    
        <div> 
        <a href="videos.php?id=36" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
        <!-- <a href="https://www.youtube.com/watch?v=xFKGAyou5jo&list=PL9DWh3cmLYo0UcEaVug2mzvbAou0A8843" class="watch">Move To Watch</a> -->
       </div>
</div>
<br>

<!-----------------Fifth card------------------->
<div class="card position-relative">
    <h2>Microsoft Out-Look</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/five (1).png">
    </div>
    <p>
        مايكروسوفت أوتلوك هو برنامج لإدارة 
        البريد الإلكتروني والتقويم وجهات الاتصال والمهام، من تطوير مايكروسوفت.
         يُستخدم على نطاق واسع في الشركات، المؤسسات، والأفراد لتنظيم 
        الاتصالات اليومية وجدولة الاجتماعات وإدارة المواعيد بطريقة فعالة.    </p>
    
        <div> 
        <a href="videos.php?id=37" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
        <!-- <a href="https://www.youtube.com/watch?v=178nU5buT1w&list=PLBpQw9dQTXBsoYqOno9qn6wnK0u3aSBgc" class="watch">Move To Watch</a> -->
       </div>
</div>
<br>

<!-----------------Sixth card------------------->
<div class="card position-relative">
    <h2>Microsoft OneDrive</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/6.png">
    </div>
    <p>
        مايكروسوفت ون درايف هو خدمة تخزين سحابي مقدمة من مايكروسوفت، تتيح للمستخدمين حفظ الملفات،
         الوصول إليها من أي مكان، ومزامنتها عبر الأجهزة المختلفة. يُستخدم 
         OneDrive في العمل، الدراسة، والاستخدام الشخصي لتخزين المستندات،
         الصور، مقاطع الفيديو، والملفات الأخرى بأمان.    </p>
    
        <div> 
        <a href="https://www.youtube.com/watch?v=D3Ye3bpPawg" class="watch">Move To Watch</a>
       </div>
</div>
<br>

<!----------------- Seventh card------------------->
<div class="card position-relative">
    <h2>Microsoft Excel</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/seven (1).png">
    </div>
    <p>
        مايكروسوفت إكسل هو برنامج جداول بيانات تم تطويره بواسطة مايكروسوفت، ويستخدم لإدخال البيانات، تحليلها
        ، وإجراء العمليات الحسابية عليها باستخدام الصيغ والمعادلات. يُعتبر Excel 
        من الأدوات الأساسية في الأعمال، المحاسبة، الإحصائيات، وإدارة البيانات
    </p>
    
        <div> 
        <a href="videos.php?id=38" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
        <!-- <a href="https://www.youtube.com/watch?v=vKGkSwbja2U&list=PLof3yw6ZFPFjik6ifGwXs68DLS60OPHYM" class="watch">Move To Watch</a> -->
       </div>
</div>
<br>

<!-----------------Eighth card------------------->
<div class="card position-relative">
    <h2>Microsoft Publisher</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/eight (1).png">
    </div>
    <p>مايكروسوفت بابليشر هو برنامج للنشر المكتبي من تطوير مايكروسوفت، يُستخدم لإنشاء التصميمات والمواد
         الإعلانية والترويجية بسهولة، دون الحاجة إلى خبرة متقدمة في التصميم الجرافيكي.
         يتيح للمستخدمين إنشاء النشرات، البطاقات، الكتيبات، المجلات، القوائم،
         والشهادات باستخدام قوالب جاهزة وأدوات تحرير متقدمة.
    </p>
    
        <div> 
        <a href="videos.php?id=39" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
        <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
        <!-- <a href="https://www.youtube.com/watch?v=PhD0VGS3QUI&list=PLctYbhcmuWwxmtOjJRUSOEZwMy__DnfWe" class="watch">Move To Watch</a> -->
       </div>
</div>
<br>

<!-----------------Ninth card------------------->
<div class="card position-relative">
    <h2>Microsoft OneNote</h2>
    <div class="number">
        <img class="image" src="imgs/Technology/9.png">
    </div>
    <p>مايكروسوفت ون نوت هو
         تطبيق تدوين ملاحظات رقمي من تطوير مايكروسوفت، يتيح للمستخدمين تسجيل 
        الملاحظات، تنظيم الأفكار، وحفظ المعلومات المهمة في مكان واحد. يُستخدم 
        OneNote في العمل، الدراسة، والمشاريع الشخصية بفضل ميزاته القوية التي تشمل إمكانية الكتابة اليدوية، إدراج الصور، تسجيل الصوت، والعمل الجماعي عبر الإنترنت.
    </p>
    
        <div> 
        <a href="https://www.youtube.com/watch?v=JD9gq-CfR6Y" class="watch">Move To Watch</a>
       </div>
</div>
<br>
<hr>
       </div>
      <!---------------------Courses-two end------------------>

      <!--------------------------Icdl course start-------------------------->
      <div class="text-center mb-4">
        <h2 class="section-one-title"> ICDL دوره ال</h2>
        <p class="fs-4"  style="font-weight: bold;">هي شهادة دولية ICDL (International Computer Driving License)  </p>       
        <p class="fs-4"  style="font-weight: bold;">معترف بها عالميًا، تهدف إلى تنمية مهارات استخدام الحاسوب والتكنولوجيا</p>
        <p class="fs-4"  style="font-weight: bold;">تعتبر هذه الدورة معيارًا عالميًا لقياس كفاءة الأفراد في استخدام الكمبيوتر </p>
        <p class="fs-4"  style="font-weight: bold;">والتطبيقات الأساسية</p>
      </div>

       <div class="container my-5">
      <div class="cardd position-relative">
        <h2>ICDL</h2>
        <img class="direction-icons topp-right" src="imgs/programming/courses.png" alt="icon" >
        <div class="p">
        <p class="video" >عدد الفيديوهات: 37 فيديو 
            <br> مدة الدورة: يتم مشاهدتها على 3 اسابيع</p>
        </div>
            <div> 
            <a href="videos.php?id=40" class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a>
            <!-- <a href="videos.php?id=<?php echo$row_course['id']?>"  class="watch" onclick="watchVideo('VIDEO_ID')">Move To Watch</a> -->
            <!-- <a href="https://www.youtube.com/watch?v=_KgiNSouXRg&list=PLgAMlQtL0yOJ4Df5SzKMlLYt7V0dT5Qzt" class="watch">Move To Watch</a> -->
           </div>
    </div>
       </div>
      <!--------------------------Icdl course end---------------------------->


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
  