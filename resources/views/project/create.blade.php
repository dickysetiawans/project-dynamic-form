@extends('layouts.app')
@section('title') Create Project @endsection
@section('content') 
<section class="content-header">
    <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
            <h1>Create Project</h1>
         </div>
         <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Project</a></li>
             <li class="breadcrumb-item active">Create</li>
           </ol>

         </div>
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
              <form action="{{ route('projects.store') }}" method="post">
              	@csrf
                <div class="card-body">
                	<div class="row">
                    	<div class="col-sm-12">
                    		<div class="form-group">
			                    <label for="project_name">Nama Project </label>
			                    <input type="text" class="form-control" id="project_name"   name="project_name" placeholder="Nama Project" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="percent_retensi">Percent Retensi (%)</label>
			                    <input type="number" class="form-control" id="percent_retensi"   name="percent_retensi" placeholder="0" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="harga_retensi">Harga Retensi (Rp)</label>
			                    <input type="number" class="form-control" id="harga_retensi"   name="harga_retensi" placeholder="0" required>
			                </div>
                    	</div>
                    	
                    	<div class="col-sm-12">
                    		<div class="form-group">
			                    <label for="total_nilai_kontrak">Total Nilai Kontrak (Rp)</label>
			                    <input type="number" class="form-control" id="total_nilai_kontrak"   name="total_nilai_kontrak" placeholder="Total Nilai Kontrak" required>
			                </div>
                    	</div>
                    	

                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="percent_material">Percent Material (%)</label>
			                    <input type="number" class="form-control" id="percent_material"   name="percent_material" placeholder="0" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="harga_material">Harga Material (Rp)</label>
			                    <input type="number" class="form-control" id="harga_material"   name="harga_material" placeholder="0" required>
			                </div>
                    	</div>
                    	

                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="percent_jasa">Percent Jasa (%)</label>
			                    <input type="number" class="form-control" id="percent_jasa"   name="percent_jasa" placeholder="0" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="harga_jasa">Harga Jasa (Rp)</label>
			                    <input type="number" class="form-control" id="harga_jasa"   name="harga_jasa" placeholder="0" required>
			                </div>
                    	</div>


                    	


                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="percent_dp">Percent Dp (%) </label>
			                    <input type="number" class="form-control" id="percent_dp"   name="percent_dp" placeholder="0" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="harga_dp">Harga Dp (Rp)</label>
			                    <input type="number" class="form-control" id="harga_dp"   name="harga_dp" placeholder="0" required>
			                </div>
                    	</div>
                    	<div class="col-sm-12">
                    		<div class="form-group">
                    			<hr>
            							  <label>Detail Pembayaran</label>
            							  <br>
            							  <button type="button" class="btn btn-sm btn-success" id="add-row">+ Tambah </button>
            							  <br>
            							  <table class="table table-bordered">
            							    <thead>
            							      <tr>
            							        <th>Nama Pembayaran</th>
                                  <th>Percent Pembayaran (%)</th>
                                  <th>Harga Pembayaran (Rp)</th>
                                  <th>Pot DP</th>
                                  <th>DPP</th>
                                  <th>Percent PPN (%)</th>
                                  <th>PPN (Rp)</th>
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
                         
                         <div class="mb-3">
                          <label><strong>Ringkasan Pembayaran</strong></label>
                          <table class="table table-bordered" style="max-width: 600px;">
                            <thead>
                              <tr>
                                <th></th>
                                <th>DP</th>
                                <th>DPP</th>
                                <th>Retensi</th>
                                <th>Total</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td><strong>TOTAL</strong></td>
                                <td id="total-dp">0</td>
                                <td id="total-dpp">0</td>
                                <td id="total-retensi">0</td>
                                <td id="total-semua">0</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>

                <div class="col-sm-12">
                    <div class="form-group">
                    		  <hr>
        							  <label>Detail Material</label>
        							  <br>
        							  <button type="button" class="btn btn-sm btn-success" id="add-material-row">+ Tambah </button>
        							  <br>
        							  <table class="table table-bordered">
        							    <thead>
        							      <tr>
        							        <th>Nama Material</th>
        							        <th>Harga (Rp)</th>
        							        <th>Aksi</th>
        							      </tr>
        							    </thead>
        							    <tbody id="material-tbody">
        							    </tbody>
        							  </table>
        							</div>
        						</div>
                  </div> 
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-info">Save</button>
                  <a class="btn btn-info" href="{{ route('projects.index') }}">Back</a>
                </div>
              </form>
            </div>
            <!-- /.card -->

            <!-- general form elements -->
           
          </div>
      	</div>
      </div>
  </div>
</section>

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const totalKontrak = document.getElementById('total_nilai_kontrak');
  const hargaDpInput = document.getElementById('harga_dp');
  const hargaRetensiInput = document.getElementById('harga_retensi');
  const tbody = document.getElementById('detail-tbody');
  const addRowBtn = document.getElementById('add-row');

  // ======================= Utility Functions =======================
  function calculateHarga(percent, total) {
    return Math.round((percent / 100) * total);
  }

  function calculatePercent(harga, total) {
    return Math.round((harga / total) * 100);
  }

  function updateSummaryTotals() {
    const hargaDP = parseFloat(hargaDpInput?.value) || 0;
    const totalRetensi = parseFloat(hargaRetensiInput?.value) || 0;

    let totalDPP = 0;
    const rows = document.querySelectorAll('#detail-tbody tr');
    rows.forEach(row => {
      const dppInput = row.querySelector('.dpp');
      const dpp = parseFloat(dppInput?.value) || 0;
      totalDPP += dpp;
    });

    const totalSemua = hargaDP + totalDPP + totalRetensi;

    document.getElementById('total-dp').innerText = hargaDP.toLocaleString('id-ID');
    document.getElementById('total-dpp').innerText = totalDPP.toLocaleString('id-ID');
    document.getElementById('total-retensi').innerText = totalRetensi.toLocaleString('id-ID');
    document.getElementById('total-semua').innerText = totalSemua.toLocaleString('id-ID');
  }

  function bindPercentField(percentId, hargaId, updateDPDisplay = false) {
    const percentField = document.getElementById(percentId);
    const hargaField = document.getElementById(hargaId);
    if (!percentField || !hargaField) return;

    percentField.addEventListener('input', function () {
      const total = parseFloat(totalKontrak.value);
      const percent = parseFloat(this.value);

      if (isNaN(total) || total <= 0) {
        alert('Harap isi Total Nilai Kontrak terlebih dahulu.');
        this.value = '';
        hargaField.value = '';
        return;
      }

      if (percent < 0 || percent > 100) {
        alert('Persentase harus antara 0 sampai 100%.');
        this.value = '';
        hargaField.value = '';
        return;
      }

      const harga = calculateHarga(percent, total);
      hargaField.value = harga;
      if (updateDPDisplay) updateSummaryTotals();
    });

    hargaField.addEventListener('input', function () {
      const total = parseFloat(totalKontrak.value);
      const harga = parseFloat(this.value);

      if (isNaN(total) || total <= 0) {
        alert('Harap isi Total Nilai Kontrak terlebih dahulu.');
        this.value = '';
        percentField.value = '';
        return;
      }

      if (harga > total) {
        alert('Harga tidak boleh melebihi Total Nilai Kontrak.');
        this.value = '';
        return;
      }

      percentField.value = calculatePercent(harga, total);
      if (updateDPDisplay) updateSummaryTotals();
    });
  }

  function resetFieldsExceptRetensi() {
    ['percent_material', 'harga_material', 'percent_jasa', 'harga_jasa', 'percent_dp', 'harga_dp'].forEach(id => {
      const el = document.getElementById(id);
      if (el) el.value = '';
    });
  }

  function validateTotals() {
    const hargaDp = parseFloat(hargaDpInput?.value) || 0;

    let totalPotDp = 0, totalDpp = 0, totalPpnK = 0;

    tbody.querySelectorAll('tr').forEach(row => {
      totalPotDp += parseFloat(row.querySelector('.pot-dp')?.value || 0);
      totalDpp += parseFloat(row.querySelector('.dpp')?.value || 0);
      totalPpnK += parseFloat(row.querySelector('.ppn-k')?.value || 0);
    });

    if (totalPotDp > hargaDp) {
      alert('Total Pot DP tidak boleh lebih dari Harga DP.');
      return false;
    }

    if (totalDpp > parseFloat(totalKontrak.value)) {
      alert('Total DPP tidak boleh lebih dari Total Nilai Kontrak.');
      return false;
    }

    if (totalPpnK > totalDpp) {
      alert('Total PPN K tidak boleh lebih dari Total DPP.');
      return false;
    }

    return true;
  }

  function validateAllRows() {
    const totalKontrakValue = parseFloat(totalKontrak.value);
    if (isNaN(totalKontrakValue) || totalKontrakValue <= 0) return;

    let totalHarga = 0, totalPercent = 0;

    tbody.querySelectorAll('tr').forEach(row => {
      totalHarga += parseFloat(row.querySelector('.harga')?.value || 0);
      totalPercent += parseFloat(row.querySelector('.percent')?.value || 0);
    });

    if (totalHarga > totalKontrakValue || totalPercent > 100) {
      alert('Total harga atau persen melebihi Total Nilai Kontrak!');
      tbody.querySelectorAll('tr').forEach(row => {
        ['harga', 'percent', 'pot-dp', 'dpp', 'percent-ppn', 'ppn-k'].forEach(cls => {
          row.querySelector(`.${cls}`).value = '';
        });
      });
      return false;
    }

    if (!validateTotals()) {
      tbody.querySelectorAll('tr').forEach(row => {
        ['pot-dp', 'dpp', 'percent-ppn', 'ppn-k'].forEach(cls => {
          row.querySelector(`.${cls}`).value = '';
        });
      });
      return false;
    }

    return true;
  }

  function addEvents(row) {
    const percentInput = row.querySelector('.percent');
    const hargaInput = row.querySelector('.harga');
    const potDpInput = row.querySelector('.pot-dp');
    const dppInput = row.querySelector('.dpp');
    const percentPpnInput = row.querySelector('.percent-ppn');
    const ppnKInput = row.querySelector('.ppn-k');

    function updatePotDpAndDpp() {
      const hargaDp = parseFloat(hargaDpInput?.value);
      const percent = parseFloat(percentInput.value) || 0;
      const harga = parseFloat(hargaInput.value) || 0;

      if (isNaN(hargaDp)) {
        alert('Isi Harga DP terlebih dahulu.');
        percentInput.value = '';
        hargaInput.value = '';
        return;
      }

      const potDp = calculateHarga(percent, hargaDp);
      const dpp = harga - potDp;

      potDpInput.value = potDp;
      dppInput.value = dpp;

      updatePpn();
      updateSummaryTotals();
    }

    function updatePpn() {
      const percentPpn = parseFloat(percentPpnInput.value) || 0;
      const dpp = parseFloat(dppInput.value) || 0;
      ppnKInput.value = calculateHarga(percentPpn, dpp);
    }

    percentInput.addEventListener('input', function () {
      hargaInput.value = calculateHarga(parseFloat(this.value), parseFloat(totalKontrak.value));
      updatePotDpAndDpp();
      validateAllRows();
    });

    hargaInput.addEventListener('input', function () {
      percentInput.value = calculatePercent(parseFloat(this.value), parseFloat(totalKontrak.value));
      updatePotDpAndDpp();
      validateAllRows();
    });

    percentPpnInput.addEventListener('input', function () {
      updatePpn();
      validateAllRows();
    });

    potDpInput.addEventListener('input', function () {
      const harga = parseFloat(hargaInput.value) || 0;
      const potDp = parseFloat(this.value) || 0;

      if (potDp > (parseFloat(hargaDpInput?.value) || 0)) {
        alert('Pot DP tidak boleh lebih dari Harga DP.');
        this.value = '';
        return;
      }

      dppInput.value = harga - potDp;
      updatePpn();
      updateSummaryTotals();
      validateAllRows();
    });

    dppInput.addEventListener('input', function () {
      const dpp = parseFloat(this.value) || 0;
      const harga = parseFloat(hargaInput.value) || 0;

      if (dpp > harga) {
        alert('DPP tidak boleh lebih dari Harga.');
        this.value = '';
        return;
      }

      updatePpn();
      updateSummaryTotals();
      validateAllRows();
    });

    ppnKInput.addEventListener('input', function () {
      const ppnK = parseFloat(this.value) || 0;
      const dpp = parseFloat(dppInput.value) || 0;

      if (ppnK > dpp) {
        alert('PPN K tidak boleh lebih dari DPP.');
        this.value = '';
        return;
      }
      validateAllRows();
    });

    row.querySelector('.delete-row').addEventListener('click', function () {
      row.remove();
      validateAllRows();
      updateSummaryTotals();
    });

    // Tambah trigger jika dpp manual diubah
    dppInput.addEventListener('input', updateSummaryTotals);
  }

  // ======================= Event Bindings =======================
  bindPercentField('percent_material', 'harga_material');
  bindPercentField('percent_jasa', 'harga_jasa');
  bindPercentField('percent_dp', 'harga_dp', true);

  document.getElementById('percent_retensi').addEventListener('input', resetFieldsExceptRetensi);
  document.getElementById('harga_retensi').addEventListener('input', resetFieldsExceptRetensi);

  // ======================= Add Row Logic =======================
  let pembayaranIndex = 1;
  addRowBtn.addEventListener('click', function () {
    const row = document.createElement('tr');
    row.innerHTML = `
      <td><input type="text" class="form-control" name="detail_pembayaran[${pembayaranIndex}][nama_pembayaran]" required></td>
      <td><input type="number" class="form-control percent" name="detail_pembayaran[${pembayaranIndex}][percent_pembayaran]" required></td>
      <td><input type="number" class="form-control harga" name="detail_pembayaran[${pembayaranIndex}][harga_pembayaran]" required></td>
      <td><input type="number" class="form-control pot-dp" name="detail_pembayaran[${pembayaranIndex}][pot_dp]"></td>
      <td><input type="number" class="form-control dpp" name="detail_pembayaran[${pembayaranIndex}][dpp]"></td>
      <td><input type="number" class="form-control percent-ppn" name="detail_pembayaran[${pembayaranIndex}][percent_ppn]"></td>
      <td><input type="number" class="form-control ppn-k" name="detail_pembayaran[${pembayaranIndex}][ppn_k]"></td>
      <td><button type="button" class="btn btn-danger btn-sm delete-row">Hapus</button></td>
    `;
    tbody.appendChild(row);
    addEvents(row);
    pembayaranIndex++;
  });

  // Bind existing rows on page load
  tbody.querySelectorAll('tr').forEach(addEvents);

  // Update total summary on page load
  updateSummaryTotals();
});
</script>
@endpush





<!-- Script Detail Material  -->
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const materialTbody = document.getElementById('material-tbody');
  const addMaterialBtn = document.getElementById('add-material-row');
  const totalKontrakInput = document.getElementById('total_nilai_kontrak');

  function formatNumber(number) {
    return parseInt(String(number).replace(/[^0-9]/g, '')) || 0;
  }

  function checkMaterialTotal() {
        const totalKontrak = formatNumber(totalKontrakInput.value);
        let totalHargaMaterial = 0;

        const hargaInputs = materialTbody.querySelectorAll('input[name*="[harga_material]"]');
        if (!totalKontrak) {
          alert('Total Nilai Kontrak harus diisi terlebih dahulu.');
          hargaInputs.forEach(input => input.value = '');
          return;
        }

        hargaInputs.forEach(input => {
          totalHargaMaterial += formatNumber(input.value);
        });

        if (totalHargaMaterial > totalKontrak) {
          alert('Total harga material melebihi Total Nilai Kontrak. Semua nilai dikosongkan.');
          hargaInputs.forEach(input => input.value = '');
        }
      }

  function addMaterialEvents(row) {
        row.querySelector('.delete-material-row').addEventListener('click', function () {
          const idInput = row.querySelector('input[name*="[id]"]');
          if (idInput) {
            const deletedInput = document.createElement('input');
            deletedInput.type = 'hidden';
            deletedInput.name = 'detail_material_delete[]';
            deletedInput.value = idInput.value;
            form.appendChild(deletedInput);
          }
          row.remove();
          checkMaterialTotal();
        });

        const hargaInput = row.querySelector('input[name*="[harga_material]"]');
        hargaInput.addEventListener('input', checkMaterialTotal);
      }
	let materialIndex = 1;

	addMaterialBtn.addEventListener('click', function () {
	  const row = document.createElement('tr');
	  row.innerHTML = `
	    <td><input type="text" class="form-control" name="detail_material[${materialIndex}][nama_material]" required></td>
	    <td><input type="number" class="form-control" name="detail_material[${materialIndex}][harga_material]" required></td>
	    <td><button type="button" class="btn btn-danger btn-sm delete-material-row">Hapus</button></td>
	  `;
	  materialTbody.appendChild(row);
	  addMaterialEvents(row);
	  materialIndex++;
  });

  // Bind existing rows
  materialTbody.querySelectorAll('tr').forEach(addMaterialEvents);

  // Optional: cek ulang ketika Total Nilai Kontrak diubah
  totalKontrakInput.addEventListener('input', checkMaterialTotal);
});
</script>

@endpush

