@extends('layouts.app')
@section('title') Edit Custom Form @endsection

@section('content') 
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="content-header">
    <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
            <h1>Edit Custom Form</h1>
         </div>
         <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('custom-form.index') }}">Custom Form</a></li>
             <li class="breadcrumb-item active">Edit</li>
           </ol>
         </div>
       </div>
    </div>
</section>

<section class="content">
  <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            <div class="col-md-12">
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Edit</h3>
              </div>

              <form action="{{ route('custom-form.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <!-- Form Name -->
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="form_name">Form Name</label>
                                <input type="text" class="form-control" name="form_name" value="{{ $data->form_name }}" readonly>
                            </div>
                        </div>

                        <!-- Template Mode -->
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="template_mode">Template Mode</label>
                                <select class="form-control" disabled>
                                    <option value="CARD" {{ $data->template_mode == 'CARD' ? 'selected' : '' }}>CARD</option>
                                    <option value="LIST" {{ $data->template_mode == 'LIST' ? 'selected' : '' }}>LIST</option>
                                </select>
                                <input type="hidden" name="template_mode" value="{{ $data->template_mode }}">
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Category</label>
                                <select class="form-control select2" disabled>
                                    <option>{{ $data->category->nama_category ?? '-' }}</option>
                                </select>
                                <input type="hidden" name="master_module_category_id" value="{{ $data->master_module_category_id }}">
                            </div>
                        </div>

                        <!-- Active -->
                        <div class="col-sm-6">
                            <div class="form-group">
                                <input type="hidden" name="f_active" value="N">
                                <input type="checkbox" name="f_active" value="Y" {{ $data->f_active == 'Y' ? 'checked' : '' }}>
                                <label for="f_active">Active</label>
                            </div>
                        </div>

                        <!-- Table Select -->
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label>Table Name</label>
                                <select class="form-control select2" name="master_table_dynamic_id" disabled>
                                    <option value="">{{ $data->masterTable->nama_caption_table }}</option>
                                   
                                </select>
                            </div>
                        </div>

                        <!-- Detail Fields -->
                        <div class="col-sm-12">
                            <hr>
                            <div class="form-group">
                                <label>Column</label>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Field Caption</th>
                                            <th>Field Name</th>
                                            <th>Type</th>
                                            <th>ReadOnly</th>
                                            <th>Hidden</th>
                                            <th>Show In List</th>
                                        </tr>
                                    </thead>
                                    <tbody id="detail-tbody">
                                        @foreach($data->fieldCustomForms as $i => $field)
                                            <tr>
                                                <td>
                                                    <input type="text" class="form-control" name="detail[{{ $i }}][field_caption]" value="{{ $field->field_caption }}" required>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" name="detail[{{ $i }}][field_name]" value="{{ $field->field_name }}" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control" name="detail[{{ $i }}][type]" value="{{ $field->type }}" readonly>
                                                </td>
                                                <td>
                                                    <input type="hidden" name="detail[{{ $i }}][f_readonly]" value="N">
                                                    <input type="checkbox" name="detail[{{ $i }}][f_readonly]" value="Y" {{ $field->f_readonly == 'Y' ? 'checked' : '' }}>
                                                </td>
                                                <td>
                                                    <input type="hidden" name="detail[{{ $i }}][f_hidden]" value="N">
                                                    <input type="checkbox" name="detail[{{ $i }}][f_hidden]" value="Y" {{ $field->f_hidden == 'Y' ? 'checked' : '' }}>
                                                </td>
                                                <td>
                                                    <input type="hidden" name="detail[{{ $i }}][f_show_in_list]" value="N">
                                                    <input type="checkbox" name="detail[{{ $i }}][f_show_in_list]" value="Y" {{ $field->f_show_in_list == 'Y' ? 'checked' : '' }}>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-info">Save</button>
                    <a href="{{ route('custom-form.index') }}" class="btn btn-info">Back</a>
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
<script src="{{ asset('adminlte/plugins/select2/js/select2.full.min.js') }}"></script>
<script>
    $('.select2').select2();
</script>
@endpush
