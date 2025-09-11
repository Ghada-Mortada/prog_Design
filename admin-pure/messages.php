<?php
$active = "messages";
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
    <li class="breadcrumb-item active">message</li>
  </ol>


  <table class="table table-hover table-bordered table-striped table-dark">
    <thead>
        <tr>
            <th>id</th>
            <th>name</th>
            <th>email</th>
            <th>subject</th>
            <th>status</th>
            <th>view</th>
        </tr>
    </thead>
    <tbody>

    <?php 
   $select_msg = $connect -> query("SELECT * FROM messages");
   foreach($select_msg as $row_msg):

    $counter = 0;
   ?>
        <tr>
            <td><?php echo++$counter; ?></td>
            <td><?php echo$row_msg['name']  ?></td>
            <td><?php echo$row_msg['email'] ?></td>
            <td><?php echo$row_msg['subject'] ?></td>
            <td class="msg_status">
              <?php if($row_msg['status'] == 0){echo "unread";}else{echo"read";} ?></td>

            <td>

            <!-- Button trigger modal -->
<button type="button" class="btn btn-info view_message" data-toggle="modal" data-target="#exampleModal<?php echo$row_msg['id'] ?>" msg-id="<?php echo$row_msg['id'] ?>"  >
 view messages
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal<?php echo$row_msg['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-dark" id="exampleModalLabel">message from <span class="text-info"><?php echo$row_msg['name'] ?></span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-dark">
      <?php echo$row_msg['message'] ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="functions/delete_messages.php?id=<?php echo$row_msg['id'] ?>" class="btn btn-danger">Delete message</a>
      </div>
    </div>
  </div>
</div>

            </td>
        </tr>

        <?php endforeach ?>

    </tbody>
  </table>

</div>












<?php
include "design/footer.php";
?>


