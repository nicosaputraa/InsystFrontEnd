$(document).ready(function () {

    $("#productTable").DataTable({
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
    });

    $("#btnSaveProduct").on("click", function () {
        alert(
            "Data berhasil disimpan."
        );
        $("#modalAddProduct").modal("hide");
    });
});
