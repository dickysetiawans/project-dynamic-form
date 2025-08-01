@extends('layouts.app')
@section('title') Create Custom Form @endsection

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
            <h1>Create CustomForm</h1>
         </div>
         <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('custom-form.index') }}">Custom Form</a></li>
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

                <form action="{{ route('custom-form.store') }}" method="POST">
                        @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="form_name">Form Name</label>
                                    <input type="text" class="form-control" id="form_name" name="form_name" value="{{ old('form_name') }}" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                	<label for="form_name">Template Mode</label>
                                	<select name="template_mode" class="form-control tipe-select" required>
						                <option value="CARD">CARD</option>
						                <option value="LIST">LIST</option>
						            </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                	<label for="form_name">Category</label>
                                	<select class=" select2" style="width: 100%;" name="master_module_category_id" required>
                                		<option value="">Select One</option>
                                		@foreach($data as $result)
							                <option value="{{ $result->id }}">{{ $result->nama_category }}</option>
							            @endforeach
					                    
					                 </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                	<input type="hidden" name="f_active" value="N">
							        <input type="checkbox" name="f_active" value="Y">
                                	<label for="f_active">Active</label>
                                </div>
                            </div>
                            <div class="col-sm-12">
                            	<div class="card card-info">
					              	<div class="card-header">
					                	<h3 class="card-title">Form Setup</h3>
					            	</div>
					            	<div class="card-body">
					                	 <div class="row">
					                	 	<div class="col-sm-12">
					                	 		<div class="form-group">
                    			
            										<label>Table Name</label>
            										<select class=" select2" style="width: 100%;" name="master_table_dynamic_id" id="table-select" required>
            											<option value="">Select One</option>
                                						@foreach($table as $result)
							                				<option value="{{ $result->id }}">{{ $result->nama_caption_table }}</option>
							            				@endforeach
					                 				</select>
            									</div>
					                	 	</div>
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
					            	</div>
					            	<div class="card-footer">
					                	
					            	</div>
					            </div>
                    			
            				</div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-info">Simpan</button>
                        <a class="btn btn-info" href="{{ route('custom-form.index') }}">Back</a>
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
	 $('.select2').select2()
</script>
<script>
$(document).ready(function() {
    $('#table-select').on('change', function() {
        let tableId = $(this).val();

        if (tableId) {
            $.ajax({
                url: '/get-dynamic-fields/' + tableId,
                type: 'GET',
                success: function(fields) {
                    let tbody = $('#detail-tbody');
                    tbody.empty(); // Kosongkan isi sebelumnya

                    let index = 0;

                    fields.forEach(function(field) {
                        let row = `
                            <tr>
                                <td>
                                    <input type="text" class="form-control" 
                                           name="detail[${index}][field_caption]" 
                                           value="${field.nama_field_caption}">
                                </td>
                                <td>
                                    <input type="text" class="form-control" 
                                           name="detail[${index}][field_name]" 
                                           value="${field.nama_field}" readonly>
                                </td>
                                <td>
                        			<input type="text" class="form-control" 
                                           name="detail[${index}][type]" 
                                           value="${field.tipe}" readonly>
                                </td>
                                 <td class="text-center">
							        <input type="hidden" name="detail[${index}][f_readonly]" value="N">
							        <input type="checkbox" name="detail[${index}][f_readonly]" value="Y">
							    </td>
							    <td class="text-center">
							        <input type="hidden" name="detail[${index}][f_hidden]" value="N">
							        <input type="checkbox" name="detail[${index}][f_hidden]" value="Y">
							    </td>
							    <td class="text-center">
							        <input type="hidden" name="detail[${index}][f_show_in_list]" value="N">
							        <input type="checkbox" name="detail[${index}][f_show_in_list]" value="Y">
							    </td>
                            </tr>
                        `;

                        tbody.append(row);
                        index++;
                    });
                },
                error: function(xhr) {
                    alert('Gagal memuat field. Pastikan data tersedia.');
                }
            });
        } else {
            $('#detail-tbody').empty();
        }
    });
});
</script>
@endpush