<?php
include_once '../login/connect.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../home.php');
    exit();
}
if ($_SESSION['brands_id'] == '') {
    header('Location: addcar.php');
    exit();
}
$data = $con->prepare('select * from brands where id=?');
$data->execute(array($_SESSION['brands_id']));
$b = $data->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['send']) {
        $brands_id = $_SESSION['brands_id'];
        $models_id = $_POST['models'];
        $year = $_POST['year'];
        $color = filter_var($_POST['color'], FILTER_SANITIZE_STRING);
        $state = $_POST['state'];
        $state2 = $_POST['state2'];
        $km = $_POST['km'];
        $price = $_POST['price'];
        //========================
        $errorsfront = [];
        $namefront = $_FILES['imgfront']['name'];
        $tmp_namefront = $_FILES['imgfront']['tmp_name'];
        $sizefront = $_FILES['imgfront']['size'];
        $typefront = $_FILES['imgfront']['type'];
        if ($sizefront > 100000000) {
            $errorsfront[] = 'must be less than 10M';
        }
        // $allextensionf =['jpg','png','gif'];
        // $af = explode('.',$namefront);
        // $extenf = end($af);
        // if(!in_array($extenf,$allextensionf)){
        //     $errorsfront[]='must be jpg, png,gif';    
        // }
        if ($errorsfront == []) {
            $nmf = rand(0, 1000000) . $namefront;
            $upf = 'cars';
            $movef = move_uploaded_file($tmp_namefront, "../$upf/$nmf");
            $nf = $upf . '/' . $nmf;

        }
        //===================================
        $errorsback = [];
        $nameback = $_FILES['imgback']['name'];
        $tmp_nameback = $_FILES['imgback']['tmp_name'];
        $sizeback = $_FILES['imgback']['size'];
        $typeback = $_FILES['imgback']['type'];
        if ($sizeback > 100000000) {
            $errorsback[] = 'must be less than 10M';
        }
        // $allextensionb =['jpg','png','gif'];
        // $ab = explode('.',$nameback);
        // $extenb = end($ab);
        // if(!in_array($extenb,$allextensionb)){
        //     $errorsback[]='must be jpg, png,gif';    
        // }
        if ($errorsback == []) {
            $nmb = rand(0, 1000000) . $nameback;
            $upb = 'cars';
            $moveb = move_uploaded_file($tmp_nameback, "../$upb/$nmb");
            $nb = $upb . '/' . $nmb;

        }
        //=========================================
        $errorsside = [];
        $nameside = $_FILES['imgside']['name'];
        $tmp_nameside = $_FILES['imgside']['tmp_name'];
        $sizeside = $_FILES['imgside']['size'];
        $typeside = $_FILES['imgside']['type'];
        if ($sizeside > 100000000) {
            $errorsside[] = 'must be less than 10M';
        }
        // $allextensions =['jpg','png','gif'];
        // $as = explode('.',$nameside);
        // $extens = end($as);
        // if(!in_array($extens,$allextensions)){
        //     $errorsback[]='must be jpg, png,gif';    
        // }
        if ($errorsside == []) {
            $nms = rand(0, 1000000) . $nameside;
            $ups = 'cars';
            $moves = move_uploaded_file($tmp_nameside, "../$ups/$nms");
            $ns = $ups . '/' . $nms;

        }
        //============================================
        $errorsengine = [];
        $nameengine = $_FILES['imgengine']['name'];
        $tmp_nameengine = $_FILES['imgengine']['tmp_name'];
        $sizeengine = $_FILES['imgengine']['size'];
        $typeengine = $_FILES['imgengine']['type'];
        if ($sizeengine > 100000000) {
            $errorsengine[] = 'must be less than 10M';
        }
        // $allextensione =['jpg','png','gif'];
        // $ae = explode('.',$nameengine);
        // $extene = end($ae);
        // if(!in_array($extene,$allextensione)){
        //     $errorsengine[]='must be jpg, png,gif';    
        // }
        if ($errorsengine == []) {
            $nme = rand(0, 1000000) . $nameengine;
            $upe = 'cars';
            $movee = move_uploaded_file($tmp_nameengine, "../$upe/$nme");
            $ne = $upe . '/' . $nme;
        }
        //=======================================
        $errorsIN = [];
        $nameIN = $_FILES['imgin']['name'];
        $tmp_nameIN = $_FILES['imgin']['tmp_name'];
        $sizeIN = $_FILES['imgin']['size'];
        $typeIN = $_FILES['imgin']['type'];
        if ($sizeIN > 100000000) {
            $errorsIN[] = 'must be less than 10M';
        }
        // $allextensione =['jpg','png','gif'];
        // $ae = explode('.',$nameengine);
        // $extene = end($ae);
        // if(!in_array($extene,$allextensione)){
        //     $errorsengine[]='must be jpg, png,gif';    
        // }
        if ($errorsIN == []) {
            $nmIN = rand(0, 1000000) . $nameIN;
            $upIN = 'cars';
            $moveIN = move_uploaded_file($tmp_nameIN, "../$upIN/$nmIN");
            $nIN = $upIN . '/' . $nmIN;
        }
        // ========================================


        if ($models_id != '' && $year != '' && $color != '' && $price != '') {
            $data3 = $con->prepare('select * from models where id=?');
            $data3->execute(array($models_id));
            $modellls = $data3->fetch();
            $modelll = $modellls['title'] . $year;
            $data = $con->prepare('
            INSERT INTO `car` 
            ( `brands_id`, `users_id`, `models_id`, `year`, `model`, `price`, `state2`, `state`, `kilometers`, `color`, `image`, `imageBack`, `imageSide`, `imageEngine`, `imageIN`)
            VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
                        ');
            $data->execute(array($brands_id, $_SESSION['user_id'], $models_id, $year, $modelll, $price, $state, $state2, $km, $color, $nf, $nb, $ns, $ne, $nIN));
            header('Location: ../home.php');
            exit();
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="addcar2.css">
    <link rel="stylesheet" href="../assesst/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assesst/fontawsem/css/font-awesome.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"
        integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" rel="stylesheet" />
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
    <section class="first">
        <h1>باقي التفاصيل</h1>
        <h6 class="">تنبيه: يتم مراجعه السيارات بشكل دوري من قبل المسؤولين اذا وجدت بيانات مغلوطه يتم حذفها فورا </h6>

    </section>
    <section class="second container mb-5">
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
            <div class="dis mt-2">
                <p>الماركه :-</p>
                <select name="brand" id="" disabled="disabled">
                    <option value="<?= $b['id'] ?>">
                        <?= $b['title'] ?>
                    </option>
                </select>
            </div>
            <hr>
            <div class="dis mt-2">
                <p>الموديلات :-</p>
                <select name="models" id="">
                    <option value="" selected checked>--اختر اموديل--</option>
                    <?php
                    $data2 = $con->prepare('select * from models where brands_id=?');
                    $data2->execute(array($_SESSION['brands_id']));
                    $models = $data2->fetchAll();
                    foreach ($models as $model) { ?>
                        <option value="<?= $model['id'] ?>">
                            <?= $model['title'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <hr>
            <div class="dis">
                <p>السنه :-</p>
                <input type="number" name="year" id="">
            </div>
            <hr>
            <div class="dis">
                <p>اللون :-</p>
                <input type="text" name="color" id="">
            </div>
            <hr>
            <div class="dis d-flex">
                <p>الحاله :-</p>
                <div class="d-flex flex-column">
                    <div>
                        <input type="radio" name="state" value="used" id="used" checked><label for="used">Used</label>
                    </div>
                    <div>
                        <input type="radio" name="state" value="new" id="new"><label for="new">new</label>
                    </div>
                </div>
            </div>
            <hr>
            <div class="dis d-flex">
                <p>نوع ناقل الحركه :-</p>
                <div class="d-flex flex-column">
                    <div>
                        <input type="radio" name="state2" value="manual" id="manual" checked><label
                            for="manual">manual</label>
                    </div>
                    <div>
                        <input type="radio" name="state2" value="automatic" id="automatic"><label
                            for="automatic">automatic</label>
                    </div>
                </div>
            </div>
            <hr>
            <div class="dis">
                <p>عدد الكيلومترات :-</p>
                <input type="number" name="km" id="" placeholder="برجاء وضع 0 اذا كانت جديده">
            </div>
            <hr>
            <div class="dis">
                <p>السعر :-</p>
                <input type="number" name="price" id="">
            </div>
            <h6>تنبيه: يجب ان يكون السعر متناسبا مع السياره </h6>
            <hr>
            <div class="dis">
                <p>صوره للسياره(امام) :-</p>
                <input type="file" name="imgfront" id="" accept="image" require>
            </div>
            <hr>
            <div class="dis">
                <p>صوره للسياره(خلف) :-</p>
                <input type="file" name="imgback" id="" accept="image" require>
            </div>
            <hr>
            <div class="dis">
                <p>صوره للسياره(جانب) :-</p>
                <input type="file" name="imgside" id="" accept="image" require>
            </div>
            <hr>
            <div class="dis">
                <p>صوره للمحرك داخل الكبوت :-</p>
                <input type="file" name="imgengine" id="" accept="image" require>
            </div>
            <hr>
            <div class="dis">
                <p>صوره للسياره(داخل) اختياري:-</p>
                <input type="file" name="imgin" id="" accept="image">
            </div>
            <hr>

            <div class="l mb-3 d-flex justify-content-center">
                <a href="addcar.php" class="btn btn-primary mx-2">الرجوع لتغيير الماركه</a>
                <input type="submit" value="بيعلي العربيه" name="send" class="btn btn-success mx-2">
            </div>
        </form>
    </section>


</body>

</html>