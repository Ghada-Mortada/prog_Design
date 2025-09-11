<div class="
<?php
if(isset($_GET['alert'])){
    echo "bravo alert alert-success";
}
?>
">

<?php
if(isset($_GET['alert'])){
    echo $_GET['alert'];
}
?>

</div>
<a href="?page=add" class="btn btn-primary mb-3">Add User</a>
<table class="table table-hover table-bordered table-striped table-dark">
<thead>
    <tr>
        <th>id</th>
        <th>name</th>
        <th>email</th>
        <th>address</th>
        <th>phone</th>
        <th>gender</th>
        <th>privileges</th>
        <th>Edit / Delete</th>
    </tr>
<thead>
<tbody>

<?php
$select_user = $connect -> query("SELECT * FROM users");
$counter = 1;
foreach($select_user as $row_user): 
?>

    <tr>
        <td><?php echo$counter++ ?></td>
        <td><?php echo$row_user['name']  ?></td>
        <td><?php echo$row_user['email']  ?></td>
        <td><?php echo$row_user['address'] ?></td>
        <td><?php echo$row_user['phone']  ?></td>
        <td><?php if($row_user['gender'] == 0){echo"male";}else{echo"female";}  ?></td>
        <td>
          <?php 
          
          if($row_user['priv'] == 0){echo"admin";}
        elseif($row_user['priv'] == 1){echo"editor";}
        elseif($row_user['priv'] == 2){echo"client";}
        ?>
      </td>
        <td>

        <a href="?page=edit&id=<?php echo$row_user['id'] ?>" class="btn btn-info">Edit</a>
        
        <!-- Button trigger modal -->
<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#exampleModal<?php echo$row_user['id'] ?>">
  Delete
</button>
<!------ Modal------------>
<div class="modal fade text-body" id="exampleModal<?php echo$row_user['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delete <span class="text-danger"><?php echo$row_user['name']  ?></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure to delete <span class="text-danger"><?php echo$row_user['name']  ?></span> ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="functions/users/delete_mysql.php?id=<?php echo$row_user['id'] ?>" class="btn btn-danger">Confirm</a>
        
      </div>
    </div>
  </div>
</div>

        </td>
    </tr>
    <?php endforeach ?>

</tbody>
</table>