<?php //defined(BASEPATH) or exit('No direct access allowed'); 
?>
<!-- // Todo 1 : Query SELECT -->

<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml" dir="ltr" lang="id">

<head>
    <!-- Todo 2: replace with $head['title'] -->
    <title><?php echo $head['title'] ?></title>
    <meta name="robots" content="index,follow">
    <!-- Todo 3: replace with $head['description'] -->
    <meta name="description" content="<?php echo $head['description']; ?>">
    <!-- Todo 4: replace with $head['keyword'] -->
    <meta name="keywords" content="<?php echo $head['keyword']; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <link rel="stylesheet" href="<?php echo base_url(); ?>file/style/css/style.css">
    <link rel="stylesheet" href="<?php echo base_url('file/fontawesome-free-5.15.4-web/css/all.css'); ?>">
    <script src="<?php echo base_url(); ?>file/style/js/menu.js"></script>
    <script src="<?php echo base_url(); ?>file/style/js/waktu.js"></script>

</head>

<!-- Todo 5: Body onload -->

<body onload="startTime()">
    <header>
        <!-- Todo 6: Query namaweb -->
        <div class="nweb"><a href="<?php echo base_url(); ?>"><?php echo $head['namaweb']; ?></a></div>
        <div class="login">
            <!-- Todo 7: Session -->
            <?php //if ($head['this']->session->userdata('is_logged_in')): 
            ?>
            <a href="<?php echo site_url('user/profil'); ?>">Profil</a> | <a href="<?php echo site_url('user/logout') ?>">Logout</a>
            <?php //else: 
            ?>
            <a href="<?php echo site_url('user/daftar') ?>"><i class="fas fa-sign-in-alt"></i>Daftar</a> | <a href="<?php echo site_url('user/login') ?>"><i class="fas fa-key"></i>Login</a>
            <?php //endif; 
            ?>
        </div>
    </header>

    <nav>
        <div class="nvmenu" id="nav_atas">
            <a href="<?php echo site_url(); ?>"><i class="fas fa-home"></i> Home</a>
            <a href="<?php echo site_url(); ?>berita/"><i class="fas fa-newspaper"></i> Berita</a>
            <a href="<?php echo site_url(); ?>artikel/"><i class="fas fa-pencil-alt"></i> Artikel</a>
            <a href="<?php echo site_url(); ?>user/"><i class="fas fa-user-tie"></i> Profil Pengguna</a>
            <a href="<?php echo site_url(); ?>agenda/"><i class="fas fa-calendar-check"></i> Agenda Kegiatan</a>
            <a href="<?php echo site_url(); ?>term/"><i class="fas fa-laptop"></i> Kebijakan Layanan</a>
            <a href="<?php echo site_url(); ?>privasi/"><i class="fas fa-book"></i> Privasi</a>
            <a href="<?php echo site_url(); ?>download/"><i class="fas fa-cloud-download-alt"></i> Donwload</a>
            <!-- Todo 8: menures -->
            <a href="javascript:void(0);" style="font-size: 15px;" class="icon" onclick="menures()">
                <i class="fas fa-bars"></i>
            </a>
        </div>
    </nav>

    <div class="con-luar">
        <div class="tanggal">
            <table>
                <tr>
                    <td><?php echo ' ' . date("l") . ', ' . date("d/m/Y"); ?></td>
                    <td> : </td>
                    <td>
                        <div id="jam"></div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="row">