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

<a href="?page=add" class="btn btn-primary  mb-3">Add Course</a>

<table class="table table-hover table-bordered table-striped table-dark">
<thead>
    <tr>
        <th>id</th>
        <th>name</th>
        <th>title</th>
        <th>instructor</th>
        <th>videos</th>
        <th>category</th>
        <th>count</th>
        <th>status</th>
        <th>edit / delete</th>
    </tr>
<thead>

<tbody>

<?php

$select_course = $connect -> query("SELECT * FROM courses");
$id = 0;
foreach($select_course as $row_course):

?>

<tr>
    <td><?php echo ++$id ?></td>
    <td><?php echo$row_course['name']  ?></td>
    <td><?php echo$row_course['title']  ?></td>
    <td><?php echo$row_course['instructor']  ?></td>
    <td>
    <iframe width="300" height="170" 
        src="https://www.youtube.com/embed/ <?php echo$row_course['videos']  ?>" 
        frameborder="0" 
        allowfullscreen>
</iframe>
    </td>
    <td><?php if($row_course['category'] == 0){echo"Graphic";}
     elseif($row_course['category'] == 1){echo"Programming";}
     elseif($row_course['category'] == 2){echo"Technology";}
     ?>
   </td>
    <td><?php echo$row_course['count']  ?></td>
    <td><?php if($row_course['count'] > 0){echo "avaliable";}else{echo "Not avaliable";} ?></td>
    <td>
    <a href="?page=edit&id=<?php echo$row_course['id'] ?>" class="btn btn-info">Edit</a>

        <!-- Button trigger modal -->
<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#exampleModal<?php echo$row_course['id'] ?>">
  Delete
</button>

<!-- Modal -->
<div class="modal fade text-body" id="exampleModal<?php echo$row_course['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delete <span class="text-danger"><?php echo$row_course['name']  ?></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure to delete <span class="text-danger"><?php echo$row_course['name']  ?></span> ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="functions/courses/delete_mysql.php?id=<?php echo$row_course['id'] ?>" class="btn btn-danger">Confirm</a>
        
      </div>
    </div>
  </div>
</div>

</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>


