@extends('layouts.app')
@section('title') Dashboard @endsection
@section('content')
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
          <h1 class="m-0">Dashboard</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Dashboard </li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-3 col-6">
            <!-- small box -->
        <div class="small-box bg-info">
          <div class="inner">
              <h6><strong>Rp {{ number_format($totalSaldo, 0, ',', '.') }}</strong></h6>
              <p>Saldo Kas</p>
          </div>
          <div class="icon">
              <i class="ion ion-bag"></i>
          </div>
            <a href="{{ route('kas.index')}}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection