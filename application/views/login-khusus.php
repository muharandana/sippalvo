<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login Administrator</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="<?php echo base_url('assets/css/sweetalert2.css') ?>">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        admin: {
                            bg: '#eff6ff',    // Blue-50
                            primary: '#1e40af', // Blue-800 (Lebih gelap/serius untuk admin)
                            accent: '#facc15',  // Yellow-400
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-admin-bg min-h-screen flex items-center justify-center relative overflow-hidden font-sans">

    <?php if ($this->session->flashdata('login_gagal') == TRUE) { ?>
    <script src="<?php echo base_url('assets/js/jquery.js') ?>"></script>
    <script src="<?php echo base_url('assets/js/sweetalert.js') ?>"></script>
    <script>
        Swal.fire({
            type: 'error',
            title: 'Login Gagal!',
            text: '<?php echo $this->session->flashdata('login_gagal'); ?>',
            confirmButtonColor: '#1e40af'
        });
    </script>
    <?php } else { ?>
        <script src="<?php echo base_url('assets/js/jquery.js') ?>"></script>
        <script src="<?php echo base_url('assets/js/sweetalert.js') ?>"></script>
    <?php } ?>

    <div class="absolute top-0 left-0 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-yellow-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>

    <div class="relative z-10 w-full max-w-md px-4">

        <div class="bg-white rounded-xl shadow-2xl overflow-hidden border-t-8 border-admin-accent transform transition-all hover:scale-[1.01]">

            <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-8 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white/20 mb-4 backdrop-blur-sm text-white border-2 border-white/30">
                    <i class="fas fa-user-shield text-3xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-white tracking-wide">Akses Khusus</h1>
                <p class="text-blue-200 text-sm mt-1">Silakan login untuk masuk ke panel.</p>
            </div>

            <div class="p-8 pt-10">
                <form action="<?= base_url('login/cekSpesial') ?>" method="POST" class="space-y-6">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 ml-1">Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="fas fa-id-card-alt"></i>
                            </div>
                            <input type="text" name="user" autocomplete="off" required
                                class="w-full pl-10 pr-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 placeholder-gray-400 text-gray-800"
                                placeholder="Masukkan username">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1 ml-1">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="fas fa-lock"></i>
                            </div>
                            <input type="password" name="pass" autocomplete="off" required
                                class="w-full pl-10 pr-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 placeholder-gray-400 text-gray-800"
                                placeholder="Masukkan password">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="w-full bg-admin-accent hover:bg-yellow-500 text-blue-900 font-bold py-3 px-4 rounded-lg shadow-lg hover:shadow-xl transition duration-300 flex justify-center items-center gap-2 group">
                            <span>LOGIN SEKARANG</span>
                            <i class="fas fa-sign-in-alt group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </div>

                </form>
            </div>

            <div class="bg-gray-50 py-3 text-center border-t border-gray-100">
                <p class="text-xs text-gray-400">Protected Area &bull; IP Logged</p>
            </div>
        </div>

        <div class="mt-8 text-center opacity-60 hover:opacity-100 transition duration-300">
            <p class="text-sm text-gray-500 font-medium">Sistem Informasi Sekolah</p>
        </div>

    </div>

</body>
</html>
