<?php
ob_start(); //is a process that tells PHP to hold the output data in a variable as a string before sending it to the client
session_start();
require '../login/connect.php';
if (!isset($_SESSION['admins'])) {
    header('Location: ../home.php');
}
?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['delete'])) {
        $user_id = $_POST['user_id'];
        $data = $con->prepare('delete from car where id = ?');
        $data->execute(array($user_id));
        echo 'deleted successfully';
    }
}
$data = $con->prepare('select * from car where state2 ="used"');
$data->execute();
$row = $data->rowCount();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/ctrl.css" />
    <link rel="stylesheet" href="../assesst/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assesst/fontawsem/css/font-awesome.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
        integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
        integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../css/taple.css">

</head>

<body>
    <h1 style="color:white;     font-size: 5rem;">
        لوحه تحكم
    </h1>
    <input type="text" id="myInput" onkeyup="myFunction()" placeholder="Search for names.." title="Type in a name">
    <h3>عدد جميع السيارات المستعمله في الموقع :
        <?= $row ?>
    </h3>
    <div class="row ">
        <div class="col-2">
            <section class="sidebar">
                <div class="nav-contain">
                    <ul class="navi">
                        <li>
                            <a href="CtrlPanel.php">
                                <span class="icon-home"></span>
                                <span class="textot">معلومات المستخدمين</span>
                            </a>
                        </li>
                        <li >
                            <a href="AllCarsPanel.php">
                                <span class="icon-user"></span>
                                <span class="textot">كل السيارات</span>
                            </a>
                        </li>
                        <li class="activet">
                            <a href="usedcarspanel.php">
                                <span class="icon-play"></span>
                                <span class="textot">السيارات المستعمله</span>
                            </a>
                        </li>
                        <li>
                            <a href="newcarspanel.php">
                                <span class="icon-cogs"></span>
                                <span class="textot">السيارات الجديده</span>
                            </a>
                        </li>
                        <li>
                            <a href="recentadd.php">
                                <span class="icon-briefcase"></span>
                                <span class="textot">المضاف حديثا</span>
                            </a>
                        </li>
                        <li>
                            <a href="../addcar/addcar.php">
                                <span class="icon-calendar"></span>
                                <span class="textot">اضافه عربيه جديده</span>
                            </a>
                        </li>
                        <li>
                            <a href="../home.php">
                                <span class="icon-calendar"></span>
                                <span class="textot">الرجوع للصفحه الرئيسيه</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </section>
        </div>
        <div class="col-10">
            <section class="ftco-section">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-wrap">
                                <table class="table" style="width: 150%;">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>ID </th>
                                            <th>الاسم</th>
                                            <th>اسم الناشر</th>
                                            <th>السعر</th>
                                            <th>الحاله</th>
                                            <th>نوع ناقل الحركه</th>
                                            <th>الكيلو مترات</th>
                                            <th> اللون</th>
                                            <th>نشر في </th>
                                            <th>صوره من الامام</th>
                                            <th>صوره من الخلف</th>
                                            <th>صوره من الحانب</th>
                                            <th>صوره المحرك</th>
                                            <th>صوره من الداخل</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="myUL">
                                        <?php
                                        $data = $con->prepare('select car.* , brands.title  as brands_t , users.name as username from car 
                                        inner join brands
                                        on
                                        car.brands_id = brands.id
                                        inner join users
                                        on
                                        car.users_id = users.id
                                        where state2 ="used"
                                        order by car.id desc
                                        ');
                                        $data->execute();
                                        $users = $data->fetchAll();
                                        foreach ($users as $user) {
                                            ?>
                                            <tr class="alert" role="alert">
                                                <th scope="row">
                                                    <?= $user['id'] ?>
                                                </th>
                                                <td>

                                                    <?= $user['brands_t'] ?>
                                                    <?= $user['model'] ?>
                                                </td>
                                                <td id="sn">
                                                    <?= $user['username'] ?>
                                                </td>
                                                <td>
                                                    <?= $user['price'] ?>
                                                </td>
                                                <td>
                                                    <?= $user['state2'] ?>
                                                </td>
                                                <td>
                                                    <?= $user['state'] ?>
                                                </td>
                                                <td>
                                                    <?= $user['kilometers'] ?>
                                                </td>
                                                <td>
                                                    <?= $user['color'] ?>
                                                </td>
                                                <td>
                                                    <?= $user['createdat'] ?>
                                                </td>
                                                <td>
                                                    <img src="../<?= $user['image'] ?>" alt="" width="100%">
                                                </td>
                                                <td>
                                                    <img src="../<?= $user['imageBack'] ?>" alt="" width="100%">
                                                </td>
                                                <td>
                                                    <img src="../<?= $user['imageSide'] ?>" alt="" width="100%">
                                                </td>
                                                <td>
                                                    <img src="../<?= $user['imageEngine'] ?>" alt="" width="100%">
                                                </td>
                                                <td>
                                                    <img src="../<?= $user['imageIN'] ?>" alt="" width="100%">
                                                </td>
                                                <td>
                                                    <button class="btn btn-danger"
                                                        onclick="user_id.value = <?= $user['id'] ?>" data-bs-toggle="modal"
                                                        data-bs-target="#exampleModal">حظر المستخدم</button>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">حظر المستخدم</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="user_id" id="user_id">
                        <h2>هل انت متأكد من حظر هذا المستخدم وجميع سياراته المعروضه؟</h2>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                        <button type="submit" name="delete" value="button" class="btn btn-dangerb">حظر</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <script src="https://use.fontawesome.com/c9d2b81f44.js"></script>
    <script src="../assesst/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../js/ctrl.js"></script>
</body>

</html>