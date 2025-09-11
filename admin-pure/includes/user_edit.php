<?php

$id = $_GET['id'];
$select_user = $connect -> query("SELECT * FROM users WHERE id = '$id'");
$user_details = $select_user -> fetch_assoc();

?>

<form method="post" action="functions/users/edit_mysql.php">
    <input type="hidden" name="id" value="<?php echo$user_details['id'] ?>">
  <div class="form-group">
    <label for="exampleInputEmail1">name</label>
    <input type="text" name="name"  class="form-control" id="exampleInputEmail1"
     placeholder="name" value="<?php echo$user_details['name'] ?>">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" name="email" class="form-control" id="exampleInputEmail1"
     placeholder="email address" value="<?php echo$user_details['email'] ?>">
  </div>

    <div class="form-group">
    <label for="exampleInputEmail1">password</label>
    <input type="password" name="password"  class="form-control" id="exampleInputEmail1"
     placeholder="password" require>
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1"> Address</label>
    <input type="text" name="address"  placeholder="address" class="form-control" id="exampleInputEmail1"
     value="<?php echo$user_details['address'] ?>">
  </div>

      <div class="form-group">
    <label for="exampleInputEmail1">Phone</label>
    <input type="text" name="phone"  class="form-control" id="exampleInputEmail1"
     placeholder="phone" value="<?php echo$user_details['phone'] ?>">
  </div>

  <div class="form-check form-check-inline">
  <input class="form-check-input" type="radio"  name="gender"
   id="inlineRadio1" value="0" 
<?php if($user_details['gender'] == 0){echo"checked";} ?>>
  <label class="form-check-label" for="inlineRadio1">Male</label>
</div>
<div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="gender" 
  id="inlineRadio2" value="1" 
  <?php if($user_details['gender'] == 1){echo"checked";} ?> >
  <label class="form-check-label" for="inlineRadio2">Female</label>
</div>
<br>

  <div class="form-group">
    <label for="exampleFormControlSelect1">Privliges</label>
    <select name="priv" class="form-control" id="exampleFormControlSelect1">
      <option value="0"<?php if($user_details['priv'] == 0){echo"selected";} ?>>Admin</option>
      <option value="1" <?php if($user_details['priv'] == 1){echo"selected";} ?>>Editor</option>
    </select>
  </div>

  <input type="submit" name="submit" class="btn btn-primary" value="Edit user">
<!--   <button type="submit" class="btn btn-primary">Submit</button> -->
</form>
<br><br>
