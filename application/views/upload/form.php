<html>

<head>
    <title>Upload Gambar</title>
</head>

<body>
    <?php echo $error; ?>

    <?php echo form_open_multipart('unggah/do_upload'); ?>
    <label for="dir">Direktori</label>
    <input type="radio" name="dir" id="dir" value="berita"> Berita
    <input type="radio" name="dir" id="dir" value="artikel"> Artikel
    <input type="file" name="upload_gambar" id="upload_gambar">
    <button type="submit">Upload</button>
    </form>
</body>

</html>