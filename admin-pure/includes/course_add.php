<form method="post" action="functions/courses/add_mysql.php" enctype="multipart/form-data">
  <div class="form-group">

    <label for="exampleInputEmail1">name</label>
    <input type="text" name="name"  class="form-control" id="exampleInputEmail1" placeholder="name">
  </div>

  
  <div class="form-group">
    <label for="exampleInputEmail1">title</label>
    <input type="text" name="title"  class="form-control" id="exampleInputEmail1" placeholder="title">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">instructor</label>
    <input type="text" name="instructor" class="form-control" id="exampleInputEmail1" placeholder="instructor">
  </div>


  <div class="form-group">
    <label for="exampleInputEmail1">videos</label>
    <input type="url" name="videos" class="form-control" id="exampleInputEmail1"  placeholder="videos" >
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">category</label>
    <select name="category" class="form-control" id="exampleFormControlSelect1" placeholder="category">
      <option value="0" >Graphic</option>
      <option value="1" >Programming</option>
      <option value="2" >Technology</option>
    </select>
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">Description</label>
    <input type="text" name="description" class="form-control" id="exampleInputEmail1" placeholder="description">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">Count</label>
    <input type="number" name="count"  class="form-control" id="exampleInputEmail1" placeholder="count">
  </div>

  <br>

  <input type="submit" name="submit" class="btn btn-primary" value="Add courses">
<!--   <button type="submit" class="btn btn-primary">Submit</button> -->
</form>
<br><br>
