@extends('layouts.app')
@section('title') Master Table Dynamic @endsection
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
            <h1>Master Table Dynamic</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Master Table Dynamic</li>
            </ol>

          </div>
          <br>
           <div class="col-sm-6 mt-2">
            <a href="{{ route('master-table-dynamics.create') }}" class="btn btn-success"> Create</a>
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
                  <h3 class="card-title">List Master Table Dynamic</h3>
                 
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                  <table id="example1" class="table table-bordered table-striped">
              <thead>
                 <tr>
                      <th>#</th>
                      <th>Table Caption</th>
                      <th>Table Name</th>
                      <th>Tanggal dibuat</th>
                      <th>Action</th>
                  </tr>
              </thead>
              <tbody>
                   @foreach ($data as $index => $result)
                      <tr>
                         <td>{{ $index + 1 }}</td>
                         <td>{{ $result->nama_table }}</td>
                         <td>{{ $result->nama_caption_table }}</td>
                         <td>{{ $result->created_at->format('d M Y') }}</td>
                         <td>
                            <a href="{{ route('master-table-dynamics.edit', $result->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ route('master-table-dynamics.show', $result->id) }}" class="btn btn-sm btn-secondary">View</a>
                             <form action="{{ route('master-table-dynamics.destroy', $result->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Delete</button>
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
<script>
$(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["csv", "excel", "pdf", "print"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>
@endpush