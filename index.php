
<?php
session_start();

if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

$detailIndex = null;
if (isset($_GET['detail'])) {
    $detailIndex = (int) $_GET['detail'];
}

// Tambah siswa
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $ipa = (int) $_POST['ipa'];
    $ips = (int) $_POST['ips'];
    $mtk = (int) $_POST['mtk'];

    if ($name != "" && $ipa >= 0 && $ipa <= 100 &&
        $ips >= 0 && $ips <= 100 &&
        $mtk >= 0 && $mtk <= 100) {

        $_SESSION['students'][] = [
            'name' => $name,
            'ipa' => $ipa,
            'ips' => $ips,
            'mtk' => $mtk
        ];
    }

    header("Location: index.php");
    exit;
}

// Hapus siswa
if (isset($_POST['delete'])) {
    $index = (int) $_POST['delete'];

    if (isset($_SESSION['students'][$index])) {
        unset($_SESSION['students'][$index]);
        $_SESSION['students'] = array_values($_SESSION['students']);
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nilai Siswa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 30px;
            color: #222;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            margin-bottom: 5px;
        }

        p {
            color: #777;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        button {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .add-btn {
            background: #263b53;
            color: white;
        }

        .delete-btn {
            background: #ffe5e5;
            color: #c62828;
        }

        .detail-btn,
        .back-btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .detail-btn {
            background: #e8f0fe;
            color: #1d4ed8;
        }

        .back-btn {
            background: #263b53;
            color: white;
            margin-bottom: 10px;
        }

        .status-lulus {
            color: #15803d;
            font-weight: bold;
        }

        .status-tidak-lulus {
            color: #c62828;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f5f7fa;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .table-wrapper {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Data Nilai Siswa</h1>
    <p>Kelola data dan nilai akademik siswa.</p>

    <!-- FORM TAMBAH SISWA -->
    <div class="card">

        <h2>Tambah Siswa</h2>

        <form method="POST" id="studentForm">

            <div class="form-group">
                <label>Nama Siswa</label>
                <input type="text" name="name" id="name"
                       placeholder="Masukkan nama siswa" required>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Nilai IPA</label>
                    <input type="number" name="ipa" min="0" max="100" required>
                </div>

                <div class="form-group">
                    <label>Nilai IPS</label>
                    <input type="number" name="ips" min="0" max="100" required>
                </div>

                <div class="form-group">
                    <label>Nilai Matematika</label>
                    <input type="number" name="mtk" min="0" max="100" required>
                </div>

            </div>

            <button type="submit" name="add" class="add-btn">
                + Tambah Siswa
            </button>

        </form>

    </div>


    <!-- TABEL DATA SISWA -->
    <div class="card">

        <h2>Daftar Siswa</h2>

        <p>Total siswa: <?= count($_SESSION['students']) ?></p>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>IPA</th>
                        <th>IPS</th>
                        <th>MTK</th>
                        <th>Rata-rata</th>
                        <th>Aksi</th>
                        <th>Keterangan</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (empty($_SESSION['students'])): ?>

                    <tr>
                        <td colspan="9" class="empty">
                            Belum ada data siswa.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php if ($detailIndex !== null && !isset($_SESSION['students'][$detailIndex])): ?>
                        <tr>
                            <td colspan="9" class="empty">
                                Data siswa tidak ditemukan.
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($_SESSION['students'] as $index => $student): ?>

                            <?php if ($detailIndex !== null && $detailIndex !== $index): ?>
                                <?php continue; ?>
                            <?php endif; ?>

                        <?php
                            $average = (
                                $student['ipa'] +
                                $student['ips'] +
                                $student['mtk']
                            ) / 3;
                        ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($student['name']) ?>
                            </td>

                            <td><?= $student['ipa'] ?></td>
                            <td><?= $student['ips'] ?></td>
                            <td><?= $student['mtk'] ?></td>

                            <td><?= number_format($average, 2) ?></td>

                            <td>
                                <form method="POST" class="deleteForm">

                                    <button
                                        type="submit"
                                        name="delete"
                                        value="<?= $index ?>"
                                        class="delete-btn">
                                        Hapus
                                    </button>

                                </form>
                            </td>
                            <td class="<?= $average >= 70 ? 'status-lulus' : 'status-tidak-lulus' ?>">
                                <?= $average >= 70 ? 'Lulus' : 'Tidak Lulus' ?>
                            </td>
                            <td>
                                <?php if ($detailIndex === null): ?>
                                    <a href="?detail=<?= $index ?>" class="detail-btn">Detail</a>
                                <?php else: ?>
                                    <a href="index.php" class="back-btn">Kembali</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
    // Validasi form
    document.getElementById("studentForm")
        .addEventListener("submit", function(event) {

            const name = document.getElementById("name").value.trim();

            if (name === "") {
                event.preventDefault();
                alert("Nama siswa wajib diisi!");
            }
        });

    // Konfirmasi hapus
    document.querySelectorAll(".deleteForm")
        .forEach(function(form) {

            form.addEventListener("submit", function(event) {

                const confirmDelete = confirm(
                    "Yakin ingin menghapus siswa ini?"
                );

                if (!confirmDelete) {
                    event.preventDefault();
                }

            });

        });
</script>

</body>
</html>
