<!DOCTYPE html>
<!--suppress HtmlRequiredLangAttribute -->
<html <?php language_attributes(); ?>>
<!--suppress HtmlRequiredTitleElement -->
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="Author" content="Apple Inc."/>
    <meta http-equiv="X-UA-Compatible" content="IE=EmulateIE7, IE=9"/>
    <meta name="facebook-domain-verification" content="ed0l5d02heb7viobn6uvnva6d39x48"/>
    <link rel="alternate" type="application/rdf+xml" title="RDF mapping" href="<?php bloginfo( 'rdf_url' ); ?>">
    <link rel="alternate" type="application/rss+xml" title="RSS" href="<?php bloginfo( 'rss_url' ); ?>">
    <link rel="alternate" type="application/rss+xml" title="Comments RSS"
          href="<?php bloginfo( 'comments_rss2_url' ); ?>">
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>"/>

	<?php wp_head(); ?>

    <!-- Meta Pixel Code -->
    <!--suppress JSUnresolvedReference -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '5087344701356423');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none"
             src="https://www.facebook.com/tr?id=5087344701356423&ev=PageView&noscript=1"
             alt=""/>
    </noscript>
    <!-- End Meta Pixel Code -->

    <!-- Google Tag Manager -->
    <!--suppress ES6ConvertVarToLetConst -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l !== 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PMFZR6VC');</script>
    <!-- End Google Tag Manager, CommaExpressionJS, ES6ConvertVarToLetConst -->


    <!-- Yandex.Metrika counter, CommaExpressionJS, ES6ConvertVarToLetConst -->
    <!--suppress JSUnresolvedReference, CommaExpressionJS, ES6ConvertVarToLetConst -->
    <script type="text/javascript">
        (function (m, e, t, r, i, k, a) {
            m[i] = m[i] || function () {
                (m[i].a = m[i].a || []).push(arguments)
            };
            m[i].l = 1 * new Date();
            for (var j = 0; j < document.scripts.length; j++) {
                if (document.scripts[j].src === r) {
                    return;
                }
            }
            k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k, a)
        })
        (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

        ym(43397039, "init", {
            clickmap: true,
            trackLinks: true,
            accurateTrackBounce: true
        });
    </script>
    <noscript>
        <div><img src="https://mc.yandex.ru/watch/43397039" style="position:absolute; left:-9999px;" alt=""/></div>
    </noscript>
    <!-- /Yandex.Metrika counter -->

</head>
<body <?php body_class(); ?>>

<!-- Google Tag Manager (noscript) -->
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PMFZR6VC"
            height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->


<header class="header">
    <div class="header__inner container">
        <div class="header__logo">
			<?php the_custom_logo(); ?>
        </div>
        <div class="header__title">
			<?php echo wpautop( carbon_get_theme_option( 'header_title' ) ); ?>
        </div>
        <div class="header__phones">
			<?php echo tb457_phones(); ?>
        </div>
    </div>


    <section class="header-lp">
        <div class="container">
            <div class="row">
				<?php the_custom_logo(); ?>
                <div class="head-description col-md-6 col-sm-6 col-xs-12 text-center">Проектирование и строительство
                    каркасных домов по всей Беларуси
                </div>

                <div class="head-phone col-md-3 text-center">
                    <img style="margin-left:-10px!important; padding-right: 2px; margin-top:-5px;" class="wp-image-107"
                         src="/wp-content/uploads/2017/02/velcom_logo_V_color-300x225.png" alt="" width="50"
                         height="54"/>
                    <span style="font-size:24px; font-family: 'Rubik-light',serif;">+375 29</span>
                    <span style="font-size:30px;">655 00 11</span>
                    <br/>
                    <img style="margin-top:-8px; margin-left:-10px!important; padding-right: 2px;" class="wp-image-106"
                         src="/wp-content/uploads/2017/02/logo_mts.png" alt="" width="50" height="50"/>
                    <span style="font-size:24px; font-family: 'Rubik-light',serif;">+375 29</span>
                    <span style="font-size:30px;">870 07 40</span>
                </div>
                <a href="#contact_form_pop" class="pull-right text-center fancybox-inline callback">
                    <div style="font-size:16px;">
                        <img class="icon-call" src="/wp-content/themes/your-clean-template-3/images/call-back.png"
                             alt=""><span style="color:black;">Заказать обратный звонок</span>
                    </div>
                </a>
                <div style="display:none" class="fancybox-hidden">
                    <div id="contact_form_pop" class="popup-form-back">
						<?php echo do_shortcode( '[contact-form-7 id="509" title="contact-fo"]' ); ?>

                    </div>
                </div>

            </div>
        </div>
    </section>
    <div class="menu_bg">
        <div class="container-fluid none-padding ">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 none-padding">
						<?php $args = array( // опции для вывода верхнего меню, чтобы они работали, меню должно быть создано в админке
							'theme_location' => 'top',
							// идентификатор меню, определен в register_nav_menus() в functions.php
							'container'      => false,
							// обертка списка, тут не нужна
							'menu_id'        => 'top-nav-ul',
							// id для ul
							'items_wrap'     => '<ul id="%1$s" class="nav navbar-nav %2$s">%3$s</ul>',
							'menu_class'     => 'top-menu',
							// класс для ul, первые 2 обязательны
							'walker'         => new bootstrap_menu( true )
							// верхнее меню выводится по разметке бутсрапа, см класс в functions.php, если по наведению субменю не раскрывать то передайте false
						);
						wp_nav_menu( $args ); // выводим верхнее меню
						?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</header>
