@extends('layout.dashboard-layout')

@section('content')

<div class="main-content">
    <section class="section">

        <div class="row">

            {{-- Total Puzzles --}}
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h6 class="text-muted mb-2">
                                    Total Puzzles
                                </h6>

                                <h2 class="mb-2 font-weight-bold">
                                    {{ \App\Models\Puzzle::count() }}
                                </h2>

                                <p class="mb-0 text-success">
                                    Available Puzzles
                                </p>
                            </div>

                            <div class="dashboard-icon total-icon">
                                <i class="fas fa-puzzle-piece"></i>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

            {{-- Active Puzzles --}}
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h6 class="text-muted mb-2">
                                    Active Puzzles
                                </h6>

                                <h2 class="mb-2 font-weight-bold">
                                    {{ $activePuzzles }}
                                </h2>

                                <p class="mb-0 text-success">
                                    Live & Active
                                </p>
                            </div>

                            <div class="dashboard-icon active-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

            {{-- Inactive Puzzles --}}
            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <h6 class="text-muted mb-2">
                                    Inactive Puzzles
                                </h6>

                                <h2 class="mb-2 font-weight-bold">
                                    {{ \App\Models\Puzzle::where('status','inactive')->count() }}
                                </h2>

                                <p class="mb-0 text-danger">
                                    Disabled Puzzles
                                </p>
                            </div>

                            <div class="dashboard-icon inactive-icon">
                                <i class="fas fa-times-circle"></i>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

        </div>

    </section>
</div>

<style>

.card{
    border-radius: 16px;
}

.card-body{
    padding: 25px;
}

.dashboard-icon{
    width: 70px;
    height: 70px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.dashboard-icon i{
    font-size: 28px;
    color: #fff;
}

.total-icon{
    background: linear-gradient(135deg, #B87333, #9c5c28);
}

.active-icon{
    background: linear-gradient(135deg, #28c76f, #0f9d58);
}

.inactive-icon{
    background: linear-gradient(135deg, #ea5455, #c0392b);
}

h2{
    font-size: 32px;
}

</style>

@endsection