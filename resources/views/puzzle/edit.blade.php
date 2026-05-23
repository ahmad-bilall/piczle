@extends('layout.dashboard-layout')

@section('content')

<div class="main-content">

    <section class="section">

        <div class="section-body">

            <div class="card shadow-sm border-0">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">
                        Edit Puzzle
                    </h4>

                    <a href="{{ route('puzzle.index') }}"
                       class="btn btn-dark btn-sm">

                        Back

                    </a>

                </div>

                <form method="POST"
                      action="{{ route('puzzle.update', $puzzle->id) }}"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        <div class="row">

                            <!-- Title -->
                            <div class="col-md-12">

                                <div class="form-group">

                                    <label class="fw-bold mb-2">

                                        Puzzle Title
                                        <span class="text-danger">*</span>

                                    </label>

                                    <input type="text"
                                           name="title"
                                           class="form-control form-control-lg"
                                           value="{{ old('title', $puzzle->title) }}"
                                           placeholder="Enter Puzzle Title">

                                    @error('title')

                                        <div class="text-danger mt-1">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>

                            </div>

                            <!-- Image -->
                            <div class="col-md-12">

                                <div class="form-group">

                                    <label class="fw-bold mb-2 d-block">

                                        Puzzle Image

                                    </label>

                                    <div class="border rounded p-4 bg-light">

                                        <div class="row align-items-center">

                                            <!-- Preview -->
                                            <div class="col-md-3 text-center">

                                                <img id="preview-image"
                                                     src="{{ asset($puzzle->image) }}"
                                                     class="img-fluid rounded shadow-sm border"
                                                     style="width:170px;height:170px;object-fit:cover;">

                                            </div>

                                            <!-- Upload -->
                                            <div class="col-md-9">

                                                <div class="mb-3">

                                                    <label class="btn btn-primary px-4 py-2 mb-0">

                                                        <i data-feather="upload-cloud"
                                                           width="16"
                                                           height="16"></i>

                                                        Change Image

                                                        <input type="file"
                                                               name="image"
                                                               class="d-none"
                                                               id="image-input"
                                                               accept="image/*">

                                                    </label>

                                                </div>

                                                <small class="text-muted d-block mb-2">

                                                    Recommended Size:
                                                    1200 × 600px

                                                </small>

                                                <small class="text-muted d-block">

                                                    Allowed Formats:
                                                    JPG, PNG, WEBP

                                                </small>

                                                @error('image')

                                                    <div class="text-danger mt-2">

                                                        {{ $message }}

                                                    </div>

                                                @enderror

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- Status -->
                            <div class="col-md-12">

                                <div class="form-group">

                                    <label class="fw-bold mb-2">

                                        Status

                                    </label>

                                    <select name="status"
                                            class="form-control form-control-lg">

                                        <option value="active"
                                            {{ $puzzle->status == 'active' ? 'selected' : '' }}>

                                            Active

                                        </option>

                                        <option value="inactive"
                                            {{ $puzzle->status == 'inactive' ? 'selected' : '' }}>

                                            Inactive

                                        </option>

                                    </select>

                                </div>

                            </div>

                            <!-- Puzzle Pieces Preview -->
                            <div class="col-md-12 mt-4">

                                <h5 class="mb-3">

                                    Puzzle Pieces Preview

                                </h5>

                                <div class="row">

                                    @foreach($puzzle->pieces as $piece)

                                        <div class="col-md-2 mb-3">

                                            <div class="border rounded p-2 text-center bg-light">

                                                <img src="{{ asset($piece->piece_image) }}"
                                                     class="img-fluid rounded mb-2"
                                                     style="height:100px;width:100%;object-fit:cover;">

                                                <small>

                                                    Block {{ $piece->correct_order }}

                                                </small>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer text-right bg-white border-0 pb-4 pr-4">

                        <button class="btn btn-primary px-5"
                                type="submit">

                            <i data-feather="save"
                               width="16"
                               height="16"></i>

                            Update Puzzle

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>

</div>

@endsection

@section('js')

<script>

document
    .getElementById('image-input')
    .addEventListener('change', function(e) {

        const file = e.target.files[0];

        if (file) {

            const reader = new FileReader();

            reader.onload = function(event) {

                document
                    .getElementById('preview-image')
                    .src = event.target.result;

            }

            reader.readAsDataURL(file);

        }

    });

</script>

@endsection