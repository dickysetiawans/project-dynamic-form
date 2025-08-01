@extends('layouts.app')
@section('title') Show Master Bank @endsection
@section('content') 
<section class="content-header">
    <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
            <h1>Show Bank</h1>
         </div>
         <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('master-bank.index') }}">Bank</a></li>
             <li class="breadcrumb-item active">Show</li>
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
                <h3 class="card-title">Show</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->

                <form action="{{ route('master-bank.store') }}" method="POST">
                        @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="nama_bank">Nama Bank</label>
                                    <input type="text" class="form-control" id="nama_bank" name="nama_bank" value="{{ old('nama_bank', $masterBank->nama_bank) }}" readonly>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="nomor_rekening">Nomor Rekening</label>
                                    <input type="text" class="form-control" id="nomor_rekening" name="nomor_rekening" value="{{ old('nomor_rekening',$masterBank->nomor_rekening) }}" readonly>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    <div class="card-footer">
                        
                        <a class="btn btn-info" href="{{ route('master-bank.index') }}">Back</a>
                    </div>  
                </form>
            </div>
          </div>
        </div>
      </div>
  </div>
</section>

@endsection
