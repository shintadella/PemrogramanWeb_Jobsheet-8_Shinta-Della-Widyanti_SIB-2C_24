<?php
if (isset($_FILES['file'])) {
    $errors = array();
    $extensions = array("jpg", "jpeg", "png", "gif");

    //hitung jumlah file
    $total_files = count($_FILES['file']['name']); 

    //loop setiap file
    for ($i = 0; $i < $total_files; $i++) {
    $file_name = $_FILES['file']['name'][$i];
    $file_size = $_FILES['file']['size'][$i];
    $file_tmp = $_FILES['file']['tmp_name'][$i];
    $file_type = $_FILES['file']['type'][$i];

    //ekstensi file
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    //validasi ekstensi
    if (in_array($file_ext, $extensions) === false) {
        $errors[] = "Ekstensi file yang diizinkan adalah JPG, JPEG, PNG, GIF. ($file_name)";
        continue;
    }

    //validasi ukuran
    if ($file_size > 2097152) {
        $errors[] = "$file_name Ukuran file tidak boleh lebih dari 5 MB.";
        continue;
    }

   if (move_uploaded_file($file_tmp, "documents/" . $file_name)) {
            echo "File <b>$file_name</b> file berhasil diunggah.<br>";
            echo "<img src='documents/$file_name' width='200' style='margin:5px; border:1px solid #ccc;'><br>";
        } else {
            $errors[] = "Gagal mengunggah file $file_name.";
        }
    }

    if (!empty($errors)) {
        echo "<br><b>Daftar Error:</b><br>" . implode("<br>", $errors);
    }
}
?>
