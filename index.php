<?php require "header.php"  ?>

<body class="pb-3">
    <?php require "nav.php"  ?>
    <div class="py-2 px-md-5 border-bottom text-dark">Home / <span style="color:darkblue;">ສ້າງລາຍການ</span></div>
    <div class="container  pb-5 mt-3">
        <div class="text-dark text-start text-left">
            <form action="action.php" method="POST">
            <div class="card card-info card-outline col-md-8">
                <div class="card-header">
                    ຟອມສ້າງຂໍ້ມູນ
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <sapn class="">ຜູ້ແກ້ໄຂບັນຫາ</sapn>
                            <select class="form-control form-control-sm" name="name" required>
                                <option value="">-- ເລືອກ --</option>
                                <option value="ທ. ຄຳພອນ ທະວີຄຳ">ທ. ຄຳພອນ ທະວີຄຳ</option>
                                <option value="ທ. ອານຸສອນ ຈັນດາລາ">ທ. ອານຸສອນ ຈັນດາລາ</option>
                                <option value="ທ. ສາຍຍັນ ວໍລະສິດ">ທ. ສາຍຍັນ ວໍລະສິດ</option>
                                <option value="ທ. ສັກສະນະ ສຸທຳມະວົງ">ທ. ສັກສະນະ ສຸທຳມະວົງ</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <sapn class="">ຜູ້ແຈ້ງບັນຫາ</sapn>
                            <input class="form-control form-control-sm" type="text" name="user" id="" required />
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <sapn class="">ພະແນກ</sapn>
                            <select class="form-control form-control-sm" name="deid" required>
                                <option value="">-- ເລືອກ --</option>
                                <?php
                                $result = getAll("department");
                                foreach ($result as $row) {
                                ?>
                                    <option value="<?= $row["deid"] ?>"><?= $row["dename"] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <sapn class="">ລາຍລະອຽດຂອງປັນຫາ</sapn>
                            <textarea rows="6" class="form-control form-control-sm" type="text" name="detail" id="" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white borfer-top">
                    <button name="savefile" class="btn btn-info btn-sm py-2 px-3">ບັນທຶກຂໍ້ມູນ</button>
                    <input type="reset" class="btn btn-danger btn-sm py-2 px-3" value="ຍົກເລີກ" />
                </div>
            </div>
            </form>
        </div>
    </div>
    <?php require "footer.php" ?>
</body>

</html>