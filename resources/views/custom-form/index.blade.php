@extends('layouts.app')
@section('title') CustomForm @endsection

@if (session('success'))
  <script>
    alert('{{ session('success') }}');
   
  </script>
@endif
@section('content')
<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>CustomForm</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">CustomForm</li>
            </ol>

          </div>
          <br>
           <div class="col-sm-6 mt-2">
            <a href="{{ route('custom-form.create') }}" class="btn btn-success"> Create</a>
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
                    <h3 class="card-title">List CustomForm</h3>
                   
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                           <tr>
                                <th>#</th>
                                <th>Form Name</th>
                                <th>Form Category</th>
                                <th>Template Mode</th>
                                <th>Active</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $index => $result)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $result->form_name }}</td>
                                    <td>{{ $result->category->nama_category ?? '-' }}</td>
                                    <td>{{ $result->template_mode }}</td>
                                    <td>{{ $result->f_active }}</td>
                                    <td>
                                        <a href="{{ route('custom-form.show', $result->id) }}" class="btn btn-warning btn-sm">Show</a>
                                        <a href="{{ route('custom-form.edit', $result->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <form action="{{ route('custom-form.destroy', $result->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Delete</button>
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