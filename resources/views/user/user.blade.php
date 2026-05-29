@extends('layouts.app')
@section('title','user')
@section('content')


{{-- User Table --}}
    <h2>Users</h2>
    <div class="card mt-4">
        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-info">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>View</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><a href="{{ route('view.user', $user->id) }}" class="btn-primary btn-sm">view</a></td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
            <div class="mt-4 d-flex justify-content-center">
                {{ $users->links() }}
            </div>

        </div>
    </div>

@endsection