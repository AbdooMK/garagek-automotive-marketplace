<?php
include_once '../login/connect.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../home.php');
    exit();
}
?>


<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['submit']) {


        $select = $_POST['select'];
        $_SESSION['brands_id'] = $select;
        header('Location: addcar2.php');
        exit();
    }
}

?>
<?php

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="addcar.css">
    <link rel="stylesheet" href="../assesst/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assesst/fontawsem/css/font-awesome.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
        integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"
        integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;700;800;900&display=swap"
        rel="stylesheet">
</head>

<body>
    <section class="firstSec ">
        <h1 class="">كيفيه اضافه سيارتك علي الموقع</h1>
        <h3 class="">برجاء تتبع التعليمات لتظهر سيارتك للناس بالطريقه الصحيحه ولا تتعرض للحذف من قبل المسؤولين</h3>

        <ol>
            <li>
                <div class="title">الخطوه 1</div>
                <div class="descr">اختيار ماركه السياره بطريقه صحيحه</div>
            </li>
            <li>
                <div class="title">الخطوه 2</div>
                <div class="descr">اختيار البراند التابع لماركه السياره</div>
            </li>
            <li>
                <div class="title">الخطوه 3</div>
                <div class="descr"> اختيار سنه الانتاج ولون السياره وحالتها</div>
            </li>
            <li>
                <div class="title">الخطوه 4</div>
                <div class="descr">تصوير السياره من الاربع جهات امام ،الجانبان ومن الخلف</div>
            </li>
            <li>
                <div class="title">الخطوه 5</div>
                <div class="descr">تصوير المحرك داخل الكبوت</div>
            </li>
            <li>
                <div class="title">الخطوه 6</div>
                <div class="descr">تمت الإضافه بنجاح</div>
            </li>
        </ol>

    </section>

    <section class="secondSec">
        <h2>اختر الماركه:-</h2>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
            <div class="selected">
                <select name="select" value="select">
                    <option value="" selected disabled>--إختر الماركه--</option>
                    <?php
                    include_once 'classes.php';
                    $brnds = new addCar($con);
                    $brand = $brnds->getBrands();
                    foreach ($brand as $brands) {
                        ?>
                        <option value="<?= $brands['id']; ?>"><?= $brands['title']; ?></option>

                    <?php } ?>
                </select>

            </div>
            <input type="submit" value="submit" name="submit" class="btn btn-primary">
        </form>
    </section>
    <script src="../assesst/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>