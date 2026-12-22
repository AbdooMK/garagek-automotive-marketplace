<?php
require_once 'connect.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../home.php');
    exit();
}?>
<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(isset($_POST['delete'])){
        $userd=$_POST['useridd'];
        $data = $con->prepare('delete from users where id=?');
        $data->execute(array($userd));


    }

}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assesst/bootstrap/css/bootstrap.min.css">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h1 class="text-primary">All users</h1>
            </div>
            <div class="col-md-4">
                <a href="addnew.php" class="btn btn-primary">Add user</a>
            </div>
        </div>
        <div class="table-responsive w-100">
            <table class="table table-primary">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Grade</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $data = $con->prepare('select * from users order by id desc');
                    $data->execute();
                    $users = $data->fetchAll();
                    foreach ($users as $user) {
                    ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><?= $user['name'] ?></td>
                            <td><?= $user['email'] ?></td>
                            <td><?= $user['phone'] ?></td>
                            <td><?= $user['gender'] ?></td>
                            <td>
                                <button class="btn btn-success"><a style="color: #fff;text-decoration:none;" href="edit.php?userid=<?= $user['id'] ?>">edit</a></button>
                                <button type="button" class="btn btn-danger" onclick="useridd.value =<?=$user['id']?>" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                   delete
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
      <input type="hidden" name="useridd" id="useridd">
      <div class="modal-body">
<h2>        are you sure?
</h2>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="delete" value="delete" class="btn btn-primary">Save changes</button>
      </div>
      </form>

    </div>
  </div>
</div>
    <script src="assesst/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>