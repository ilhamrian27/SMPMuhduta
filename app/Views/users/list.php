<div class="container">
    <h2>Daftar Siswa</h2>
    <ul>
        <?php foreach ($students as $student): ?>
            <li><?php echo $student['name']; ?> - Kelas: <?php echo $student['grade']; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
