@extends('layouts.app')
@section('title') Show Project @endsection
@section('content')
<section class="content-header">
    <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
            <h1>Show Project</h1>
         </div>
         <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Project</a></li>
             <li class="breadcrumb-item active">Show</li>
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
                <h3 class="card-title">Show</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form>

                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="project_name">Nama Project </label>
                                <input type="text" class="form-control" id="project_name"   name="project_name" placeholder="Nama Project" value="{{ old('project_name', $project->project_name) }}" readonly>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="total_nilai_kontrak">Total Nilai Kontrak (Rp)</label>
                                <input type="number" class="form-control" id="total_nilai_kontrak"   name="total_nilai_kontrak" placeholder="Total Nilai Kontrak" value="{{ old('total_nilai_kontrak', $project->total_nilai_kontrak) }}" readonly>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="percent_retensi">Percent Retensi (%)</label>
                                <input type="number" class="form-control" id="percent_retensi"   name="percent_retensi" placeholder="0" value="{{ old('percent_retensi', $project->percent_retensi) }}" readonly>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="harga_retensi">Harga Retensi (Rp)</label>
                                <input type="number" class="form-control" id="harga_retensi"   name="harga_retensi" placeholder="0" value="{{ old('harga_retensi', $project->harga_retensi) }}"readonly>
                            </div>
                        </div>
                        
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="percent_material">Percent Material (%)</label>
                                <input type="number" class="form-control" id="percent_material"   name="percent_material" placeholder="0" value="{{ old('percent_material', $project->percent_material) }}"readonly>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="harga_material">Harga Material (Rp)</label>
                                <input type="number" class="form-control" id="harga_material"   name="harga_material" placeholder="0" value="{{ old('harga_material', $project->harga_material) }}"readonly>
                            </div>
                        </div>
                        

                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="percent_jasa">Percent Jasa (%)</label>
                                <input type="number" class="form-control" id="percent_jasa"   name="percent_jasa" placeholder="0" value="{{ old('percent_jasa', $project->percent_jasa) }}"readonly>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="harga_jasa">Harga Jasa (Rp)</label>
                                <input type="number" class="form-control" id="harga_jasa"   name="harga_jasa" placeholder="0" value="{{ old('harga_jasa', $project->harga_jasa) }}" readonly>
                            </div>
                        </div>


                        


                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="percent_dp">Percent Dp (%) </label>
                                <input type="number" class="form-control" id="percent_dp"   name="percent_dp" placeholder="0" value="{{ old('percent_dp', $project->percent_dp) }}" readonly>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="harga_dp">Harga Dp (Rp)</label>
                                <input type="number" class="form-control" id="harga_dp"   name="harga_dp" placeholder="0" value="{{ old('harga_dp', $project->harga_dp) }}" readonly>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="form-group">
                                <hr>
                              <label>Detail Pembayaran</label>
                              <br>
                              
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

                                  </tr>
                                </thead>
                                <tbody id="detail-tbody">
                                    @foreach ($project->detail_pembayaran as $i => $item)
                                        <tr>
                                            <td>
                                                
                                                <input type="text" name="detail_pembayaran[{{ $i }}][nama_pembayaran]" class="form-control" value="{{ $item->keterangan }}" readonly>
                                            </td>
                                            <td>
                                                <input type="number" name="detail_pembayaran[{{ $i }}][percent_pembayaran]" class="form-control percent" value="{{ $item->percent_pembayaran }}" readonly>
                                            </td>
                                            <td>
                                                <input type="number" name="detail_pembayaran[{{ $i }}][harga_pembayaran]" class="form-control harga" value="{{ $item->harga_pembayaran }}" readonly>
                                            </td>
                                            <td>
                                              <input type="number" name="detail_pembayaran[{{ $i }}][pot_dp]" class="form-control pot-dp" value="{{ $item->pot_dp }}" readonly>
                                            </td>
                                            <td>
                                              <input type="number" name="detail_pembayaran[{{ $i }}][dpp]" class="form-control dpp" value="{{ $item->dpp }}" readonly>
                                            </td>
                                            <td>
                                              <input type="number" name="detail_pembayaran[{{ $i }}][percent_ppn]" class="form-control percent-ppn" value="{{ $item->percent_ppn }}" readonly>
                                            </td>
                                            <td>
                                              <input type="number" name="detail_pembayaran[{{ $i }}][ppn_k]" class="form-control ppn-k" value="{{ $item->ppn_k }}" readonly>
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
                              
                              <br>
                              <table class="table table-bordered">
                                <thead>
                                  <tr>
                                    <th>Nama Material</th>
                                    <th>Harga (Rp)</th>
                                    
                                  </tr>
                                </thead>
                                <tbody id="material-tbody">
                                    @foreach ($project->detail_material as $i => $item)
                                    <tr>
                                        <td>
                                            <input type="text" name="detail_material[{{ $i }}][nama_material]" class="form-control" value="{{ $item->nama_material }}" readonly>
                                        </td>
                                        <td>
                                            <input type="number" name="detail_material[{{ $i }}][harga_material]" class="form-control" value="{{ $item->harga_pembayaran }}" readonly>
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
  const hargaDPInput = document.getElementById('harga_dp');
  const hargaRetensiInput = document.getElementById('harga_retensi');
  const tbody = document.getElementById('detail-tbody');

  function updateSummaryTotals() {
    const hargaDP = parseFloat(hargaDPInput?.value) || 0;
    const totalRetensi = parseFloat(hargaRetensiInput?.value) || 0;
    let totalDPP = 0;

    const rows = tbody.querySelectorAll('tr');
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

  // Perubahan pada input langsung
  document.addEventListener('input', function (e) {
    if (
      e.target.matches('#harga_dp') ||
      e.target.matches('#harga_retensi') ||
      e.target.matches('#detail-tbody input.dpp')
    ) {
      updateSummaryTotals();
    }
  });

  // Update total saat halaman edit dibuka
  updateSummaryTotals();
});
</script>
@endpush
