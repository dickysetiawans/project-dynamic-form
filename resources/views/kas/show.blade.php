@extends('layouts.app')
@section('title') Show Kas @endsection
@section('content')
<section class="content-header">
    <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
            <h1>Show Kas</h1>
         </div>
         <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('kas.index') }}">Kas</a></li>
             <li class="breadcrumb-item active">Show</li>
           </ol>

         </div>
       </div>
    </div>
</section>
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
                <h3 class="card-title">Show</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form>

                <div class="card-body">
                	<div class="row">
                    	<div class="col-sm-12">
                    		<div class="form-group">
			                    <label for="tanggal">Tanggal </label>
			                    <input type="date" class="form-control" id="tanggal"   name="tanggal" placeholder="Tanggal " value="{{ old('tanggal', $kas->tanggal) }}" readonly>
			                </div>
                    	</div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="jenis">Jenis </label>
                                <input type="text" class="form-control" id="jenis"   name="jenis"  value="{{ old('jenis', $kas->jenis) }}" readonly>
                            </div>
                        </div>

                         <div class="col-sm-6">
                            <div class="form-group">
                                <label for="kategori">Kategori</label>
                                <input type="text" class="form-control" id="kategori"   name="jenis"  value="{{ old('kategori', $kas->kategori) }}" readonly>
                            </div>
                        </div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="deskripsi">Deskripsi </label>
			                    <textarea class="form-control" rows="3" placeholder="....." name="deskripsi" disabled>{{ old('deskripsi', $kas->deskripsi) }}</textarea>
			                </div>
                    	</div>
                    	
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="jumlah">Jumlah (Rp) </label>
			                    <input type="number" class="form-control" id="jumlah"   name="jumlah" placeholder="0" value="{{ old('jumlah', $kas->jumlah) }}" readonly>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
							    <label for="bukti_foto">Bukti Foto</label><br>

							    @if ($kas->bukti_foto)  
							        <img src="{{ asset('storage/' . $kas->bukti_foto) }}" alt="Bukti Foto" width="200" class="mb-2">
							    @endif
							</div>
                    	</div>
                    	
                    </div> 
                </div>
                <!-- /.card-body -->

                <div class="card-footer">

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