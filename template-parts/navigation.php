<nav class="navigation">
    <div class="navigation__inner container">
        <div class="offcanvas-end offcanvas-lg" id="topNavCanvas" aria-labelledby="topNavCanvasLabel">
            <div class="offcanvas-header">
                <div class="offcanvas-title h5" id="topNavCanvasLabel">Меню</div>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"
                        data-bs-target="#topNavCanvas" data-bs-theme="dark">
                    >
                </button>
            </div>
            <div class="offcanvas-body">
				<?php wp_nav_menu( array(
					'theme_location' => 'top',
					'container'      => false,
					'menu_id'        => 'topNavMenu',
					'menu_class'     => 'navigation__menu',
					'depth'          => 2,
					'walker'         => new Bootstrap_5_WP_Nav_Menu_Walker(),
				) ); ?>
                <div class="navigation__phones theme-phones d-lg-none">
					<?php echo tb457_phones(); ?>
                    <button class="btn btn-primary">
                        <i class="bi bi-telephone-fill"></i>
                        Заказать обратный звонок
                    </button>
                </div>
            </div>
        </div>
        <button class="btn btn-primary d-lg-none">
            <i class="bi bi-telephone-fill"></i>
            Заказать обратный звонок
        </button>
        <button class="btn btn-burger d-lg-none"
                data-bs-toggle="offcanvas" data-bs-target="#topNavCanvas" aria-controls="topNavCanvas">
            <i class="bi bi-list"></i>
        </button>
    </div>
</nav>