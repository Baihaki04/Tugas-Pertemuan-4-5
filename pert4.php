<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baihaki - Portofolio</title>
    <!-- Font Awesome untuk icon yang menarik -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-left">
            <div class="nav-dot"></div>
            <div class="nav-brand">MHD Baihaki Ibrahim</div>
            <div class="nav-title">Informatics Engineering Student</div>
        </div>
        <div class="nav-links">
            <a href="#education">Education</a>
            <a href="#todo-app">Tasks</a>
            <a href="#contact">Contact</a>
            <button id="theme-toggle"><i class="fas fa-moon"></i></button>
        </div>
    </nav>

    <div class="hero-wrapper">
        <div class="hero-content">
            <div class="hero-image-container">
                <img src="image/Foto Latar merah Baihaki.jpeg" alt="Baihaki" class="hero-image">
            </div>
            <div class="hero-text">
                <h1>Baihaki</h1>
                <h2>A Bit About Me</h2>
                <p>
                    Saya adalah mahasiswa Teknik Informatika di Universitas Islam Riau yang sangat antusias mendalami pengembangan antarmuka web (Frontend) dan logika server (Backend). Saya menikmati proses merangkai baris kode menjadi sebuah aplikasi yang bermanfaat, bersih, dan mudah digunakan.
                </p>
            </div>
        </div>

        <div class="circle-nav-wrapper">
            <a href="#education" class="circle-btn c1">
                <i class="fas fa-graduation-cap"></i>
                <span>Education</span>
            </a>
            <a href="#todo-app" class="circle-btn c2">
                <i class="fas fa-tasks"></i>
                <span>Tasks</span>
            </a>
            <a href="#contact" class="circle-btn c3">
                <i class="fas fa-envelope"></i>
                <span>Contact</span>
            </a>
            <a href="#" class="circle-btn c4" id="circle-theme-toggle">
                <i class="fas fa-palette"></i>
                <span>Theme</span>
            </a>
        </div>
    </div>

    <section id="education" class="content-section">
        <div class="section-inner">
            <h2 class="section-title">Riwayat Pendidikan</h2>
            <div class="clean-card">
                <table class="edu-table">
                    <thead>
                        <tr>
                            <th>Tahun</th>
                            <th>Institusi</th>
                            <th>Jurusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2024 - Sekarang</td>
                            <td>Universitas Islam Riau</td>
                            <td>Teknik Informatika</td>
                        </tr>
                        <tr>
                            <td>2021 - 2024</td>
                            <td>SMK N 1 Mempura</td>
                            <td>Teknik Komputer Jaringan dan Telekomunikasi</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="todo-app" class="content-section">
        <div class="section-inner">
            <h2 class="section-title">Target Proyek (CRUD)</h2>
            <div class="clean-card">
                <p style="margin-bottom: 2rem; color: var(--text-secondary); text-align: center;">Kelola target pencapaian atau daftar tugas proyek Anda di sini.</p>
                
                <form action="proses_todo.php" method="POST" class="todo-input-group">
                    <input type="text" name="task_text" placeholder="Ketik tugas baru di sini..." required>
                    <button type="submit" name="add_task" class="btn-add"><i class="fas fa-plus"></i> Tambah</button>
                </form>

                <ul class="todo-list">
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM todos ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($query)) {
                        $text_class = ($row['completed'] == 1) ? 'done' : '';
                        $icon = ($row['completed'] == 1) ? 'fa-check-circle' : 'fa-circle';
                    ?>
                        <li class="todo-item">
                            <a href="proses_todo.php?toggle=<?php echo $row['id']; ?>&status=<?php echo $row['completed']; ?>" class="todo-text <?php echo $text_class; ?>">
                                <i class="far <?php echo $icon; ?>"></i>
                                <?php echo htmlspecialchars($row['task_text']); ?>
                            </a>
                            <a href="proses_todo.php?delete=<?php echo $row['id']; ?>" class="todo-delete-btn" title="Hapus Tugas">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </section>

    <section id="contact" class="content-section">
        <div class="section-inner">
            <h2 class="section-title">Hubungi Saya</h2>
            <div class="clean-card">
                <form action="proses_kontak.php" method="POST">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="nama" placeholder="Masukkan nama" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" id="email" name="email" placeholder="contoh@domain.com" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Tulis Pesan</label>
                        <textarea id="message" name="pesan" rows="5" placeholder="Halo Baihaki..." required></textarea>
                    </div>
                    <button type="submit" name="kirim_pesan" class="btn-submit"><i class="fas fa-paper-plane"></i> Kirim Pesan</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-col">
            <strong>Email</strong>
            <a href="mailto:ekimhd123@gmail.com">ekimhd123@gmail.com</a>
        </div>
        <div class="footer-col" style="text-align: center;">
            <strong>&copy; <?php echo date("Y"); ?> MHD Baihaki Ibrahim</strong>
            <span>My Portofolio TI</span>
        </div>
        <div class="footer-col" style="text-align: right;">
            <strong>GitHub</strong>
            <a href="https://github.com/Baihaki04" target="_blank">https://github.com/Baihaki04</a>
        </div>
    </footer>

    <script>
        const body = document.body;
        const themeToggle = document.getElementById('theme-toggle');
        const themeIcon = themeToggle.querySelector('i');
        const circleThemeToggle = document.getElementById('circle-theme-toggle');
        
        function applyTheme(isDark) {
            if(isDark) {
                body.classList.add('dark-mode');
                themeIcon.classList.replace('fa-moon', 'fa-sun');
                circleThemeToggle.querySelector('i').classList.replace('fa-palette', 'fa-sun');
                circleThemeToggle.querySelector('span').textContent = 'Light';
                localStorage.setItem('theme', 'dark');
            } else {
                body.classList.remove('dark-mode');
                themeIcon.classList.replace('fa-sun', 'fa-moon');
                circleThemeToggle.querySelector('i').classList.replace('fa-sun', 'fa-palette');
                circleThemeToggle.querySelector('span').textContent = 'Theme';
                localStorage.setItem('theme', 'light');
            }
        }

        // Initialize from LocalStorage
        if (localStorage.getItem('theme') === 'dark') {
            applyTheme(true);
        }

        themeToggle.addEventListener('click', () => {
            applyTheme(!body.classList.contains('dark-mode'));
        });

        circleThemeToggle.addEventListener('click', (e) => {
            e.preventDefault();
            applyTheme(!body.classList.contains('dark-mode'));
        });
    </script>
</body>
</html>