<?php
include "koneksi.php";

$keyword = $_POST['keyword'] ?? '';

$sql = "SELECT * FROM article
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC";

$stmt = $conn->prepare($sql);
$search = "%" . $keyword . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();

$hasil = $stmt->get_result();

function highlightKeyword($text, $keyword)
{
    $safeText = htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
    if ($keyword === '') {
        return $safeText;
    }
    $safeKeyword = htmlspecialchars((string) $keyword, ENT_QUOTES, "UTF-8");
    return str_ireplace(
        $safeKeyword,
        '<span class="bg-danger-subtle">' . $safeKeyword . '</span>',
        $safeText
    );
}

$no = 1;
while ($row = $hasil->fetch_assoc()) {
    $judulDisplay = highlightKeyword($row["judul"], $keyword);
    $tanggalDisplay = highlightKeyword($row["tanggal"], $keyword);
    $usernameDisplay = highlightKeyword($row["username"], $keyword);
    $isiDisplay = highlightKeyword($row["isi"], $keyword);
?>
  <tr>
    <td><?= $no++ ?></td>
    <td>
      <strong><?= $judulDisplay ?></strong>
      <br />pada : <?= $tanggalDisplay ?>
      <br />oleh : <?= $usernameDisplay ?>
    </td>
    <td><?= $isiDisplay ?></td>
    <td>
      <?php
      if ($row["gambar"] != '') {
          if (file_exists('img/' . $row["gambar"])) {
              echo '<img src="img/' . htmlspecialchars($row["gambar"], ENT_QUOTES, "UTF-8") . '" class="img-fluid" alt="Gambar Article">';
          }
      }
      ?>
    </td>
    <td>
      <a
        href="#"
        title="edit"
        class="badge rounded-pill text-bg-success"
        data-bs-toggle="modal"
        data-bs-target="#modalEdit<?= $row["id"] ?>"
      ><i class="bi bi-pencil"></i></a>
      <a
        href="#"
        title="delete"
        class="badge rounded-pill text-bg-danger"
        data-bs-toggle="modal"
        data-bs-target="#modalHapus<?= $row["id"] ?>"
      ><i class="bi bi-x-circle"></i></a>

      <!-- Awal Modal Edit -->
      <div class="modal fade" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabelEdit<?= $row["id"] ?>" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="staticBackdropLabelEdit<?= $row["id"] ?>">Edit Article</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="" enctype="multipart/form-data">
              <div class="modal-body">
                <div class="mb-3">
                  <label for="judulEdit<?= $row["id"] ?>" class="form-label">Judul</label>
                  <input type="hidden" name="id" value="<?= $row["id"] ?>">
                  <input type="text" class="form-control" id="judulEdit<?= $row["id"] ?>" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?>" required>
                </div>
                <div class="mb-3">
                  <label for="isiEdit<?= $row["id"] ?>" class="form-label">Isi</label>
                  <textarea class="form-control" id="isiEdit<?= $row["id"] ?>" placeholder="Tuliskan Isi Artikel" name="isi" required><?= htmlspecialchars($row["isi"], ENT_QUOTES, "UTF-8") ?></textarea>
                </div>
                <div class="mb-3">
                  <label for="gambarEdit<?= $row["id"] ?>" class="form-label">Ganti Gambar</label>
                  <input type="file" class="form-control" id="gambarEdit<?= $row["id"] ?>" name="gambar">
                </div>
                <div class="mb-3">
                  <label class="form-label">Gambar Lama</label>
                  <?php
                  if ($row["gambar"] != '') {
                      if (file_exists('img/' . $row["gambar"])) {
                          echo '<br><img src="img/' . htmlspecialchars($row["gambar"], ENT_QUOTES, "UTF-8") . '" class="img-fluid" alt="Gambar Lama">';
                      }
                  }
                  ?>
                  <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($row["gambar"], ENT_QUOTES, "UTF-8") ?>">
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
              </div>
            </form>
          </div>
        </div>
      </div>
      <!-- Akhir Modal Edit -->

      <!-- Awal Modal Hapus -->
      <div class="modal fade" id="modalHapus<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabelHapus<?= $row["id"] ?>" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="staticBackdropLabelHapus<?= $row["id"] ?>">Konfirmasi Hapus Article</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="" enctype="multipart/form-data">
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Yakin akan menghapus artikel "<strong><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></strong>"?</label>
                  <input type="hidden" name="id" value="<?= $row["id"] ?>">
                  <input type="hidden" name="gambar" value="<?= htmlspecialchars($row["gambar"], ENT_QUOTES, "UTF-8") ?>">
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
                <input type="submit" value="hapus" name="hapus" class="btn btn-primary">
              </div>
            </form>
          </div>
        </div>
      </div>
      <!-- Akhir Modal Hapus -->
    </td>
  </tr>
<?php
}
$stmt->close();
$conn->close();
?>
