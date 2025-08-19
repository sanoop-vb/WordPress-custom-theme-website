<?php $logo = get_field('logo', 'option');
$social_media = Display_Social_Medias::init(); ?>

<body>
    <!-- Page Preloder -->
    <!-- <div id="preloder">
        <div class="loader"></div>
    </div> -->

    <!-- Offcanvas Menu Section Begin -->
    <div class="offcanvas-menu-overlay"></div>
    <div class="offcanvas-menu-wrapper">
        <div class="canvas-close">
            <i class="fa fa-close"></i>
        </div>
        <div class="canvas-search search-switch">
            <i class="fa fa-search"></i>
        </div>
        <nav class="canvas-menu mobile-menu">
            <?php if (has_nav_menu('header-menu')) : ?>
                <ul>
                    <?php wp_nav_menu(array('theme_location' => 'header-menu')); ?>
                </ul>
            <?php endif; ?>
        </nav>
        <div id="mobile-menu-wrap"></div>
        <div class="canvas-social">
            <?php $social_media->display_social_medias(); ?>
        </div>
    </div>
    <!-- Offcanvas Menu Section End -->

    <!-- Header Section Begin -->
    <header class="header-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3">
                    <div class="logo">
                        <a href="<?php echo site_url(); ?>">
                            <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo bloginfo('name'); ?>">
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <nav class="nav-menu">
                        <?php if (has_nav_menu('header-menu')) : ?>
                            <ul>
                                <?php wp_nav_menu(array('theme_location' => 'header-menu')); ?>
                            </ul>
                        <?php endif; ?>
                    </nav>
                </div>
                <div class="col-lg-3">
                    <div class="top-option">
                        <div class="to-social">
                            <?php $social_media->display_social_medias(); ?>
                        </div>
                    </div>
                    <div class="top-option">
                        <form role="search" method="get" class="custom-search-form " action="<?php echo home_url('/'); ?>">
                            <div class="row ">
                                <div class="col-md-6 ">
                                    <input type="search" class="search-input rounded form-control " id="live-search-input" placeholder="Search..." name="s" />
                                    <div id="live-search-results" class="search-results-container"></div>
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="custom-search-button rounded btn btn-outline-primary">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
<<<<<<< HEAD
                
                <form id="live-search-form" role="search" method="get" class="custom-search-form" action="<?php echo home_url('/'); ?>">
                    <input type="search" id="live-search-input" class="search-input" placeholder="Search..." value="<?php echo get_search_query(); ?>" name="s" autocomplete="off" />
                    <button type="submit" id="search-button" class="custom-search-button">🔍 Search</button>
                    <div id="live-search-results" class="search-results-container"></div>
                </form>
=======


>>>>>>> 50285176e771d7a3375f4e60dc0d6cf9fbdb6507
            </div>
            <div class="canvas-open">
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </header>
    <!-- Header End -->