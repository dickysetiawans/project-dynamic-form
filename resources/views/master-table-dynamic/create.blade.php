@extends('layouts.app')
@section('title') Create Master Table Dynamic @endsection
@section('content')
<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Create Master Table Dynamic</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('master-table-dynamics.index') }}">Master Table Dynamic</a></li>
             <li class="breadcrumb-item active">Create</li>
           </ol>


          </div>
          <br>
          
        </div>
      </div><!-- /.container-fluid -->
</section>
<section class="content">
  <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            <div class="col-md-12">
            <!-- general form elements -->
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Create</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->

                <form action="{{ route('master-table-dynamics.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="nama_caption_table">Table Caption</label>
                                    <input type="text" class="form-control" id="nama_caption_table" name="nama_caption_table" value="{{ old('nama_caption_table') }}" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="name_table">Table Name</label>
                                    <input type="text" class="form-control" id="name_table" name="name_table" value="{{ old('name_table') }}" readonly>
                                </div>
                            </div>
                            <div class="col-sm-12">
                              <div class="form-group">
                                <hr>
                                  <label>List Column</label>
                                  <br>
                                  <button type="button" class="btn btn-sm btn-success" id="add-row">+ Add </button>
                                  <br>
                                  <table class="table table-bordered">
                                    <thead>
                                      <tr>
                                        <th>Field Caption</th>
                                        <th>Field Name</th>
                                        <th>Tipe</th>
                                        <th>Src Table</th>
                                        <th>Src Colum</th>
                                        <th>Aksi</th>
                                      </tr>
                                    </thead>
                                    <tbody id="detail-tbody">
                                      <!-- Baris awal -->
                                      <!-- <tr>
                                        <td><input type="text" class="form-control" name="nama_pembayaran[]"></td>
                                        <td><input type="number" class="form-control percent" name="percent_pembayaran[]"></td>
                                        <td><input type="number" class="form-control harga" name="harga_pembayaran[]"></td>
                                        <td><button type="button" class="btn btn-danger btn-sm delete-row">Hapus</button></td>
                                      </tr> -->
                                    </tbody>
                                  </table>
                               </div>
                            </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-info">Simpan</button>
                        <a class="btn btn-info" href="{{ route('master-table-dynamics.index') }}">Back</a>
                    </div>  
                </form>
            </div>
          </div>
        </div>
      </div>
  </div>
</section>
@endsection
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const tbody = document.getElementById("detail-tbody");

   document.getElementById("add-row").addEventListener("click", function () {
    const row = document.createElement("tr");

      row.innerHTML = `
          <td><input type="text" name="details[nama_field_caption][]" class="form-control" required></td>
          <td><input type="text" name="details[nama_field][]" class="form-control" readonly></td>
          <td>
              <select name="details[tipe][]" class="form-control tipe-select" required>
                  <option value="STRING">STRING</option>
                  <option value="NUMERIC">NUMERIC</option>
                  <option value="DATA">DATA</option>
              </select>
          </td>
          <td>
              <select name="details[base_on_table_id][]" class="form-control base-table" style="display:none">
                  <option value="">--Pilih Table--</option>
              </select>
          </td>
          <td>
              <select name="details[base_on_value_field_id][]" class="form-control base-field" style="display:none">
                  <option value="">--Pilih Field--</option>
              </select>
          </td>
          <td><button type="button" class="btn btn-sm btn-danger delete-row">Hapus</button></td>
      `;

      document.getElementById("detail-tbody").appendChild(row);

      // Fetch table list for new row
      fetchTables(row);
  });

    tbody.addEventListener("click", function (e) {
        if (e.target.classList.contains("delete-row")) {
            e.target.closest("tr").remove();
        }
    });
});
document.addEventListener("change", function (e) {
    if (e.target.classList.contains("tipe-select")) {
        const row = e.target.closest("tr");
        const tableSelect = row.querySelector(".base-table");
        const fieldSelect = row.querySelector(".base-field");

        if (e.target.value === "DATA") {
            tableSelect.style.display = "block";
            fieldSelect.style.display = "block";
        } else {
            tableSelect.style.display = "none";
            fieldSelect.style.display = "none";
        }
    }

    // Saat memilih table, isi field-nya
    if (e.target.classList.contains("base-table")) {
        const row = e.target.closest("tr");
        const fieldSelect = row.querySelector(".base-field");
        const selectedTableId = e.target.value;

        if (selectedTableId) {
            fetch(`/get-fields/${selectedTableId}`)
                .then(res => res.json())
                .then(data => {
                    fieldSelect.innerHTML = '<option value="">--Pilih Field--</option>';
                    data.fields.forEach(field => {
                        fieldSelect.innerHTML += `<option value="${field.id}">${field.nama_field_caption}</option>`;
                    });
                });
        }
    }
});
function fetchTables(row) {
    const tableSelect = row.querySelector(".base-table");
    fetch('/get-tables')
        .then(res => res.json())
        .then(data => {
            data.tables.forEach(t => {
                tableSelect.innerHTML += `<option value="${t.id}">${t.nama_caption_table}</option>`;
            });
        });
}
</script>
@endpush
