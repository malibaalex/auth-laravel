@extends('layout')
@section('content')
    @php
        $user = Auth::user();
        $isAdmin = (bool) $user->is_admin;
        $initials = collect(preg_split('/\s+/', trim($user->name)))->filter()->take(2)
            ->map(fn($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');

        // Only admins need the full user list; load it once and derive the counts from it.
        if ($isAdmin) {
            $users = \App\Models\User::latest()->get();
            $adminCount = $users->where('is_admin', true)->count();
        }
    @endphp

    <main class="wrap page" style="max-width: 900px;">

        {{-- Header: shared by everyone --}}
        <header class="profile-head">
            <div class="profile-id">
                <div class="profile-avatar">{{ $initials }}</div>
                <div style="min-width: 0;">
                    <div class="profile-title">
                        <h1>{{ $isAdmin ? 'Admin dashboard' : 'Welcome back, ' . $user->name }}</h1>
                        @if($isAdmin)
                            <span class="badge badge-admin">Admin</span>
                        @endif
                    </div>
                    <p class="profile-sub">
                        {{ $isAdmin ? 'Signed in as ' . $user->email : 'Here\'s your account overview.' }}
                    </p>
                </div>
            </div>

            <div class="profile-actions">
                <a href="/" class="btn btn-ghost">Home</a>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" id="dashLogout" class="btn btn-ghost btn-danger">Sign out</button>
                </form>
            </div>
        </header>

        <div class="stack">

            {{-- Admin only: system summary --}}
            @if($isAdmin)
                <section class="stats" aria-label="System summary">
                    <div class="card stat">
                        <p>Total users</p>
                        <p class="num">{{ $users->count() }}</p>
                    </div>
                    <div class="card stat">
                        <p>Admin accounts</p>
                        <p class="num num-blue">{{ $adminCount }}</p>
                    </div>
                    <div class="card stat">
                        <p>Standard users</p>
                        <p class="num num-green">{{ $users->count() - $adminCount }}</p>
                    </div>
                </section>
            @endif

            {{-- Everyone: account details --}}
            <section class="card">
                <div class="card-head">
                    <p>Account details</p>
                </div>
                <div class="details">
                    <div>
                        <p class="k">Full name</p>
                        <p class="v">{{ $user->name }}</p>
                    </div>
                    <div>
                        <p class="k">Email address</p>
                        <p class="v">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="k">Member since</p>
                        <p class="v">{{ $user->created_at->format('F j, Y') }}</p>
                    </div>
                    <div>
                        <p class="k">Status</p>
                        <p class="v status-active">Active</p>
                    </div>
                </div>
            </section>

            {{-- Admin only: registered users --}}
            @if($isAdmin)
                <section class="card">
                    <div class="card-head">
                        <p>Registered users</p>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $u)
                                    <tr>
                                        <td class="strong" data-label="Name">{{ $u->name }}</td>
                                        <td data-label="Email">{{ $u->email }}</td>
                                        <td data-label="Role">
                                            @if($u->is_admin)
                                                <span class="badge badge-admin">Admin</span>
                                            @else
                                                <span class="badge">User</span>
                                            @endif
                                        </td>
                                        <td data-label="Joined">{{ $u->created_at->format('M j, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

        </div>
    </main>
@endsection