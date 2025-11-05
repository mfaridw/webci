<html>

<head>
    <title>Formulir Upload</title>
</head>


<body>

    <?php echo $error ?>

    <?php echo form_open_multipart('upload/do_upload') ?>

    <input type="file" name="fileupload" size="20">
    <br><br>

    <input type="submit" value="upload">

    </form>

</body>

</html>