@extends('layouts.app')
@section('title') Edit Project @endsection
@section('content')
<section class="content-header">
    <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
            <h1>Edit Project</h1>
         </div>
         <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Project</a></li>
             <li class="breadcrumb-item active">Edit</li>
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
                <h3 class="card-title">Edit</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{ route('projects.update', $project->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="project_name">Nama Project </label>
                                <input type="text" class="form-control" id="project_name"   name="project_name" placeholder="Nama Project" value="{{ old('project_name', $project->project_name) }}" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="percent_retensi">Percent Retensi (%)</label>
                                <input type="number" class="form-control" id="percent_retensi"   name="percent_retensi" placeholder="0" value="{{ old('percent_retensi', $project->percent_retensi) }}" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="harga_retensi">Harga Retensi (Rp)</label>
                                <input type="number" class="form-control" id="harga_retensi"   name="harga_retensi" placeholder="0" value="{{ old('harga_retensi', $project->harga_retensi) }}"required>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="total_nilai_kontrak">Total Nilai Kontrak (Rp)</label>
                                <input type="number" class="form-control" id="total_nilai_kontrak"   name="total_nilai_kontrak" placeholder="Total Nilai Kontrak" value="{{ old('total_nilai_kontrak', $project->total_nilai_kontrak) }}" required>
                            </div>
                        </div>
                        
                        
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="percent_material">Percent Material (%)</label>
                                <input type="number" class="form-control" id="percent_material"   name="percent_material" placeholder="0" value="{{ old('percent_material', $project->percent_material) }}"required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="harga_material">Harga Material (Rp)</label>
                                <input type="number" class="form-control" id="harga_material"   name="harga_material" placeholder="0" value="{{ old('harga_material', $project->harga_material) }}"required>
                            </div>
                        </div>
                        

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="percent_jasa">Percent Jasa (%)</label>
                                <input type="number" class="form-control" id="percent_jasa"   name="percent_jasa" placeholder="0" value="{{ old('percent_jasa', $project->percent_jasa) }}"required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="harga_jasa">Harga Jasa (Rp)</label>
                                <input type="number" class="form-control" id="harga_jasa"   name="harga_jasa" placeholder="0" value="{{ old('harga_jasa', $project->harga_jasa) }}" required>
                            </div>
                        </div>


                        


                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="percent_dp">Percent Dp (%) </label>
                                <input type="number" class="form-control" id="percent_dp"   name="percent_dp" placeholder="0" value="{{ old('percent_dp', $project->percent_dp) }}" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="harga_dp">Harga Dp (Rp)</label>
                                <input type="number" class="form-control" id="harga_dp"   name="harga_dp" placeholder="0" value="{{ old('harga_dp', $project->harga_dp) }}" required>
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
                                      <th>Pot DP (Rp)</th>        <!-- baru -->
                                      <th>DPP (Rp)</th>           <!-- baru -->
                                      <th>Percent PPN (%)</th>    <!-- baru -->
                                      <th>PPN K (Rp)</th>         <!-- baru -->
                                      <th>Aksi</th>
                                    </tr>
                                  </thead>
                                  <tbody id="detail-tbody">
                                    @foreach ($project->detail_pembayaran as $i => $item)
                                      <tr>
                                        <td>
                                          <input type="text" name="detail_pembayaran[{{ $i }}][nama_pembayaran]" class="form-control" value="{{ $item->keterangan }}" required>
                                        </td>
                                        <td>
                                          <input type="number" name="detail_pembayaran[{{ $i }}][percent_pembayaran]" class="form-control percent" value="{{ $item->percent_pembayaran }}" required>
                                        </td>
                                        <td>
                                          <input type="number" name="detail_pembayaran[{{ $i }}][harga_pembayaran]" class="form-control harga" value="{{ $item->harga_pembayaran }}" required>
                                        </td>
                                        <td>
                                          <input type="number" name="detail_pembayaran[{{ $i }}][pot_dp]" class="form-control pot-dp" value="{{ $item->pot_dp }}" required>
                                        </td>
                                        <td>
                                          <input type="number" name="detail_pembayaran[{{ $i }}][dpp]" class="form-control dpp" value="{{ $item->dpp }}" required>
                                        </td>
                                        <td>
                                          <input type="number" name="detail_pembayaran[{{ $i }}][percent_ppn]" class="form-control percent-ppn" value="{{ $item->percent_ppn }}" required>
                                        </td>
                                        <td>
                                          <input type="number" name="detail_pembayaran[{{ $i }}][ppn_k]" class="form-control ppn-k" value="{{ $item->ppn_k }}" required>
                                        </td>
                                        <td>
                                          <button type="button" class="btn btn-danger btn-sm delete-row">Hapus</button>
                                        </td>
                                      </tr>
                                    @endforeach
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
                                    @foreach ($project->detail_material as $i => $item)
                                    <tr>
                                        <td>
                                            <input type="text" name="detail_material[{{ $i }}][nama_material]" class="form-control" value="{{ $item->nama_material }}" required>
                                        </td>
                                        <td>
                                            <input type="number" name="detail_material[{{ $i }}][harga_material]" class="form-control" value="{{ $item->harga_pembayaran }}" required>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm delete-material-row">Hapus</button>
                                        </td>
                                    </tr>
                                    
                                    @endforeach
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
  // Elemen utama
  const totalKontrakInput = document.getElementById('total_nilai_kontrak');
  const hargaDPInput = document.getElementById('harga_dp');
  const hargaRetensiInput = document.getElementById('harga_retensi');
  const tbody = document.getElementById('detail-tbody');
  const addRowBtn = document.getElementById('add-row');
  console.log()
  // Fungsi Helper
  function calculateHarga(percent, total) {
    return Math.round((percent / 100) * total);
  }

  function calculatePercent(harga, total) {
    if (total <= 0) return 0;
    return Math.round((harga / total) * 100);
  }

  function calculatePotDP(percentPembayaran, hargaDP) {
    console.log('ajsaujsa');
    return Math.round((percentPembayaran / 100) * hargaDP);
  }

  function calculateDPP(hargaPembayaran, potDP) {
    return Math.round(hargaPembayaran - potDP);
  }

  function calculatePPNK(percentPPN, dpp) {
    return Math.round((percentPPN / 100) * dpp);
  }

  // Update ringkasan total (summary)
  function updateSummaryTotals() {
    const hargaDP = parseFloat(hargaDPInput?.value) || 0;
    const totalRetensi = parseFloat(hargaRetensiInput?.value) || 0;

    let totalPotDP = 0;
    let totalDPP = 0;
    let totalPPNK = 0;
    let totalHargaPembayaran = 0;

    tbody.querySelectorAll('tr').forEach(row => {
      const potDP = parseFloat(row.querySelector('.pot-dp')?.value) || 0;
      const dpp = parseFloat(row.querySelector('.dpp')?.value) || 0;
      const ppnK = parseFloat(row.querySelector('.ppn-k')?.value) || 0;
      const harga = parseFloat(row.querySelector('.harga')?.value) || 0;

      totalPotDP += potDP;
      totalDPP += dpp;
      totalPPNK += ppnK;
      totalHargaPembayaran += harga;
      console.log(potDP)
    });

    const totalSemua = hargaDP + totalDPP + totalRetensi;

    // Update ke DOM (pastikan elemen ada)
    if (document.getElementById('total-dp')) document.getElementById('total-dp').innerText = hargaDP.toLocaleString('id-ID');
    if (document.getElementById('total-pot-dp')) document.getElementById('total-pot-dp').innerText = totalPotDP.toLocaleString('id-ID');
    if (document.getElementById('total-dpp')) document.getElementById('total-dpp').innerText = totalDPP.toLocaleString('id-ID');
    if (document.getElementById('total-retensi')) document.getElementById('total-retensi').innerText = totalRetensi.toLocaleString('id-ID');
    if (document.getElementById('total-ppn-k')) document.getElementById('total-ppn-k').innerText = totalPPNK.toLocaleString('id-ID');
    if (document.getElementById('total-semua')) document.getElementById('total-semua').innerText = totalSemua.toLocaleString('id-ID');
  }

  // Reset fields kecuali retensi & total kontrak
  function resetFieldsExceptRetensi() {
    ['percent_material', 'harga_material', 'percent_jasa', 'harga_jasa', 'percent_dp', 'harga_dp'].forEach(id => {
      const el = document.getElementById(id);
      if (el) el.value = '';
    });
  }

  // Validasi total keseluruhan
  function validateTotals() {
    const hargaDP = parseFloat(hargaDPInput?.value) || 0;
    const totalKontrak = parseFloat(totalKontrakInput?.value) || 0;

    let totalPotDP = 0, totalDPP = 0, totalPPNK = 0, totalHargaPembayaran = 0, totalPercentPembayaran = 0;

    tbody.querySelectorAll('tr').forEach(row => {
      totalPotDP += parseFloat(row.querySelector('.pot-dp')?.value || 0);
      totalDPP += parseFloat(row.querySelector('.dpp')?.value || 0);
      totalPPNK += parseFloat(row.querySelector('.ppn-k')?.value || 0);
      totalHargaPembayaran += parseFloat(row.querySelector('.harga')?.value || 0);
      totalPercentPembayaran += parseFloat(row.querySelector('.percent')?.value || 0);
    });

    if (totalPotDP > hargaDP) {
      alert('Total Pot DP tidak boleh melebihi Harga DP!');
      return false;
    }
    if (totalDPP > totalKontrak) {
      alert('Total DPP tidak boleh melebihi Total Nilai Kontrak!');
      return false;
    }
    if (totalPPNK > totalDPP) {
      alert('Total PPN K tidak boleh melebihi Total DPP!');
      return false;
    }
    if (totalHargaPembayaran > totalKontrak) {
      alert('Total Harga Pembayaran tidak boleh melebihi Total Nilai Kontrak!');
      return false;
    }
    if (totalPercentPembayaran > 100) {
      alert('Total Persentase Pembayaran tidak boleh lebih dari 100%!');
      return false;
    }
    return true;
  }

  function validateAllRows() {
    return validateTotals();
  }

  function bindPercentField(percentId, hargaId, updateSummary = false) {
    const percentField = document.getElementById(percentId);
    const hargaField = document.getElementById(hargaId);
    if (!percentField || !hargaField) {
      console.warn(`Element tidak ditemukan: ${percentId} atau ${hargaId}`);
      return;
    }

    percentField.addEventListener('input', function () {
      const total = parseFloat(totalKontrakInput.value);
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

      if (updateSummary) updateSummaryTotals();
    });

    hargaField.addEventListener('input', function () {
      const total = parseFloat(totalKontrakInput.value);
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

      if (updateSummary) updateSummaryTotals();
    });
  }

  function addEvents(row) {
    const percentInput = row.querySelector('.percent');
    const hargaInput = row.querySelector('.harga');
    const potDPInput = row.querySelector('.pot-dp');
    const dppInput = row.querySelector('.dpp');
    const percentPPNInput = row.querySelector('.percent-ppn');
    const ppnKInput = row.querySelector('.ppn-k');

    function recalcFromPercent() {
      const hargaDP = parseFloat(hargaDPInput.value);
      const totalKontrak = parseFloat(totalKontrakInput.value);
      const percent = parseFloat(percentInput.value);
     
      if (isNaN(hargaDP) || hargaDP <= 0) {
        alert('Isi Harga DP terlebih dahulu.');
        percentInput.value = '';
        return;
      }
      if (isNaN(totalKontrak) || totalKontrak <= 0) {
        alert('Isi Total Nilai Kontrak terlebih dahulu.');
        percentInput.value = '';
        return;
      }
      if (percent < 0 || percent > 100) {
        alert('Persentase harus antara 0 - 100.');
        percentInput.value = '';
        return;
      }

      const harga = calculateHarga(percent, totalKontrak);
      hargaInput.value = harga;

      const potDP = calculatePotDP(percent, hargaDP);
      potDPInput.value = potDP;

      const dpp = calculateDPP(harga, potDP);
      dppInput.value = dpp;

      percentPPNInput.value = '';
      ppnKInput.value = '';

      if (!validateAllRows()) return;
      updateSummaryTotals();
    }

    function recalcFromHarga() {
      const hargaDP = parseFloat(hargaDPInput.value);
      const totalKontrak = parseFloat(totalKontrakInput.value);
      const harga = parseFloat(hargaInput.value);

      if (isNaN(hargaDP) || hargaDP <= 0) {
        alert('Isi Harga DP terlebih dahulu.');
        hargaInput.value = '';
        return;
      }
      if (isNaN(totalKontrak) || totalKontrak <= 0) {
        alert('Isi Total Nilai Kontrak terlebih dahulu.');
        hargaInput.value = '';
        return;
      }
      if (harga < 0 || harga > totalKontrak) {
        alert('Harga tidak boleh melebihi Total Nilai Kontrak.');
        hargaInput.value = '';
        return;
      }

      const percent = calculatePercent(harga, totalKontrak);
      percentInput.value = percent;

      const potDP = calculatePotDP(percent, hargaDP);
      potDPInput.value = potDP;

      const dpp = calculateDPP(harga, potDP);
      dppInput.value = dpp;

      percentPPNInput.value = '';
      ppnKInput.value = '';

      if (!validateAllRows()) return;
      updateSummaryTotals();
    }

    percentInput.addEventListener('input', recalcFromPercent);
    hargaInput.addEventListener('input', recalcFromHarga);

    percentPPNInput.addEventListener('input', function () {
      const percentPPN = parseFloat(this.value);
      const dpp = parseFloat(dppInput.value);

      if (percentPPN < 0 || percentPPN > 100) {
        alert('Persentase PPN harus antara 0 - 100.');
        this.value = '';
        return;
      }
      if (isNaN(dpp) || dpp <= 0) {
        alert('Isi DPP terlebih dahulu.');
        this.value = '';
        return;
      }

      const ppnK = calculatePPNK(percentPPN, dpp);
      ppnKInput.value = ppnK;

      if (!validateAllRows()) return;
      updateSummaryTotals();
    });

    ppnKInput.addEventListener('input', function () {
      const ppnK = parseFloat(this.value);
      const dpp = parseFloat(dppInput.value);

      if (ppnK < 0) {
        alert('PPN K tidak boleh negatif.');
        this.value = '';
        return;
      }
      if (ppnK > dpp) {
        alert('PPN K tidak boleh melebihi DPP.');
        this.value = '';
        return;
      }

      if (!validateAllRows()) return;
      updateSummaryTotals();
    });

    // Tombol hapus baris
    row.querySelector('.delete-row').addEventListener('click', function () {
      row.remove();
      validateAllRows();
      updateSummaryTotals();
    });
  }

  // Bind fields persentase dan harga DP, material, jasa
  bindPercentField('percent_material', 'harga_material', true);
  bindPercentField('percent_jasa', 'harga_jasa', true);
  bindPercentField('percent_dp', 'harga_dp', true);

  // Reset field jika retensi diubah
  const percentRetensiInput = document.getElementById('percent_retensi');
  if (percentRetensiInput) {
    percentRetensiInput.addEventListener('input', function () {
      resetFieldsExceptRetensi();
      updateSummaryTotals();
    });
  }
  if (hargaRetensiInput) {
    hargaRetensiInput.addEventListener('input', function () {
      resetFieldsExceptRetensi();
      updateSummaryTotals();
    });
  }

  // Inisialisasi dan binding event pada baris pembayaran yang sudah ada
  let pembayaranIndex = tbody.querySelectorAll('tr').length;
  tbody.querySelectorAll('tr').forEach(addEvents);

  // Tombol tambah baris pembayaran baru
  if (addRowBtn) {
    addRowBtn.addEventListener('click', function () {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td><input type="text" class="form-control" name="detail_pembayaran[${pembayaranIndex}][nama_pembayaran]" required></td>
        <td><input type="number" min="0" max="100" step="any" class="form-control percent" name="detail_pembayaran[${pembayaranIndex}][percent_pembayaran]" required></td>
        <td><input type="number" min="0" class="form-control harga" name="detail_pembayaran[${pembayaranIndex}][harga_pembayaran]" required></td>
        <td><input type="number" readonly class="form-control pot-dp" name="detail_pembayaran[${pembayaranIndex}][pot_dp]"></td>
        <td><input type="number" readonly class="form-control dpp" name="detail_pembayaran[${pembayaranIndex}][dpp]"></td>
        <td><input type="number" min="0" max="100" step="any" class="form-control percent-ppn" name="detail_pembayaran[${pembayaranIndex}][percent_ppn]" required></td>
        <td><input type="number" readonly class="form-control ppn-k" name="detail_pembayaran[${pembayaranIndex}][ppn_k]"></td>
        <td><button type="button" class="btn btn-danger btn-sm delete-row">Hapus</button></td>
      `;
      tbody.appendChild(row);
      addEvents(row);
      pembayaranIndex++;
    });
  }

  // Update summary saat load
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
      const form = document.querySelector('form');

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

      let materialIndex = {{ count($project->detail_material) }};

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

      materialTbody.querySelectorAll('tr').forEach(addMaterialEvents);
      totalKontrakInput.addEventListener('input', checkMaterialTotal);
});
</script>
@endpush


