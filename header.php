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
<?php wp_body_open(); ?>
<div id="page">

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
        <div class="header__title h3 d-none d-lg-block">
			<?php echo wpautop( carbon_get_theme_option( 'header_title' ) ); ?>
        </div>
        <div class="header__phones theme-phones">
			<?php echo tb457_phones(); ?>
            <button class="btn btn-primary d-none d-lg-block"
                    data-bs-toggle="modal"
                    data-bs-target="#callModal">
                <i class="bi bi-telephone-fill"></i>
                Заказать обратный звонок
            </button>
        </div>
    </div>

</header>

<?php get_template_part( 'template-parts/navigation' );
