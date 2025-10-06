

<head>
  <title>Profil Pengguna</title>
</head>
<body>

  <?php
 $nama_produk = "Buku PHP untuk Pemula";
 $harga_produk = "12000"; // ← missing semicolon added here
 $diskon = 0.1;
 $harga_diskon = $harga_produk - ($harga_produk * $diskon)
?>

  <h2><?php echo $nama_produk; ?></h2>
  <p><strong>harga</strong> <?php echo $harga_produk ?></p>
  <p><strong>Setelah diskon harga menjadi</strong> <?php echo $harga_diskon; ?></p>
  

</body>
</html>`