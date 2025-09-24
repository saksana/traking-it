<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="css/style.css">

<?php
date_default_timezone_set("Asia/Bangkok");
require 'config/function.php';

if (isset($_POST['savefile'])) {
    $year = date("Y");
    $number = "";
    $checknum =  mysqli_query($con, "SELECT * FROM tracking ORDER BY id DESC LIMIT 1");
    $ndata = mysqli_fetch_assoc($checknum);
    $r_check = mysqli_num_rows($checknum);
    if ($r_check > 0) {
        $docs = $ndata['number'];

        $substr = substr($docs, 0, -8) + 1;
        $number = $substr . "-IT/$year";
    } else {
        $number = "10001-IT/$year";
    }


    $name = $_POST['name'];
    $user = $_POST['user'];
    $deid = $_POST['deid'];
    $detail = $_POST['detail'];
    $date = date('Y-m-d H:i:s');
    $data = [
        'name' => $name,
        'user' => $user,
        'deid' => $deid,
        'detail' => $detail,
        'date' => $date,
        'number' => $number,
        'status' => "0"
    ];

    $result =  insert('tracking', $data);
    $link_address = "index.php";
    echo "<script>
        $(document).ready(function(){
            Swal.fire({
                icon: 'success',
                title: 'ສຳເຫຼັດ',
                text: 'ບັນທຶກຂໍ້ມູນແລ້ວ',
                showConfirmButton : false,
                timer:2000,
                footer: '<a class=" . '"btn btn-primary"' . " href=" . "$link_address" . ">OK</a>'
              });
        });
        </script>";
    header("refresh:2, Url=$link_address");
    exit();
}

?>