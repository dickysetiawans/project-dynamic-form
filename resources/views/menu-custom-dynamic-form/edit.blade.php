@extends('layouts.app')
@section('title') Edit {{ $form->form_name }} @endsection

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

@php
    $groupmodule = request()->query('groupmodule');
    $menu = request()->query('menu');
@endphp

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit {{ $form->form_name }}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('menucustomdynamic.indexDynamicMenu') }}?groupmodule={{ $groupmodule }}&menu={{ $menu }}">
                            {{ $form->form_name }}
                        </a>
                    </li>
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
              <div class="card card-info">
                  <div class="card-header">
                      <h3 class="card-title">Edit</h3>
                  </div>
                  <form action="{{ route('menucustomdynamic.update') }}?groupmodule={{ $groupmodule }}&menu={{ $menu }}" method="POST">
                      @csrf
                      <input type="hidden" name="id" value="{{ $id }}">
                      <div class="card-body">
                          <div class="row">
                              @foreach($form->fieldCustomForms as $result)
                                  @if($result->f_hidden == 'N')
                                      @php
                                          $fieldName = $result->field_name;
                                          $fieldValue = old($fieldName, $data[$fieldName] ?? '');
                                          $isReadonly = $result->f_readonly == 'Y' ? 'readonly' : '';
                                      @endphp

                                      @if($result->type == 'STRING')
                                          <div class="col-sm-6">
                                              <div class="form-group">
                                                  <label for="{{ $fieldName }}">{{ $result->field_caption }}</label>
                                                  <input type="text" class="form-control"
                                                      id="{{ $fieldName }}"
                                                      name="{{ $fieldName }}"
                                                      value="{{ $fieldValue }}"
                                                      {{ $isReadonly }}>
                                              </div>
                                          </div>
                                      @elseif($result->type == 'NUMERIC')
                                          <div class="col-sm-6">
                                              <div class="form-group">
                                                  <label for="{{ $fieldName }}">{{ $result->field_caption }}</label>
                                                  <input type="number" class="form-control"
                                                      id="{{ $fieldName }}"
                                                      name="{{ $fieldName }}"
                                                      value="{{ $fieldValue }}"
                                                      {{ $isReadonly }}>
                                              </div>
                                          </div>
                                      @endif
                                  @endif
                              @endforeach
                          </div>
                      </div>
                      <div class="card-footer">
                          <button type="submit" class="btn btn-info">Save</button>
                          <a class="btn btn-info" href="{{ route('menucustomdynamic.indexDynamicMenu') }}?groupmodule={{ $groupmodule }}&menu={{ $menu }}">Back</a>
                      </div>
                  </form>
              </div>
          </div>
      </div>
  </div>
</section>
@endsection
