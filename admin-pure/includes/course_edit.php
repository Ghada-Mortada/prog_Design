<?php

$id = $_GET['id'];
$select_course = $connect -> query("SELECT * FROM courses WHERE id = '$id'");
$course_details = $select_course -> fetch_assoc();

?>

<form method="post" action="functions/courses/edit_mysql.php" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?php echo$course_details['id'] ?>">
  <div class="form-group">

    <label for="exampleInputEmail1">name</label>
    <input type="text" name="name"  class="form-control" id="exampleInputEmail1"
     placeholder="name" value="<?php echo$course_details['name'] ?>">
  </div>

  
  <div class="form-group">
    <label for="exampleInputEmail1">title</label>
    <input type="text" name="title"  class="form-control" id="exampleInputEmail1"
     placeholder="title" value="<?php echo$course_details['title'] ?>">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">instructor</label>
    <input type="text" name="instructor" class="form-control" id="exampleInputEmail1" 
    placeholder="instructor" value="<?php echo$course_details['instructor'] ?>">
  </div>


  <div class="form-group">
    <label for="exampleInputEmail1">videos</label>
    <input type="url" name="videos" class="form-control" id="exampleInputEmail1" 
     placeholder="videos" value="<?php echo$course_details['videos'] ?>" >
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">category</label>
    <select name="category" class="form-control" id="exampleFormControlSelect1">
      <option value="0"<?php if($course_details['category'] == 0){echo"selected";} ?>>Graphic</option>
      <option value="1" <?php if($course_details['category'] == 1){echo"selected";} ?>>Programming</option>
      <option value="2" <?php if($course_details['category'] == 2){echo"selected";} ?>>Technology</option>

    </select>
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">Description</label>
    <input type="text" name="description" class="form-control" id="exampleInputEmail1"
     placeholder="description" value="<?php echo$course_details['description'] ?>">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">Count</label>
    <input type="number" name="count"  class="form-control" id="exampleInputEmail1"
     placeholder="count" value="<?php echo$course_details['count'] ?>">
  </div>
  <br>
  <input type="submit" name="submit" class="btn btn-primary" value="Edit courses">
<!--   <button type="submit" class="btn btn-primary">Submit</button> -->
</form>
<br><br>
