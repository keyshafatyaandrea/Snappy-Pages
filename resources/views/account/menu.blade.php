@extends('templates.app')

@section('title', 'Account Menu')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- Card Profile --}}
                <div class="card shadow-lg border-0 mb-4">
                    <div class="card-body text-center bg-danger text-white rounded-top">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->first_name . ' ' . $user->last_name) }}&background=C11D1B&color=fff&size=100"
                            class="rounded-circle border border-3 border-white mb-3" alt="User Avatar">
                        <h4 class="fw-bold">{{ $user->first_name }} {{ $user->last_name }}</h4>
                        <p class="mb-0">{{ $user->email }}</p>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <a href="{{ route('account.myMagazines') }}">My Magazines</a>
                            <i class="bi bi-chevron-right"></i>
                            </a>
                            <form action="{{ route('user.logout') }}" method="POST" class="mt-3">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection