@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container">
    <h1 class="mb-4 text-primary">
        <i class="fa-solid fa-user me-2"></i> My Profile
    </h1>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">
            <!-- بيانات المستخدم -->
            <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>

            <hr>

            <!-- فورم التعديل -->
            <form action="{{ route('profile.update') }}" method="post">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label class="form-label">Update Name</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name', Auth::user()->name) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Update Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', Auth::user()->email) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Leave empty to keep current">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save me-1"></i> Save Changes
                </button>
            </form>

            <hr>

            <!-- زرار الحذف -->
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')

                <div class="mb-3">
                    <label for="password" class="form-label">Confirm Password</label>
                    <input id="password" name="password" type="password" class="form-control" required>
                </div>
                <form method="POST" action="/delete-account">
                    @csrf
                    <label for="password">Confirm your password:</label>
                    <input type="password" name="password" required class="form-control mb-2">
                    <button type="submit" class="btn btn-danger">Delete Account</button>
                </form>
                <button type="submit" class="btn btn-danger">
                    Delete Account
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
