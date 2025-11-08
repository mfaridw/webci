<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<article>
    <div class="col-9" id="latar">
        <div class="slide-con side_ats">
            <div class="caption-slide-con">
                <p id="caption">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Reprehenderit, asperiores.</p>
            </div>
            <?php $i = 1; ?>
            <!-- Query -->
            <!-- foreach() -->
            <div class="mySlides">
                <img src="<?php echo base_url('file/images/berita/thumb/' . $news_slider['image_path']); ?>" style="width:100%">
            </div>
            <!-- endforeach -->
            <a onclick="plusSLides(-1)" class="prev">Prev</a>
            <a onclick="plusSLides(1)" class="next">Next</a>
            <div class="row">
                <!-- foreach() -->
                <div class="column">
                    <img src="<?php echo site_url('file/images/berita/thumb/' . $news_slider['image_path']); ?>" style="width:100%" class="demo cursor" onclick="currentSlide(<?php echo $i++; ?>)" alt="<?php echo $news_slider['title']; ?>">
                </div>
                <!-- endforeach -->
            </div>
        </div>
        <div class="clear"></div>
        <br>
        <!-- Awal Berita -->
        <div class="vw-title">Berita Terbaru</div>
        <div class="ktk2 kiri">
            <div class="bingkai">
                <a href="<?php echo site_url('berita/' . $brt['id'] . '/' . url_title($brt['title'], 'dash', true) . '/'); ?>">
                    <div class="gambar" style="display: block; height: 150px; width: 150px; background:url(<?php echo base_url('file/images/berita/thumb/' . $brt['image_path']); ?>); background-size: 150px 150px;"></div>
                </a>
                <div class="ktk-kanan">
                    <a href="<?php echo site_url('berita/' . $brt['id'] . '/' . url_title($brt['title'], 'dash', true) . '/'); ?>">
                        <div class="judul" style="min-height: 34px"><?php echo substr($brt['title'], 0, 38); ?></div>
                    </a>
                    <div class="detil">
                        <!-- brt[''timestamp']'] -->
                        <i class="fas fa-calendar-alt"></i> <?php echo date('d-m-Y', strtotime($brt['timestamp'])); ?> | <i class="fas fa-user"></i> by <?php echo $brt['fullname']; ?>
                    </div>
                    <div class="tek-kecil"><?php echo substr($brt['tek'], 0, 175); ?>
                    </div>
                </div>
                <div class="tek-bawah">
                    <div class="tek"><i class="fas fa-folder-open"></i><?php echo $brt['category']; ?></div>
                </div>
            </div>
        </div>
        <div class="clear"></div>
        <!-- Akhir Berita -->

        <!-- Awal Artikel -->
        <div class="vw-title">Artikel Terbaru</div>
        <div class="ktk2 kiri">
            <div class="bingkai">
                <a href="<?php echo site_url('artikel/' . $art['id'] . '/' . url_title($art['title'], 'dash', true) . '/'); ?>">
                    <div class="gambar" style="display: block; height: 150px; width: 150px; background:url(<?php echo base_url('file/images/artikel/thumb/' . $art['image_path']); ?>); background-size: 150px 150px;"></div>
                </a>
                <div class="ktk-kanan">
                    <a href="<?php echo site_url('artikel/' . $art['id'] . '/' . url_title($art['title'], 'dash', true) . '/'); ?>">
                        <div class="judul" style="min-height: 34px"><?php echo substr($art['title'], 0, 38); ?></div>
                    </a>
                    <div class="detil">
                        <!-- brt[''timestamp']'] -->
                        <i class="fas fa-calendar-alt"></i> <?php echo date('d-m-Y', strtotime($art['timestamp'])); ?> | <i class="fas fa-user"></i> by <?php echo $art['fullname']; ?>
                    </div>
                    <div class="tek-kecil"><?php echo substr($art['tek'], 0, 175); ?>
                    </div>
                </div>
                <div class="tek-bawah">
                    <div class="tek"><i class="fas fa-folder-open"></i><?php echo $art['category']; ?></div>
                </div>
            </div>
        </div>
        <div class="clear"></div>
        <!-- Akhir Artikel -->

        <!-- Awal Download -->
        <div class="vw-title">Donwload File</div>
        <!-- Query -->
        <!-- foreach download -->
        <div class="ktk1">
            <div class="bingkai">
                <div class="down-sb">
                    <div class="ats"><?php echo substr($dnd['ext'], 1, 5); ?></div>
                    <div class="bwh"><?php echo $dnd['type']; ?></div>
                </div>
                <div class="ktk-kanan">
                    <a href="<?php echo site_url('download/' . $dnd['id'] . '/' . url_title($dnd['title'], 'dash', TRUE)); ?>">
                        <!-- style -->
                        <div class="judul" style="min-height: 34px;"><?php echo substr($dnd['title'], 0, 38) ?></div>
                    </a>
                    <div class="detil"><i class="fas fa-calendar-alt"></i> <?php echo date('d-m-Y', strtotime($dnd['timestamp'])); ?> | <i class="fas fa-user"></i> by <?php echo $dnd['fullname']; ?></div>
                    <div class="tek-kecil"><?php echo substr($dnd['tek'], 0, 149); ?></div>
                </div>
                <div class="tek-bawah">
                    <div class="tek"><i class="fas fa-folder-open"></i> <?php echo $dnd['category']; ?></div>
                </div>
            </div>
        </div>
        <!-- endforeach; -->
        <div class="clear"></div>
        <!-- Akhir Download -->

        <!-- Awal Agenda -->
        <div class="tx-title">Agenda Kegiatan</div>
        <!-- query agenda -->
        <!-- foreach agenda -->
        <div class="ktk1">
            <div class="bingkai">
                <!-- style -->
                <div class="agenda-cont" style="float: none; margin:auto;">
                    <!-- $agn[''mulai']'] -->
                    <div class="tgl-ats"><?php echo date('d', strtotime($agn['mulai'])); ?></div>
                    <div class="tgl-bwh"><?php echo date('M', strtotime($agn['mulai'])); ?></div>
                </div>
                <!-- style -->
                <div class="ktk-kanan" style="height: auto;">
                    <a href="<?php echo site_url('agenda/' . $agn['id'] . '/' . url_title($agn['title'], 'dash', TRUE) . '/'); ?>">
                        <!-- style -->
                        <div class="judul"><?php echo substr($agn['title'], 0, 38); ?></div>
                    </a>
                    <div class="detil"><i class="fas fa-calendar-alt"></i> <?php echo date('d-m-Y', strtotime($agn['timestamp'])); ?> | <i class="fas fa-user"></i> by <?php echo $agn['fullname']; ?></div>
                    <div class="tek-kecil"><?php echo substr($agn['tek'], 0, 150); ?></div>
                </div>
                <div class="tek-kecil merah"><i class="fas fa-calendar-alt"></i> <?php echo date('d-m-Y', strtotime($agn['mulai'])); ?> s.d <?php echo date('d-m-Y', strtotime($agn['selesai'])); ?></div>
                <div class="tek-bawah">
                    <!-- style -->
                    <div class="tek"><i class="fas fa-location-arrow"></i> <?php echo $agn['lokasi']; ?></div>
                </div>
            </div>
        </div>
        <!-- Akhir Agenda -->
    </div>
</article>

<script>
    function showSlides(n) {
        var slideIndex = 1;
        showSlides(slideIndex);

        function plusSlides(n) {
            showSLides(slideIndex += n);
        }

        function currentSlide(n) {
            showSlides(slideIndex = n);
        }

        var i;
        var slides = document.getElementsByClassName("mySlides");
        var dots = document.getElementsByClassName("demo");
        var caption = document.getElementById("caption")

        if (n > slides.length) {
            slideIndex = 1
        }
        if (n < 1) {
            slideIndex = slides.length
        }
        for (i = 0; i < slide.length; i++) {
            dots[i].className = dots[i].className.replace(" aktif", "");
        }
        slides[slideIndex - 1].style.display = "block";
        dots[slideIndex - 1].className += " aktif";
        captionText.innerHTML = dots[slideIndex - 1].alt;
    }
</script>