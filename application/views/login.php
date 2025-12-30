<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Halaman Login</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="<?php echo base_url('assets/js/plugins/@fortawesome/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo base_url('assets/css/sweetalert2.css') ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/animate.css') ?>">

    <script src="<?php echo base_url('assets/js/jquery.js') ?>"></script>
    <script src="<?php echo base_url('assets/js/sweetalert.js') ?>"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: '#e0f2fe',    /* Latar Belakang */
                            primary: '#0ea5e9', /* Biru Utama (Sky-500) */
                            accent: '#facc15',  /* Kuning Utama */
                            accentHover: '#eab308',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-brand-blue font-sans antialiased min-h-screen flex items-center justify-center">

    <?php if ($this->session->flashdata('login_gagal') == TRUE) { ?>
        <script>
            Swal.fire({
                type: 'error',
                title: 'Gagal Masuk!',
                text: '<?php echo $this->session->flashdata('login_gagal'); ?>'
            });
        </script>
    <?php } ?>

    <?php if ($this->session->flashdata('logout') == TRUE) { ?>
        <script>
            Swal.fire({
                type: 'success',
                title: 'Berhasil Keluar',
                text: '<?php echo $this->session->flashdata('logout'); ?>'
            });
        </script>
    <?php } ?>

    <?php if ($this->session->flashdata('belum_login') == TRUE) { ?>
        <script>
            Swal.fire({
                type: 'warning',
                title: 'Perhatian',
                text: '<?php echo $this->session->flashdata('belum_login'); ?>'
            });
        </script>
    <?php } ?>
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row animated fadeInDown">

            <div class="md:w-1/2 bg-gradient-to-br from-blue-500 to-cyan-400 p-10 flex flex-col justify-center items-center text-white relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
                <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-white opacity-20 rounded-full"></div>
                <div class="absolute top-10 right-10 w-20 h-20 bg-yellow-300 opacity-20 rounded-full"></div>

                <div class="relative z-10 text-center">
                    <div class="mb-6 inline-block p-4 bg-white/20 rounded-full backdrop-blur-sm">
                          <img src="<?= base_url('assets/img/smk3.png') ?>" alt="Foto Sekolah" class="w-40 h-40 object-contain mx-auto mb-6 drop-shadow-lg animated infinite flip slow">
                          <i class=""></i>
                    </div>
                    <h2 class="text-3xl font-bold mb-2">SIP<span class="text-brand-accent">PALVO</span></h2>
                    <p class="text-blue-100 text-sm leading-relaxed">
                        Sistem Informasi PKL<br> PAL Vocational.
                    </p>
                </div>
            </div>

            <div class="md:w-1/2 p-10 md:p-12 bg-white">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-gray-700">Login Siswa</h3>
                    <p class="text-gray-400 text-sm">Silakan masuk menggunakan akun Anda</p>
                </div>

                <form action="<?php echo base_url('login/Ceklogin') ?>" method="POST" class="space-y-5">

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-brand-primary">
                            <i class="fas fa-user"></i>
                        </div>
                        <input type="text" name="user" required
                            class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-primary focus:border-transparent transition duration-200 placeholder-gray-400 text-gray-700 bg-gray-50 hover:bg-white"
                            placeholder="Username / NIS">
                    </div>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-brand-primary">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" name="pass" required
                            class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-primary focus:border-transparent transition duration-200 placeholder-gray-400 text-gray-700 bg-gray-50 hover:bg-white"
                            placeholder="Password">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-brand-accent text-gray-900 font-extrabold py-3 px-4 rounded-lg hover:bg-brand-accentHover transform hover:-translate-y-0.5 transition duration-200 shadow-lg shadow-yellow-500/30 flex justify-center items-center gap-2">
                            <span>MASUK SISWA</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <span class="border-b w-1/5 border-gray-200 lg:w-1/4"></span>
                        <span class="text-xs text-center text-gray-400 uppercase tracking-wider font-medium">Atau</span>
                        <span class="border-b w-1/5 border-gray-200 lg:w-1/4"></span>
                    </div>

                    <div>
                        <a href="<?php echo base_url('login/admin') ?>"
                           class="w-full border-2 border-brand-primary text-brand-primary font-bold py-3 px-4 rounded-lg hover:bg-brand-primary hover:text-white transition duration-200 flex justify-center items-center gap-2 group">
                            <i class="fas fa-chalkboard-teacher group-hover:scale-110 transition-transform"></i>
                            <span>MASUK SEBAGAI GURU</span>
                        </a>
                    </div>

                </form>

                <div class="mt-8 text-center">
                    <p class="text-xs text-gray-400">&copy; <?php echo date('Y'); ?> SMK Teknik PAL. All rights reserved.</p>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
