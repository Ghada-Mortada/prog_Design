<?php

$active = "courses";
include "design/header.php";
include "design/sidebar.php";

?>

<div id="content-wrapper">

<div class="container-fluid">

  <!-- Breadcrumbs-->
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
      <a href="#">Dashboard</a>
    </li>
    <li class="breadcrumb-item active">courses</li>
  </ol>

  <?php
if(!isset($_GET['page'])){
 include "includes/course_view.php";
}

elseif($_GET['page'] == "add"){
    include "includes/course_add.php";
   }
  
   elseif($_GET['page'] == "edit"){
    include "includes/course_edit.php";
   }
?>
</div>

<?php

include "design/footer.php";

?>