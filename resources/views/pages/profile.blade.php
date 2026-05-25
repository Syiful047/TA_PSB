<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('assets/img/putih.png') }}" type="image/png" />
    <title>Profil - PP. Taman Baru</title>

    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/profile.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/footer.css') }}">
</head>

<body>

    @include('components.navbar')

    <div class="smoot-content">
        <div class="profile-container">
            <div class="profile-card">

                <!-- HEADER -->
                <div class="profile-header">
                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <h2>{{ auth()->user()->name }}</h2>
                    <p>{{ auth()->user()->email }}</p>
                </div>

                <!-- FORM -->
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf

                    <!-- NAMA -->
                    <div class="form-group">
                        <label for="name" class="sr-only">Nama</label>
                        <input type="text" id="name" name="name" value="{{ auth()->user()->name }}"
                            placeholder="Nama" autocomplete="name" required>
                    </div>

                    <!-- EMAIL -->
                    <div class="form-group">
                        <label for="email" class="sr-only">Email</label>
                        <input type="email" id="email" name="email" value="{{ auth()->user()->email }}"
                            placeholder="Email" autocomplete="email" required>
                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group">
                        <label for="password" class="sr-only">Password Baru</label>
                        <input type="password" id="password" name="password"
                            placeholder="Kosongkan jika tidak ingin mengganti" autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn-save">Update Profil</button>
                </form>

            </div>
        </div>
    </div>

    <!-- FOOTER -->
    @include('components.footer')

    <script src="{{ asset('assets/js/navbar.js') }}"></script>

</body>

</html>
