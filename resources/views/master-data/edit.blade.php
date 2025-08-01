@extends('layouts.app')
@section('title') Edit Master Data @endsection
@section('content')
<section class="content-header">
    <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
            <h1>Edit Master Data</h1>
         </div>
         <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('master-data.index') }}">Master Data</a></li>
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
            <!-- general form elements -->
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Edit</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{ route('master-data.update', $masterData->id) }}" method="POST">
                @csrf
                @method('PUT')
               
                <div class="card-body">
                	<div class="row">
                    	<div class="col-sm-12">
                    		<div class="form-group">
			                    <label for="kas">Kas </label>
			                    <input type="text" class="form-control" id="kas"   name="kas" placeholder="Kas " value="{{ old('kas', $masterData->kas) }}" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="bank">Bank </label>
			                    <input type="text" class="form-control" id="bank"   name="bank" placeholder="Bank " value="{{ old('bank', $masterData->bank) }}" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="piutang_usaha">Piutang Usaha </label>
			                    <input type="text" class="form-control" id="piutang_usaha"   name="piutang_usaha" placeholder="Piutang Usaha" value="{{ old('piutang_usaha', $masterData->piutang_usaha) }}" required>
			                </div>
                    	</div>
                    	
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="piutang_pemegang_saham">Piutang Pemegang Saham </label>
			                    <input type="text" class="form-control" id="piutang_pemegang_saham"   name="piutang_pemegang_saham" placeholder="Piutang Pemegang Saham" value="{{ old('piutang_pemegang_saham', $masterData->piutang_pemegang_saham) }}" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="progress_penjualan">Progress Penjualan </label>
			                    <input type="text" class="form-control" id="progress_penjualan"   name="progress_penjualan" placeholder="Progress Penjualan" value="{{ old('progress_penjualan', $masterData->progress_penjualan) }}" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="piutang_self_loader">Piutang Self Loader </label>
			                    <input type="text" class="form-control" id="piutang_self_loader"   name="piutang_self_loader" placeholder="Piutang Self Loader" value="{{ old('piutang_self_loader', $masterData->piutang_self_loader) }}" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="piutang_karyawan">Piutang Karyawan </label>
			                    <input type="text" class="form-control" id="piutang_karyawan"   name="piutang_karyawan" placeholder="Piutang Karyawan" value="{{ old('piutang_karyawan', $masterData->piutang_karyawan) }}" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="piutang_lain_lain">Piutang Lain-lain </label>
			                    <input type="text" class="form-control" id="piutang_lain_lain"   name="piutang_lain_lain" placeholder="Piutang Lain-lain" value="{{ old('piutang_lain_lain', $masterData->piutang_lain_lain) }}" required>
			                </div>
                    	</div>
                    	<div class="col-sm-6">
                    		<div class="form-group">
			                    <label for="pengambilan_sementara">Pengambilan Sementara </label>
			                    <input type="text" class="form-control" id="pengambilan_sementara"   name="pengambilan_sementara" placeholder="Pengambilan Sementara" value="{{ old('pengambilan_sementara', $masterData->pengambilan_sementara) }}" required>
			                </div>
                    </div>
                  </div> 
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-info">Save</button>
                  <a class="btn btn-info" href="{{ route('master-data.index') }}">Back</a>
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