@extends('backend.app')
@section('title', 'Edit extra video length')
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

                    <li class="breadcrumb-item text-muted"> Edit extra video length </li>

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
                        <h1 class="mb-4">Edit video file type</h1>
                        <form action="{{ route('admin.extra_video_length.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                             <div class="row">
                                <div class="mt-4 col-lg-6">
                                    <label for="title" class="form-label">Title </label>
                                    <input name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                                        placeholder="Enter title" value="{{ old('title',$data->title) }}" >
                                    @error('title')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="title" class="form-label">Video Quantity </label>
                                    <select name="video_quantity_id" class="form-control @error('video_quantity_id') is-invalid @enderror" id="">
                                        <option value="">Select Video Quantity</option>
                                        @foreach ($videoQuantities as $qty)
                                            <option value="{{ $qty->id }}" {{ old('video_quantity_id',$data->video_quantity_id) == $qty->id ? 'selected' : '' }}>{{ $qty->quantity }}</option>
                                        @endforeach
                                    </select>
                                    @error('video_quantity_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="percentage" class="form-label">Percentage </label>
                                    <input name="percentage" id="percentage" class="form-control @error('percentage') is-invalid @enderror"
                                        placeholder="Enter percentage" value="{{ old('percentage',$data->percentage) }}" >
                                    @error('percentage')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.extra_video_length.index') }}" class="btn btn-danger btn-lg">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
