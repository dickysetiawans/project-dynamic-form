@extends('layouts.app')
@section('title') Create Kas @endsection
@section('content')
<section class="content-header">
    <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
            <h1>Create Kas</h1>
         </div>
         <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('kas.index') }}">Kas</a></li>
             <li class="breadcrumb-item active">Create</li>
           </ol>

         </div>
       </div>
    </div>
</section>
@if ($errors->has('jumlah'))
    <div class="alert alert-danger">
        {{ $errors->first('jumlah') }}
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span>&times;</span>
        </button>
    </div>
@endif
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
              <form action="{{ route('kas.store') }}" method="post" enctype="multipart/form-data">
              	@csrf
                <div class="card-body">
                	<div class="row">
                    	<div class="col-sm-12">
                    		<div class="form-group">
			                    <label for="tanggal">Tanggal </label>
			                    <input type="date" class="form-control" id="tanggal"   name="tanggal" placeholder="Tanggal " value="{{ old('tanggal') }}" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
                    			<label>Jenis</label>
		                        <select class="form-control" name="jenis">
		                          <option>Masuk</option>
		                          <option>Keluar</option>
		                        </select>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
                    			<label>Kategori</label>
		                        <select class="form-control" name="kategori" >
		                          <option>Modal Awal</option>
		                          <option>Gaji</option>
		                          <option>Pembelian</option>
		                        </select>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="deskripsi">Deskripsi </label>
			                    <textarea class="form-control" rows="3" placeholder="....." name="deskripsi" required>{{ old('deskripsi') }}</textarea>
			                </div>
                    	</div>
                    	
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="jumlah">Jumlah (Rp) </label>
			                    <input type="number" class="form-control" id="jumlah"   name="jumlah" placeholder="0" value="{{ old('jumlah') }}" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
                    			<label for="bukti_foto">Bukti Foto </label><br>
			                    <input type="file"  id="bukti_foto"   name="bukti_foto" accept=".jpg,.jpeg,.png" required>
			                    
			                </div>
                    	</div>
                    	
                    </div> 
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-info">Save</button>
                  <a class="btn btn-info" href="{{ route('kas.index') }}">Back</a>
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
<script src="{{ asset('adminlte/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script>
$(function () {
  bsCustomFileInput.init();
});
</script>
@endpush