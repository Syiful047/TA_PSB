@extends('layout.admin')

@section('content')
    <div class="user-form-container">
        <div class="form-card">

            <div class="form-header">
                <h2>
                    <i class="fas fa-user-edit"></i>
                    Edit User
                </h2>
            </div>

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- =====================================================
                NAMA
                ===================================================== -->
                <div class="form-group">
                    <label for="name">Nama</label>
                    <div class="input-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="name" name="name" value="{{ $user->name }}" autocomplete="name"
                            required>
                    </div>
                </div>

                <!-- =====================================================
                EMAIL
                ===================================================== -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" value="{{ $user->email }}" autocomplete="email"
                            required>
                    </div>
                </div>

                <!-- =====================================================
                ROLE
                ===================================================== -->
                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" class="form-select" autocomplete="off">
                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <!-- =====================================================
                PASSWORD
                ===================================================== -->
                <div class="form-group">
                    <label for="password">Password Baru (Opsional)</label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak diubah"
                            autocomplete="new-password">
                    </div>
                </div>

                <!-- =====================================================
                BUTTON
                ===================================================== -->
                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i>
                        Update
                    </button>
                    <a href="{{ route('admin.users') }}" class="btn-cancel">Batal</a>
                </div>

            </form>
        </div>
    </div>
@endsection
