@extends('layout.dashboard-layout')

@section('content')

<div class="main-content">

    <section class="section">

        <div class="section-body">

            <div class="card shadow-sm border-0">

                <!-- Header -->
                <div class="card-header d-flex justify-content-between align-items-center">

                    <div>

                        <h4 class="mb-1">

                            Puzzle Details

                        </h4>

                        <small class="text-muted">

                            View all puzzle blocks

                        </small>

                    </div>

                    <a href="{{ route('puzzle.index') }}"
                       class="btn btn-dark btn-sm">

                        Back

                    </a>

                </div>

                <div class="card-body">

                    <!-- Puzzle Info -->
                    <div class="row mb-5">

                        <div class="col-md-4">

                            <div class="border rounded p-3 bg-light text-center">
                                <a href="{{ asset($puzzle->image) }}"
                                   target="_blank"> 
                                <img src="{{ asset($puzzle->image) }}"
                                     class="img-fluid rounded shadow-sm"
                                     style="max-height:300px;object-fit:cover;">
                                </a>

                            </div>

                        </div>

                        <div class="col-md-8">

                            <table class="table table-bordered">

                                <tr>

                                    <th width="200">
                                        Puzzle Title
                                    </th>

                                    <td>
                                        {{ $puzzle->title }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Total Pieces
                                    </th>

                                    <td>
                                        {{ $puzzle->pieces->count() }}
                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Status
                                    </th>

                                    <td>

                                        @if($puzzle->status == 'active')

                                            <span class="badge badge-success">
                                                Active
                                            </span>

                                        @else

                                            <span class="badge badge-danger">
                                                Inactive
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                                <tr>

                                    <th>
                                        Created At
                                    </th>

                                    <td>
                                        {{ $puzzle->created_at->format('d M Y h:i A') }}
                                    </td>

                                </tr>

                            </table>

                        </div>

                    </div>

                    <!-- Puzzle Pieces -->
                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h5 class="mb-0">

                            Puzzle Pieces

                        </h5>

                        <span class="badge badge-primary p-2">

                            {{ $puzzle->pieces->count() }} Blocks

                        </span>

                    </div>

                    <div class="row">

                        @foreach($puzzle->pieces as $piece)

                            <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">

                                <div class="card border-0 shadow-sm h-100">

                                    <div class="card-body p-2 text-center">

                                        <a href="{{ asset($piece->piece_image) }}" target="_blank">
                                            <img src="{{ asset($piece->piece_image) }}"
                                                 class="img-fluid rounded border mb-2"
                                                 style="height:140px;width:100%;object-fit:cover;">
                                        </a>

                                        <h6 class="mb-1">

                                            Block {{ $piece->correct_order }}

                                        </h6>

                                        <small class="text-muted">

                                            Correct Position:
                                            {{ $piece->correct_order }}

                                        </small>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection