<?php
ob_start(); //is a process that tells PHP to hold the output data in a variable as a string before sending it to the client
session_start();
require '../login/connect.php';


?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if ($_POST['submit']) {
    $search = $_POST['search'];
    $s = $con->prepare("select car.* , brands.title as bt , users.name as username FROM `car`
    INNER JOIN
    brands
    ON
    car.brands_id = brands.id
    inner join users
        on
    car.users_id = users.id

    WHERE  car.model like '%$search%' or brands.title  like '%$search%';");
    $s->execute();
    $serchResult = $s->fetchAll();
    $_SESSION['serchResult'] = $serchResult;
    header('location: AllCarsSearch.php');
    exit();

  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>چراجک</title>
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../assesst/bootstrap/css/bootstrap.min.css" />
  <script src="https://kit.fontawesome.com/94d1ab667b.js" crossorigin="anonymous"></script>
  <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/uicons-regular-straight/css/uicons-regular-straight.css'>
  <style>
    @import url('https://cdn-uicons.flaticon.com/uicons-regular-straight/css/uicons-regular-straight.css');
  </style>
</head>

<body>

  <div class="row">
    <div class="col-1 col-md-1">
      <nav class="sidebar close">
        <header>
          <div class="image-text">
            <span class="image">
              <img src="../image/logo22.png" alt="logo" />
            </span>

            <div class="text header-text">
              <span class="name">چراجک</span>
              <span class="profession">حلمک حملنا و عربیتک عندنا</span>
            </div>
          </div>

          <i class="bx bx-chevron-right toggle"></i>
        </header>

        <div class="menu-bar">
          <div class="menu">
            <li class="search-box">
              <form action="" method="post" class="d-flex">
                <button type="submit" name="submit" value="submit"><i class="bx bx-search icon"></i></button>
                <input type="text" name="search" placeholder="...ابحث عن " />
              </form>
            </li>
            <ul class="menu-links">
              <li class="nav-link">
                <a href="../home.php">
                  <i class="bx bx-home icon"></i>
                  <span class="text nav-text">الصفحة الرئيسيه</span>
                </a>
              </li>
              <li class="nav-link selected">
                <a href="#">
                  <i class="fi fi-rs-cars icon"></i>
                  <span class="text nav-text "> كل السيارات</span>
                </a>
              </li>
              <li class="nav-link">
                <a href="NewCars.php">
                  <i class="bx bx-car icon"></i>
                  <span class="text nav-text">سيارات جديده</span>
                </a>
              </li>
              <li class="nav-link">
                <a href="#">
                  <i class="bx bxs-car-garage icon"></i>
                  <span class="text nav-text">سيارات مستعمله</span>
                </a>
              </li>
              <li class="nav-link">
                <a href="contactus.php">
                  <i class="bx bx-phone-call icon"></i>
                  <span class="text nav-text">تواصل معنا</span>
                </a>
              </li>
              <li class="nav-link">
                <a href="#">
                  <i class="bx bx-dollar icon"></i>
                  <span class="text nav-text">أسعار العربيات</span>
                </a>
              </li>
              <?php if (isset($_SESSION['user_id'])) {
                echo '<li class="nav-link">
                        <a href="../addcar/addcar.php">
                          <i class="bx bx-plus icon"></i>
                          <span class="text nav-text">بيع عربيتك</span>
                        </a>
                      </li>';
              } else {
                echo '<li class="nav-link">
                        <a href="../login/login.php">
                        <i class="bx bx-log-in icon"></i>
                          <span class="text nav-text">دخول حسابي</span>
                        </a>
                      </li>';
                echo '<li class="nav-link">
                        <a href="../login/reg.php">
                        <i class="fa-solid fa-plus icon"></i>
                          <span class="text nav-text">اعمل حساب جديد</span>
                        </a>
                      </li>';
              } ?>
            </ul>
          </div>

          <div class="bottom-content">
            <?php if (isset($_SESSION['user_id'])) {
              echo '<li class="">
                      <a href="../login/logout.php">
                        <i class="bx bx-log-out icon"></i>
                        <span class="text nav-text">تسجيل الخروج</span>
                      </a>
                    </li>';
            } else {
              echo '';

            } ?>
          </div>
        </div>
      </nav>
    </div>
    <div class="col-11 col-md-11">
      <section class="thirdsec container my-5  mx-auto">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
          <?php
          $hhhhh = 'car';
          $data = $con->prepare('select ' . $hhhhh . '.* , brands.title  as brands_t , users.name as username from ' . $hhhhh . ' 
          inner join brands
          on
          car.brands_id = brands.id
          inner join users
          on
          car.users_id = users.id
          order by car.id desc
          limit 12
      ');
          $data->execute();
          $cars = $data->fetchAll();
          foreach ($cars as $car) {
            ?>
            <div class="col">
              <div class="card h-100">
                <img src="<?php echo '../' . $car['image'] ?>" class="card-img-top" alt="...">
                <div class="card-body">
                  <h2 class="card-title">
                    <?= $car['brands_t'] ?>
                    <?= $car['model'] ?>
                  </h2>
                  <hr>
                  <h5><i class="fa fa-money" aria-hidden="true"></i> السعر:
                    <?= $car['price'] ?>جنيه
                  </h5>
                  <div class="ffrow d-flex flex-column justify-content-around">
                    <p class="card-text"><span class="desc12">-نوع ناقل الحركه: </span>
                      <?= $car['state'] ?>
                    </p>
                    <p class="card-text"><span class="desc12">-الحاله: </span>
                      <?= $car['state2'] ?>
                    </p>
                    <p class="card-text"><span class="desc12">-اللون: </span>
                      <?= $car['color'] ?>
                    </p>
                    <p class="card-text"><span class="desc12">-الكيلومترات: </span>
                      <?= $car['kilometers'] ?> كم
                    </p>
                    <hr>
                    <p class="card-text" style="direction:ltr; color:gray;"><i class="fa fa-user-circle-o"
                        aria-hidden="true"></i>
                      <?= $car['username'] ?>
                    </p>
                    <p class="card-text" style="direction:ltr; color:gray;"><i class="fa fa-clock-o"
                        aria-hidden="true"></i>
                      <?= $car['createdat'] ?>
                    </p>
                  </div>
                  <div class="contai">
                    <a href="../carinfo/Car-info.php?id=<?= $car['id'] ?>" class="button">
                      <div class="button__line"></div>
                      <div class="button__line"></div>
                      <span class="button__text">تفاصيل و شراء</span>
                      <div class="button__drow1"></div>
                      <div class="button__drow2"></div>
                    </a>
                  </div>


                </div>

              </div>
            </div>
          <?php } ?>
        </div>

        <span id="more">
          <div class="row row-cols-1 row-cols-md-3 g-4 mt-2">
            <?php
            $data = $con->prepare('select car.* , brands.title  as brands_t , users.name as username from car 
              inner join brands
              on
              car.brands_id = brands.id
              inner join users
              on
              car.users_id = users.id
              where car.id < (SELECT (MAX(car.id)-12) FROM car )
              order by rand()
              limit 6 
      ');
            $data->execute();
            $cars = $data->fetchAll();
            foreach ($cars as $car) {
              ?>
              <div class="col">
                <div class="card h-100">
                  <img src="<?= $car['image'] ?>" class="card-img-top" alt="...">
                  <div class="card-body">
                    <h2 class="card-title">
                      <?= $car['brands_t'] ?>
                      <?= $car['model'] ?>
                    </h2>
                    <hr>
                    <h5><i class="fa fa-money" aria-hidden="true"></i> السعر:
                      <?= $car['price'] ?>جنيه
                    </h5>
                    <div class="ffrow d-flex flex-column justify-content-around">
                      <p class="card-text"><span class="desc12">-نوع ناقل الحركه: </span>
                        <?= $car['state'] ?>
                      </p>
                      <p class="card-text"><span class="desc12">-الحاله: </span>
                        <?= $car['state2'] ?>
                      </p>
                      <p class="card-text"><span class="desc12">-اللون: </span>
                        <?= $car['color'] ?>
                      </p>
                      <p class="card-text"><span class="desc12">-الكيلومترات: </span>
                        <?= $car['kilometers'] ?> كم
                      </p>
                      <hr>
                      <p class="card-text" style="direction:ltr; color:gray;"><i class="fa fa-user-circle-o"
                          aria-hidden="true"></i>
                        <?= $car['username'] ?>
                      </p>
                      <p class="card-text" style="direction:ltr; color:gray;"><i class="fa fa-clock-o"
                          aria-hidden="true"></i>
                        <?= $car['createdat'] ?>
                      </p>
                    </div>
                    <div class="contai">
                      <a href="../carinfo/Car-info.php?id=<?= $car['id'] ?>" class="button">
                        <div class="button__line"></div>
                        <div class="button__line"></div>
                        <span class="button__text">تفاصيل و شراء</span>
                        <div class="button__drow1"></div>
                        <div class="button__drow2"></div>
                      </a>
                    </div>



                  </div>
                </div>
              </div>
            <?php } ?>
          </div>

        </span>
    </div>
    <button onclick="myFunction()" id="myBtn" class="mb-2">أظهر المزيد</button>

    </section>
  </div>
  </div>

  <!-- ========>Java script & bootsrtap<======== -->
  <script src="../js/index.js"></script>
  <script src="../assesst/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>