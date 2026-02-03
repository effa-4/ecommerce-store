@extends('admin.layouts.admin')

@section('title', 'Users')
@section('page-title', 'Registered Users')

@section('content')
    <div class="card">
        <div class="card-body">
            @if($users->count() > 0)
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Orders</th>
                            <th>Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $user->orders_count }}</span>
                                </td>
                                <td>{{ $user->created_at->format('M d, Y')}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $users->links() }}
                </div>
            @else
                <p class="text-muted">No users yet.</p>
            @endif
        </div>
    </div>
@endsection
