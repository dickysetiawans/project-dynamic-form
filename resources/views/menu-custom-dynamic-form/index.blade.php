@extends('layouts.app')
@section('title') {{ $form->form_name }} @endsection
@section('content')
@if (session('success'))
  <script>
  	alert('{{ session('success') }}');
   
  </script>
@endif
@php
    $groupmodule = request()->query('groupmodule');
    $menu = request()->query('menu');
@endphp
<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{ $form->form_name }}</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">{{ $form->form_name }}</li>
            </ol>

          </div>
          <br>
           <div class="col-sm-6 mt-2">
            <a href="{{ route('menucustomdynamic.create') }}?groupmodule={{ $groupmodule }}&menu={{ $menu }}" class="btn btn-success"> Create</a>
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
                  <h3 class="card-title">List {{ $form->form_name }}</h3>
                 
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                       <tr>
                            <th>#</th>
                            @foreach($form->fieldCustomForms as $result)
                              @if($result->f_show_in_list == 'Y')
                                  <th>{{ $result->field_caption }}</th>
                              @endif
                            @endforeach
                            <th>Created Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($objects as $index => $result)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        @foreach($form->fieldCustomForms as $field)
                          @if($field->f_show_in_list == 'Y')
                              <td>{{ $result[$field->field_name] ?? '' }}</td>
                          @endif
                        @endforeach
                        <td>{{ \Carbon\Carbon::parse($result['created_at'])->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('menucustomdynamic.edit', $result['id']) }}?groupmodule={{ $groupmodule }}&menu={{ $menu }}" class="btn btn-sm btn-warning">Edit</a>

                            <a href="{{ route('menucustomdynamic.show', $result['id']) }}?groupmodule={{ $groupmodule }}&menu={{ $menu }}" class="btn btn-sm btn-secondary">View</a>

                            <form action="{{ route('menucustomdynamic.destroy', $result['id']) }}?groupmodule={{ $groupmodule }}&menu={{ $menu }}" method="POST" style="display:inline;">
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
<script>
$(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["csv", "excel", "pdf", "print"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>
@endpush
