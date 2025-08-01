@extends('layouts.app')
@section('title') Edit Kas @endsection
@section('content')
<section class="content-header">
    <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
            <h1>Edit Kas</h1>
         </div>
         <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('kas.index') }}">Kas</a></li>
             <li class="breadcrumb-item active">Edit</li>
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
                <h3 class="card-title">Edit</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{ route('kas.update',  $kas->id) }}" method="post" enctype="multipart/form-data">
              	@csrf
              	@method('PUT')
                <div class="card-body">
                	<div class="row">
                    	<div class="col-sm-12">
                    		<div class="form-group">
			                    <label for="tanggal">Tanggal </label>
			                    <input type="date" class="form-control" id="tanggal"   name="tanggal" placeholder="Tanggal " value="{{ old('tanggal', $kas->tanggal) }}" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
                    			<label>Jenis</label>
								<select class="form-control" name="jenis">
								    <option value="Masuk" {{ old('jenis', $kas->jenis) == 'Masuk' ? 'selected' : '' }}>Masuk</option>
								    <option value="Keluar" {{ old('jenis', $kas->jenis) == 'Keluar' ? 'selected' : '' }}>Keluar</option>
								</select>

			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
                    			<label>Kategori</label>
		                        <select class="form-control" name="kategori">
								    <option value="Modal Awal" {{ old('kategori', $kas->kategori) == 'Modal Awal' ? 'selected' : '' }}>Modal Awal</option>
								    <option value="Gaji" {{ old('kategori', $kas->kategori) == 'Gaji' ? 'selected' : '' }}>Gaji</option>
								    <option value="Pembelian" {{ old('kategori', $kas->kategori) == 'Pembelian' ? 'selected' : '' }}>Pembelian</option>
								</select>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="deskripsi">Deskripsi </label>
			                    <textarea class="form-control" rows="3" placeholder="....." name="deskripsi" required>{{ old('deskripsi', $kas->deskripsi) }}</textarea>
			                </div>
                    	</div>
                    	
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="jumlah">Jumlah (Rp) </label>
			                    <input type="number" class="form-control" id="jumlah"   name="jumlah" placeholder="0" value="{{ old('jumlah', $kas->jumlah) }}" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
							    <label for="bukti_foto">Bukti Foto</label><br>

							    @if ($kas->bukti_foto)
							        <p>Foto saat ini:</p>
							        <img src="{{ asset('storage/' . $kas->bukti_foto) }}" alt="Bukti Foto" width="200" class="mb-2">
							    @endif

							    <input type="file" id="bukti_foto" name="bukti_foto" accept=".jpg,.jpeg,.png">
							    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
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