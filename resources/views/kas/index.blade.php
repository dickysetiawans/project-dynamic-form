@extends('layouts.app')
@section('title') Kas @endsection
@push('scripts')
	<link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
	<link rel="stylesheet" href="{{ asset('adminlte/plugins/toastr/toastr.min.css') }}">
@endpush
@section('content')
@if (session('success'))
  <script>
  	alert('{{ session('success') }}');
  </script>
@endif
<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Kas</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Kas</li>
            </ol>

          </div>
          <br>
           <div class="col-sm-12 mt-2">
           		<a href="{{ route('kas.create') }}" class="btn btn-success"> Create</a>
           </div>
            <br>
           <div class="col-sm-6 mt-2">
           		<strong>Saldo Kas:</strong> Rp {{ number_format($totalSaldo, 0, ',', '.') }}
           </div>
        </div>
      </div><!-- /.container-fluid -->
</section>
<section class="content">
  <div class="container-fluid">
      <div class="row">
          <div class="col-12">
          	 <div class="card">
	              <div class="card-header">
	                <h3 class="card-title">List Kas</h3>
	               	
	              </div>
	              <!-- /.card-header -->
	              <div class="card-body">
	              	<table id="example1" class="table table-bordered table-striped">
									   <thead>
									       <tr>
									            <th>#</th>
									            <th>Tanggal</th>
									            <th>Jenis</th>
									            <th>Kategori</th>
									            <th>Deskripsi</th>
									            <th>Jumlah</th>
									            <th>Tanggal Dibuat</th>
									            <th>Action</th>
									        </tr>
									    </thead>
									    <tbody>
									        @foreach ($kas as $index => $result)
									            <tr>
									               <td>{{ $index + 1 }}</td>
									               <td>{{ $result->tanggal }}</td>
									               <td>{{ $result->jenis }}</td>
									               <td>{{ $result->kategori }}</td>
									               <td>{{ $result->deskripsi }}</td>
									               <td>Rp {{ number_format($result->jumlah, 0, ',', '.') }}</td>
									               <td>{{ $result->created_at->format('d M Y') }}</td>
									               <td>
									               		<a href="{{ route('kas.edit', $result->id) }}" class="btn btn-sm btn-warning">Edit</a>
									               		<a href="{{ route('kas.show', $result->id) }}" class="btn btn-sm btn-secondary">View</a>
									               		<form action="{{ route('kas.destroy', $result->id) }}" method="POST" style="display:inline;">
																	    @csrf
																	    @method('DELETE')
																	    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
																	</form>
									               </td>
									               
									            </tr>
									        @endforeach
									    </tbody>
									</table>
	              </div>
	          </div>
          	
          </div>
      </div>
  </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["csv", "excel", "pdf", "print"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    
  });
</script>
@endpush