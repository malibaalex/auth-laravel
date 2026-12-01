@extends('layout')
@section('content')
    <div class="wrap" style="padding: 3rem 0; max-width: 900px;">

        <!-- Admin Header -->
        <div
            style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 2.5rem; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 1.25rem;">
                <div
                    style="width: 52px; height: 52px; border-radius: 50%; background: #0f172a; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; font-weight: 700; flex-shrink: 0;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 0.6rem;">
                        <h1 style="font-size: 1.35rem; font-weight: 700; letter-spacing: -0.02em; line-height: 1.2;">Admin
                            Dashboard</h1>
                        <span
                            style="font-size: 0.72rem; font-weight: 600; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 0.15rem 0.55rem; border-radius: 999px;">Admin</span>
                    </div>
                    <p style="color: #64748b; font-size: 0.85rem;">Signed in as {{ Auth::user()->email }}</p>
                </div>
            </div>

            <form action="/logout" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" id="adminLogout"
                    style="background: #fff; border: 1px solid #e8e8e8; border-radius: 8px; padding: 0.6rem 1rem; font-size: 0.85rem; font-weight: 600; color: #dc2626; cursor: pointer; font-family: inherit;">
                    Sign out
                </button>
            </form>
        </div>

        <!-- System Summary Cards -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; margin-bottom: 1.5rem;">
            <div style="background: #fff; border: 1px solid #e8e8e8; border-radius: 8px; padding: 1.25rem 1.5rem;">
                <p style="font-size: 0.75rem; color: #94a3b8; margin-bottom: 0.35rem;">Total users</p>
                <p style="font-size: 1.4rem; font-weight: 700; color: #0f172a;">{{ \App\Models\User::count() }}</p>
            </div>
            <div style="background: #fff; border: 1px solid #e8e8e8; border-radius: 8px; padding: 1.25rem 1.5rem;">
                <p style="font-size: 0.75rem; color: #94a3b8; margin-bottom: 0.35rem;">Admin accounts</p>
                <p style="font-size: 1.4rem; font-weight: 700; color: #2563eb;">
                    {{ \App\Models\User::where('is_admin', true)->count() }}</p>
            </div>
            <div style="background: #fff; border: 1px solid #e8e8e8; border-radius: 8px; padding: 1.25rem 1.5rem;">
                <p style="font-size: 0.75rem; color: #94a3b8; margin-bottom: 0.35rem;">Standard users</p>
                <p style="font-size: 1.4rem; font-weight: 700; color: #16a34a;">
                    {{ \App\Models\User::where('is_admin', false)->count() }}</p>
            </div>
        </div>

        <!-- Registered Users Table -->
        <div
            style="background: #fff; border: 1px solid #e8e8e8; border-radius: 8px; overflow: hidden; margin-bottom: 1.5rem;">
            <div
                style="padding: 1rem 1.5rem; border-bottom: 1px solid #e8e8e8; background: #fafafa; display: flex; justify-content: space-between; align-items: center;">
                <p style="font-size: 0.8rem; font-weight: 600; color: #64748b;">Registered users</p>
                <a href="/" style="font-size: 0.78rem; font-weight: 600; color: #2563eb; text-decoration: none;">View
                    landing page</a>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 1px solid #f0f0f0; font-size: 0.75rem; color: #94a3b8;">
                            <th style="padding: 0.85rem 1.5rem; font-weight: 600;">Name</th>
                            <th style="padding: 0.85rem 1.5rem; font-weight: 600;">Email</th>
                            <th style="padding: 0.85rem 1.5rem; font-weight: 600;">Role</th>
                            <th style="padding: 0.85rem 1.5rem; font-weight: 600;">Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\User::latest()->get() as $user)
                            <tr style="border-bottom: 1px solid #f5f5f5; font-size: 0.875rem;">
                                <td style="padding: 0.85rem 1.5rem; font-weight: 500;">{{ $user->name }}</td>
                                <td style="padding: 0.85rem 1.5rem; color: #64748b;">{{ $user->email }}</td>
                                <td style="padding: 0.85rem 1.5rem;">
                                    @if($user->is_admin)
                                        <span
                                            style="font-size: 0.75rem; font-weight: 600; color: #2563eb; background: #eff6ff; padding: 0.2rem 0.55rem; border-radius: 6px;">Admin</span>
                                    @else
                                        <span
                                            style="font-size: 0.75rem; font-weight: 600; color: #64748b; background: #f1f5f9; padding: 0.2rem 0.55rem; border-radius: 6px;">User</span>
                                    @endif
                                </td>
                                <td style="padding: 0.85rem 1.5rem; color: #64748b;">{{ $user->created_at->format('M j, Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection