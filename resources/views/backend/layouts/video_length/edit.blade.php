@extends('backend.app')
@section('title', 'Edit video length')
@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Dashboard <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary"> Home </a>
                    </li>

                    <li class="breadcrumb-item text-muted"> Edit video length </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-body">
                        <h1 class="mb-4">Edit video length</h1>
                        <form action="{{ route('admin.video-lengths.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                            @method('PUT')
                            @csrf

                            <div class="row">
                                <div class="mt-4 col-lg-6">
                                <label for="length" class="form-label">Video Types</label>
                                <select name="length" id="length" class="form-control @error('length') is-invalid @enderror"
                                    placeholder="Enter video length"  >
                                    <option value="">Select Video type</option>
                                    @foreach ($product_types as $type)
                                    <option value="{{ $type->id }}" {{ old('product_type_id',$data->product_type_id) == $type->id  ?  'selected'  : ' ' }}>{{ $type->name }}</option>
                                    @endforeach
                                </select>
                                @error('length')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mt-4 col-lg-6">
                                <label for="length" class="form-label">Length</label>
                                <input name="length" id="length" class="form-control @error('length') is-invalid @enderror"
                                    placeholder="Enter video length" value="{{ old('length',$data->length) }}" >
                                @error('length')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mt-4">
                                    <div class="input-style-1">
                                        <label for="icon">Icon:</label>
                                        <input type="file" class="dropify @error('icon') is-invalid @enderror"
                                            name="icon" id="icon"
                                            data-default-file="@isset($data){{ asset($data->icon) }}@endisset" />
                                    </div>
                                    @error('icon')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                            </div>



                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.video-lengths.index') }}" class="btn btn-danger btn-lg">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
