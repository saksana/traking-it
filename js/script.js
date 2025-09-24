flatpickr(".dt", {
  dateFormat: "d/m/Y",
});
function checkdelete(data,docid) {
  let id = data;
  Swal.fire({
    title: "ແຈ້ງເຕືອນ",
    text: "ຕ້ອງການລົບຂໍ້ມູນຫຼືບໍ່?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes, delete it!",
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "action.php?listid="+id+"&docid="+docid;
    }
  });
}

$(document).ready(function () {
  $(".add_item_btn").click(function (e) {
    e.preventDefault();
    $("#show_item").append(`<div class="row append_item">
                      <div class="col-lg-6" >
                          <input type="text" name="listname[]" class="form-control form-control-sm" placeholder="ລາຍການຊື້">
                      </div>
                      <div class="col-lg-1 py-1" >
                          <input type="text" name="qty[]" class="form-control form-control-sm" placeholder="ຈຳນວນ">
                      </div>
                      <div class="col-lg-1 py-1" >
                          <input type="text" name="unit[]" class="form-control form-control-sm" placeholder="ຫົວໜ່ວຍ">
                      </div>
                      <div class="col-lg-3 py-1" >
                          <textarea rows="1" name="decom[]" class="form-control form-control-sm" placeholder="ລາຍລະອຽດ"></textarea>
                      </div>

                      <div class="col-lg-1 py-1">
                      <button style="width:40px" class="btn btn-danger remove_item_btn btn-sm">x</button>
                      </div>
              </div>`);
  });
  $(document).on("click", ".remove_item_btn", function (e) {
    e.preventDefault();
    let row_item = $(this).parent().parent();
    $(row_item).remove();
  });
});
