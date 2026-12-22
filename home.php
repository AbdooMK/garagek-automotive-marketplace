<?php
ob_start(); //is a process that tells PHP to hold the output data in a variable as a string before sending it to the client
session_start();
require 'login/connect.php';
if (isset($_SESSION['user_id'])) {
  $admin = $con->prepare('select * from users where id = ?');
  $admin->execute(array($_SESSION['user_id']));
  $admins = $admin->fetch();
  $_SESSION['admins'] = $admins;
}

?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <!-- css -->
    <link rel="stylesheet" href="css/home.css" />
    <link rel="stylesheet" href="assesst/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assesst/fontawsem/css/font-awesome.min.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
      integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
      integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
  </head>
  <body>
    <div id="loader" class="center"></div>
    <div class="hero">
      <div class="cont">
        <h3>يلا مستني ايه؟</h3>
        <a href="#fff"
          ><i class="fa fa-angle-double-down" aria-hidden="true"></i
        ></a>
      </div>
    </div>
    <header id="fff">
      <div class="container secrow">
        <div class="row d-felx justify-content-around">
          <div class="reslogo col-4">
            <a href="">
              <img src="image/logo22.png" id="logo" alt="" width="90px" />
            </a>
          </div>
          <div class="ressell col-4">
          <nav>

<label for="touch"><span><i class="fa fa-bars" aria-hidden="true"></i>
</span></label>               
<input type="checkbox" id="touch"> 

<ul class="slide">
  <li><a href="#">الصفحه الرئيسيه</a></li> 
  <li><a href="pages/AllCars.php">كل السيارات</a></li>
  <li><a href="pages/UsedCars.php">السيارات المستعمله</a></li>
  <li><a href="pages/NewCars.php">السيارات الجديده</a></li>
  <li><a href="#">اسعار السيارات</a></li>
  <li><a href="pages/contactus.php">تواصل معنا</a></li>
  <?php
  if (isset($_SESSION['user_id'])) {
    echo '
    <li><a href="#">صفحتي</a></li>
    <li><a href="addcar/addcar.php">بيع عربيتي</a></li>

    <li><a href="login/logout.php">تسجيل الخرج</a></li>
';
    if ($admins['admin_id'] == 1 || $admins['admin_id'] == 2 || $admins['admin_id'] == 3) {
      echo '  <li><a href="ztrl/CtrlPanel.php">لوحه تحكم</a></li>      ';
    } else {
      echo '';
    }
  } else {
    echo '
    <li><a href="login/login.php">دخول خسابي</a></li>
    <li><a href="login/reg.php">إانشاء حساب جديد</a></li>


  ';
  }
  ?>
  
</ul>

</nav> 
          </div>
        </div>
      </div>
      <div class="container pt-2 frow">
        <div class="row mt-2">
          <div class="nologo col-3">
            <a href="">
              <img src="image/logo22.png" id="logo" alt="" width="90px" />
            </a>
          </div>

          <div class="sell1 col-7">
            <ul class="d-flex justify-content-around">
              <li>
                <a href="home.php"
                  ><img src="image/001-home.png" /><br />
                  <p>الصفحه الرئيسيه</p></a
                >
              </li>
              <p>|</p>
              <li>
                <a href="pages/AllCars.php"
                  ><img src="image/traffic-jam.png" alt="" /><br />
                  <p>كل السيارات</p></a
                >
              </li>
              <p>|</p>
              <li>
                <a href="pages/UsedCars.php"
                  ><img src="image/003-car.png" alt="" /><br />
                  <p>السيارات المستعمله</p></a
                >
              </li>
              <p>|</p>
              <li>
                <a href="pages/NewCars.php"
                  ><img src="image/002-new-car.png" alt="" /><br />
                  <p>السيارات الجديده</p></a
                >
              </li>
              <p>|</p>
              <li>
                <a href=""
                  ><img src="image/004-dollar.png" alt="" /><br />
                  <p>اسعار السيارات</p></a
                >
              </li>
              <p>|</p>
              <li>
                <a href="pages/contactus.php"
                  ><img src="image/005-phone-call.png" alt="" /><br />
                  <p>تواصل معنا</p></a
                >
              </li>
            </ul>
          </div>
          <div class="sell col-2">
            <div class="wrapper">
              <input id="toggler" type="checkbox">
              <label for="toggler">
                <img src="image/add.png" alt="" width="10px" />
              <p>بيع عربيتي</p>
            </label>
            <div class="dropdown">
            <?php
            if (isset($_SESSION['user_id'])) {
              echo '
            <a href="" ">صفحتي</a>
            <a href="addcar/addcar.php" ">بيع عربيتي</a>
            <a href="login/logout.php" ">تسجيل الخروج</a>';
              if ($admins['admin_id'] == 1 || $admins['admin_id'] == 2 || $admins['admin_id'] == 3) {
                echo '<a href="ztrl/CtrlPanel.php" ">لوحه تحكم</a>';
              } else {
                echo '';
              }
            } else {
              echo '
            <a href="login/login.php" >دخول حسابي</a>
            <a href="login/reg.php" >انشاء حساب جديد</a>
            ';
            }
            ?>
            </div>
          </div>
          </div>
        </div>
      </div>
    </header>
    
    <section class="firstsec">
      <span class="firsttitle"> أشهر الماركات </span>
      <div class="pt-5">
        <div class="owl-carousel">
          <div>
            <a href=""
              ><img
                src="image/carslogo/,aserati.png"
                alt=""
                style="width: 90px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/alfaromeo.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/astonmartin.png"
                alt=""
                style="width: 150px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/audi.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/bentely.png"
                alt=""
                style="width: 150px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/bmw.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/briliance.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/changan.png"
                alt=""
                style="width: 150px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/chery.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/chevolette.png"
                alt=""
                style="width: 130px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/chrysler.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/ferari.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/fiat.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/ford.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/honda.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/hyondai.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/jack.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/jaguar.png"
                alt=""
                style="width: 150px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/jeep.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/kia.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/kinglong.png"
                alt=""
                style="width: 150px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/lada.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/lancer.png"
                alt=""
                style="width: 130px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/landrover.png"
                alt=""
                style="width: 130px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/mazda.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/mercedes.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/mg.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/mini.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/nissan.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/opel.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/peugeot.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/pngegg.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/porch.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/reno.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/seat.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/senova.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/ssangyong.png"
                alt=""
                style="width: 200px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/stroen.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/suparo.png"
                alt=""
                style="width: 120px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/suzuki.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/toyota.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/volkswagn.png"
                alt=""
                style="width: 100px !important"
            /></a>
          </div>
          <div>
            <a href=""
              ><img
                src="image/carslogo/volvo.png"
                alt=""
                style="width: 150px !important"
            /></a>
          </div>
        </div>
      </div>
    </section>
    <section class="secondsec">
      <div class="row">
        <div class="col-6" style="
">
          <h2 style="    width: fit-content;

    border-bottom: 4px solid #25a2f4;
">بحث عن  <span class="cool">عربيه</span> :-</h2>
<br>
<form action="" method="post" >
                
   

</form>
        </div>
        
        <div class="col-6 markatcol">
          <h2>اشهر <span class="cool">ماركات</span> في مصر:-</h2>
          <div class="markat row row-cols-3 row-cols-sm-3 row-cols-md-4 g-4">
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/hyondai.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">هونداي</h5></a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/kia.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">كيا</h5></a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/fiat.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">فيات</h5></a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/toyota.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">تويوتا</h5></a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/chevolette.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">شيفروليه</h5></a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/nissan.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">نيسان</h5></a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/reno.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">رينو</h5></a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/mercedes.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">مرسيدس</h5></a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/mg.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">إم جي</h5></a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/bmw.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">بي إم دبليو</h5>
                </a></div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/lancer.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">ميتسوبيشي</h5>
                </a></div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <a href=""><img
                  src="image/carslogo/pngegg.png"
                  class="card-img-top"
                  alt="..."
                />
                <div class="card-body">
                  <h5 class="card-title">سكودا</h5>
                </a></div>
              </div>
            </div>
            
          </div>
        </div>
      </div>
    </section>
    <section class="thirdsec container ">
    <h2 class="hdd">احدث <span class="cool">السيارات</span> المعروضه</h2>

    <div class="row row-cols-1 row-cols-md-3 g-4">
      <?php
      $data = $con->prepare('select car.* , brands.title  as brands_t , users.name as username from car 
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
                                              <img src="<?= $car['image'] ?>" class="card-img-top" alt="...">
                                              <div class="card-body">
                                                <h2 class="card-title"><?= $car['brands_t'] ?>                                         <?= $car['model'] ?></h2>
                                                <hr>
                                                <h5><i class="fa fa-money" aria-hidden="true"></i> السعر: <?= $car['price'] ?>جنيه</h5>
                                                <div class="ffrow d-flex flex-column justify-content-around">
                                                <p class="card-text"><span class="desc12">-نوع ناقل الحركه: </span><?= $car['state'] ?> </p>
                                                <p class="card-text"><span class="desc12">-الحاله: </span><?= $car['state2'] ?> </p>
                                                <p class="card-text"><span class="desc12">-اللون: </span><?= $car['color'] ?> </p>
                                                <p class="card-text"><span class="desc12">-الكيلومترات: </span><?= $car['kilometers'] ?> كم</p>
                                                <hr>
                                                <p class="card-text" style="direction:ltr; color:gray;"><i class="fa fa-user-circle-o" aria-hidden="true"></i> <?= $car['username'] ?> </p>
                                                <p class="card-text" style="direction:ltr; color:gray;"><i class="fa fa-clock-o" aria-hidden="true"></i> <?= $car['createdat'] ?> </p>
                                                </div>
                                                <div class="contai">
                                                <a href="carinfo/Car-info.php?id=<?= $car['id'] ?>" class="button">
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
                                                <h2 class="card-title"><?= $car['brands_t'] ?>                                         <?= $car['model'] ?></h2>
                                                <hr>
                                                <h5><i class="fa fa-money" aria-hidden="true"></i> السعر: <?= $car['price'] ?>جنيه</h5>
                                                <div class="ffrow d-flex flex-column justify-content-around">
                                                <p class="card-text"><span class="desc12">-نوع ناقل الحركه: </span><?= $car['state'] ?> </p>
                                                <p class="card-text"><span class="desc12">-الحاله: </span><?= $car['state2'] ?> </p>
                                                <p class="card-text"><span class="desc12">-اللون: </span><?= $car['color'] ?> </p>
                                                <p class="card-text"><span class="desc12">-الكيلومترات: </span><?= $car['kilometers'] ?> كم</p>
                                                <hr>
                                                <p class="card-text" style="direction:ltr; color:gray;"><i class="fa fa-user-circle-o" aria-hidden="true"></i> <?= $car['username'] ?> </p>
                                                <p class="card-text" style="direction:ltr; color:gray;"><i class="fa fa-clock-o" aria-hidden="true"></i> <?= $car['createdat'] ?> </p>
                                                </div>
                                                <div class="contai">
                                                <a href="carinfo/Car-info.php?id=<?= $car['id'] ?>" class="button">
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
<button onclick="myFunction()" id="myBtn">Read more</button>

    </section>
    <footer class="footer " style="margin:14rem 0 0 0">
      <div class="waves">
        <div class="wave" id="wave1"></div>
        <div class="wave" id="wave2"></div>
        <div class="wave" id="wave3"></div>
        <div class="wave" id="wave4"></div>
      </div>
      <ul class="social-icon">
        <li class="social-icon__item"><a class="social-icon__link" href="#">
            <ion-icon name="logo-facebook"></ion-icon>
          </a></li>
        <li class="social-icon__item"><a class="social-icon__link" href="#">
            <ion-icon name="location-outline"></ion-icon>
          </a></li>
        <li class="social-icon__item"><a class="social-icon__link" href="#">
            <ion-icon name="logo-linkedin"></ion-icon>
          </a></li>
        <li class="social-icon__item"><a class="social-icon__link" href="#">
            <ion-icon name="logo-instagram"></ion-icon>
          </a></li>
      </ul>
      <ul class="menu">
        <li class="menu__item"><a class="menu__link" href="#">الصفحة الرئيسيه</a></li>
        <li class="menu__item"><a class="menu__link" href="pages/AllCars.php">كل العربيات</a></li>
        <li class="menu__item"><a class="menu__link" href="pages/NewCars.php">العربيات الجديده</a></li>
        <li class="menu__item"><a class="menu__link" href="#">الاسئله المتكرره</a></li>
        <li class="menu__item"><a class="menu__link" href="pages/contactus.php">تواصل معنا</a></li>
  
      </ul>
      <p>&copy; جميع الحقوق محفوظه لشركه <span style="font-weight: bolder; color: #050a12;">الرجل العناب</span> لعام <span style="font-weight: bolder; color: #050a12;">2023</span></p>
    </footer>
    
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
  
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"
      integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    ></script>
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
      integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    ></script>
    <script>
      $(document).ready(function () {
        $(".owl-carousel").owlCarousel();
      });
      var $owl = $(".owl-carousel");

      $owl.children().each(function (index) {
        $(this).attr("data-position", index); // NB: .attr() instead of .data()
      });

      $owl.owlCarousel({
        center: true,
        loop: true,
        items: 5,
        autoplay: true,
        autoplayTimeout: 1500,
        autoplayHoverPause: true,
        rtl: true,
        responsive: {
          0: {
            items: 1,
            nav: true,
          },
          600: {
            items: 3,
            nav: true,
          },
          1000: {
            items: 7,
            nav: true,
            loop: true,
          },
        },
      });

      $(document).on("click", ".owl-item>div", function () {
        // see https://owlcarousel2.github.io/OwlCarousel2/docs/api-events.html#to-owl-carousel
        var $speed = 300; // in ms
        $owl.trigger("to.owl.carousel", [$(this).data("position"), $speed]);
      });
    </script>
    <script src="assesst/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="js/home.js"></script>
  </body>
</html>
