<?php require "header.php"  ?>

<body class="pb-3">
  <?php require "nav.php"  ?>
  <div class="py-2 px-md-5 border-bottom text-dark">Home / <span style="color:darkblue;">ຂໍ້ມູນ</span></div>
  <div class="container-fluid  pb-5 mt-3">
    <section class="content">
      <div class="card card-info card-outline ">
        <div class="card-header">
          <label>ຂໍ້ມູນທັງໝົດ</label>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
          <div class="table-responsive">
            <table id="example2" class="table table-hover table-bordered">
              <thead>
                <tr>
                  <th class="d-none">ລະຫັດ</th>
                  <th>ເລກທີເອກະສານ</th>
                  <th>ຜູ້ແຈ້ງບັນຫາ</th>
                  <th>ລາຍລະອຽດການສັ່ງຊື້</th>
                  <th>ສະຖານະ</th>
                  <th>IT</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $result = getAll("tracking");
                foreach ($result as $row) {
                ?>
                  <tr>
                    <td class="d-none"><?= $row["id"] ?></td>
                    <td><?= $row["number"] ?></td>
                    <td><?= $row["user"] ?></td>
                    <td><?= $row["detail"] ?></td>
                    <td><?= $row["status"]=="0"?"ຍັງບໍ່ມີການຕອບກັບ":"ຕອບກັບແລ້ວ" ?></td>
                    <td><?= $row["name"] ?></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.row -->
    </section>
  </div>
  <?php require "footer.php" ?>
</body>

</html>