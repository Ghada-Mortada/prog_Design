<form method="post" action="functions/users/add_mysql.php">
  <div class="form-group">

    <label for="exampleInputEmail1">name</label>
    <input type="text" name="name"  class="form-control" id="exampleInputEmail1" placeholder="name">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" name="email" class="form-control" id="exampleInputEmail1" placeholder="email address">
  </div>

    <div class="form-group">
    <label for="exampleInputEmail1">password</label>
    <input type="password" name="password"  class="form-control" id="exampleInputEmail1" placeholder="password">
  </div>

  <div class="form-group">
    <label for="exampleInputEmail1"> Address</label>
    <input type="text" name="address"  placeholder="address" class="form-control" id="exampleInputEmail1" >
  </div>

      <div class="form-group">
    <label for="exampleInputEmail1">Phone</label>
    <input type="text" name="phone"  class="form-control" id="exampleInputEmail1" placeholder="phone">
  </div>

  <div class="form-check form-check-inline">
  <input class="form-check-input" type="radio"  name="gender" id="inlineRadio1" value="0" >
  <label class="form-check-label" for="inlineRadio1">Male</label>
</div>
<div class="form-check form-check-inline">
  <input class="form-check-input" type="radio" name="gender" id="inlineRadio2" value="1" >
  <label class="form-check-label" for="inlineRadio2">Female</label>
</div>
<br>

  <div class="form-group">
    <label for="exampleFormControlSelect1">Privliges</label>
    <select name="priv" class="form-control" id="exampleFormControlSelect1">
      <option value="0" >Admin</option>
      <option value="1" >Editor</option>
      <option value="2" >client</option>

    </select>
  </div>

  <input type="submit" name="submit" class="btn btn-primary" value="Add user">
<!--   <button type="submit" class="btn btn-primary">Submit</button> -->
</form>
<br><br>
